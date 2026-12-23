<?php

use Database\Seeders\SetracoSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('frontends')) {
            return;
        }

        (new SetracoSeeder())->run();
    }

    public function down()
    {
        // Keep CMS content edited after seed.
    }
};
