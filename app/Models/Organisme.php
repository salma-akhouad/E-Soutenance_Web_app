<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisme extends Model
{
    protected $table      = 'organismes';
    protected $primaryKey = 'cd_org';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_org',
        'abrev_org',
        'intitule_org',
        'ville_org',
    ];

    public function personnels()
    {
        return $this->hasMany(Personnel::class, 'cd_org', 'cd_org');
    }
}