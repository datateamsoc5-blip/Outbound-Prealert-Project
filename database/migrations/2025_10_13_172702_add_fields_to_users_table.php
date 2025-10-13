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
        Schema::table('users', function (Blueprint $table) {
            $table->string('ops_id')->nullable()->unique()->after('id');
            $table->string('role')->nullable()->after('email');
            $table->boolean('must_change_password')->default(false)->after('role');
            $table->string('provider')->default('ops')->after('must_change_password'); // 'ops' or 'google'
            
            // Optional: Add indexes for faster lookups
            $table->index(['ops_id'], 'idx_ops_id');
            $table->index(['email'], 'idx_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['idx_ops_id']);
            $table->dropIndex(['idx_email']);
            $table->dropColumn(['ops_id', 'role', 'must_change_password', 'provider']);
        });
    }
};