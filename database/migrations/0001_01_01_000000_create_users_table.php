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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('ops_id')->nullable()->unique(); // For Backroom users
            $table->string('name');
            $table->string('email')->nullable(); // For FTE (Google) users
            $table->string('password')->nullable(); // Null for Google users
            $table->string('role'); // Ops Coor, Data Team, FTE
            $table->boolean('must_change_password')->default(false);
            $table->string('provider')->default('ops'); // 'ops' or 'google'
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};