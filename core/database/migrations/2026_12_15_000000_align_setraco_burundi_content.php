<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (!DB::getSchemaBuilder()->hasTable('frontends')) {
            return;
        }

        $this->updateContact();
        $this->updateBanner();
        $this->updateBlogSection();
        $this->updateActivities();
        $this->updateFooter();
    }

    public function down()
    {
        // Pas de restauration automatique : contenus métier alignés client.
    }

    private function updateContact()
    {
        $row = DB::table('frontends')->where('data_keys', 'contact_us.content')->orderByDesc('id')->first();
        $values = $row ? (json_decode($row->data_values, true) ?: []) : [];

        // Source : page Facebook Setraco Burundi SPRL (déc. 2026)
        $values['title'] = 'Nous contacter';
        $values['contact_number'] = '+257 79 65 79 02';
        $values['email_address'] = 'setraco.bi@gmail.com';
        $values['contact_address'] = 'Ngozi, Burundi';
        $values['address'] = 'Ngozi, Burundi';

        $this->upsertFrontend('contact_us.content', $values, $row);
    }

    private function updateBanner()
    {
        $row = DB::table('frontends')->where('data_keys', 'banner.content')->orderByDesc('id')->first();
        if (!$row) {
            return;
        }

        $values = json_decode($row->data_values, true);
        if (!is_array($values)) {
            return;
        }

        $values['first_heading'] = 'SETRACO';
        $values['second_heading'] = 'Burundi';
        $values['sub_heading'] = 'Seed Trade Company';
        $values['description'] = 'Société privée œuvrant dans l’accompagnement des producteurs de semences de qualité au Burundi.';
        $values['first_button_text'] = 'Découvrir nos activités';
        $values['first_button_url'] = '/blog';
        $values['second_button_text'] = 'Nous contacter';
        $values['second_button_url'] = '/contact';

        $this->upsertFrontend('banner.content', $values, $row);
    }

    private function updateBlogSection()
    {
        $row = DB::table('frontends')->where('data_keys', 'blog.content')->orderByDesc('id')->first();
        $values = $row ? (json_decode($row->data_values, true) ?: []) : [];
        $values['heading'] = 'Nos Activités';
        $values['sub_heading'] = 'Semences de qualité et accompagnement des producteurs';
        $this->upsertFrontend('blog.content', $values, $row);
    }

    private function updateFooter()
    {
        $row = DB::table('frontends')->where('data_keys', 'footer.content')->orderByDesc('id')->first();
        $values = $row ? (json_decode($row->data_values, true) ?: []) : [];
        $values['heading'] = 'SETRACO — Seed Trade Company · Burundi';
        $this->upsertFrontend('footer.content', $values, $row);
    }

    private function updateActivities()
    {
        $items = [
            [
                'title' => 'Semences de maïs hybride',
                'description_nic' => '<p>Production et diffusion de semences de maïs hybride de haute qualité pour les agriculteurs et partenaires au Burundi.</p>',
            ],
            [
                'title' => 'Accompagnement des producteurs',
                'description_nic' => '<p>Renforcement des capacités et suivi technique des producteurs de semences, dans la continuité de la mission SETRACO / SETRA.</p>',
            ],
            [
                'title' => 'Partenariats et distribution',
                'description_nic' => '<p>Conventions d’approvisionnement et distribution de semences de qualité avec projets, programmes et réseaux commerciaux.</p>',
            ],
        ];

        $rows = DB::table('frontends')->where('data_keys', 'blog.element')->orderBy('id')->get();
        $i = 0;
        foreach ($rows as $row) {
            if (!isset($items[$i])) {
                break;
            }
            $values = json_decode($row->data_values, true) ?: [];
            $values['title'] = $items[$i]['title'];
            $values['description_nic'] = $items[$i]['description_nic'];
            DB::table('frontends')->where('id', $row->id)->update([
                'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
            $i++;
        }
    }

    private function upsertFrontend(string $key, array $values, $row = null)
    {
        $payload = [
            'data_keys' => $key,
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
};
