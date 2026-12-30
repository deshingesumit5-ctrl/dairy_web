<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmers', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->id();
            $table->foreignId('centre_id')->nullable()->constrained('centres')->nullOnDelete();
            $table->string('farmer_type', 20)->default('Farmer');
            $table->string('farmer_code', 50);
            $table->string('first_name');
            $table->string('last_name');
            $table->string('name_english')->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('gender', 20)->default('Male');
            $table->string('vlc_name')->nullable();

            $table->string('milk_type', 50);
            $table->string('cow_milk_rate', 100)->default('As per Rate Chart');
            $table->string('buffalo_milk_rate', 100)->default('As per Rate Chart');

            $table->string('bank_branch', 100)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('account_number', 50)->nullable();
            $table->string('ifsc_code', 30)->nullable();

            $table->string('fssai_code', 50)->nullable();
            $table->date('fssai_expiry_date')->nullable();
            $table->string('aadhar_number', 20)->nullable();
            $table->string('farmer_id_code', 50)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();

            $table->string('etc_rate', 50)->nullable();
            $table->string('commission_cow', 50)->nullable();
            $table->string('commission_buffalo', 50)->nullable();
            $table->string('anamat_cow', 50)->nullable();
            $table->string('anamat_buffalo', 50)->nullable();
            $table->string('transport', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
