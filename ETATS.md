# États de la thèse — référence commune

Ce fichier est la référence officielle pour toute l'équipe.
Toutes les transitions d'états doivent suivre ce document.
Ne jamais écrire les états en dur dans le code — utiliser les constantes du model These.php

---

## Les 8 états du workflow

**1. depose** — `These::ETAT_DEPOSE`
Le doctorant vient de soumettre son dossier complet. C'est l'état de départ de toute thèse.
Action effectuée par : le Doctorant

**2. verifie** — `These::ETAT_VERIFIE`
Le chargé de gestion a vérifié toutes les pièces du dossier et les a validées.
Action effectuée par : le Chargé de gestion

**3. valide** — `These::ETAT_VALIDE`
La commission des thèses a signé le PV de validation.
Action effectuée par : le Chargé de gestion

**4. rapporteurs_designes** — `These::ETAT_RAPPORTEURS_DESIGNES`
Le Doyen a désigné les 3 rapporteurs officiels.
Action effectuée par : le Doyen

**5. rapports_recus** — `These::ETAT_RAPPORTS_RECUS`
Les 3 rapports favorables ont été reçus. C'est une condition bloquante — la procédure ne continue que si au moins 3 rapports sont favorables.
Action effectuée par : le système automatiquement

**6. soutenance_planifiee** — `These::ETAT_SOUTENANCE_PLANIFIEE`
Le directeur de thèse a proposé une date de soutenance et les membres du jury. La date doit être au minimum 20 jours après la réception du dernier rapport.
Action effectuée par : le Directeur de thèse

**7. soutenu** — `These::ETAT_SOUTENU`
La soutenance a eu lieu et le président du jury a saisi la décision (Admis ou Ajourné).
Action effectuée par : le Président du jury

**8. cloture** — `These::ETAT_CLOTURE`
Le doctorant a déposé la version finale de sa thèse. Le diplôme peut être édité.
Action effectuée par : le Chargé de gestion

---

## Comment utiliser les constantes dans le code

```php
// Changer l'état d'une thèse
$these->update(['eta_ths' => These::ETAT_VERIFIE]);

// Vérifier l'état avant une action
if ($these->eta_ths !== These::ETAT_VALIDE) {
    abort(403, 'Action non autorisée à cette étape');
}

// Afficher l'état dans une vue Blade
{{ $these->eta_ths }}
```

---

## Qui change quel état

**Nour** est responsable des deux premières transitions :
- `depose` → `verifie` dans DossierController
- `verifie` → `valide` dans DossierController

**Fatima** est responsable des deux transitions suivantes :
- `valide` → `rapporteurs_designes` dans DemandeRapporteurController
- `rapporteurs_designes` → `rapports_recus` dans DemandeRapporteurController

**Salma** est responsable des trois dernières transitions :
- `rapports_recus` → `soutenance_planifiee` dans TheseController
- `soutenance_planifiee` → `soutenu` dans TheseController
- `soutenu` → `cloture` dans TheseController

---

## Règle importante

On ne peut jamais sauter un état. Une thèse à l'état `depose` ne peut pas
passer directement à `rapporteurs_designes` — elle doit passer par `verifie`
puis `valide` d'abord. C'est le controller qui vérifie ça avant chaque action.