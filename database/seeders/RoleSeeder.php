<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['cd_role' => 'DOCT',  'lib_role' => 'Doctorant',          'privilege_role' => null],
            ['cd_role' => 'DIR',   'lib_role' => 'Directeur de thèse', 'privilege_role' => null],
            ['cd_role' => 'GEST',  'lib_role' => 'Chargé de gestion',  'privilege_role' => null],
            ['cd_role' => 'DOYEN', 'lib_role' => 'Doyen',              'privilege_role' => null],
            ['cd_role' => 'RAPP',  'lib_role' => 'Rapporteur',         'privilege_role' => null],
            ['cd_role' => 'JURY',  'lib_role' => 'Membre du jury',     'privilege_role' => null],
        ]);
    }
}