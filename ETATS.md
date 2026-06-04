# États de la thèse — référence officielle

Ce fichier est la référence pour toute l'équipe.
Toutes les transitions d'états doivent suivre ce document.
Ne jamais écrire les états en dur dans le code — utiliser les constantes du modèle `These.php`.

---

## Les 7 états du workflow

**1. depose** — `These::ETAT_DEPOSE`
Le dossier vient d'être créé par le chargé de gestion.
Action effectuée par : le Chargé de gestion

**2. valide** — `These::ETAT_VALIDE`
Le chargé de gestion a vérifié et validé toutes les pièces du dossier.
Action effectuée par : le Chargé de gestion

**3. rapporteurs_designes** — `These::ETAT_RAPPORTEURS_DESIGNES`
Le Doyen a désigné les rapporteurs officiels.
Action effectuée par : le Doyen

**4. rapports_recus** — `These::ETAT_RAPPORTS_RECUS`
3 rapports favorables ont été reçus. Transition déclenchée automatiquement par le système.
Action effectuée par : le système automatiquement

**5. soutenance_planifiee** — `These::ETAT_SOUTENANCE_PLANIFIEE`
Le directeur de thèse a proposé une date de soutenance et les membres du jury.
La date doit être au minimum 20 jours après la réception du dernier rapport favorable.
Action effectuée par : le Directeur de thèse

**6. soutenu** — `These::ETAT_SOUTENU`
La soutenance a eu lieu et le chargé de gestion a enregistré la décision du jury.
Action effectuée par : le Chargé de gestion

**7. cloture** — `These::ETAT_CLOTURE`
Le dossier est clôturé dans les 2 mois suivant la soutenance.
La thèse est déposée automatiquement dans DSpace.
Action effectuée par : le Chargé de gestion

---

## Règles métier bloquantes

- La transition vers `rapports_recus` est automatique dès 3 rapports favorables.
- La date de soutenance doit être ≥ 20 jours après le dernier rapport favorable.
- La clôture doit intervenir dans les 2 mois suivant la soutenance.
- On ne peut jamais sauter un état — chaque transition vérifie l'état courant avant d'agir.

---

## Transitions et contrôleurs responsables

| De | Vers | Contrôleur | Méthode |
|---|---|---|---|
| `depose` | `valide` | TheseController | `valider()` |
| `valide` | `rapporteurs_designes` | DemandeRapporteurController | `store()` |
| `rapporteurs_designes` | `rapports_recus` | DemandeRapporteurController | `update()` |
| `rapports_recus` | `soutenance_planifiee` | TheseController | `confirmerJury()` |
| `soutenance_planifiee` | `soutenu` | TheseController | `enregistrerDecision()` |
| `soutenu` | `cloture` | TheseController | `cloturer()` |
