<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SetracoSeeder extends Seeder
{
    public function run()
    {
        if (!Schema::hasTable('frontends')) {
            return;
        }

        $this->seedContent();
        $this->seedAbout();
        $this->seedSeo();
        $this->seedActivities();
        $this->seedLocalAdmin();
    }

    private function seedContent()
    {
        $this->seedFrontend('banner.content', [
            'first_heading' => 'SETRACO',
            'second_heading' => 'Burundi',
            'sub_heading' => 'Seed Trade Company',
            'description' => 'Société privée œuvrant dans l’accompagnement des producteurs de semences de qualité au Burundi.',
            'first_button_text' => 'Découvrir nos activités',
            'first_button_url' => '/blog',
            'second_button_text' => 'Nous contacter',
            'second_button_url' => '/contact',
            'background_image' => 'fb_bg_1797319715.jpg',
            'main_image' => '63cfc76800ac21674561384.jpg',
            'image_1' => 'fb_s1_1797319715.jpg',
            'image_2' => 'fb_s2_1797319715.jpg',
            'image_3' => 'fb_s3_1797319715.jpg',
            'image_4' => 'fb_s4_1797319715.jpg',
            'image_5' => 'fb_s5_1797319715.jpg',
            'has_image' => '1',
        ], [
            'second_heading' => ['Bienvenue'],
            'sub_heading' => ['Site officiel'],
            'description' => [
                'Accédez à votre espace SETRACO.',
                'Entreprise engagée dans les travaux publics et le développement d’infrastructures.',
            ],
            'first_button_text' => ['Connexion', 'Sign In', 'Dashboard'],
            'first_button_url' => ['/user/login', '/login'],
        ]);

        $this->seedFrontend('blog.content', [
            'heading' => 'Nos Activités',
            'sub_heading' => 'Semences de qualité et accompagnement des producteurs',
        ]);

        $this->seedFrontend('contact_us.content', [
            'title' => 'Nous contacter',
            'contact_number' => '+257 79 65 79 02',
            'email_address' => 'setraco.bi@gmail.com',
            'contact_address' => 'Ngozi, Burundi',
            'address' => 'Ngozi, Burundi',
        ], [
            'contact_number' => ['+243 81 000 0000'],
            'email_address' => ['hello@setraco.local', 'contact@setraco.com'],
            'contact_address' => ['Kinshasa, République démocratique du Congo'],
            'address' => ['Kinshasa, République démocratique du Congo'],
        ]);
    }

    private function seedAbout()
    {
        $this->seedFrontend('about.content', [
            'heading' => 'SETRACO — Seed Trade Company',
            'sub_heading' => 'Imbuto yo Kwizera · Semences de confiance au Burundi',
            'motto' => 'Imbuto yo Kwizera',
            'description' => 'Basée à Ngozi au Burundi, SETRACO (Seed Trade Company) est une société privée engagée dans la production, la sélection et la diffusion de semences agricoles de qualité, dans la continuité de la mission SETRACO / SETRA.',
            'mission' => 'Nous travaillons aux côtés des producteurs multiplicateurs, des coopératives agricoles et des programmes de développement rural afin de sécuriser l’accès à des semences performantes, adaptées aux terroirs burundais.',
            'location' => 'Ngozi, Burundi',
            'button_text' => 'Découvrir nos activités',
            'button_url' => '/blog',
            'video_link' => '',
            'video_background_image' => 'setraco_about_terrain.jpg',
            'has_image' => '1',
        ]);

        if (DB::table('frontends')->where('data_keys', 'about.element')->exists()) {
            return;
        }

        $pillars = [
            [
                'title' => 'Qualité et traçabilité',
                'description' => 'Sélection rigoureuse des lots, suivi parcellaire et contrôle germinatif pour offrir des semences fiables à chaque saison culturale.',
                'icon' => '<i class="fas fa-award"></i>',
            ],
            [
                'title' => 'Accompagnement terrain',
                'description' => 'Appui agronomique de proximité auprès des producteurs multiplicateurs et des organisations paysannes dans les provinces agricoles.',
                'icon' => '<i class="fas fa-hands-helping"></i>',
            ],
            [
                'title' => 'Partenariats durables',
                'description' => 'Collaboration étroite avec les institutions, projets agricoles, ONG et réseaux de distribution au service de la sécurité alimentaire.',
                'icon' => '<i class="fas fa-handshake"></i>',
            ],
        ];

        $now = now();
        foreach ($pillars as $pillar) {
            DB::table('frontends')->insert([
                'data_keys' => 'about.element',
                'data_values' => json_encode($pillar, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function seedSeo()
    {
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

    /**
     * Fill absent fields and migrate only known template placeholders.
     * Values edited through the CMS are otherwise left untouched on re-runs.
     */
    private function seedFrontend(string $dataKey, array $defaults, array $legacyValues = [])
    {
        $row = DB::table('frontends')
            ->where('data_keys', $dataKey)
            ->orderByDesc('id')
            ->first();

        $values = $row ? json_decode($row->data_values, true) : [];
        if (!is_array($values)) {
            $values = [];
        }

        $changed = false;
        foreach ($defaults as $key => $defaultValue) {
            $currentValue = $values[$key] ?? null;
            $isEmpty = !array_key_exists($key, $values) || $currentValue === null || $currentValue === '';
            $isKnownLegacyValue = isset($legacyValues[$key])
                && in_array($currentValue, $legacyValues[$key], true);

            if ($isEmpty || $isKnownLegacyValue) {
                $values[$key] = $defaultValue;
                $changed = true;
            }
        }

        if (!$changed && $row) {
            return;
        }

        $payload = [
            'data_keys' => $dataKey,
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

    private function seedActivities()
    {
        if (DB::table('frontends')->where('data_keys', 'blog.element')->exists()) {
            return;
        }

        $activities = [
            [
                'title' => 'Semences de maïs hybride',
                'description_nic' => '<p>Production et diffusion de semences de maïs hybride de haute qualité pour les agriculteurs et partenaires au Burundi.</p>',
                'blog_image' => 'fb_semences_1797319715.jpg',
            ],
            [
                'title' => 'Accompagnement des producteurs',
                'description_nic' => '<p>Renforcement des capacités et suivi technique des producteurs de semences, dans la continuité de la mission SETRACO / SETRA.</p>',
                'blog_image' => 'fb_accompagnement_1797319715.jpg',
            ],
            [
                'title' => 'Partenariats et distribution',
                'description_nic' => '<p>Conventions d’approvisionnement et distribution de semences de qualité avec projets, programmes et réseaux commerciaux.</p>',
                'blog_image' => 'fb_partenariats_1797319715.jpg',
            ],
        ];

        $now = now();
        foreach ($activities as $activity) {
            DB::table('frontends')->insert([
                'data_keys' => 'blog.element',
                'data_values' => json_encode(array_merge($activity, ['has_image' => ['1']]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function seedLocalAdmin()
    {
        if (!app()->environment('local') || !Schema::hasTable('admins') || DB::table('admins')->exists()) {
            return;
        }

        DB::table('admins')->insert([
            'name' => env('SETRACO_LOCAL_ADMIN_NAME', 'SETRACO Local Admin'),
            'email' => env('SETRACO_LOCAL_ADMIN_EMAIL', 'admin@setraco.local'),
            'username' => env('SETRACO_LOCAL_ADMIN_USERNAME', 'admin'),
            'password' => Hash::make(env('SETRACO_LOCAL_ADMIN_PASSWORD', 'admin123')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
