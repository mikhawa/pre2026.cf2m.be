// Couleur d'accent quand la formation n'en a pas en base
export const ACCENT_PAR_DEFAUT = "#016baf";

export const estEnRecrutement = (formation) =>
  formation.statut === "recruiting";

// Même libellé que la formation soit en recrutement ou non (seule l'action du clic change)
export const getCtaLabel = () => "Participer à une séance d’information";

/**
 * Sépare le titre en deux : les `nbMotsAccent` derniers mots (1 par défaut) sont affichés en couleur d'accent.
 * Exemple : decouperTitre("Web Developer Full Stack", 2) → « Web Developer » + « Full Stack ».
 */
export const decouperTitre = (titre, nbMotsAccent = 1) => {
  const mots = titre.trim().split(/\s+/);
  const nb = Math.max(1, nbMotsAccent ?? 1);
  if (mots.length <= nb) {
    return { debut: "", dernierMot: titre };
  }
  return {
    debut: mots.slice(0, -nb).join(" "),
    dernierMot: mots.slice(-nb).join(" "),
  };
};
