<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        $this->updateDefaultMemberCta('Découvrir nos activités', '/blog', 'Connexion', '/user/login');
    }

    public function down()
    {
        $this->updateDefaultMemberCta('Connexion', '/user/login', 'Découvrir nos activités', '/blog');
    }

    private function updateDefaultMemberCta($text, $url, $expectedText, $expectedUrl)
    {
        if (!DB::getSchemaBuilder()->hasTable('frontends')) {
            return;
        }

        $row = DB::table('frontends')->where('data_keys', 'banner.content')->orderByDesc('id')->first();
        if (!$row) {
            return;
        }

        $values = json_decode($row->data_values, true);
        if (!is_array($values)) {
            return;
        }

        if (($values['first_button_text'] ?? null) !== $expectedText || ($values['first_button_url'] ?? null) !== $expectedUrl) {
            return;
        }

        $values['first_button_text'] = $text;
        $values['first_button_url'] = $url;

        DB::table('frontends')->where('id', $row->id)->update([
            'data_values' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
        ]);
    }
};
