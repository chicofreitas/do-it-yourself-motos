<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('workshops', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 150);
            $table->string('slug', 180)
                ->unique();
            $table->string('document', 20)
                ->nullable();
            $table->string('email', 255)
                ->nullable();
            $table->string('phone', 20);
            $table->string('zip_code', 10);
            $table->string('street', 150);
            $table->string('number', 20);
            $table->string('complement', 100)
                ->nullable();
            $table->string('neighborhood', 100);
            $table->foreignId('city_id')
                ->constrained()
                ->restrictOnDelete();
            $table->text('description')->nullable();
            $table->string('logo_path', 255)
                ->nullable();
            $table->boolean('is_active')
                ->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};
