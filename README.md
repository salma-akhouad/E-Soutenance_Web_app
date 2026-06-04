# E-Soutenance 🎓

Application web de gestion des soutenances de thèses de doctorat —
FSTM Mohammedia, Université Hassan II de Casablanca.

![E-Soutenance](public/images/welcome%20page.png)
---

## ✨ Fonctionnalités

- Workflow doctoral en **7 états** avec règles métier automatiques
- Contrôle d'accès par rôle — 6 profils : GEST, DOCT, DIR, DOYEN, RAPP, JURY
- Tableau de bord personnalisé par rôle
- Gestion documentaire avec annexes officielles FSTM préremplies
- Page publique des soutenances planifiées (sans authentification)
- Intégration DSpace pour archivage institutionnel automatique
- Import des données doctorants depuis Apogée

---

## 🛠️ Stack technique

| Technologie | Version |
|---|---|
| PHP | 8.4 |
| Laravel | 13.3 |
| MySQL | 8.4 |
| Tailwind CSS | 3.1 |
| Alpine.js | 3.4 |
| Vite | 8.0 |

---

## ⚙️ Prérequis

- PHP 8.4+
- Composer
- Node.js 20+
- MySQL 8+
- Laragon ou tout serveur local Apache/Nginx

---

## 🚀 Installation

```bash
# Cloner le dépôt
git clone https://github.com/salma-akhouad/E-Soutenance_Web_app.git
cd E-Soutenance_Web_app

# Dépendances PHP
composer install

# Dépendances front-end
npm install && npm run build

# Configuration
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` :

```env
DB_DATABASE=e_soutenance
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Migrations
php artisan migrate

# Lier le stockage
php artisan storage:link
```

Accéder à l'application : `http://localhost`

---

## 👤 Créer le premier compte

Une fois l'application lancée, créer un compte GEST directement en base de données.
Ce compte pourra ensuite créer tous les autres comptes depuis l'interface `/register`.

---

## 📋 Règles métier

| Règle | Détail |
|---|---|
| 3 rapports favorables | Déclenche automatiquement l'état `rapports_recus` |
| Délai 20 jours | La date de soutenance doit être ≥ 20 jours après le dernier rapport |
| Clôture 2 mois | Le dossier doit être clôturé dans les 2 mois suivant la soutenance |

---

## 🔄 Workflow

`DEPOSE` → `VALIDE` → `RAPPORTEURS_DESIGNES` → `RAPPORTS_RECUS` → `SOUTENANCE_PLANIFIEE` → `SOUTENU` → `CLOTURE`

## 🔐 Rôles et accès

| Rôle | Description |
|---|---|
| GEST | Chargé de gestion — accès complet |
| DOCT | Doctorant — son dossier uniquement |
| DIR | Directeur de thèse — ses thèses encadrées |
| DOYEN | Désignation des rapporteurs |
| RAPP | Rapporteur — ses demandes assignées |
| JURY | Membre du jury — lecture seule |

---

## 📁 Structure des dossiers clés
```text
app/
├── Http/Controllers/      — un contrôleur par module
├── Http/Middleware/
│   └── CheckRole.php      — contrôle d'accès par rôle
├── Models/
│   └── These.php          — constantes du workflow
├── Services/
│   └── DSpaceService.php  — intégration DSpace
resources/views/           — templates Blade par module
storage/app/private/       — documents uploadés (accès contrôlé)
"""
