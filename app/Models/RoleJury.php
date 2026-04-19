<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleJury extends Model
{
    protected $table      = 'role_jurys';
    protected $primaryKey = 'cd_roj';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_roj',
        'lib_roj',
        'lic_roj',
        'tem_en_sve_roj',
        'lib_roj_arb',
        'lic_roj_arb',
    ];

    protected $casts = [
        'tem_en_sve_roj' => 'boolean',
    ];

    public function jurys()
    {
        return $this->hasMany(TheseJuryPersonnel::class, 'cd_roj', 'cd_roj');
    }

    // Scope : retourne uniquement les rôles actifs
    public function scopeActifs($query)
    {
        return $query->where('tem_en_sve_roj', true);
    }
}