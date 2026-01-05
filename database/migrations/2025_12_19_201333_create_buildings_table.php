<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('city');
            $table->string('country')->default('Sénégal');
            $table->integer('total_apartments')->default(0);
            $table->unsignedBigInteger('created_by'); // Super admin
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};