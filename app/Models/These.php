<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class These extends Model
{
    protected $table      = 'theses';
    protected $primaryKey = 'cd_ths';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_ths',
        'lib_cmt_leu_sou_ths',
        'date_sou_ths',
        'date_des_rapp',
        'eta_ths',
        'sjt_ths',
        'personnel_dir',
        'personnel_co_dir',
        'cd_sr',
        'cd_form',
        'cd_apoges', 
        'corrections_requises',
        'cd_per_suivi_corrections',
        'dspace_handle',
    ];

    protected $casts = [
        'date_sou_ths'  => 'date',
        'date_des_rapp' => 'date',
        'corrections_requises' => 'boolean',
    ];

    // États du workflow — référence commune pour toute l'équipe
    const ETAT_DEPOSE               = 'depose';
    const ETAT_VERIFIE              = 'verifie';
    const ETAT_VALIDE               = 'valide';
    const ETAT_RAPPORTEURS_DESIGNES = 'rapporteurs_designes';
    const ETAT_RAPPORTS_RECUS       = 'rapports_recus';
    const ETAT_SOUTENANCE_PLANIFIEE = 'soutenance_planifiee';
    const ETAT_SOUTENU              = 'soutenu';
    const ETAT_CLOTURE              = 'cloture';

    // Relations
    public function directeur() {
        return $this->belongsTo(Personnel::class, 'personnel_dir', 'cd_per');
    }

    public function coDirecteur() {
        return $this->belongsTo(Personnel::class, 'personnel_co_dir', 'cd_per');
    }

    public function structureRecherche() {
        return $this->belongsTo(StructureRecherche::class, 'cd_sr', 'cd_sr');
    }

    public function formation() {
        return $this->belongsTo(Formation::class, 'cd_form', 'cd_form');
    }

    public function documents() {
        return $this->hasMany(Document::class, 'cd_ths', 'cd_ths');
    }

    public function jurys() {
        return $this->hasMany(TheseJuryPersonnel::class, 'cd_ths', 'cd_ths');
    }

    public function demandesRapporteur() {
        return $this->hasMany(DemandeRapporteur::class, 'cd_ths', 'cd_ths');
    }

    public function propositionsRapporteurs()
{
    return $this->hasMany(PropositionRapporteur::class, 'cd_ths', 'cd_ths');
}
}
