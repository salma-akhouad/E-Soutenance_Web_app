<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Cookie\CookieJar;

class DSpaceService
{
    private string $baseUrl;
    private string $email;
    private string $password;
    private string $collectionUuid;
    private ?string $token = null;
    private ?CookieJar $cookieJar = null;

    public function __construct()
    {
        $this->baseUrl        = config('dspace.base_url', 'https://demo.dspace.org/server');
        $this->email          = config('dspace.email', '');
        $this->password       = config('dspace.password', '');
        $this->collectionUuid = config('dspace.collection_uuid', '51715dd3-5590-49f2-b227-6a663c849921');
    }

    // ── Authentification ──────────────────────────────────────
    public function authenticate(): bool
    {
        try {
            $this->cookieJar = new CookieJar();

            // Étape 1 — récupérer le CSRF token
            $csrfResponse = Http::withOptions([
                'cookies' => $this->cookieJar,
            ])->get("{$this->baseUrl}/api/security/csrf");

            $csrfToken = $csrfResponse->header('DSPACE-XSRF-TOKEN');

            // Étape 2 — s'authentifier
            $response = Http::withOptions([
                'cookies' => $this->cookieJar,
            ])->withHeaders([
                'X-XSRF-TOKEN' => $csrfToken,
            ])->asForm()->post("{$this->baseUrl}/api/authn/login", [
                'user'     => $this->email,
                'password' => $this->password,
            ]);

            if ($response->status() === 200) {
                $this->token = $response->header('Authorization');
                return true;
            }

            Log::error('DSpace auth failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return false;

        } catch (\Exception $e) {
            Log::error('DSpace auth exception', ['message' => $e->getMessage()]);
            return false;
        }
    }

    // ── Créer un workspace item ───────────────────────────────
   private function creerWorkspaceItem(): ?string
{
    // Récupérer un nouveau CSRF token
    $csrfResponse = Http::withOptions([
        'cookies' => $this->cookieJar,
    ])->get("{$this->baseUrl}/api/security/csrf");
    
    $csrfToken = $csrfResponse->header('DSPACE-XSRF-TOKEN');

    $response = Http::withOptions([
        'cookies' => $this->cookieJar,
    ])->withHeaders([
        'Authorization' => $this->token,
        'X-XSRF-TOKEN'  => $csrfToken,
        'Content-Type'  => 'application/json',
    ])->post(
        "{$this->baseUrl}/api/submission/workspaceitems?owningCollection={$this->collectionUuid}"
    );

    dd([
        'status' => $response->status(),
        'body'   => $response->json(),
    ]);

    if ($response->successful()) {
        return $response->json('id');
    }

    return null;
}

    // ── Ajouter les métadonnées ───────────────────────────────
    private function ajouterMetadonnees(string $workspaceId, array $metadata): bool
    {
        $patches = [];

        foreach ($metadata as $field => $value) {
            $patches[] = [
                'op'    => 'add',
                'path'  => "/sections/traditionalpageone/{$field}",
                'value' => [['value' => $value, 'language' => 'fr']],
            ];
        }

        $response = Http::withOptions([
            'cookies' => $this->cookieJar,
        ])->withHeaders([
            'Authorization' => $this->token,
            'Content-Type'  => 'application/json',
        ])->patch(
            "{$this->baseUrl}/api/submission/workspaceitems/{$workspaceId}",
            $patches
        );

        return $response->successful();
    }

    // ── Soumettre l'item ──────────────────────────────────────
    private function soumettre(string $workspaceId): ?string
    {
        $response = Http::withOptions([
            'cookies' => $this->cookieJar,
        ])->withHeaders([
            'Authorization' => $this->token,
            'Content-Type'  => 'text/uri-list',
        ])->post(
            "{$this->baseUrl}/api/workflow/workflowitems",
            "{$this->baseUrl}/api/submission/workspaceitems/{$workspaceId}"
        );

        if ($response->successful()) {
            return $response->json('_links.self.href');
        }

        Log::error('DSpace submission failed', ['response' => $response->body()]);
        return null;
    }

    // ── Méthode principale ────────────────────────────────────
    public function deposerThese(array $data): array
    {
        // 1. Authentification
        if (!$this->authenticate()) {
            return ['success' => false, 'message' => 'Authentification DSpace échouée'];
        }

        // 2. Créer workspace item
        $workspaceId = $this->creerWorkspaceItem();
        if (!$workspaceId) {
            return ['success' => false, 'message' => 'Création workspace DSpace échouée'];
        }

        // 3. Ajouter métadonnées
        $metadata = [
            'dc.title'                => $data['titre'],
            'dc.contributor.author'   => $data['auteur'],
            'dc.contributor.advisor'  => $data['directeur'],
            'dc.date.issued'          => $data['date'],
            'dc.description.abstract' => $data['resume'] ?? 'Thèse de doctorat — FSTM Mohammedia',
            'dc.type'                 => 'Thesis',
            'dc.language'             => 'fr',
        ];

        $this->ajouterMetadonnees($workspaceId, $metadata);

        // 4. Soumettre
        $handle = $this->soumettre($workspaceId);

        if ($handle) {
            return ['success' => true, 'handle' => $handle, 'workspace_id' => $workspaceId];
        }

        return ['success' => false, 'message' => 'Soumission DSpace échouée'];
    }
}