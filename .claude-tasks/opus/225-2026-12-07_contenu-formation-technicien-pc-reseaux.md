# 225 — Contenu de la formation Technicien PC & Réseaux

- **Date** : 2026-12-07
- **Modèle** : Opus (Claude Opus 5.5)
- **Justification** : saisie de contenu dans la continuité des tâches 221 à 224 (même structure, même contexte de session).

## Fichiers modifiés
- `src/DataFixtures/FormationsDetailFixturesData.php` : nouvelle entrée `technicien-reseaux`, mise à jour du commentaire de classe.

## Résumé
Contenu repris de la maquette `technicien-pc-reseaux-actualise.html` :
- hero (accroche, description, bandeau « Le réflexe sécurité au cœur du métier. », 2 points forts) ;
- 8 compétences, bloc « Votre sens du service fait la différence » et 3 points ;
- 5 volets (Bases & matériel, Systèmes & support, Réseaux & serveurs, Sécurité informatique, Stage & emploi) avec éléments, matières et logiciels (statuts « Socle », « À valider »… non repris) ;
- auto-évaluation (5 affirmations), 4 étapes d'admission et note, 4 conditions (dont Région bruxelloise) ;
- 3 cartes « Informations & modalités » (la carte « Lieu de formation » n'est pas reprise, comme pour les autres formations).

Durée : « Formation + 6 semaines de stage » (colonne limitée à 50 caractères), heures : « 350 h + 1 260 h ».

## Résultat
- `app:formations:remplir-detail technicien-reseaux` exécuté en dev (contenu précédent : texte factice, aucun volet).
- API vérifiée : 8 missions, 3 cartes, 5 volets (4/6/4, 4/10/5, 4/4/5, 4/4/4, 4/3/2).
- 193 tests OK.
- À faire en préprod/prod : `app:formations:remplir-detail technicien-reseaux`.
