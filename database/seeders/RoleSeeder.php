<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['cd_role' => 'DOCT',  'lib_role' => 'Doctorant',          'privilege_role' => 'Déposer dossier, suivre statut, déposer thèse finale'],
            ['cd_role' => 'DIR',   'lib_role' => 'Directeur de thèse', 'privilege_role' => 'Proposer rapporteurs, proposer jury et date de soutenance'],
            ['cd_role' => 'GEST',  'lib_role' => 'Chargé de gestion',  'privilege_role' => 'Vérifier dossiers, gérer logistique, créer comptes utilisateurs'],
            ['cd_role' => 'DOYEN', 'lib_role' => 'Doyen',              'privilege_role' => 'Désigner rapporteurs, signer documents officiels'],
            ['cd_role' => 'RAPP',  'lib_role' => 'Rapporteur',         'privilege_role' => 'Soumettre rapport expertise de thèse'],
            ['cd_role' => 'JURY',  'lib_role' => 'Membre du jury',     'privilege_role' => 'Évaluer soutenance, signer PV de soutenance'],
        ]);
    }
}