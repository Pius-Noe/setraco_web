<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * J16.2 — Table extensions (plugins admin / scripts front optionnels).
 * Présente en local sans migration repo ; rejouable sur base vide.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('extensions')) {
            Schema::create('extensions', function (Blueprint $table) {
                $table->id();
                $table->string('act', 40)->nullable();
                $table->string('name', 40)->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->text('script')->nullable();
                $table->text('shortcode')->nullable();
                $table->text('support')->nullable();
                $table->boolean('status')->default(false);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('extensions') && DB::table('extensions')->count() === 0) {
            $now = now();
            DB::table('extensions')->insert([
                [
                    'act' => 'tawk-chat',
                    'name' => 'Tawk Chat',
                    'description' => null,
                    'image' => null,
                    'script' => '',
                    'shortcode' => '{}',
                    'support' => null,
                    'status' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'act' => 'google-analytics',
                    'name' => 'Google Analytics',
                    'description' => null,
                    'image' => null,
                    'script' => '',
                    'shortcode' => '{}',
                    'support' => null,
                    'status' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('extensions');
    }
};
