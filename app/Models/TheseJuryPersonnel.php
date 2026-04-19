<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TheseJuryPersonnel extends Model
{
    protected $table = 'these_jury_personnel';

    protected $fillable = [
        'cd_ths',
        'cd_per',
        'cd_roj',
        'grade_au_moment',
        'avis_favorable',
        'commentaire',
        'date_soumission',
    ];

    protected $casts = [
        'avis_favorable'  => 'boolean',
        'date_soumission' => 'datetime',
    ];

    public function these()
    {
        return $this->belongsTo(These::class, 'cd_ths', 'cd_ths');
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class, 'cd_per', 'cd_per');
    }

    public function roleJury()
    {
        return $this->belongsTo(RoleJury::class, 'cd_roj', 'cd_roj');
    }
}