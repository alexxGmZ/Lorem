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
            $table->dropForeign(['role']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role', 'role_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role_id');

            $table->foreign('role_id')
                ->references('id')
                ->on('user_roles')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_id', 'role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');

            $table->foreign('role')
                ->references('id')
                ->on('user_roles')
                ->restrictOnDelete();
        });
    }
};
