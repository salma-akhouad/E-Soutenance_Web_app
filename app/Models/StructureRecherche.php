<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StructureRecherche extends Model
{
    protected $table      = 'structure_recherches';
    protected $primaryKey = 'cd_sr';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_sr',
        'libelle_sr',
    ];

    public function theses()
    {
        return $this->hasMany(These::class, 'cd_sr', 'cd_sr');
    }

    public function personnels()
    {
        return $this->hasMany(Personnel::class, 'cd_sr', 'cd_sr');
    }
}