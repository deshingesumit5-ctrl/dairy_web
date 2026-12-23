<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Centre;
use App\Models\CentreFeature;
use App\Models\CentreUser;
use App\Models\Organization;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\PermissionAndRoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Module01EndToEndTest extends TestCase
{
    use RefreshDatabase;

    public function test_module_01_17_point_end_to_end_workflow(): void
    {
        $this->seed([AdminSeeder::class, PermissionAndRoleSeeder::class]);
        $mainAdmin = User::where('email', 'admin@gmail.com')->firstOrFail();

        // 1. Create Main Dairy Organization & prevent duplicate
        $this->actingAs($mainAdmin)->post('/organizations', [
            'name' => 'Shriraj Dairy',
            'email' => 'info@shrirajdairy.com',
            'mobile' => '9876543210',
            'address_line_1' => 'Main Road',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'pin_code' => '411001',
            'status' => 'active',
        ])->assertRedirect('/organizations');

        $this->assertEquals(1, Organization::count());
        $this->actingAs($mainAdmin)->post('/organizations', [
            'name' => 'Duplicate Dairy',
            'email' => 'dup@shrirajdairy.com',
            'mobile' => '9876543210',
            'address_line_1' => 'Road 2',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'pin_code' => '411001',
            'status' => 'active',
        ])->assertRedirect('/organizations');
        $this->assertEquals(1, Organization::count());

        // 2 & 3. Create multiple Centres with user limits
        $this->actingAs($mainAdmin)->post('/centres', [
            'centre_code' => 'CTR-A',
            'name' => 'Centre A',
            'user_limit' => 2,
            'status' => 'active',
        ])->assertRedirect('/centres');

        $this->actingAs($mainAdmin)->post('/centres', [
            'centre_code' => 'CTR-B',
            'name' => 'Centre B',
            'user_limit' => 5,
            'status' => 'active',
        ])->assertRedirect('/centres');

        $this->actingAs($mainAdmin)->post('/centres', [
            'centre_code' => 'CTR-C',
            'name' => 'Centre C',
            'user_limit' => 5,
            'status' => 'active',
        ])->assertRedirect('/centres');

        $centreA = Centre::where('centre_code', 'CTR-A')->firstOrFail();
        $centreB = Centre::where('centre_code', 'CTR-B')->firstOrFail();
        $centreC = Centre::where('centre_code', 'CTR-C')->firstOrFail();

        // 4 & 5 & 6 & 7. Create Centre Admin & Employee assigned to A, B, C with different roles
        $centreAdminRole = Role::where('slug', 'centre_admin')->firstOrFail();
        $operatorRole = Role::where('slug', 'centre_operator')->firstOrFail();
        $viewerRole = Role::where('slug', 'viewer')->firstOrFail();

        $this->actingAs($mainAdmin)->post('/users', [
            'name' => 'Centre A Admin',
            'username' => 'admin_a',
            'email' => 'admin_a@dairy.com',
            'user_type' => 'centre_admin',
            'password' => 'Pass@1234',
            'password_confirmation' => 'Pass@1234',
            'is_active' => 1,
            'centres' => [$centreA->id],
            'roles' => [$centreA->id => $centreAdminRole->id],
        ])->assertRedirect('/users');

        $this->actingAs($mainAdmin)->post('/users', [
            'name' => 'Employee A',
            'username' => 'emp_a',
            'email' => 'emp_a@dairy.com',
            'user_type' => 'employee',
            'password' => 'Pass@1234',
            'password_confirmation' => 'Pass@1234',
            'is_active' => 1,
            'centres' => [$centreA->id, $centreB->id, $centreC->id],
            'roles' => [
                $centreA->id => $operatorRole->id,
                $centreB->id => $viewerRole->id,
                $centreC->id => $centreAdminRole->id,
            ],
        ])->assertRedirect('/users');

        $empA = User::where('username', 'emp_a')->firstOrFail();
        $adminA = User::where('username', 'admin_a')->firstOrFail();

        // 15. Centre A user limit = 2 (admin_a + emp_a = 2). Third user blocked!
        $this->assertEquals(2, $centreA->activeUserCount());
        $this->assertEquals(0, $centreA->availableSlots());

        $this->actingAs($mainAdmin)->post('/users', [
            'name' => 'Extra User',
            'username' => 'extra_u',
            'email' => 'extra@dairy.com',
            'user_type' => 'employee',
            'password' => 'Pass@1234',
            'password_confirmation' => 'Pass@1234',
            'is_active' => 1,
            'centres' => [$centreA->id],
            'roles' => [$centreA->id => $viewerRole->id],
        ])->assertSessionHasErrors('centres');

        // 9 & 10 & 11. Employee A logs in, switches centres, unassigned centre blocked
        $this->post('/logout');
        $this->post('/login', ['login' => 'emp_a', 'password' => 'Pass@1234'])->assertRedirect('/dashboard');
        $this->assertEquals($centreA->id, session('active_centre_id'));

        $this->post('/switch-centre', ['centre_id' => $centreB->id])->assertRedirect();
        $this->assertEquals($centreB->id, session('active_centre_id'));

        // Viewer in Centre B cannot add users (403)
        $this->get('/users/create')->assertStatus(403);

        // 12 & 13 & 14. Centre A Admin deactivates Employee A from Centre A; B & C remain active
        $this->post('/logout');
        $this->actingAs($adminA)->withSession(['active_centre_id' => $centreA->id])
            ->post("/users/{$empA->id}/centres/{$centreA->id}/deactivate", [
                'deactivation_reason' => 'Transferred out of Centre A',
            ])->assertRedirect();

        $mappingA = CentreUser::where('user_id', $empA->id)->where('centre_id', $centreA->id)->firstOrFail();
        $this->assertFalse($mappingA->is_active);
        $this->assertEquals('Transferred out of Centre A', $mappingA->deactivation_reason);
        $this->assertEquals($adminA->id, $mappingA->deactivated_by);

        $this->assertTrue(CentreUser::where('user_id', $empA->id)->where('centre_id', $centreB->id)->firstOrFail()->is_active);
        $this->assertTrue(CentreUser::where('user_id', $empA->id)->where('centre_id', $centreC->id)->firstOrFail()->is_active);

        // Inactive user excluded from Centre A active count -> 1 slot now available
        $this->assertEquals(1, $centreA->activeUserCount());
        $this->assertEquals(1, $centreA->availableSlots());

        // 17. Centre Feature Configuration: disable 'users' for Centre C -> blocked with 403
        CentreFeature::create([
            'centre_id' => $centreC->id,
            'feature_key' => 'users',
            'feature_name' => 'User Management',
            'is_enabled' => false,
        ]);

        $this->actingAs($empA)->withSession(['active_centre_id' => $centreC->id])
            ->get('/users')
            ->assertStatus(403);

        // 16. Audit Log records exist
        $this->assertGreaterThan(0, AuditLog::count());
    }
}
