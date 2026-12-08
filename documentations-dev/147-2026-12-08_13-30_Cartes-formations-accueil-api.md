# 147 — Cartes formations de l'accueil branchées sur l'API

- **Date** : 2026-12-08 13:30
- **Fichier modifié** : `frontend/src/components/home/FormationsSection.jsx`

## Changements
Les cartes formations de la page d'accueil (SPA) sont alimentées par `GET /api/formations` au lieu
d'un tableau codé en dur : titre, description, prochaine session, durée, statut et couleur principale
de chaque formation viennent de la base.

## Raison
Les cartes ne correspondaient ni aux couleurs ni aux données des formations.
