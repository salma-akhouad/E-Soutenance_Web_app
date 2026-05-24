<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $table      = 'documents';
    protected $primaryKey = 'cd_doc';
    public    $incrementing = false;
    protected $keyType    = 'string';

    protected $fillable = [
        'cd_doc',
        'date_doc',
        'type_doc',
        'path_doc',
        'cd_ths',
        'statut_doc',
        'commentaire_doc',
    ];

    protected $casts = [
        'date_doc' => 'date',
    ];

    // Types de documents — référence commune
    const TYPE_ANNEXE1           = 'annexe1';
    const TYPE_ANNEXE2           = 'annexe2';
    const TYPE_RAPPORT_DIRECTEUR = 'rapport_directeur';
    const TYPE_THESE_PDF         = 'these_pdf';
    const TYPE_DOSSIER_SCI       = 'dossier_scientifique';
    const TYPE_RAPPORT_RAPPORTEUR = 'rapport_rapporteur';
    const TYPE_ANNEXE3           = 'annexe3';
    const TYPE_ANNEXE4           = 'annexe4';
    const TYPE_ANNEXE5           = 'annexe5';
    const TYPE_ANNEXE6           = 'annexe6';
    const TYPE_THESE_FINALE      = 'these_finale';

    // Statuts des documents
    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_SOUMIS     = 'soumis';
    const STATUT_VALIDE     = 'valide';
    const STATUT_REJETE     = 'rejete';

    public function these()
    {
        return $this->belongsTo(These::class, 'cd_ths', 'cd_ths');
    }
}