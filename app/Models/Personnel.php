<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $table      = 'personnels';
    protected $primaryKey = 'cd_per';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_per',
        'drpp',
        'civilite_per',
        'date_nais_per',
        'mail_per',
        'mail_inst',
        'type_per',
        'tem_type_per',
        'lib_nom_per',
        'lib_pren_per',
        'tel_per',
        'valide_per',
        'cd_gd',
        'cd_org',
        'cd_py',
    ];

    protected $casts = [
        'date_nais_per' => 'date',
        'tem_type_per'  => 'boolean',
        'valide_per'    => 'boolean',
    ];

    // Accessor : nom complet formaté
    public function getNomCompletAttribute(): string
    {
        return $this->civilite_per . ' ' . $this->lib_pren_per . ' ' . $this->lib_nom_per;
    }

    // Relations
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'cd_gd', 'cd_gd');
    }

    public function organisme()
    {
        return $this->belongsTo(Organisme::class, 'cd_org', 'cd_org');
    }

    public function pays()
    {
        return $this->belongsTo(Pays::class, 'cd_py', 'cd_py');
    }

    public function thesesDirecteur()
    {
        return $this->hasMany(These::class, 'personnel_dir', 'cd_per');
    }

    public function thesesCoDirecteur()
    {
        return $this->hasMany(These::class, 'personnel_co_dir', 'cd_per');
    }

    public function jurys()
    {
        return $this->hasMany(TheseJuryPersonnel::class, 'cd_per', 'cd_per');
    }
    public function thesesDirigees()
{
    return $this->hasMany(These::class, 'personnel_dir', 'cd_per');
}

public function demandesRapporteur()
{
    return $this->hasMany(\App\Models\DemandeRapporteur::class, 'cd_per_rapporteur', 'cd_per');
}
}
