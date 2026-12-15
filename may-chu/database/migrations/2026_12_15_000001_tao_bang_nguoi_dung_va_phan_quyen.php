<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id_role');
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->increments('id_permission');
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->unsignedInteger('id_role');
            $table->unsignedInteger('id_permission');
            $table->timestamp('updated_at')->nullable();
            $table->text('details_update')->nullable();

            $table->primary(['id_role', 'id_permission']);
            $table->foreign('id_role', 'fk_role_perm_role')
                ->references('id_role')->on('roles')->cascadeOnDelete();
            $table->foreign('id_permission', 'fk_role_perm_permission')
                ->references('id_permission')->on('permissions')->cascadeOnDelete();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id_user');
            $table->string('username', 100)->unique();
            $table->string('email', 255)->unique();
            $table->string('password_hash', 255);
            $table->string('full_name', 255);
            $table->unsignedInteger('id_role');
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('id_role', 'fk_users_role')
                ->references('id_role')->on('roles');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('created_by', 'fk_users_created_by')
                ->references('id_user')->on('users')->nullOnDelete();
            $table->foreign('updated_by', 'fk_users_updated_by')
                ->references('id_user')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('fk_users_created_by');
            $table->dropForeign('fk_users_updated_by');
        });
        Schema::dropIfExists('users');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
