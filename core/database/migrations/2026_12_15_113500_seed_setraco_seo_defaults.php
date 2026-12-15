<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('frontends')) {
            return;
        }

        $defaults = [
            'keywords' => [
                'SETRACO',
                'semences',
                'Burundi',
                'maïs hybride',
                'producteurs',
                'Ngozi',
                'Seed Trade Company',
            ],
            'description' => 'SETRACO (Seed Trade Company) accompagne les producteurs de semences de qualité au Burundi.',
            'social_title' => 'SETRACO — Seed Trade Company · Burundi',
            'social_description' => 'Société privée œuvrant dans l’accompagnement des producteurs de semences de qualité au Burundi.',
            'image' => '637322e90db991668489961.png',
        ];

        $row = DB::table('frontends')
            ->where('data_keys', 'seo.data')
            ->orderByDesc('id')
            ->first();

        $values = $row ? json_decode($row->data_values, true) : [];
        if (!is_array($values)) {
            $values = [];
        }

        $changed = false;
        foreach ($defaults as $key => $defaultValue) {
            $currentValue = $values[$key] ?? null;
            $isEmpty = !array_key_exists($key, $values)
                || $currentValue === null
                || $currentValue === ''
                || ($key === 'keywords' && is_array($currentValue) && count($currentValue) === 0);

            if ($isEmpty) {
                $values[$key] = $defaultValue;
                $changed = true;
            }
        }

        if (!$changed && $row) {
            return;
        }

        $payload = [
            'data_keys' => 'seo.data',
            'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
        ];

        if ($row) {
            DB::table('frontends')->where('id', $row->id)->update($payload);
            return;
        }

        $payload['created_at'] = now();
        DB::table('frontends')->insert($payload);
    }

    public function down()
    {
        // Keep SEO content; admin may have refined it after seed.
    }
};
