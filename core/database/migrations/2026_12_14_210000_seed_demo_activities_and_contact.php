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

        $this->seedActivities();
        $this->updateContact();
        $this->updateBannerDescription();
    }

    public function down()
    {
        if (!DB::getSchemaBuilder()->hasTable('frontends')) {
            return;
        }

        $titles = [
            'Travaux de voirie urbaine',
            'Aménagement d’infrastructures',
            'Accompagnement de projets locaux',
        ];

        DB::table('frontends')->where('data_keys', 'blog.element')->orderBy('id')->get()->each(function ($row) use ($titles) {
            $values = json_decode($row->data_values, true);
            if (is_array($values) && in_array($values['title'] ?? null, $titles, true)) {
                DB::table('frontends')->where('id', $row->id)->delete();
            }
        });
    }

    private function seedActivities()
    {
        if (DB::table('frontends')->where('data_keys', 'blog.element')->exists()) {
            return;
        }

        $now = now();
        $items = [
            [
                'title' => 'Travaux de voirie urbaine',
                'description_nic' => '<p>SETRACO contribue à l’amélioration des axes routiers urbains : préparation des sols, couche de base et finition pour une circulation plus sûre.</p>',
                'blog_image' => '636890de807571667797214.jpg',
            ],
            [
                'title' => 'Aménagement d’infrastructures',
                'description_nic' => '<p>Conception et réalisation d’aménagements structurants pour les collectivités et partenaires, avec un suivi de chantier rigoureux.</p>',
                'blog_image' => '6368910316e2e1667797251.jpg',
            ],
            [
                'title' => 'Accompagnement de projets locaux',
                'description_nic' => '<p>Appui technique et opérationnel aux projets de développement local : études, planification et mise en œuvre sur le terrain.</p>',
                'blog_image' => '63689128b3ecb1667797288.jpg',
            ],
        ];

        foreach ($items as $item) {
            DB::table('frontends')->insert([
                'data_keys' => 'blog.element',
                'data_values' => json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function updateContact()
    {
        $row = DB::table('frontends')->where('data_keys', 'contact_us.content')->orderByDesc('id')->first();
        $values = $row ? (json_decode($row->data_values, true) ?: []) : [];

        // Coordonnées de démonstration opérantes (à remplacer par les vraies données SETRACO).
        $values['title'] = $values['title'] ?? 'Nous contacter';
        $values['contact_number'] = '+243 81 000 0000';
        $values['email_address'] = 'contact@setraco.com';
        $values['contact_address'] = 'Kinshasa, République démocratique du Congo';
        $values['address'] = 'Kinshasa, République démocratique du Congo';

        $payload = [
            'data_keys' => 'contact_us.content',
            'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
        ];

        if ($row) {
            DB::table('frontends')->where('id', $row->id)->update($payload);
        } else {
            $payload['created_at'] = now();
            DB::table('frontends')->insert($payload);
        }
    }

    private function updateBannerDescription()
    {
        $row = DB::table('frontends')->where('data_keys', 'banner.content')->orderByDesc('id')->first();
        if (!$row) {
            return;
        }

        $values = json_decode($row->data_values, true);
        if (!is_array($values)) {
            return;
        }

        if (($values['description'] ?? '') === 'Accédez à votre espace SETRACO.') {
            $values['description'] = 'Entreprise engagée dans les travaux publics et le développement d’infrastructures.';
            DB::table('frontends')->where('id', $row->id)->update([
                'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        }
    }
};
