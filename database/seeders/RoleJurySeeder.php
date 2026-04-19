<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleJurySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('role_jurys')->insert([
            [
                'cd_roj'         => 'PRES',
                'lib_roj'        => 'Président',
                'lic_roj'        => 'Prés.',
                'tem_en_sve_roj' => true,
                'lib_roj_arb'    => 'رئيس',
                'lic_roj_arb'    => null,
            ],
            [
                'cd_roj'         => 'RAPP',
                'lib_roj'        => 'Rapporteur',
                'lic_roj'        => 'Rapp.',
                'tem_en_sve_roj' => true,
                'lib_roj_arb'    => 'مقرر',
                'lic_roj_arb'    => null,
            ],
            [
                'cd_roj'         => 'EXAM',
                'lib_roj'        => 'Examinateur',
                'lic_roj'        => 'Exam.',
                'tem_en_sve_roj' => true,
                'lib_roj_arb'    => 'مناقش',
                'lic_roj_arb'    => null,
            ],
            [
                'cd_roj'         => 'DIR',
                'lib_roj'        => 'Directeur de thèse',
                'lic_roj'        => 'Dir.',
                'tem_en_sve_roj' => true,
                'lib_roj_arb'    => 'مشرف',
                'lic_roj_arb'    => null,
            ],
            [
                'cd_roj'         => 'CODIR',
                'lib_roj'        => 'Co-directeur',
                'lic_roj'        => 'Co-dir.',
                'tem_en_sve_roj' => true,
                'lib_roj_arb'    => 'مشرف مشارك',
                'lic_roj_arb'    => null,
            ],
        ]);
    }
}