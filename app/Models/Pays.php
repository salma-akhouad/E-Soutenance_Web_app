<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pays extends Model
{
    protected $table      = 'pays';
    protected $primaryKey = 'cd_py';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_py',
        'nom_py',
        'nationalite_py',
    ];

    public function personnels()
    {
        return $this->hasMany(Personnel::class, 'cd_py', 'cd_py');
    }
}
