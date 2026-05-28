<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropositionRapporteur extends Model
{
    protected $table = 'proposition_rapporteurs';

    protected $fillable = [
        'cd_ths',
        'cd_per',
    ];

    public function these()
    {
        return $this->belongsTo(These::class, 'cd_ths', 'cd_ths');
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class, 'cd_per', 'cd_per');
    }
}