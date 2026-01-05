<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->unsignedBigInteger('role_id');

            // Colonnes pour les relations (sans foreign key pour l'instant)
            $table->unsignedBigInteger('building_id')->nullable(); // NULL pour super_admin
            $table->unsignedBigInteger('apartment_id')->nullable(); // Pour locataires

            $table->rememberToken();
            $table->timestamps();

            // SEULE foreign key valide ici : vers roles (créée avant)
            $table->foreign('role_id')
                  ->references('id')
                  ->on('roles')
                  ->onDelete('cascade');

            // Index utile
            $table->index(['building_id', 'role_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};