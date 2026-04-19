<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaysSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pays')->insert([
            ['cd_py' => 'MA', 'nom_py' => 'Maroc',        'nationalite_py' => 'Marocaine'],
            ['cd_py' => 'FR', 'nom_py' => 'France',       'nationalite_py' => 'Française'],
            ['cd_py' => 'BE', 'nom_py' => 'Belgique',     'nationalite_py' => 'Belge'],
            ['cd_py' => 'CA', 'nom_py' => 'Canada',       'nationalite_py' => 'Canadienne'],
            ['cd_py' => 'ES', 'nom_py' => 'Espagne',      'nationalite_py' => 'Espagnole'],
            ['cd_py' => 'DE', 'nom_py' => 'Allemagne',    'nationalite_py' => 'Allemande'],
            ['cd_py' => 'US', 'nom_py' => 'États-Unis',   'nationalite_py' => 'Américaine'],
            ['cd_py' => 'TN', 'nom_py' => 'Tunisie',      'nationalite_py' => 'Tunisienne'],
            ['cd_py' => 'DZ', 'nom_py' => 'Algérie',      'nationalite_py' => 'Algérienne'],
            ['cd_py' => 'EG', 'nom_py' => 'Égypte',       'nationalite_py' => 'Égyptienne'],
            ['cd_py' => 'SA', 'nom_py' => 'Arabie Saoudite', 'nationalite_py' => 'Saoudienne'],
            ['cd_py' => 'GB', 'nom_py' => 'Royaume-Uni',  'nationalite_py' => 'Britannique'],
            ['cd_py' => 'IT', 'nom_py' => 'Italie',       'nationalite_py' => 'Italienne'],
            ['cd_py' => 'PT', 'nom_py' => 'Portugal',     'nationalite_py' => 'Portugaise'],
        ]);
    }
}