<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('cur_text', 40)->nullable();
            $table->string('cur_sym', 40)->nullable();
            $table->string('email_from')->nullable();
            $table->text('email_template')->nullable();
            $table->text('sms_body')->nullable();
            $table->string('sms_from')->nullable();
            $table->string('base_color', 40)->nullable();
            $table->text('mail_config')->nullable();
            $table->text('sms_config')->nullable();
            $table->text('global_shortcodes')->nullable();
            $table->boolean('kv')->default(false);
            $table->boolean('ev')->default(false);
            $table->boolean('en')->default(false);
            $table->boolean('sv')->default(false);
            $table->boolean('sn')->default(false);
            $table->boolean('force_ssl')->default(false);
            $table->boolean('secure_password')->default(false);
            $table->boolean('registration')->default(true);
            $table->boolean('agree')->default(false);
            $table->boolean('balance_transfer')->default(false);
            $table->boolean('epin_status')->default(false);
            $table->boolean('language')->default(true);
            $table->string('active_template', 40)->nullable();
            $table->unsignedTinyInteger('maintenance_mode')->default(0);
            $table->unsignedInteger('matrix_height')->default(1);
            $table->unsignedInteger('matrix_width')->default(2);
            $table->decimal('balance_transfer_fixed_charge', 28, 8)->default(0);
            $table->decimal('balance_transfer_percent_charge', 5, 2)->default(0);
            $table->decimal('epin_charge', 5, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 40)->nullable();
            $table->string('code', 40)->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 40)->nullable();
            $table->string('slug', 40)->nullable();
            $table->string('tempname', 40)->nullable();
            $table->text('secs')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('frontends', function (Blueprint $table) {
            $table->id();
            $table->string('data_keys', 40)->nullable();
            $table->longText('data_values')->nullable();
            $table->timestamps();
        });

        $now = now();

        DB::table('general_settings')->insert([
            'site_name' => 'SETRACO',
            'cur_text' => 'USD',
            'cur_sym' => '$',
            'email_from' => 'hello@setraco.local',
            'base_color' => '1e90ff',
            'mail_config' => json_encode(['name' => 'php']),
            'sms_config' => json_encode(new stdClass()),
            'global_shortcodes' => json_encode(new stdClass()),
            'active_template' => 'basic',
            'maintenance_mode' => 0,
            'language' => 1,
            'registration' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('languages')->insert([
            [
                'name' => 'French',
                'code' => 'fr-fr',
                'is_default' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'English',
                'code' => 'en',
                'is_default' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('pages')->insert([
            'name' => 'Home',
            'slug' => '/',
            'tempname' => 'templates.basic.',
            'secs' => null,
            'is_default' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('frontends')->insert([
            [
                'data_keys' => 'banner.content',
                'data_values' => json_encode([
                    'first_heading' => 'SETRACO',
                    'second_heading' => 'Bienvenue',
                    'sub_heading' => 'Site officiel',
                    'description' => 'Accédez à votre espace SETRACO.',
                    'first_button_text' => 'Connexion',
                    'first_button_url' => '/user/login',
                    'second_button_text' => 'Nous contacter',
                    'second_button_url' => '/contact',
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'data_keys' => 'footer.content',
                'data_values' => json_encode([
                    'heading' => 'SETRACO',
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'data_keys' => 'cookie.data',
                'data_values' => json_encode([
                    'status' => 0,
                    'short_desc' => '',
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'data_keys' => 'contact_us.content',
                'data_values' => json_encode([
                    'title' => 'Nous contacter',
                    'contact_number' => '',
                    'email_address' => 'hello@setraco.local',
                    'address' => '',
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('frontends');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('languages');
        Schema::dropIfExists('general_settings');
    }
};
