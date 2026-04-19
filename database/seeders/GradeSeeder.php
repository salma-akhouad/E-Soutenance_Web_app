<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('grades')->insert([
            ['cd_gd' => 'PES',  'intitule_gd' => 'Professeur de l\'Enseignement Supérieur', 'abrev_gd' => 'PES'],
            ['cd_gd' => 'PH',   'intitule_gd' => 'Professeur Habilité',                      'abrev_gd' => 'PH'],
            ['cd_gd' => 'MCA',  'intitule_gd' => 'Maître de Conférences A',                  'abrev_gd' => 'MCA'],
            ['cd_gd' => 'MCB',  'intitule_gd' => 'Maître de Conférences B',                  'abrev_gd' => 'MCB'],
            ['cd_gd' => 'PA',   'intitule_gd' => 'Professeur Assistant',                     'abrev_gd' => 'PA'],
            ['cd_gd' => 'EXT',  'intitule_gd' => 'Externe',                                  'abrev_gd' => 'Ext.'],
        ]);
    }
}