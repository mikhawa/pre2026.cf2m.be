# 231 — Nom du stagiaire sur les images du défilé Hero

- **Modèle** : Opus (session) — tâche de niveau Haiku (ajout d'affichage simple)
- **Justification** : modification d'affichage d'un composant, données provisoires
- **Fichier modifié** : `frontend/src/components/formation/DefileTravaux.jsx`

## Résumé
- Champ `auteur` ajouté à chaque image (noms fictifs sur les images Unsplash provisoires).
- Le nom s'affiche en bas de l'image, en blanc sur un dégradé sombre (affiché seulement si `auteur` est renseigné).
- Pas de branchement API : l'entité Works n'a pas encore d'image. Branchement prévu plus tard
  (image VichUploader sur Works + exposition API des travaux publiés avec leurs auteurs).

## Résultat
Build Vite OK (conteneur `frontend`).
