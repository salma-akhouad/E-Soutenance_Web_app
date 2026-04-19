# E-Soutenance — FSTM Mohammedia

Application web de gestion des soutenances de thèses de doctorat.
Développée avec Laravel 13 — Université Hassan II, FSTM Mohammedia.

---

## Prérequis

- PHP 8.4+
- Composer
- Laravel Herd (ou Laragon)
- MySQL

---

## Installation

### 1. Cloner le repo

```bash
git clone https://github.com/votre-repo/e-soutenance.git
cd e-soutenance
```

### 2. Installer les dépendances

```bash
composer install
npm install
npm run build
```

### 3. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Ouvre `.env` et configure :
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fstm123
DB_USERNAME=root
DB_PASSWORD=

### 4. Créer la base de données

Crée une base de données nommée `fstm123` dans MySQL.

### 5. Lancer les migrations et seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Lancer l'application

Avec Herd : accède à `http://e-soutenance.test`
Avec Laragon : accède à `http://fstm.test`

---

## Structure du projet
app/
├── Http/
│   ├── Controllers/        ← controllers de chaque module
│   └── Middleware/
│       └── CheckRole.php   ← NE PAS MODIFIER sans coordination
├── Models/
│   ├── These.php           ← contient les constantes d'états
│   ├── User.php            ← NE PAS MODIFIER (auth Breeze)
│   └── ...
database/
├── migrations/             ← NE PAS MODIFIER les fichiers existants
├── seeders/                ← NE PAS MODIFIER les seeders existants
routes/
└── web.php                 ← ajouter vos routes ici uniquement
resources/views/            ← vos vues Blade ici

---

## Répartition des tâches

## Répartition des tâches

### Nour — Auth + Rôles + Middleware
Fichiers à toucher :
- `app/Models/User.php`
- `app/Http/Middleware/CheckRole.php`
- `resources/views/auth/` (login, register)
- `resources/views/roles/` (liste et création des rôles)
- `database/seeders/` (tous les seeders)

### Nouha — Personnel + Organisme
Fichiers à toucher :
- `app/Models/Personnel.php`
- `app/Models/Organisme.php`
- `app/Http/Controllers/PersonnelController.php`
- `app/Http/Controllers/OrganismeController.php`
- `resources/views/personnel/` (index, create, edit)
- `resources/views/organismes/` (index, create, edit)

### Salma — Thèse + Jury
Fichiers à toucher :
- `app/Models/These.php`
- `app/Models/RoleJury.php`
- `app/Models/Document.php`
- `app/Http/Controllers/TheseController.php`
- `app/Http/Controllers/RoleJuryController.php`
- `resources/views/theses/` (index, create, edit, show)
- `resources/views/roles_jury/` (index, create, edit)

### Fatima — Individu + Demande Rapporteur + Structure Recherche + Dashboard
Fichiers à toucher :
- `app/Models/Individu.php`
- `app/Models/DemandeRapporteur.php`
- `app/Models/StructureRecherche.php`
- `app/Models/Formation.php`
- `app/Http/Controllers/IndividuController.php`
- `app/Http/Controllers/DemandeRapporteurController.php`
- `app/Http/Controllers/StructureRechercheController.php`
- `app/Http/Controllers/DashboardController.php`
- `resources/views/individus/` (index, create, edit)
- `resources/views/demandes/` (index, create, edit)
- `resources/views/structures/` (index, create, edit)
- `resources/views/dashboard.blade.php`

### Fichiers que personne ne touche sans coordination
- `database/migrations/` — toutes les migrations sont finalisées
- `bootstrap/app.php` — configuration du middleware
- `config/auth.php` — configuration de l'authentification
- `routes/web.php` — chacune ajoute ses routes dans sa section
---

## Règles de collaboration

1. Chaque personne travaille sur sa branche : `git checkout -b feature/prenom`
2. `git pull origin main` au début de chaque session
3. `git push` à la fin de chaque session
4. Ne jamais modifier les fichiers d'une autre personne sans coordination
5. Après chaque merge : `php artisan migrate` et `php artisan db:seed --class=NomDuSeeder`

---

## Comptes de test

| Email | Mot de passe | Rôle |
|---|---|---|
| admin@fstm.ma | password123 | Chargé de gestion |