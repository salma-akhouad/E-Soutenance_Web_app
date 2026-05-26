<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\These;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DossierController extends Controller
{
    // Upload d'une annexe par le doctorant
    public function upload(Request $request, These $these)
    {
        $user = auth()->user();

        // Seul le doctorant peut uploader ses annexes
        if (! $user->isDoctorant()) {
            abort(403);
        }

        // Vérifier que la thèse appartient au doctorant
        if ($these->cd_apoges !== $user->cd_apoge) {
            abort(403);
        }

        // Upload seulement si thèse à l'état DEPOSE ou VALIDE
        if (! in_array($these->eta_ths, [These::ETAT_DEPOSE, These::ETAT_VALIDE])) {
            return back()->with('error', 'Dossier déjà validé — modification impossible.');
        }

        $request->validate([
            'fichier' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'type_doc' => ['required', 'string'],
        ]);

        // Stocker le fichier
        $path = $request->file('fichier')->store(
            'dossiers/'.$these->cd_ths,
            'private'
        );

        // Générer cd_doc automatiquement
        $last = Document::orderBy('cd_doc', 'desc')->first();
        $num = $last ? (intval(substr($last->cd_doc, 3)) + 1) : 1;
        $cd_doc = 'DOC'.str_pad($num, 5, '0', STR_PAD_LEFT);

        // Créer ou mettre à jour le document
        $existing = Document::where('cd_ths', $these->cd_ths)
            ->where('type_doc', $request->type_doc)
            ->first();

        if ($existing) {
            $existing->update([
                'path_doc' => $path,
                'date_doc' => now(),
                'statut_doc' => Document::STATUT_SOUMIS,
            ]);
        } else {
            $last = Document::orderBy('cd_doc', 'desc')->first();
            $num = $last ? (intval(substr($last->cd_doc, 3)) + 1) : 1;
            $cd_doc = 'DOC'.str_pad($num, 5, '0', STR_PAD_LEFT);

            Document::create([
                'cd_doc' => $cd_doc,
                'cd_ths' => $these->cd_ths,
                'type_doc' => $request->type_doc,
                'path_doc' => $path,
                'date_doc' => now(),
                'statut_doc' => Document::STATUT_SOUMIS,
            ]);
        }

        return back()->with('success', 'Document uploadé avec succès.');
    }

    // Validation d'un document par le GEST
    public function validerDocument(Request $request, Document $document)
    {
        if (! auth()->user()->isChargeGestion()) {
            abort(403);
        }

        $request->validate([
            'statut_doc' => ['required', 'in:valide,rejete'],
            'commentaire_doc' => ['nullable', 'string', 'max:500'],
        ]);

        $document->update([
            'statut_doc' => $request->statut_doc,
            'commentaire_doc' => $request->commentaire_doc,
        ]);

        return back()->with('success', 'Document vérifié.');
    }

    // Télécharger un document uploadé (GEST uniquement)
    public function download(Document $document)
    {
        $user = auth()->user();

        // GEST can download everything
        if ($user->isChargeGestion()) {
            // ok
        }
        // Doctorant can only download their own thesis documents
        elseif ($user->isDoctorant()) {
            if ($document->these->cd_apoges !== $user->cd_apoge) {
                abort(403);
            }
        }
        // Others — no access
        else {
            abort(403);
        }

        if (! Storage::disk('private')->exists($document->path_doc)) {
            return back()->with('error', 'Fichier introuvable.');
        }

        return Storage::disk('private')->download($document->path_doc);
    }
}
