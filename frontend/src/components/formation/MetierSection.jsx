import { useRef, useState } from "react";
import { LightbulbIcon } from "lucide-react";
import { motion } from "motion/react";
import { Icone } from "../../lib/icones";
import { fadeInUp, staggerContainer } from "../../lib/animations";

// Couleur des éléments mis en avant (mission IA…), commune à toutes les formations
const AMBRE = "#f59e0b";

// Nombre de particules projetées au clic sur le bouton d'auto-évaluation
const NB_PARTICULES = 12;

// Bouton CTA : deux anneaux pulsent autour (balise) et le clic projette des particules
const BoutonAutoEvaluation = ({ couleur }) => {
  const enveloppe = useRef(null);
  const compteur = useRef(0);
  const [particules, setParticules] = useState([]);

  const projeterParticules = (e) => {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const cadre = enveloppe.current.getBoundingClientRect();
    // Clic clavier (Entrée) : pas de coordonnées souris → centre du bouton
    const x = e.detail === 0 ? cadre.width / 2 : e.clientX - cadre.left;
    const y = e.detail === 0 ? cadre.height / 2 : e.clientY - cadre.top;
    const teintes = [couleur, AMBRE, "#ffffff", "#60a5fa", "#f472b6"];
    const nouvelles = Array.from({ length: NB_PARTICULES }, () => {
      const angle = Math.random() * Math.PI * 2;
      const distance = 40 + Math.random() * 40;
      return {
        id: compteur.current++,
        x,
        y,
        dx: Math.cos(angle) * distance,
        dy: Math.sin(angle) * distance,
        teinte: teintes[Math.floor(Math.random() * teintes.length)],
      };
    });
    setParticules((actuelles) => [...actuelles, ...nouvelles]);
  };

  const retirerParticule = (id) =>
    setParticules((actuelles) => actuelles.filter((p) => p.id !== id));

  return (
    <span
      ref={enveloppe}
      className="relative shrink-0 inline-block before:content-[''] before:absolute before:-inset-1.5 before:rounded-full before:border-2 before:border-(--balise) before:opacity-0 before:animate-balise before:pointer-events-none after:content-[''] after:absolute after:-inset-1.5 after:rounded-full after:border-2 after:border-(--balise) after:opacity-0 after:animate-balise after:[animation-delay:0.7s] after:pointer-events-none motion-reduce:before:animate-none motion-reduce:after:animate-none"
      style={{ "--balise": couleur }}
    >
      <a
        href="#profil"
        onClick={projeterParticules}
        className="relative z-10 inline-block bg-white text-[#111827] font-semibold px-6 py-3 rounded-full shadow-[0_4px_24px_rgba(255,255,255,0.25)] transition-[translate,box-shadow] duration-150 hover:-translate-y-0.5 hover:shadow-[0_6px_28px_rgba(255,255,255,0.4)] active:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white motion-reduce:transition-none"
      >
        Faire l'auto-évaluation →
      </a>
      {particules.map((p) => (
        <span
          key={p.id}
          aria-hidden="true"
          className="absolute z-20 size-2 rounded-full pointer-events-none animate-eclat will-change-transform"
          style={{
            left: p.x,
            top: p.y,
            background: p.teinte,
            "--dx": `${p.dx}px`,
            "--dy": `${p.dy}px`,
          }}
          onAnimationEnd={() => retirerParticule(p.id)}
        />
      ))}
    </span>
  );
};

