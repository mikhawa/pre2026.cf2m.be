# 232 — Cartes formations de l'accueil branchées sur l'API

- **Modèle** : Opus (session) — tâche de niveau Sonnet (composant + intégration API)
- **Justification** : remplacement de données codées en dur par l'API existante
- **Fichier modifié** : `frontend/src/components/home/FormationsSection.jsx`

## Résumé
Les cartes de la section « Trouvez la formation » utilisaient un tableau codé en dur (couleurs,
titres, durées, sessions et statuts faux). Elles lisent désormais `GET /api/formations`
(`listerFormations` + `useApi`, même schéma que `OtherFormations`) :
- titre, description courte (tronquée à 3 lignes), prochaine session, durée ;
- couleur : `couleurPrincipale` (bandeau en dégradé, icône, survol du titre et du bouton via
  la variable CSS `--couleur-formation`), repli `ACCENT_PAR_DEFAUT` ;
- badge et action selon `statut` (`estEnRecrutement`) : « Recrutement en cours » + séance d'info,
  sinon « Session à venir » + « Être prévenu·e » ;
- icônes Lucide conservées par slug, repli logo puis initiale ;
- message d'erreur si l'API ne répond pas.

## Résultat
Build Vite OK (conteneur `frontend`). Données vérifiées sur `http://localhost:8085/api/formations`.
