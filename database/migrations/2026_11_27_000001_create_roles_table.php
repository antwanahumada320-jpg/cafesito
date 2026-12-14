<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla roles.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            // unique: no pueden existir dos roles con el mismo nombre
            $table->string('nombre', 50)->unique();
            $table->string('descripcion', 150)->nullable();
            $table->timestamps(); // created_at y updated_at automáticos
        });
    }

    /**
     * Revierte la migración (php artisan migrate:rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
