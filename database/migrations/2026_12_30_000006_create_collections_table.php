<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collections', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->id();
            $table->foreignId('centre_id')->nullable()->constrained('centres')->nullOnDelete();
            $table->foreignId('farmer_id')->nullable()->constrained('farmers')->nullOnDelete();
            $table->string('farmer_code', 50)->index();
            $table->string('farmer_name');
            $table->date('collection_date')->index();
            $table->enum('shift', ['Morning', 'Evening'])->default('Morning');
            $table->enum('milk_type', ['Cow', 'Buffalo'])->default('Cow');
            $table->decimal('quantity', 10, 2);
            $table->decimal('fat', 5, 2)->nullable();
            $table->decimal('clr', 5, 2)->nullable();
            $table->decimal('snf', 5, 2)->nullable();
            $table->decimal('rate', 8, 2)->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->unsignedInteger('cans')->default(0);
            $table->unsignedInteger('bad_cans')->default(0);
            $table->enum('milk_status', ['Accepted', 'Rejected'])->default('Accepted');
            $table->string('reject_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
