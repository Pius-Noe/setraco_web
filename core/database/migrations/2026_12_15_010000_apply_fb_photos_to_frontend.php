<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Branche les photos FB retenues (docs/phase-4/ref-fb-photos) sur banner + activités.
 * Les fichiers assets doivent déjà être présents (fb_*_1797319715.jpg).
 */
return new class extends Migration
{
    public function up()
    {
        if (!DB::getSchemaBuilder()->hasTable('frontends')) {
            return;
        }

        $banner = DB::table('frontends')->where('data_keys', 'banner.content')->orderByDesc('id')->first();
        if ($banner) {
            $values = json_decode($banner->data_values, true) ?: [];
            $values['background_image'] = 'fb_bg_1797319715.jpg';
            $values['main_image'] = '63cfc76800ac21674561384.jpg';
            $values['image_1'] = 'fb_s1_1797319715.jpg';
            $values['image_2'] = 'fb_s2_1797319715.jpg';
            $values['image_3'] = 'fb_s3_1797319715.jpg';
            $values['image_4'] = 'fb_s4_1797319715.jpg';
            $values['image_5'] = 'fb_s5_1797319715.jpg';
            $values['has_image'] = '1';
            DB::table('frontends')->where('id', $banner->id)->update([
                'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        }

        $blogImages = [
            'Semences de maïs hybride' => 'fb_semences_1797319715.jpg',
            'Accompagnement des producteurs' => 'fb_accompagnement_1797319715.jpg',
            'Partenariats et distribution' => 'fb_partenariats_1797319715.jpg',
        ];

        $rows = DB::table('frontends')->where('data_keys', 'blog.element')->orderBy('id')->get();
        foreach ($rows as $row) {
            $values = json_decode($row->data_values, true) ?: [];
            $title = $values['title'] ?? '';
            if (!isset($blogImages[$title])) {
                continue;
            }
            $values['blog_image'] = $blogImages[$title];
            $values['has_image'] = ['1'];
            DB::table('frontends')->where('id', $row->id)->update([
                'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        }

        $footer = DB::table('frontends')->where('data_keys', 'footer.content')->orderByDesc('id')->first();
        if ($footer) {
            $values = json_decode($footer->data_values, true) ?: [];
            $values['background_image'] = 'fb_footer_1797319715.jpg';
            $values['has_image'] = '1';
            DB::table('frontends')->where('id', $footer->id)->update([
                'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        }

        $crumbPayload = [
            'background_image' => 'fb_breadcrumb_1797319715.jpg',
            'has_image' => '1',
        ];
        $crumb = DB::table('frontends')->where('data_keys', 'breadcrumb.content')->orderByDesc('id')->first();
        if ($crumb) {
            $values = array_merge(json_decode($crumb->data_values, true) ?: [], $crumbPayload);
            DB::table('frontends')->where('id', $crumb->id)->update([
                'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('frontends')->insert([
                'data_keys' => 'breadcrumb.content',
                'data_values' => json_encode($crumbPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        // Contenu métier : pas de restauration automatique des anciennes images stock.
    }
};
