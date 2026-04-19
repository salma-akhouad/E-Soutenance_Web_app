<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table      = 'roles';
    protected $primaryKey = 'cd_role';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_role',
        'lib_role',
        'privilege_role',
    ];

    public function utilisateurs()
    {
        return $this->hasMany(User::class, 'cd_role', 'cd_role');
    }
}
