import { AnimatePresence, motion } from "motion/react";
import { useRef, useState } from "react";
import { Icone } from "../../lib/icones";
import { fadeInUp, staggerContainer } from "../../lib/animations";

// Couleur des volets mis en avant (module IA…), commune à toutes les formations
const AMBRE = "#f59e0b";

// Rayures affichées tant qu'aucune photo n'est téléversée pour le volet
const RAYURES =
  "repeating-linear-gradient(135deg, #eef1f6 0 14px, #e5e9f0 14px 28px)";

/** Photo du volet (téléversée dans EasyAdmin) ; bloc à rayures si absente ou introuvable. */
const PhotoVolet = ({ volet }) => {
  const [erreur, setErreur] = useState(false);
  if (!volet.imageUrl || erreur) {
    return (
      <div
        aria-hidden="true"
        className="min-h-64 flex-1 rounded-2xl"
        style={{
          background: RAYURES,
        }}
      />
    );
  }
  return (
    <img
      src={volet.imageUrl}
      alt={volet.titre}
      loading="lazy"
      onError={() => setErreur(true)}
      className="w-full min-h-64 flex-1 object-cover rounded-2xl"
    />
  );
};

export const ProgramSection = ({ formation, accent }) => {
  const { volets } = formation;
  const [actif, setActif] = useState(0);
  const onglets = useRef([]);
  if (volets.length === 0) {
    return null;
  }
  const volet = volets[Math.min(actif, volets.length - 1)];
  const couleurVolet = volet.misEnAvant ? AMBRE : accent.primary;

  // Navigation clavier des onglets (motif ARIA « tabs ») : flèches, Début, Fin
  const surTouche = (event) => {
    const cibles = {
      ArrowRight: (actif + 1) % volets.length,
      ArrowLeft: (actif - 1 + volets.length) % volets.length,
      Home: 0,
      End: volets.length - 1,
    };
    if (!(event.key in cibles)) {
      return;
    }
    event.preventDefault();
    setActif(cibles[event.key]);
    onglets.current[cibles[event.key]]?.focus();
  };

  return (
    <section id="programme" className="py-24 lg:py-32 bg-[#FDFBF7]">
      <div className="container mx-auto px-6 md:px-12">
        <motion.div
          className="text-center max-w-3xl mx-auto mb-12"
          initial="hidden"
          whileInView="visible"
          viewport={{
            once: true,
          }}
          variants={staggerContainer}
        >
          <motion.span
            variants={fadeInUp}
            className="text-sm font-bold uppercase tracking-widest mb-4 block"
            style={{
              color: accent.primary,
            }}
          >
            {/* Cursus complet */}
          </motion.span>
          <motion.h2
            variants={fadeInUp}
            className="font-heading text-4xl md:text-5xl font-bold text-[#111827] tracking-tight mb-6 leading-tight"
          >
            {"Le programme en "}
            <span
              style={{
                color: accent.primary,
              }}
            >
              {volets.length} volet{volets.length > 1 ? "s" : ""}
            </span>
          </motion.h2>
          <motion.p
            variants={fadeInUp}
            className="text-lg text-[#6b7280] font-medium leading-relaxed"
          >
            {formation.programmeDescription ??
              "Une formation pratique articulée autour de projets réels et d'outils professionnels."}
          </motion.p>
        </motion.div>
        <div
          role="tablist"
          aria-label="Volets du programme"
          className="flex flex-wrap justify-center gap-3 mb-8"
          onKeyDown={surTouche}
        >
          {volets.map((p, index) => {
            const selectionne = index === actif;
            const couleur = p.misEnAvant ? AMBRE : accent.primary;
            return (
              <button
                key={p.titre}
                ref={(element) => {
                  onglets.current[index] = element;
                }}
                type="button"
                role="tab"
                id={`onglet-volet-${index}`}
                aria-selected={selectionne}
                aria-controls="panneau-volet"
                tabIndex={selectionne ? 0 : -1}
                onClick={() => setActif(index)}
                className="px-5 py-3 rounded-full text-sm font-bold border-2 transition-all inline-flex items-center gap-2"
                style={
                  selectionne
                    ? {
                        background: couleur,
                        borderColor: couleur,
                        color: "white",
                      }
                    : {
                        background: "white",
                        borderColor: p.misEnAvant ? `${AMBRE}66` : "#e5e7eb",
                        color: p.misEnAvant ? "#b45309" : "#4b5563",
                      }
                }
              >
                {p.misEnAvant && <Icone nom={p.icone} className="w-4 h-4" />}
                {index + 1}. {p.libelleOnglet}
              </button>
            );
          })}
        </div>
        <div
          role="tabpanel"
          id="panneau-volet"
          aria-labelledby={`onglet-volet-${actif}`}
          tabIndex={0}
          className="bg-white rounded-[2rem] border border-[#e5e7eb] shadow-sm p-8 lg:p-12 min-h-[320px]"
        >
          <AnimatePresence mode="wait">
            <motion.div
              key={actif}
              initial={{
                opacity: 0,
                y: 10,
              }}
              animate={{
                opacity: 1,
                y: 0,
              }}
              exit={{
                opacity: 0,
                y: -10,
              }}
              transition={{
                duration: 0.25,
              }}
            >
              <div className="grid lg:grid-cols-[1.4fr_1fr] gap-8 lg:gap-10 items-stretch">
                <div className="space-y-6 min-w-0">
                  <div className="flex flex-wrap items-start justify-between gap-4">
                    <h3 className="font-heading text-2xl lg:text-3xl font-bold text-[#111827] tracking-tight flex items-center gap-3">
                      {volet.icone && (
                        <span
                          className="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0"
                          style={{
                            color: couleurVolet,
                            background: `${couleurVolet}1a`,
                          }}
                        >
                          <Icone nom={volet.icone} className="w-6 h-6" />
                        </span>
                      )}
                      Volet {actif + 1} : {volet.titre}
                    </h3>
                    {volet.badge && (
                      <span
                        className="text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-full text-white"
                        style={{
                          background: couleurVolet,
                        }}
                      >
                        {volet.badge}
                      </span>
                    )}
                  </div>
                  {volet.description && (
                    <p className="text-lg text-[#6b7280] font-medium leading-relaxed">
                      {volet.description}
                    </p>
                  )}
                  {volet.elements.length > 0 && (
                    <ul className="grid md:grid-cols-2 gap-4 pt-2">
                      {volet.elements.map((element, index) => (
                        <li
                          key={element.titre}
                          className="bg-[#FDFBF7] rounded-2xl border p-6"
                          style={{
                            borderColor: volet.misEnAvant
                              ? `${AMBRE}4d`
                              : "#e5e7eb",
                          }}
                        >
                          {/* Étiquette saisie en priorité, sinon numéro « 01 », « 02 »… */}
                          <span
                            className="text-xs font-bold uppercase tracking-wider block mb-1"
                            style={{
                              color: couleurVolet,
                            }}
                          >
                            {element.etiquette || String(index + 1).padStart(2, "0")}
                          </span>
                          <h4 className="font-heading text-lg font-bold text-[#111827] mb-2 flex items-center gap-2">
                            {element.icone && (
                              <Icone
                                nom={element.icone}
                                className="w-5 h-5 shrink-0"
                                style={{
                                  color: couleurVolet,
                                }}
                              />
                            )}
                            {element.titre}
                          </h4>
                          {element.description && (
                            <p className="text-[#6b7280] font-medium leading-relaxed">
                              {element.description}
                            </p>
                          )}
                        </li>
                      ))}
                    </ul>
                  )}
                </div>
                {/* Colonne droite : photo, puis matières sous la photo */}
                <div className="flex flex-col gap-6 min-w-0">
                  <PhotoVolet key={volet.imageUrl ?? actif} volet={volet} />
                  {volet.matieres.length > 0 && (
                    <section className="rounded-2xl border border-[#e5e7eb] bg-[#FDFBF7] p-6">
                      <h4
                        className="font-heading text-lg font-bold mb-4"
                        style={{
                          color: couleurVolet,
                        }}
                      >
                        Cours généraux et matières
                      </h4>
                      <ul className="flex flex-wrap gap-2">
                        {volet.matieres.map((matiere) => (
                          <li
                            key={matiere}
                            className="text-sm font-semibold text-[#374151] bg-white border border-[#e5e7eb] rounded-lg px-3 py-2"
                          >
                            {matiere}
                          </li>
                        ))}
                      </ul>
                    </section>
                  )}
                </div>
              </div>
              {volet.logiciels.length > 0 && (
                <section className="mt-10 rounded-2xl border border-[#e5e7eb] bg-[#FDFBF7] p-6 lg:p-8">
                  <h4
                    className="font-heading text-lg font-bold mb-4"
                    style={{
                      color: couleurVolet,
                    }}
                  >
                    Logiciels et outils
                  </h4>
                  <ul className="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {volet.logiciels.map((logiciel) => (
                      <li
                        key={logiciel.nom}
                        className="bg-white border border-[#e5e7eb] rounded-xl px-5 py-4"
                      >
                        <span className="font-bold text-[#111827]">
                          {logiciel.nom}
                        </span>
                        {logiciel.description && (
                          <p className="text-sm text-[#6b7280] font-medium mt-1">
                            {logiciel.description}
                          </p>
                        )}
                      </li>
                    ))}
                  </ul>
                </section>
              )}
            </motion.div>
          </AnimatePresence>
        </div>
      </div>
    </section>
  );
};
