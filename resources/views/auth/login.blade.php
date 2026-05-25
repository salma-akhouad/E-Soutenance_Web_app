{{--
    ============================================================
    resources/views/auth/login.blade.php
    Page de connexion — E-Soutenance
    Layout : split screen — gauche photo/brand, droite formulaire
    Standalone — N'étend PAS app.blade.php
    Même palette que welcome.blade.php : navy + sage + blanc
    ============================================================
--}}
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-esoutenance-removebg-preview.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — E-Soutenance</title>

    {{-- Google Fonts : Source Serif 4 (même que welcome.blade.php) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;0,8..60,600;1,8..60,400&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ============================================================
           CSS VARIABLES — identiques à welcome.blade.php
           Pourquoi : cohérence visuelle entre toutes les pages du projet.
           Un utilisateur ne doit pas avoir l'impression de changer de site.
        ============================================================ */
        :root {
            --navy: #001429;
            --navy-mid: #002347;
            --sage: #6B9E78;
            --sage-hover: #4f8560;
            --sage-light: #EAF3EC;
            --white: #FFFFFF;
            --text-dark: #0D1B2A;
            --text-muted: #5A6A7A;
            --border: #E4E8EC;
            --error: #C0392B;
            --error-bg: #FDECEB;
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            /* Nécessaire pour que le split plein écran fonctionne */
            overflow: hidden;
            /* Pas de scroll sur cette page — tout tient en 100vh */
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
        }

        /* ============================================================
           LAYOUT SPLIT SCREEN
           Pourquoi split screen pour un login :
           - La moitié gauche renforce le branding (logo, image, message)
           - La moitié droite = focus total sur le formulaire
           - Plus professionnel qu'un simple formulaire centré sur fond blanc
           - Utilisé par : Notion, Linear, Vercel, GitHub...
        ============================================================ */
        .split {
            display: flex;
            height: 100vh;
            /* 100% de la hauteur du viewport */
            width: 100vw;
            /* 100% de la largeur du viewport */
        }

        /* ============================================================
           PANNEAU GAUCHE — branding + image
        ============================================================ */
        .panel-left {
            flex: 0 0 55%;
            /* 55% de la largeur, ne rétrécit pas */
            position: relative;
            overflow: hidden;
            background-color: var(--navy);
            background-image: linear-gradient(135deg, #001429 0%, #002a4a 50%, #001e38 100%);
            background-size: cover;
            background-position: center;
        }

        /* Overlay — même logique que la welcome page */
        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom,
                    rgba(0, 20, 41, 0.35) 0%,
                    rgba(0, 20, 41, 0.20) 40%,
                    rgba(0, 20, 41, 0.55) 100%);
            z-index: 1;
        }

        /* Contenu du panneau gauche : logo haut + quote milieu + footer bas */
        .panel-left-inner {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.25rem 3rem;
        }

        /* Logo en haut à gauche — lien retour accueil */
        .brand-link {
            text-decoration: none;
            display: inline-flex;
            flex-direction: column;
            gap: 3px;
        }

        .brand-name {
            font-family: 'Source Serif 4', serif;
            font-size: 1.375rem;
            font-weight: 600;
            color: var(--white);
            letter-spacing: -0.02em;
            line-height: 1;
            text-shadow: 0 1px 12px rgba(0, 0, 0, 0.5);
        }

        .brand-sub {
            font-size: 0.65rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.52);
            line-height: 1;
        }

        /* Citation/message au centre du panneau gauche */
        .brand-quote {
            text-align: center;
            opacity: 0;
            animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.3s;
        }

        .brand-quote-text {
            font-family: 'Source Serif 4', serif;
            font-size: clamp(1.5rem, 2.2vw, 2rem);
            font-weight: 400;
            font-style: italic;
            color: var(--white);
            line-height: 1.35;
            max-width: 380px;
            margin: 0 auto 1rem;
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.45);
        }

        .brand-quote-sub {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.60);
            letter-spacing: 0.05em;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.4);
        }

        /* Petite ligne sage sous la citation — même effet que l'underline du hero */
        .brand-quote-line {
            width: 40px;
            height: 2px;
            background: var(--sage);
            margin: 0.875rem auto 0;
            border-radius: 2px;
            transform: scaleX(0);
            animation: lineExpand 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards 1.0s;
            transform-origin: center;
        }

        /* Copyright bas gauche */
        .panel-left-footer {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-left-footer a {
            color: var(--sage);
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.2s;
        }

        .panel-left-footer a:hover {
            opacity: 1;
        }

        /* ============================================================
           PANNEAU DROIT — formulaire de connexion
        ============================================================ */
        .panel-right {
            flex: 1;
            /* Prend tout l'espace restant (45%) */
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;

            /* Animation : glisse depuis la droite */
            opacity: 0;
            animation: slideInRight 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards 0.15s;
        }

        /* Conteneur du formulaire — largeur fixe pour lisibilité */
        .form-box {
            width: 100%;
            max-width: 360px;
        }

        /* En-tête du formulaire */
        .form-header {
            margin-bottom: 2.25rem;
        }

        .form-title {
            font-family: 'Source Serif 4', serif;
            font-size: 1.875rem;
            font-weight: 400;
            color: var(--navy);
            line-height: 1.15;
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ============================================================
           MESSAGES D'ERREUR LARAVEL
           @error('field')
        ...
        @enderror
        =directive Blade qui affiche les erreurs de validation retournées par le contrôleur. Pourquoi les gérer : sans feedback visuel,
        l'utilisateur ne
 sait pas ce qui s'est mal passé.
============================================================*/

        /* Alerte d'erreur générale (mauvais identifiants) */
        .alert-error {
            background: var(--error-bg);
            border: 1px solid rgba(192, 57, 43, 0.25);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.8125rem;
            color: var(--error);
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            line-height: 1.5;
        }

        /* ============================================================
           FORM FIELDS
        ============================================================ */
        .form-group {
            margin-bottom: 1.125rem;
        }

        label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.375rem;
            letter-spacing: 0.01em;
        }

        /*
         * input[type="email"] + input[type="password"] :
         * Styles unifiés pour tous les champs texte.
         * :focus-visible = style au focus clavier (accessibilité).
         * Pourquoi pas :focus seul : évite l'outline sur clic souris
         * tout en gardant la lisibilité au clavier (WCAG = Web Content
         * Accessibility Guidelines, norme d'accessibilité web).
         */
        .form-input {
            width: 100%;
            padding: 0.7rem 0.9rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.9375rem;
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: var(--text-dark);
            background: var(--white);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            outline: none;
            -webkit-appearance: none;
            /* Supprime le style natif iOS */
        }

        .form-input::placeholder {
            color: #AAB4BE;
            font-size: 0.875rem;
        }

        .form-input:hover {
            border-color: #C8D0D8;
        }

        .form-input:focus-visible,
        .form-input:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 3px rgba(107, 158, 120, 0.15);
            /*
             * box-shadow avec spread=3px et opacité = "focus ring" doux.
             * Pourquoi pas outline : l'outline ne suit pas le border-radius.
             * Ce pattern (ring via box-shadow) est utilisé par Tailwind CSS.
             */
        }

        /* Champ en erreur (validation Laravel) */
        .form-input.is-invalid {
            border-color: var(--error);
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12);
        }

        /* Texte d'erreur sous le champ */
        .field-error {
            margin-top: 0.3rem;
            font-size: 0.75rem;
            color: var(--error);
        }

        /* ============================================================
           CHAMP MOT DE PASSE + TOGGLE VISIBILITÉ
           Pourquoi : UX essentielle — les utilisateurs font des fautes
           en tapant un mot de passe invisible. Le toggle réduit les
           erreurs de connexion et la frustration.
        ============================================================ */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-input {
            padding-right: 2.75rem;
            /* Espace pour l'icône toggle */
        }

        /* Bouton toggle — positionné en absolu dans le champ */
        .btn-toggle-password {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-muted);
            padding: 0.25rem;
            display: flex;
            align-items: center;
            transition: color 0.2s;
        }

        .btn-toggle-password:hover {
            color: var(--navy);
        }

        /* ============================================================
           LIGNE REMEMBER ME + MOT DE PASSE OUBLIÉ
        ============================================================ */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.8125rem;
            color: var(--text-muted);
            user-select: none;
        }

        /* Checkbox custom — remplace la checkbox native inesthétique */
        .checkbox-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--sage);
            /*
             * accent-color = propriété CSS moderne qui colorise les
             * éléments de formulaire natifs (checkbox, radio, range).
             * Pas besoin de recréer une checkbox en CSS pur.
             * Support : tous navigateurs modernes depuis 2022.
             */
            cursor: pointer;
        }

        .link-forgot {
            font-size: 0.8125rem;
            color: var(--sage);
            text-decoration: none;
            transition: color 0.2s;
        }

        .link-forgot:hover {
            color: var(--sage-hover);
            text-decoration: underline;
        }

        /* ============================================================
           BOUTON SUBMIT
        ============================================================ */
        .btn-submit {
            width: 100%;
            padding: 0.8rem 1.5rem;
            background: var(--sage);
            color: var(--white);
            border: none;
            border-radius: 9999px;
            /* Pill — cohérent avec les boutons welcome */
            font-size: 0.9375rem;
            font-weight: 500;
            font-family: 'Segoe UI', system-ui, sans-serif;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease,
                box-shadow 0.2s ease;
            letter-spacing: 0.01em;
        }

        .btn-submit:hover {
            background: var(--sage-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(107, 158, 120, 0.30);
        }

        .btn-submit:active {
            transform: translateY(0);
            box-shadow: none;
        }

        /* État disabled — pendant la soumission du formulaire */
        .btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        /* Lien retour accueil sous le formulaire */
        .form-back {
            text-align: center;
            margin-top: 1.75rem;
        }

        .form-back a {
            font-size: 0.8rem;
            color: var(--text-muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            transition: color 0.2s;
        }

        .form-back a:hover {
            color: var(--navy);
        }

        /* ============================================================
           ANIMATIONS
        ============================================================ */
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

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(24px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes lineExpand {
            to {
                transform: scaleX(1);
            }
        }

        /* ============================================================
           RESPONSIVE — Tablette (≤900px) : panneau gauche masqué
           Pourquoi : sur petit écran, le split prend trop de place.
           On affiche uniquement le formulaire avec un header minimal.
        ============================================================ */
        @media (max-width: 900px) {
            .split {
                display: block;
                height: auto;
                overflow: auto;
            }

            .panel-left {
                display: none;
            }

            .panel-right {
                min-height: 100vh;
                padding: 3rem 1.5rem;
                opacity: 1;
                animation: none;
            }

            /* Mini logo en haut sur mobile */
            .mobile-brand {
                display: block;
                text-align: center;
                margin-bottom: 2.5rem;
            }
        }

        @media (min-width: 901px) {
            .mobile-brand {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="split">

        {{-- ================================================================
         PANNEAU GAUCHE — Branding
    ================================================================ --}}
        <div class="panel-left">
            <div class="panel-left-inner">

                {{-- Logo en haut — clic = retour accueil --}}
                <a href="{{ url('/') }}" class="brand-link">
                    <img src="{{ asset('images/logo-esoutenance-removebg-preview.png') }}" alt="E-Soutenance"
                        style="height:52px;width:auto;object-fit:contain;margin-bottom:6px">
                    <span class="brand-name">E-Soutenance</span>
                    <span class="brand-sub">FSTM — Université Hassan II</span>
                </a>

                {{-- Citation centrale --}}
                <div class="brand-quote">
                    <p class="brand-quote-text">
                        "La recherche est la voie<br>vers l'excellence académique"
                    </p>
                    <div class="brand-quote-line"></div>
                    <p class="brand-quote-sub" style="margin-top: 1rem;">
                        Faculté des Sciences et Techniques<br>de Mohammedia
                    </p>
                </div>

                {{-- Footer gauche --}}
                <div class="panel-left-footer">
                    <span>&copy; {{ date('Y') }} FSTM Mohammedia</span>
                    <a href="https://fstm.ac.ma" target="_blank" rel="noopener noreferrer">
                        fstm.ac.ma
                    </a>
                </div>

            </div>
        </div>

        {{-- ================================================================
         PANNEAU DROIT — Formulaire de connexion
    ================================================================ --}}
        <div class="panel-right">
            <div class="form-box">

                {{-- Logo mobile uniquement (panneau gauche masqué sur petit écran) --}}
                <div class="mobile-brand">
                    <a href="{{ url('/') }}" style="text-decoration:none;">
                        <span
                            style="font-family:'Source Serif 4',serif; font-size:1.375rem;
                                 font-weight:600; color:var(--navy);">E-Soutenance</span>
                    </a>
                </div>

                {{-- En-tête formulaire --}}
                <div class="form-header">
                    <h1 class="form-title" style="font-family:'Source Serif 4',serif;">
                        Connexion
                    </h1>
                    <p class="form-subtitle">
                        Accédez à votre espace E-Soutenance
                    </p>
                </div>

                {{--
                Erreur générale (mauvais email ou mot de passe).
                $errors->any() = true si au moins une erreur existe.
                $errors->first() = première erreur de la session.
                Ces variables sont injectées automatiquement par Laravel
                dans toutes les vues via le middleware ShareErrorsFromSession.
            --}}
                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        {{-- Icône attention SVG --}}
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            style="flex-shrink:0; margin-top:1px">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{--
                Formulaire POST vers route('login').
                @csrf = Cross-Site Request Forgery token.
                En clair : un champ caché <input type="hidden" name="_token">
                que Laravel vérifie à chaque POST pour s'assurer que la
                requête vient BIEN de ton propre site et pas d'un site
                malveillant qui ferait soumettre le formulaire à ton insu.
                CONSÉQUENCE si absent : Laravel retourne HTTP 419 (Token Mismatch).
            --}}
                <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                    {{--
                    novalidate = désactive la validation HTML5 native du navigateur.
                    Pourquoi : on préfère la validation Laravel (côté serveur) qui
                    retourne des messages en français via les lang files.
                --}}
                    @csrf

                    {{-- ——————— CHAMP EMAIL ——————— --}}
                    <div class="form-group">
                        <label for="email_util">Adresse e-mail</label>
                        <input type="email_util" id="email_util" name="email_util"
                            class="form-input @error('email_util') is-invalid @enderror" value="{{ old('email_util') }}"
                            {{--
                            old('email_util') = réinjecte la valeur saisie précédemment
                            si le formulaire a échoué. Évite à l'utilisateur de
                            retaper son email après une erreur de mot de passe.
                        --}} placeholder="votre@email.ma" autocomplete="email" autofocus required>
                        @error('email_util')
                            {{--
                            @error('email_util') = directive Blade qui vérifie si
                            $errors->has('email_util') est vrai.
                            $message = variable automatiquement disponible
                            dans le bloc @error avec le texte de l'erreur.
                        --}}
                            <p class="field-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ——————— CHAMP MOT DE PASSE + TOGGLE ——————— --}}
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password"
                                class="form-input @error('password') is-invalid @enderror" placeholder="••••••••"
                                autocomplete="current-password" required>
                            {{--
                            Bouton toggle : change type="password" ↔ type="text"
                            via JS. type="button" est crucial — sans ça, un bouton
                            dans un form déclenche la soumission par défaut.
                        --}}
                            <button type="button" class="btn-toggle-password" id="togglePassword"
                                aria-label="Afficher/masquer le mot de passe">
                                {{-- Icône "œil" — visible quand mot de passe masqué --}}
                                <svg id="iconEye" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                {{-- Icône "œil barré" — visible quand mot de passe affiché --}}
                                <svg id="iconEyeOff" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round" style="display: none;">
                                    <path
                                        d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="field-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ——————— OPTIONS ——————— --}}
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember" id="remember"
                                {{ old('remember') ? 'checked' : '' }}>
                            Se souvenir de moi
                        </label>

                        @if (Route::has('password.request'))
                            {{--
                            Route::has() = vérifie si la route nommée existe.
                            Pourquoi ce check : si tu n'as pas installé le module
                            reset de mot de passe (Laravel Breeze), cette route
                            n'existe pas et le lien provoquerait une erreur.
                        --}}
                            <a href="{{ route('password.request') }}" class="link-forgot">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    {{-- ——————— BOUTON SUBMIT ——————— --}}
                    <button type="submit" class="btn-submit" id="submitBtn">
                        Se connecter
                    </button>

                </form>

                {{-- Retour accueil --}}
                <div class="form-back">
                    <a href="{{ url('/') }}">
                        {{-- Flèche gauche SVG --}}
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M13 8H3M7 4l-4 4 4 4" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Retour à l'accueil
                    </a>
                </div>

            </div>
        </div>

    </div>

    <script>
        /*
         * ================================================================
         * TOGGLE VISIBILITÉ MOT DE PASSE
         * Pourquoi : réduit les erreurs de saisie et la frustration.
         * Logique : on alterne type="password" ↔ type="text" + les icônes.
         * ================================================================
         */
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const iconEye = document.getElementById('iconEye');
        const iconEyeOff = document.getElementById('iconEyeOff');

        toggleBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';

            // Bascule le type du champ
            passwordInput.type = isHidden ? 'text' : 'password';

            // Bascule les icônes
            iconEye.style.display = isHidden ? 'none' : 'block';
            iconEyeOff.style.display = isHidden ? 'block' : 'none';

            // Accessibilité : met le focus sur le champ après le toggle
            passwordInput.focus();
        });


        /*
         * ================================================================
         * DÉSACTIVER LE BOUTON PENDANT LA SOUMISSION
         * Pourquoi : sans ça, un utilisateur impatient peut cliquer
         * plusieurs fois et envoyer la requête en double (double POST).
         * Solution standard : désactiver + changer le texte du bouton.
         * ================================================================
         */
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        loginForm.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Connexion en cours…';
        });
    </script>

</body>

</html>
