<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'utilisateurs';

    protected $primaryKey = 'id_util';

    protected $fillable = [
        'nom_util',
        'prenom_util',
        'email_util',
        'tel_util',
        'mot_de_passe_util',
        'cd_role',
        'cd_apoge',
        'cd_per',
    ];

    protected $hidden = [
        'mot_de_passe_util',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return $this->mot_de_passe_util;
    }

    public function getAuthPasswordName(): string
    {
        return 'mot_de_passe_util';
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->email_util;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'cd_role', 'cd_role');
    }

    public function isDoctorant(): bool
    {
        return $this->cd_role === 'DOCT';
    }

    public function isDirecteur(): bool
    {
        return $this->cd_role === 'DIR';
    }

    public function isChargeGestion(): bool
    {
        return $this->cd_role === 'GEST';
    }

    public function isDoyen(): bool
    {
        return $this->cd_role === 'DOYEN';
    }

    public function isRapporteur(): bool
    {
        return $this->cd_role === 'RAPP';
    }

    public function isJury(): bool
    {
        return $this->cd_role === 'JURY';
    }
}
