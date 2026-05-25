{{--
    ============================================================
    resources/views/welcome.blade.php
    Page d'accueil publique — E-Soutenance
    Inspirée du design HUTS : hero full-screen + features cards
    Standalone — N'étend PAS app.blade.php
    ============================================================
--}}
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-esoutenance-removebg-preview.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Soutenance — Gestion des soutenances de thèses doctorales à la FSTM Mohammedia">
    <title>E-Soutenance</title>

    {{--
        Google Fonts : Source Serif 4 pour les titres
        Pourquoi : polices élégantes serif = autorité académique.
        display=swap = le texte s'affiche immédiatement avec la font
        système, puis est remplacé par Source Serif 4 quand elle charge.
        Conséquence si absent : fallback sur Georgia/Times New Roman.
    --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;0,8..60,600;1,8..60,400&display=swap"
        rel="stylesheet">

    {{--
        Vite = bundler (outil qui compile et optimise les fichiers CSS/JS).
        @vite compile resources/css/app.css (Tailwind) + resources/js/app.js.
        Conséquence si absent : aucun style Tailwind ne s'applique.
    --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #001429;
            /* Bleu marine principal */
            --navy-mid: #002347;
            /* Navy légèrement plus clair */
            --sage: #6B9E78;
            /* Vert sauge — couleur complémentaire */
            --sage-hover: #4f8560;
            /* Sage plus sombre pour hover */
            --sage-light: #EAF3EC;
            /* Sage très pâle pour fonds de cards */
            --white: #FFFFFF;
            --off-white: #F8F9FA;
            /* Blanc légèrement cassé pour sections */
            --text-dark: #0D1B2A;
            /* Texte principal — presque noir */
            --text-muted: #5A6A7A;
            /* Texte secondaire grisé */
            --border: #E4E8EC;
            /* Bordures légères */
        }

        /* Reset minimal — évite les marges/paddings par défaut du navigateur */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* padding inclus dans width/height */
        }

        html {
            scroll-behavior: smooth;
            /* Défilement doux au clic sur ancres */
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-dark);
            background: var(--white);
            overflow-x: hidden;
            /* Pas de scroll horizontal indésirable */
            -webkit-font-smoothing: antialiased;
            /* Texte plus lisse sur macOS/iOS */
        }

        /* Classe utilitaire : applique Source Serif 4 */
        .font-serif {
            font-family: 'Source Serif 4', Georgia, 'Times New Roman', serif;
        }

        /* ============================================================
           HERO — Section plein écran avec image de fond
        ============================================================ */
        .hero {
            position: relative;
            height: 100vh;
            min-height: 640px;
            display: flex;
            flex-direction: column;
            background-color: var(--navy);
            background-image: url('/images/pexels-sun-286671774-30562665.jpg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
        }

        /*
         * Overlay semi-transparent par-dessus l'image de fond.
         * Pourquoi : sans overlay, le texte blanc serait illisible
         * sur une photo lumineuse. Le dégradé est plus fort en bas
         * pour que les CTAs soient lisibles.
         */
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                    rgba(0, 20, 41, 0.50) 0%,
                    rgba(0, 20, 41, 0.55) 35%,
                    rgba(0, 20, 41, 0.45) 55%,
                    rgba(0, 20, 41, 0.72) 100%);
            z-index: 1;
        }

        /* ============================================================
           NAVBAR
        ============================================================ */
        .navbar {
            position: relative;
            /* Au-dessus de l'overlay (z-index:1) */
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.75rem 4rem;
        }

        /*
         * État "scrolled" : ajouté par JS quand l'utilisateur scrolle.
         * Passe de transparent à navy solide pour la lisibilité.
         * position: fixed = reste collé en haut lors du scroll.
         */
        .navbar.scrolled {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--navy);
            box-shadow: 0 1px 24px rgba(0, 0, 0, 0.25);
            padding: 1.25rem 4rem;
            animation: navSlideDown 0.3s ease forwards;
        }

        @keyframes navSlideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Logo navbar — texte en haut, cercle logo en dessous */
        .navbar-logo {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .navbar-logo-name {
            font-family: 'Source Serif 4', serif;
            font-size: 1.375rem;
            font-weight: 600;
            color: var(--white);
            letter-spacing: -0.02em;
            line-height: 1;
        }

        /*
         * .logo-circle — conteneur cercle blanc autour du logo ES
         * overflow: hidden = CRUCIAL : coupe tout ce qui dépasse du cercle.
         * Sans ça, l'image déborde du rond et le fond blanc reste visible
         * comme un carré. C'était le bug précédent.
         */
        .logo-circle {
            width: 40px;
            height: 40px;
            background: #FFFFFF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            /* clip à la forme du cercle */
            padding: 3px;
            flex-shrink: 0;
        }

        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* garde les proportions, ne déforme pas */
        }

        /* Liens de navigation centraux */
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 2.25rem;
            list-style: none;
        }

        .navbar-links a {
            color: rgba(255, 255, 255, 0.90);
            text-decoration: none;
            font-size: 1rem;
            /* était 0.875rem — plus visible */
            letter-spacing: 0.01em;
            transition: color 0.2s ease;
        }

        .navbar-links a:hover {
            color: var(--white);
        }

        /* Bouton CTA navbar — pill shape */
        .btn-nav {
            background: var(--sage);
            color: var(--white);
            padding: 0.575rem 1.375rem;
            border-radius: 9999px;
            /* = pill shape : arrondi maximal */
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.15s ease;
            white-space: nowrap;
        }

        .btn-nav:hover {
            background: var(--sage-hover);
            transform: translateY(-1px);
        }

        /* ============================================================
           CONTENU HERO — centré verticalement sur la photo
        ============================================================ */
        .hero-content {
            position: relative;
            z-index: 2;
            /* Au-dessus de ::before overlay */
            flex: 1;
            /* Prend tout l'espace restant après la navbar */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem 2rem 5rem;
            /* padding-bottom plus grand : effet centrage visuel */
        }

        /* Label supérieur — "eyebrow" en jargon design = petit texte au-dessus du titre */
        .hero-eyebrow {
            font-size: 0.75rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.85);
            text-shadow: 0 1px 12px rgba(0, 0, 0, 0.6);
            margin-bottom: 1.375rem;
            opacity: 0;
            animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.2s;
        }

        /* Titre principal */
        .hero-title {
            font-size: clamp(2.25rem, 4.5vw, 3.75rem);
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.45);
            font-weight: 400;
            color: var(--white);
            line-height: 1.15;
            max-width: 820px;
            margin-bottom: 1.375rem;
            opacity: 0;
            animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.4s;
        }

        /*
         * .underline-accent — reproduit le soulignement vert de HUTS sur "dreams"
         * Ici on l'applique sur "thèses doctorales"
         * ::after = pseudo-élément = contenu décoratif sans HTML supplémentaire
         */
        .hero-title .underline-accent {
            position: relative;
            display: inline-block;
        }

        .hero-title .underline-accent::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3.5px;
            background: var(--sage);
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: left center;
            animation: lineExpand 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards 1.1s;
        }

        /* Sous-titre descriptif */
        .hero-subtitle {
            font-size: 1rem;
            text-shadow: 0 1px 12px rgba(0, 0, 0, 0.55);
            color: rgba(255, 255, 255, 0.70);
            max-width: 520px;
            line-height: 1.75;
            margin-bottom: 2.75rem;
            opacity: 0;
            animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.6s;
        }

        /* ============================================================
           CTA BUTTONS — inspiré de HUTS (pill + cercle flèche)
        ============================================================ */
        .hero-cta {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            /* Sur mobile, wrapping si nécessaire */
            justify-content: center;
            opacity: 0;
            animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.8s;
        }

        /* Bouton principal : pill vert sauge + texte + icône flèche */
        .btn-cta-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            background: var(--sage);
            color: var(--white);
            padding: 0.8rem 1.75rem;
            border-radius: 9999px;
            font-size: 0.9375rem;
            font-weight: 500;
            text-decoration: none;
            letter-spacing: 0.01em;
            transition: background 0.2s ease, transform 0.18s ease,
                box-shadow 0.2s ease;
        }

        .btn-cta-primary:hover {
            background: var(--sage-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(107, 158, 120, 0.35);
        }

        /*
         * Bouton secondaire : texte underline — discret mais présent.
         * Pourquoi cette hiérarchie : "Voir les soutenances" est l'action
         * principale (publique), "Espace personnel" est secondaire.
         */
        .btn-cta-secondary {
            color: rgba(255, 255, 255, 0.80);
            font-size: 0.875rem;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.40);
            padding-bottom: 2px;
            letter-spacing: 0.01em;
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .btn-cta-secondary:hover {
            color: var(--white);
            border-color: rgba(255, 255, 255, 0.80);
        }

        /* ============================================================
           SECTION FEATURES — fond blanc, sous le hero
        ============================================================ */
        .features {
            display: block !important;
            /* Tailwind peut forcer flex — on écrase */
            padding: 6.5rem 4rem;
            background: var(--white);
        }

        .features-header {
            display: block;
            text-align: center;
            margin-bottom: 4rem;
            opacity: 0;
        }

        .features-header.revealed {
            animation: fadeUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .features-eyebrow {
            font-size: 0.72rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--sage);
            margin-bottom: 0.875rem;
        }

        .features-title {
            font-size: clamp(1.75rem, 2.8vw, 2.375rem);
            font-weight: 400;
            color: var(--navy);
            line-height: 1.2;
            max-width: 600px;
            margin: 0 auto;
        }

        /* CSS Grid 3 colonnes égales */
        .features-grid {
            display: grid !important;
            /* force grid même si Tailwind interfère */
            grid-template-columns: repeat(3, 1fr);
            gap: 1.75rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .feature-card {
            padding: 2rem 1.875rem;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--white);
            transition: box-shadow 0.28s ease, transform 0.28s ease,
                border-color 0.28s ease;
            opacity: 0;
            /* Invisible par défaut, révélé par JS */
        }

        .feature-card.revealed {
            animation: fadeUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .feature-card:hover {
            box-shadow: 0 12px 40px rgba(0, 20, 41, 0.09);
            transform: translateY(-5px);
            border-color: rgba(107, 158, 120, 0.35);
        }

        /* Carré arrondi qui contient l'icône SVG */
        .feature-icon {
            width: 46px;
            height: 46px;
            background: var(--sage-light);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.375rem;
            color: var(--sage);
            /* Les SVGs héritent cette couleur via currentColor */
        }

        .feature-title {
            font-family: 'Source Serif 4', serif;
            font-size: 1.0625rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 0.625rem;
            line-height: 1.3;
        }

        .feature-desc {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.75;
        }

        /* ============================================================
           FOOTER
        ============================================================ */
        .footer {
            background: var(--navy);
            padding: 2.25rem 4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-logo-name {
            font-family: 'Source Serif 4', serif;
            font-size: 1.0625rem;
            font-weight: 600;
            color: var(--white);
        }

        .footer-logo-sub {
            font-size: 0.68rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.40);
            margin-top: 3px;
        }

        .footer-copy {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.40);
        }

        /* ============================================================
           KEYFRAME ANIMATIONS
        ============================================================ */

        /*
         * fadeUp : l'élément monte de 20px vers sa position normale
         * tout en passant de opacity:0 à opacity:1
         * cubic-bezier(0.16,1,0.3,1) = courbe "spring" — rapide puis
         * décélération naturelle. Plus naturel que linear ou ease.
         */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Expansion de la ligne soulignée de gauche à droite */
        @keyframes lineExpand {
            to {
                transform: scaleX(1);
            }
        }

        /* ============================================================
           RESPONSIVE — Mobile / Tablette
        ============================================================ */
        @media (max-width: 1024px) {
            .navbar {
                padding: 1.5rem 2.5rem;
            }

            .navbar.scrolled {
                padding: 1.125rem 2.5rem;
            }

            .features {
                padding: 5rem 2.5rem;
            }

            .footer {
                padding: 2rem 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1.25rem 1.5rem;
            }

            .navbar.scrolled {
                padding: 1rem 1.5rem;
            }

            /* Sur mobile : masquer les liens nav (à améliorer avec menu burger) */
            .navbar-links {
                display: none;
            }

            .features {
                padding: 4rem 1.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
                /* 1 colonne sur mobile */
                gap: 1.25rem;
            }

            .footer {
                flex-direction: column;
                gap: 0.875rem;
                text-align: center;
                padding: 1.75rem 1.5rem;
            }
        }
    </style>
</head>

<body>

    {{-- ================================================================
         HERO SECTION
         Image de fond : voir commentaire .hero dans le CSS ci-dessus.
         Dossier cible : public/images/hero-bg.jpg
    ================================================================ --}}
    <section class="hero" id="hero">

        {{-- ————————————————————————————
             NAVBAR
        ———————————————————————————— --}}
        <nav class="navbar" id="navbar" role="navigation" aria-label="Navigation principale">

            {{-- Logo gauche : nom en haut, cercle logo en dessous --}}
            <a href="{{ url('/') }}" class="navbar-logo">
                <img src="{{ asset('images/logo-esoutenance-removebg-preview.png') }}" alt="E-Soutenance"
                    style="height:48px;width:auto;object-fit:contain">
                <span class="navbar-logo-name">E-Soutenance</span>
            </a>

            {{-- Liens centraux --}}
            <ul class="navbar-links">
                <li><a href="#features">Fonctionnalités</a></li>
                <li><a href="{{ route('soutenances.public') }}">Soutenances</a></li>
                <li><a href="#footer">Contact</a></li>
            </ul>

            {{-- CTA connexion --}}
            <a href="{{ route('login') }}" class="btn-nav">Se connecter</a>

        </nav>

        {{-- ————————————————————————————
             CONTENU HERO
        ———————————————————————————— --}}
        <div class="hero-content">
            <div style="margin-bottom:2.5rem;opacity:0;animation:fadeUp 0.65s cubic-bezier(0.16,1,0.3,1) forwards 0.1s">
                <img src="{{ asset('images/logo-esoutenance-removebg-preview.png') }}" alt="E-Soutenance"
                    style="height:110px;width:auto;object-fit:contain;
                filter:drop-shadow(0 4px 24px rgba(0,0,0,0.4))">
            </div>

            <p class="hero-eyebrow">
                Faculté des Sciences et Techniques de Mohammedia
            </p>

            <h1 class="hero-title font-serif">
                La plateforme officielle<br>
                des <span class="underline-accent">soutenances de thèses</span>
            </h1>

            <p class="hero-subtitle">
                Gérez, planifiez et suivez les soutenances doctorales &mdash;
                de la composition du jury à l'archivage des documents,
                en toute transparence.
            </p>

            <div class="hero-cta">

                {{-- CTA primaire : action principale --}}
                <a href="{{ route('soutenances.public') }}" class="btn-cta-primary">
                    Voir les soutenances
                    {{-- Icône flèche SVG — stroke="currentColor" hérite du blanc --}}
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </a>

                {{-- CTA secondaire : connexion espace personnel --}}
                <a href="{{ route('login') }}" class="btn-cta-secondary">
                    Espace personnel
                </a>

            </div>
        </div>

    </section>

    {{-- ================================================================
         SECTION FEATURES — 3 cartes avantages
    ================================================================ --}}
    <section class="features" id="features">

        <div class="features-header" data-reveal>
            <p class="features-eyebrow">Pourquoi E-Soutenance</p>
            <h2 class="features-title font-serif">
                Tout le cycle doctoral,<br>en un seul espace
            </h2>
        </div>

        <div class="features-grid">

            {{-- ————————————
                 Carte 1 : Gestion des thèses
            ———————————— --}}
            <div class="feature-card" data-reveal data-delay="0">
                <div class="feature-icon" aria-hidden="true">
                    {{--
                        SVG icône document/thèse.
                        stroke="currentColor" = hérite de color: var(--sage)
                        du parent .feature-icon. C'est la bonne pratique :
                        une seule source de vérité pour la couleur de l'icône.
                    --}}
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                        <line x1="10" y1="9" x2="8" y2="9" />
                    </svg>
                </div>
                <h3 class="feature-title">Gestion des thèses</h3>
                <p class="feature-desc">
                    Soumettez et suivez les thèses doctorales avec un workflow complet —
                    de la proposition initiale jusqu'à la validation et l'archivage final.
                </p>
            </div>

            {{-- ————————————
                 Carte 2 : Composition du jury
            ———————————— --}}
            <div class="feature-card" data-reveal data-delay="150">
                <div class="feature-icon" aria-hidden="true">
                    {{-- SVG icône groupe de personnes --}}
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <h3 class="feature-title">Composition du jury</h3>
                <p class="feature-desc">
                    Assignez les membres du jury par rôle — président, rapporteur, examinateur —
                    avec gestion claire des responsabilités et des conflits d'intérêts.
                </p>
            </div>

            {{-- ————————————
                 Carte 3 : Calendrier des soutenances
            ———————————— --}}
            <div class="feature-card" data-reveal data-delay="300">
                <div class="feature-icon" aria-hidden="true">
                    {{-- SVG icône calendrier --}}
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                        <line x1="8" y1="14" x2="8" y2="14" />
                        <line x1="12" y1="14" x2="12" y2="14" />
                        <line x1="16" y1="14" x2="16" y2="14" />
                    </svg>
                </div>
                <h3 class="feature-title">Planification des soutenances</h3>
                <p class="feature-desc">
                    Consultez le calendrier public des soutenances, les salles assignées
                    et les horaires — accessible à tous, sans authentification requise.
                </p>
            </div>

        </div>
    </section>

    {{-- ================================================================
         FOOTER
         {{ date('Y') }} = PHP natif — affiche l'année courante dynamiquement.
         Conséquence si absent : l'année resterait figée manuellement.
    ================================================================ --}}
    <footer class="footer" id="footer">
        <div>
            <div class="footer-logo-name">E-Soutenance</div>
            <div class="footer-logo-sub">FSTM &mdash; Université Hassan II de Casablanca</div>
        </div>

        {{-- Lien officiel FSTM --}}
        <div style="text-align: center;">
            <p
                style="font-size: 0.8rem; color: rgba(255,255,255,0.55);
                      letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 6px;">
                Site officiel
            </p>
            <a href="https://fstm.ac.ma" target="_blank" rel="noopener noreferrer"
                style="font-size: 1.0625rem; color: var(--sage);
                      text-decoration: none; border-bottom: 1px solid rgba(107,158,120,0.5);
                      padding-bottom: 2px; transition: color 0.2s, border-color 0.2s;"
                onmouseover="this.style.color='#8fc49a'; this.style.borderColor='rgba(107,158,120,0.9)'"
                onmouseout="this.style.color='#6B9E78'; this.style.borderColor='rgba(107,158,120,0.5)'">
                fstm.ac.ma
            </a>
        </div>

        <p class="footer-copy">
            &copy; {{ date('Y') }} FSTM Mohammedia. Tous droits réservés.
        </p>
    </footer>

    <script>
        /*
         * ================================================================
         * NAVBAR SCROLL BEHAVIOR
         * Pourquoi : la navbar transparente sur le hero doit devenir opaque
         * quand l'utilisateur scrolle vers le bas, sinon le texte de la
         * navbar serait illisible sur le fond blanc de la section features.
         * ================================================================
         */
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            // window.scrollY = distance scrollée depuis le haut en pixels
            if (window.scrollY > 60) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }, {
            passive: true
        });
        /*
         * { passive: true } = indique au navigateur que l'event listener
         * n'appellera jamais event.preventDefault(). Améliore les perfs
         * de scroll car le navigateur ne doit pas "attendre" le listener.
         */


        /*
         * ================================================================
         * SCROLL REVEAL — IntersectionObserver
         *
         * IntersectionObserver (IO) = API navigateur qui observe quand un
         * élément "intersecte" (entre dans) le viewport (écran visible).
         * Bien mieux que d'écouter l'événement scroll manuellement :
         * - Performant : pas de calcul à chaque frame de scroll
         * - Déclenché nativement par le navigateur
         *
         * Fonctionnement :
         * 1. On crée un observer avec un callback
         * 2. On lui donne des éléments à surveiller (observe)
         * 3. Quand un élément entre dans le viewport, le callback se déclenche
         * 4. On ajoute .revealed → l'animation CSS démarre
         * 5. On unobserve l'élément → l'animation ne se rejoue qu'une fois
         * ================================================================
         */
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Récupère le délai défini en data-delay (ms)
                        const delay = entry.target.dataset.delay || '0';
                        entry.target.style.animationDelay = delay + 'ms';
                        entry.target.classList.add('revealed');

                        // Une fois révélé, on arrête d'observer cet élément
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                /*
                 * threshold: 0.12 = le callback se déclenche quand 12%
                 * de l'élément est visible dans le viewport.
                 * Plus la valeur est haute, plus il faut scroller avant
                 * que l'animation démarre.
                 */
            }
        );

        // Observer tous les éléments avec l'attribut data-reveal
        document.querySelectorAll('[data-reveal]').forEach(el => {
            revealObserver.observe(el);
        });
    </script>

</body>

</html>
