<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('languages')) {
            DB::table('languages')->where('code', 'fr-fr')->update([
                'name' => 'Français',
                'is_default' => 1,
                'updated_at' => now(),
            ]);

            if (!DB::table('languages')->where('code', 'en')->exists()) {
                DB::table('languages')->insert([
                    'name' => 'English',
                    'code' => 'en',
                    'is_default' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('languages')->where('code', 'en')->update([
                    'name' => 'English',
                    'is_default' => 0,
                    'updated_at' => now(),
                ]);
            }
        }

        if (Schema::hasTable('general_settings') && Schema::hasColumn('general_settings', 'language')) {
            DB::table('general_settings')->update(['language' => 1]);
        }

        Cache::forget('GeneralSetting');
    }

    public function down()
    {
        Cache::forget('GeneralSetting');
    }
};
