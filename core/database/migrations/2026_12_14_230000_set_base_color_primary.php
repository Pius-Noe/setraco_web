<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Phase 4 : base_color admin = primaire institutionnel (CTA via color.php)
        DB::table('general_settings')->update([
            'base_color' => '0b3a5b',
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        DB::table('general_settings')->update([
            'base_color' => '1e90ff',
            'updated_at' => now(),
        ]);
    }
};
