<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $table      = 'formations';
    protected $primaryKey = 'cd_form';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_form',
        'abrev_form',
        'intitule_form',
    ];

    public function theses()
    {
        return $this->hasMany(These::class, 'cd_form', 'cd_form');
    }

    public function structureRecherches()
    {
        return $this->hasMany(StructureRecherche::class, 'cd_form', 'cd_form');
    }
    
}
