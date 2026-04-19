<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table      = 'grades';
    protected $primaryKey = 'cd_gd';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_gd',
        'intitule_gd',
        'abrev_gd',
    ];

    public function personnels()
    {
        return $this->hasMany(Personnel::class, 'cd_gd', 'cd_gd');
    }
}