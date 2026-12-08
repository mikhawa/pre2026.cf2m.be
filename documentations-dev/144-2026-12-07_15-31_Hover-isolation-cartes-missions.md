# 144 — Effet de survol « isolation de groupe » sur les cartes missions

- **Date** : 2026-12-07 15:31
- **Fichier modifié** : `frontend/src/components/formation/MetierSection.jsx`

## Changements
Au survol d'une carte mission, les autres cartes s'estompent (opacité 50 %) et rétrécissent
(95 %), tandis que la carte survolée grandit (105 %) avec une ombre portée. Le style de la
carte est déplacé du `motion.li` vers un `div` intérieur pour ne pas entrer en conflit avec
les styles inline posés par motion (animation d'apparition).

## Raison
Demande de l'utilisateur : rendre le survol des cartes missions plus vivant, en s'inspirant
de l'effet « room picker — group isolation », avec un agrandissement au lieu d'une montée.
