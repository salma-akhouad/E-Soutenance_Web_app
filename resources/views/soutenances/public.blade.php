{{--
    ============================================================
    resources/views/soutenances/public.blade.php
    Page publique des soutenances — sans authentification
    Même palette et système de design que welcome + login
    ============================================================
--}}
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-esoutenance-removebg-preview.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soutenances — E-Soutenance FSTM</title>

    {{-- Import complet de Source Serif 4 — identique aux autres pages --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;0,8..60,600;1,8..60,400&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ============================================================
           CSS VARIABLES — IDENTIQUES welcome.blade.php + login.blade.php
           Règle : toutes les pages du projet partagent ce même bloc :root.
           Conséquence si on s'en écarte : incohérence visuelle perçue
           par l'utilisateur comme un manque de professionnalisme.
        ============================================================ */
        :root {
            --navy: #001429;
            --navy-mid: #002347;
            --sage: #6B9E78;
            --sage-hover: #4f8560;
            --sage-light: #EAF3EC;
            --white: #FFFFFF;
            --off-white: #F8F9FA;
            --text-dark: #0D1B2A;
            --text-muted: #5A6A7A;
            --border: #E4E8EC;
            --border-mid: #D1D9E0;
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--off-white);
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
        }

        /* ============================================================
           NAVBAR — copie conforme de welcome.blade.php
           Pourquoi identique : cohérence de navigation entre pages.
           L'utilisateur doit reconnaître immédiatement le site.
        ============================================================ */
        .page-nav {
            background: var(--navy);
            padding: 1.25rem 4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            /*
             * position: sticky = la navbar reste visible en scrollant
             * sans bloquer le layout comme position: fixed.
             * Différence avec fixed : sticky occupe son espace dans le
             * flux du document, fixed non.
             */
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .nav-logo {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nav-logo-name {
            font-family: 'Source Serif 4', serif;
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--white);
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .nav-logo-sub {
            font-size: 0.62rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
            line-height: 1;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.75rem;
        }

        .nav-back {
            font-size: 0.8125rem;
            color: rgba(255, 255, 255, 0.60);
            text-decoration: none;
            transition: color 0.15s;
            letter-spacing: 0.01em;
        }

        .nav-back:hover {
            color: var(--white);
        }

        /* Bouton "Se connecter" — pill sage, identique welcome page */
        .btn-nav {
            background: var(--sage);
            color: var(--white);
            padding: 0.55rem 1.25rem;
            border-radius: 9999px;
            font-size: 0.8125rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-nav:hover {
            background: var(--sage-hover);
            transform: translateY(-1px);
        }

        /* ============================================================
           PAGE HEADER — bande blanche sous la navbar
        ============================================================ */
        .page-header {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 3rem 4rem 2.5rem;
            opacity: 0;
            animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.1s;
        }

        .page-eyebrow {
            font-size: 0.7rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--sage);
            /* sage — identique à welcome */
            margin-bottom: 0.75rem;
        }

        .page-title {
            font-family: 'Source Serif 4', serif;
            font-size: clamp(1.625rem, 2.5vw, 2rem);
            font-weight: 400;
            color: var(--navy);
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .page-sub {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Compteur de résultats */
        .page-count {
            display: inline-block;
            margin-top: 1rem;
            font-size: 0.75rem;
            color: var(--text-muted);
            background: var(--off-white);
            border: 1px solid var(--border);
            padding: 3px 10px;
            border-radius: 20px;
        }

        /* ============================================================
           CONTENU PRINCIPAL
        ============================================================ */
        .page-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 4rem;
        }

        /* ============================================================
           GRILLE DE CARDS
           auto-fill + minmax = le navigateur calcule automatiquement
           le nombre de colonnes selon la largeur disponible.
           340px minimum par carte → 3 col sur desktop, 2 sur tablette,
           1 sur mobile. Plus flexible qu'un grid-template-columns fixe.
        ============================================================ */
        .these-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.5rem;
        }

        /* ============================================================
           CARD — même style que les feature-cards de welcome.blade.php
        ============================================================ */
        .these-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.75rem;
            transition: box-shadow 0.25s ease, transform 0.25s ease,
                border-color 0.25s ease;
            opacity: 0;
            /* invisible — révélé par IntersectionObserver */
        }

        .these-card.revealed {
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .these-card:hover {
            box-shadow: 0 8px 32px rgba(0, 20, 41, 0.08);
            transform: translateY(-3px);
            border-color: rgba(107, 158, 120, 0.30);
        }

        /* Sujet de la thèse — titre de la card */
        .these-sujet {
            font-family: 'Source Serif 4', serif;
            font-size: 1rem;
            font-weight: 600;
            color: var(--navy);
            line-height: 1.45;
            margin-bottom: 1.125rem;
        }

        /* Métadonnées : directeur, formation */
        .these-meta {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .meta-row {
            display: flex;
            align-items: baseline;
            gap: 8px;
            font-size: 0.8125rem;
        }

        .meta-label {
            font-size: 0.68rem;
            font-weight: 600;
            color: var(--text-muted);
            /* #5A6A7A — dans notre palette */
            text-transform: uppercase;
            letter-spacing: 0.08em;
            min-width: 72px;
            flex-shrink: 0;
        }

        .meta-value {
            color: var(--text-dark);
            /* #0D1B2A — dans notre palette */
            line-height: 1.4;
        }

        /* ============================================================
           PIED DE CARD — date + salle
           Séparé par une ligne du reste.
        ============================================================ */
        .these-date {
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        /*
         * Badge de date — SAGE au lieu du BLEU d'origine.
         * Pourquoi changer : #0369A1 (bleu Tailwind) n'est pas dans
         * notre palette. Le badge sage est cohérent avec le reste du design.
         * Conséquence si on laisse le bleu : l'œil perçoit une "tache"
         * de couleur inconnue — signal de manque de rigueur.
         */
        .date-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--sage-hover);
            /* vert foncé pour lisibilité */
            background: var(--sage-light);
            /* vert très pâle */
            border: 1px solid rgba(107, 158, 120, 0.30);
            padding: 5px 12px;
            border-radius: 20px;
            white-space: nowrap;
        }

        /* Icône calendrier dans le badge — SVG inline */
        .date-badge svg {
            flex-shrink: 0;
            color: var(--sage);
        }

        /* Date à confirmer = état neutre */
        .date-badge.pending {
            color: var(--text-muted);
            background: var(--off-white);
            border-color: var(--border);
        }

        .lieu-text {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-align: right;
            line-height: 1.4;
        }

        /* ============================================================
           ÉTAT VIDE — quand aucune soutenance n'est planifiée
           SVG au lieu d'emoji (cohérence, pas de dépendance Unicode).
        ============================================================ */
        .empty-state {
            grid-column: 1 / -1;
            /* Prend toute la largeur de la grille */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 6rem 2rem;
            text-align: center;
            opacity: 0;
            animation: fadeUp 0.7s ease forwards 0.2s;
        }

        .empty-icon {
            width: 56px;
            height: 56px;
            background: var(--sage-light);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            color: var(--sage);
        }

        .empty-title {
            font-family: 'Source Serif 4', serif;
            font-size: 1.125rem;
            font-weight: 400;
            color: var(--navy);
            margin-bottom: 0.5rem;
        }

        .empty-sub {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.6;
            max-width: 320px;
        }

        /* ============================================================
           FOOTER minimal — identique à welcome.blade.php
        ============================================================ */
        .page-footer {
            background: var(--navy);
            padding: 1.75rem 4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 4rem;
        }

        .footer-logo-name {
            font-family: 'Source Serif 4', serif;
            font-size: 1rem;
            font-weight: 600;
            color: var(--white);
        }

        .footer-logo-sub {
            font-size: 0.65rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.38);
            margin-top: 2px;
        }

        .footer-copy {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.38);
        }

        .footer-link {
            font-size: 0.8rem;
            color: var(--sage);
            text-decoration: none;
            opacity: 0.85;
            transition: opacity 0.2s;
        }

        .footer-link:hover {
            opacity: 1;
        }

        /* ============================================================
           ANIMATIONS — identiques welcome.blade.php
        ============================================================ */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 1024px) {
            .page-nav {
                padding: 1.25rem 2.5rem;
            }

            .page-header {
                padding: 2.5rem 2.5rem 2rem;
            }

            .page-content {
                padding: 2.5rem 2.5rem;
            }

            .page-footer {
                padding: 1.5rem 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .page-nav {
                padding: 1rem 1.5rem;
            }

            .page-header {
                padding: 2rem 1.5rem 1.75rem;
            }

            .page-content {
                padding: 2rem 1.5rem;
            }

            .page-footer {
                flex-direction: column;
                gap: 0.75rem;
                text-align: center;
                padding: 1.5rem 1.5rem;
            }

            .these-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ============================================================
   LOGO CERCLE — conteneur blanc autour du logo ES
   Pourquoi CSS et pas modifier l'image : l'image reste réutilisable
   dans d'autres contextes (fond blanc, email, etc.) sans retouche.
   Le cercle est purement visuel, géré par border-radius: 50%.
============================================================ */
        .navbar-logo {
            display: flex;
            /* logo cercle + texte côte à côte */
            align-items: center;
            gap: 0.75rem;
            /* espace entre le cercle et le texte */
            text-decoration: none;
        }

        .logo-circle {
            width: 46px;
            height: 46px;
            background: #FFFFFF;
            border-radius: 50%;
            /* cercle parfait */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            /* coupe tout ce qui dépasse du cercle */
            flex-shrink: 0;
            /* ne rétrécit pas si l'espace manque */
            padding: 4px;
            /* espace interne pour que le logo ne touche pas le bord */
            box-shadow: 0 0 0 1.5px rgba(255, 255, 255, 0.25);
            /* halo subtil */
        }

        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* garde les proportions, ne déforme pas */
        }

        .navbar-logo-name {
            font-family: 'Source Serif 4', serif;
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--white);
            letter-spacing: -0.02em;
            line-height: 1;
            display: block;
        }

        .navbar-logo-sub {
            font-size: 0.62rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.48);
            line-height: 1;
            margin-top: 3px;
            display: block;
        }
    </style>
