<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Individu extends Model
{
    // Connexion Apogée — base de données externe
    protected $connection = 'apogee';
    protected $table      = 'individus'; // à confirmer avec le service informatique
    protected $primaryKey = 'cd_apoge';
    public    $incrementing = false;
    protected $keyType    = 'string';
    public    $timestamps = false; // Apogée n'a pas created_at/updated_at

    // Lecture seule — on n'écrit jamais dans Apogée
    protected $guarded = ['*'];

    // Accessors — à adapter selon les vrais noms de colonnes Apogée
    public function getNomCompletAttribute(): string
    {
        return $this->prenom_indiv . ' ' . $this->nom_indiv;
    }

    public function demandesRapporteur()
    {
        return $this->hasMany(DemandeRapporteur::class, 'cd_apoges', 'cd_apoge');
    }
}
