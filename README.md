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

### Nour — Auth + Rôles + Middleware
Fichiers à créer :
- `app/Http/Controllers/RoleController.php` ✓ déjà fait
- `app/Http/Middleware/CheckRole.php` ✓ déjà fait
- `resources/views/roles/` (index, create, edit)
- `resources/views/auth/register.blade.php` — à adapter

Fichiers à ne pas toucher par les autres :
- `app/Models/` — tous les models sont finalisés
- `database/migrations/` — toutes les migrations sont finalisées
- `database/seeders/` — tous les seeders sont finalisés
- `bootstrap/app.php`
- `config/auth.php`
- `app/Models/User.php`

### Nouha — Personnel + Organisme
Fichiers à créer :
- `app/Http/Controllers/PersonnelController.php`
- `app/Http/Controllers/OrganismeController.php`
- `resources/views/personnel/` (index, create, edit)
- `resources/views/organismes/` (index, create, edit)
- Ses routes dans `routes/web.php`

### Salma — Thèse + Jury
Fichiers à créer :
- `app/Http/Controllers/TheseController.php`
- `app/Http/Controllers/RoleJuryController.php`
- `resources/views/theses/` (index, create, edit, show)
- `resources/views/roles_jury/` (index, create, edit)
- Ses routes dans `routes/web.php`

### Fatima — Individu + Demande Rapporteur + Structure Recherche + Dashboard
Fichiers à créer :
- `app/Http/Controllers/IndividuController.php`
- `app/Http/Controllers/DemandeRapporteurController.php`
- `app/Http/Controllers/StructureRechercheController.php`
- `app/Http/Controllers/DashboardController.php`
- `resources/views/individus/` (index, create, edit)
- `resources/views/demandes/` (index, create, edit)
- `resources/views/structures/` (index, create, edit)
- `resources/views/dashboard.blade.php`
- Ses routes dans `routes/web.php`

### Règle importante
Personne ne modifie les fichiers d'une autre personne sans coordination.
La seule exception est `routes/web.php` — chacune ajoute ses routes
dans sa propre section clairement commentée.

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