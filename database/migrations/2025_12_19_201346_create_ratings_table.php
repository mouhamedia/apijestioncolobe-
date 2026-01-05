<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('incident_id');
            $table->unsignedBigInteger('rated_by');
            $table->unsignedBigInteger('agent_id');
            $table->unsignedInteger('rating')->comment('1 to 5');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->foreign('incident_id')->references('id')->on('incidents')->onDelete('cascade');
            $table->foreign('rated_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('agent_id')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['incident_id', 'rated_by']); // Une note par incident et utilisateur
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};