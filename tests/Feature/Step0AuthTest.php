<?php

namespace Tests\Feature;

use App\Models\PasswordResetOtp;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Step0AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/login');
    }

    public function test_admin_seeder_creates_admin_only_if_missing_and_never_overwrites_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@gmail.com')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('admin@123', $admin->password));

        $admin->update(['password' => Hash::make('NewPass@123')]);
        $this->seed(AdminSeeder::class);

        $admin->refresh();
        $this->assertTrue(Hash::check('NewPass@123', $admin->password));
    }

    public function test_user_can_login_with_email_or_username(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/login', [
            'login' => 'admin@gmail.com',
            'password' => 'admin@123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', [
            'login' => 'admin',
            'password' => 'admin@123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_invalid_credentials_and_inactive_users_are_rejected(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/login', [
            'login' => 'admin@gmail.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();

        User::where('email', 'admin@gmail.com')->update(['is_active' => false]);

        $this->post('/login', [
            'login' => 'admin@gmail.com',
            'password' => 'admin@123',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_forgot_password_otp_flow_and_session_invalidation(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        // Simulate an existing active session for this user
        DB::table('sessions')->insert([
            'id' => 'old-session-id',
            'user_id' => $admin->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'TestAgent',
            'payload' => base64_encode('test'),
            'last_activity' => time(),
        ]);

        // Request OTP
        $this->post('/forgot-password', ['email' => 'admin@gmail.com'])
            ->assertRedirect('/reset-password');

        $otpRecord = PasswordResetOtp::where('email', 'admin@gmail.com')->latest('id')->first();
        $this->assertNotNull($otpRecord);
        $this->assertNull($otpRecord->used_at);

        // Set known OTP hash for testing
        $otpRecord->update(['otp_hash' => Hash::make('654321')]);

        // Wrong OTP increments attempts
        $this->post('/reset-password', [
            'email' => 'admin@gmail.com',
            'otp' => '000000',
            'password' => 'Strong@123',
            'password_confirmation' => 'Strong@123',
        ])->assertSessionHasErrors('otp');

        $this->assertEquals(1, $otpRecord->fresh()->attempts);

        // Valid OTP resets password & invalidates old sessions
        $this->post('/reset-password', [
            'email' => 'admin@gmail.com',
            'otp' => '654321',
            'password' => 'Strong@123',
            'password_confirmation' => 'Strong@123',
        ])->assertRedirect('/login');

        $this->assertNotNull($otpRecord->fresh()->used_at);
        $this->assertDatabaseMissing('sessions', ['id' => 'old-session-id']);

        // Old password fails
        $this->post('/login', [
            'login' => 'admin@gmail.com',
            'password' => 'admin@123',
        ])->assertSessionHasErrors('login');

        // New password works
        $this->post('/login', [
            'login' => 'admin@gmail.com',
            'password' => 'Strong@123',
        ])->assertRedirect('/dashboard');
    }
}
