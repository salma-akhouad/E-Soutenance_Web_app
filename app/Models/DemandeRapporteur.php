<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeRapporteur extends Model
{
    protected $table      = 'demande_rapporteurs';
    protected $primaryKey = 'id_dem_rap';

    protected $fillable = [
        'date_dmrap',
        'date_lim_dmrap',
        'cd_apoges',
        'cd_ths',
        'cd_per_rapporteur',
        'statut',
        'commentaire',
        'fichier_rapport',
    ];

    protected $casts = [
        'date_dmrap'     => 'date',
        'date_lim_dmrap' => 'date',
    ];

    // Statuts possibles
    const STATUT_ENVOYE      = 'envoye';
    const STATUT_RECU        = 'recu';
    const STATUT_FAVORABLE   = 'favorable';
    const STATUT_DEFAVORABLE = 'defavorable';

    public function these()
    {
        return $this->belongsTo(These::class, 'cd_ths', 'cd_ths');
    }

    public function rapporteur()
    {
        return $this->belongsTo(Personnel::class, 'cd_per_rapporteur', 'cd_per');
    }

    public function individu()
    {
        return $this->belongsTo(Individu::class, 'cd_apoges', 'cd_apoge');
    }

    // Scope : uniquement les demandes favorables
    public function scopeFavorables($query)
    {
        return $query->where('statut', self::STATUT_FAVORABLE);
    }
}