export const MetierSection = ({ formation, accent }) => {
  const { metierDescription, missions, qualitesDescription } = formation;
  if (!metierDescription && missions.length === 0 && !qualitesDescription) {
    return null;
  }
  // Avec des points, le bloc qualités passe en deux colonnes : texte et bouton à gauche, points à droite
  const avecPoints = formation.qualitesPoints.length > 0;
  const boutonAutoEvaluation = formation.affirmationsProfil.length > 0 && (
    <BoutonAutoEvaluation couleur={accent.primary} />
  );
  return (
    <section className="py-24 lg:py-32 bg-white border-y border-[#f3f4f6]">
      <div className="container mx-auto px-6 md:px-12">
        <motion.div
          className="text-center max-w-3xl mx-auto mb-16"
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
            {/* Présentation du rôle */}
          </motion.span>
          <motion.h2
            variants={fadeInUp}
            className="font-heading text-4xl md:text-5xl font-bold text-[#111827] tracking-tight mb-6 leading-tight"
          >
            {`${formation.metierTitre ?? "Qu'est-ce qu'un"} `}
            <span
              style={{
                color: accent.primary,
              }}
            >
              {formation.metierTitreAccent ?? `${formation.titre} ?`}
            </span>
          </motion.h2>
          {metierDescription && (
            <motion.p
              variants={fadeInUp}
              className="text-lg text-[#6b7280] font-medium leading-relaxed"
            >
              {metierDescription}
            </motion.p>
          )}
        </motion.div>
        {missions.length > 0 && (
          <motion.ul
            className="group grid sm:grid-cols-2 lg:grid-cols-4 gap-6"
            initial="hidden"
            whileInView="visible"
            viewport={{
              once: true,
              margin: "-50px",
            }}
            variants={staggerContainer}
          >
            {missions.map((mission) => {
              const couleur = mission.misEnAvant ? AMBRE : accent.primary;
              return (
                // Le li porte l'animation d'apparition (motion écrit opacity/transform en inline) ;
                // la carte et l'effet de survol « isolation de groupe » sont sur le div intérieur
                <motion.li key={mission.titre} variants={fadeInUp} className="h-full">
                  <div
                    className={`h-full bg-[#FDFBF7] rounded-[2rem] p-8 border border-[#e5e7eb] transition-[scale,opacity,box-shadow] duration-300 ease-out group-hover:opacity-50 group-hover:scale-95 hover:opacity-100! hover:scale-105! hover:shadow-[0_16px_36px_rgba(17,24,39,.18)] motion-reduce:transition-none ${mission.misEnAvant ? "border-l-4" : ""}`}
                    style={
                      mission.misEnAvant
                        ? {
                          borderLeftColor: AMBRE,
                        }
                        : undefined
                    }
                  >
                    <div
                      className="w-14 h-14 rounded-2xl bg-white border border-[#e5e7eb] flex items-center justify-center mb-6"
                      style={{
                        color: couleur,
                      }}
                    >
                      <Icone nom={mission.icone} className="w-7 h-7" />
                    </div>
                    <h3 className="font-heading text-xl font-bold text-[#111827] mb-3 tracking-tight">
                      {mission.titre}
                    </h3>
                    {mission.description && (
                      <p className="text-[#6b7280] font-medium leading-relaxed">
                        {mission.description}
                      </p>
                    )}
                  </div>
                </motion.li>
              );
            })}
          </motion.ul>
        )}
        {qualitesDescription && (
          <motion.div
            className={`mt-12 bg-[#111827] text-white rounded-[2rem] p-8 lg:p-12 relative overflow-hidden ${avecPoints
              ? "grid lg:grid-cols-2 gap-10 lg:gap-14 items-center"
              : "flex flex-col md:flex-row items-start md:items-center justify-between gap-8"
              }`}
            initial={{
              opacity: 0,
              y: 20,
            }}
            whileInView={{
              opacity: 1,
              y: 0,
            }}
            viewport={{
              once: true,
            }}
          >
            <div
              className="absolute -top-24 -right-24 w-72 h-72 rounded-full blur-3xl opacity-20 pointer-events-none"
              style={{
                background: accent.primary,
              }}
            />
            <div className="relative space-y-5 max-w-2xl">
              <h3 className="font-heading text-2xl lg:text-3xl font-bold tracking-tight flex items-start gap-3">
                <LightbulbIcon
                  className="w-7 h-7 shrink-0 mt-0.5"
                  style={{
                    color: AMBRE,
                  }}
                  aria-hidden="true"
                />
                {formation.qualitesTitre ??
                  `Qualités clés d'un futur ${formation.titre}`}
              </h3>
              <p className="text-gray-300 font-medium leading-relaxed">
                {qualitesDescription}
              </p>
              {avecPoints && boutonAutoEvaluation}
            </div>
            {avecPoints ? (
              <ol className="relative space-y-3">
                {formation.qualitesPoints.map((point, index) => (
                  <li
                    key={point}
                    className="flex items-center gap-4 bg-white/5 border border-white/10 rounded-2xl p-4 lg:p-5"
                  >
                    <span
                      className="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 font-heading font-black text-lg"
                      style={{
                        color: accent.primary,
                        background: `${accent.primary}26`,
                      }}
                    >
                      {String(index + 1).padStart(2, "0")}
                    </span>
                    <span className="font-semibold leading-snug">{point}</span>
                  </li>
                ))}
              </ol>
            ) : (
              boutonAutoEvaluation
            )}
          </motion.div>
        )}
      </div>
    </section>
  );
};