</head>

<body>

    {{-- ================================================================
         NAVBAR
    ================================================================ --}}
    <nav class="page-nav">
        <a href="{{ url('/') }}" class="nav-logo">
            <img src="{{ asset('images/logo-esoutenance-removebg-preview.png') }}" alt="E-Soutenance"
                style="height:48px;width:auto;object-fit:contain;margin-bottom:4px">
            <span class="nav-logo-name">E-Soutenance</span>
            <span class="nav-logo-sub">FSTM &mdash; Université Hassan II de Casablanca</span>
        </a>
        <div class="nav-right">
            <a href="{{ url('/') }}" class="nav-back">Accueil</a>
            <a href="{{ route('login') }}" class="btn-nav">Se connecter</a>
        </div>
    </nav>

    {{-- ================================================================
         PAGE HEADER
    ================================================================ --}}
    <div class="page-header">
        <p class="page-eyebrow">FSTM &mdash; Université Hassan II de Casablanca</p>
        <h1 class="page-title">Soutenances planifiées</h1>
        <p class="page-sub">
            Liste des soutenances de thèses doctorales ouvertes au public
        </p>
        @if (isset($theses) && $theses->count() > 0)
            <span class="page-count">
                {{ $theses->count() }} soutenance{{ $theses->count() > 1 ? 's' : '' }}
            </span>
        @endif
    </div>

    {{-- ================================================================
         CONTENU
    ================================================================ --}}
    <div class="page-content">

        <div class="these-grid">

            @if ($theses->count() > 0)
                @foreach ($theses as $these)
                    {{--
                        data-delay = décalage d'animation en ms par card.
                        $loop->index = variable Blade automatique dans @foreach,
                        donne l'index 0-based de l'itération courante.
                        On multiplie par 80ms pour l'effet "cascade" des cards.
                        On plafonne à 400ms (5e card) pour ne pas attendre trop longtemps.
                    --}}
                    <div class="these-card" data-reveal data-delay="{{ min($loop->index * 80, 400) }}">

                        {{-- Sujet de la thèse --}}
                        <div class="these-sujet">
                            {{ $these->sjt_ths }}
                        </div>

                        {{-- Métadonnées --}}
                        <div class="these-meta">
                            <div class="meta-row">
                                <span class="meta-label">Directeur</span>
                                <span class="meta-value">
                                    {{ $these->directeur?->civilite_per }}
                                    {{ $these->directeur?->lib_nom_per }}
                                    {{ $these->directeur?->lib_pren_per }}
                                </span>
                            </div>
                            <div class="meta-row">
                                <span class="meta-label">Formation</span>
                                <span class="meta-value">
                                    {{ $these->formation?->intitule_form ?? '—' }}
                                </span>
                            </div>
                        </div>

                        {{-- Date + Salle --}}
                        <div class="these-date">
                            @if ($these->date_sou_ths)
                                <span class="date-badge">
                                    {{-- Icône calendrier SVG — pas d'emoji --}}
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="18" rx="2" />
                                        <line x1="16" y1="2" x2="16" y2="6" />
                                        <line x1="8" y1="2" x2="8" y2="6" />
                                        <line x1="3" y1="10" x2="21" y2="10" />
                                    </svg>
                                    {{ $these->date_sou_ths->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="date-badge pending">
                                    Date à confirmer
                                </span>
                            @endif

                            <span class="lieu-text">
                                {{ $these->lib_cmt_leu_sou_ths ?? 'Salle à confirmer' }}
                            </span>
                        </div>

                    </div>
                @endforeach
            @else
                {{-- ÉTAT VIDE — SVG au lieu d'emoji --}}
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </div>
                    <p class="empty-title">Aucune soutenance planifiée</p>
                    <p class="empty-sub">
                        Les soutenances de thèses doctorales apparaîtront ici
                        dès qu'elles seront planifiées par l'administration.
                    </p>
                </div>
            @endif

        </div>
    </div>

    {{-- ================================================================
         FOOTER
    ================================================================ --}}
    <footer class="page-footer">
        <div>
            <div class="footer-logo-name">E-Soutenance</div>
            <div class="footer-logo-sub">FSTM &mdash; Université Hassan II de Casablanca</div>
        </div>
        <a href="https://fstm.ac.ma" target="_blank" rel="noopener noreferrer" class="footer-link">
            fstm.ac.ma
        </a>
        <p class="footer-copy">
            &copy; {{ date('Y') }} FSTM Mohammedia. Tous droits réservés.
        </p>
    </footer>

    <script>
        /*
         * ================================================================
         * SCROLL REVEAL — IntersectionObserver
         * Identique à welcome.blade.php — même logique pour cohérence.
         * Chaque card entre dans le viewport → classe .revealed → fadeUp.
         * data-delay décale l'animation pour l'effet cascade.
         * ================================================================
         */
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.dataset.delay || '0';
                        entry.target.style.animationDelay = delay + 'ms';
                        entry.target.classList.add('revealed');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.10
            }
        );

        document.querySelectorAll('[data-reveal]').forEach(el => {
            revealObserver.observe(el);
        });
    </script>

</body>

</html>
