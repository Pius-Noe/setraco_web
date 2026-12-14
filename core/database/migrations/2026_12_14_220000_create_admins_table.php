<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('admins')) {
            Schema::create('admins', function (Blueprint $table) {
                $table->id();
                $table->string('name', 40)->nullable();
                $table->string('email', 40)->nullable();
                $table->string('username', 40)->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('image')->nullable();
                $table->string('password');
                $table->string('remember_token')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('admin_password_resets')) {
            Schema::create('admin_password_resets', function (Blueprint $table) {
                $table->string('email', 40)->index();
                $table->string('token', 40);
                $table->timestamp('created_at')->nullable();
            });
        }

        // Compte local de démo (Phase 3 J9) — mot de passe à changer via admin/password avant toute prod
        if (Schema::hasTable('admins') && DB::table('admins')->count() === 0) {
            DB::table('admins')->insert([
                'name' => 'SETRACO Admin',
                'email' => 'admin@setraco.local',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('admin_password_resets');
        Schema::dropIfExists('admins');
    }
};
