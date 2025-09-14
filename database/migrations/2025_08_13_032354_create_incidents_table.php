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
        /**
         * Run the migrations.
         *
         * This migration creates the `incidents` table, which stores
         * incident reports created by authenticated users.
         */
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('organization_type', ['enterprise', 'government']);
            $table->string('incident_id')->unique();
            $table->string('reporter_name');
            $table->string('reporter_email')->nullable();
            $table->string('reporter_phone')->nullable();
            $table->dateTime('reported_at');
            $table->enum('priority', ['high', 'medium', 'low'])->default('low');
            $table->enum('status', ['open', 'in progress', 'closed'])->default('open');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
