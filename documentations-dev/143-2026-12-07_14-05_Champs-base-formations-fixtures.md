# Champs de base des formations dans FormationsDetailFixturesData

- **Date** : 2026-12-07
- **Fichiers modifiés** : `src/DataFixtures/FormationsDetailFixturesData.php`, `src/Command/RemplirDetailFormationsCommand.php`, `assets/images/formations/.gitkeep`

## Changements
`app:formations:remplir-detail` applique désormais aussi : titre, statut (avec date de publication si vide), description longue, logo, auteur (« Créée par ») et responsables, désignés par email. Une valeur `null` dans le fichier laisse la base inchangée. Les utilisateurs ou logos introuvables sont signalés par un avertissement.

## Utilisation
- Logo : déposer l'image dans `assets/images/formations/`, renseigner `'logo' => 'nom.png'`.
- Auteur / responsables : `'creePar' => 'email'`, `'responsables' => ['email1', 'email2']` (les comptes doivent exister sur le serveur).

## Raison
Éviter de ressaisir ces champs dans EasyAdmin pour chaque environnement.
