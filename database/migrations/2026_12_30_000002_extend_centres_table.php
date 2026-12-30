<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE centres CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }

        Schema::table('centres', function (Blueprint $table) {
            $table->string('name_marathi')->nullable()->after('name');
            $table->string('village', 100)->nullable()->after('address');
            $table->string('taluka', 100)->nullable()->after('village');
            $table->string('district', 100)->nullable()->after('taluka');
            $table->string('address_marathi')->nullable()->after('district');

            $table->foreignId('block_id')->nullable()->after('pin_code')->constrained('blocks')->nullOnDelete();
            $table->foreignId('chilling_center_id')->nullable()->after('block_id')->constrained('chilling_centers')->nullOnDelete();
            $table->foreignId('vehicle_route_id')->nullable()->after('chilling_center_id')->constrained('vehicle_routes')->nullOnDelete();

            $table->string('collection_type', 50)->nullable()->after('vehicle_route_id');
            $table->string('milk_type', 50)->nullable()->after('collection_type');
            $table->string('collection_shift', 50)->nullable()->after('milk_type');
            $table->string('payment_period', 50)->nullable()->default('Monday to Sunday')->after('collection_shift');

            $table->decimal('latitude', 10, 7)->nullable()->after('payment_period');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');

            $table->string('collection_input', 50)->nullable()->default('Manual + Automatic')->after('longitude');
            $table->boolean('offline_collection')->default(true)->after('collection_input');
            $table->string('morning_shift_time', 50)->nullable()->after('offline_collection');
            $table->string('evening_shift_time', 50)->nullable()->after('morning_shift_time');
            $table->string('print_format', 50)->nullable()->default('Format-1')->after('evening_shift_time');
            $table->string('previous_shift_bonus_penalty', 100)->nullable()->after('print_format');
        });
    }

    public function down(): void
    {
        Schema::table('centres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('block_id');
            $table->dropConstrainedForeignId('chilling_center_id');
            $table->dropConstrainedForeignId('vehicle_route_id');

            $table->dropColumn([
                'name_marathi',
                'village',
                'taluka',
                'district',
                'address_marathi',
                'collection_type',
                'milk_type',
                'collection_shift',
                'payment_period',
                'latitude',
                'longitude',
                'collection_input',
                'offline_collection',
                'morning_shift_time',
                'evening_shift_time',
                'print_format',
                'previous_shift_bonus_penalty',
            ]);
        });
    }
};
