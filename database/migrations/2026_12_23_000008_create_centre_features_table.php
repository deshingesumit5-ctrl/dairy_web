<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centre_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('centre_id')->constrained('centres')->cascadeOnDelete();
            $table->string('feature_key', 80);
            $table->string('feature_name');
            $table->boolean('is_enabled')->default(true)->index();
            $table->timestamps();

            $table->unique(['centre_id', 'feature_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centre_features');
    }
};
