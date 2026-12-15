import {
  CalendarIcon,
  CircleCheckBigIcon,
  ClockIcon,
  CodeIcon,
  MessageSquareIcon,
  MousePointer2Icon,
  PaintbrushIcon,
  ServerIcon,
} from "lucide-react";
import { motion } from "motion/react";
import { Link } from "react-router";
import { listerFormations } from "../../api/formations";
import { useApi } from "../../hooks/useApi";
import { fadeInUp, staggerContainer } from "../../lib/animations";
import { ACCENT_PAR_DEFAUT, estEnRecrutement } from "../../lib/formation";

// Icône par formation ; une formation sans icône affiche son logo ou son initiale
const ICONES = {
  "developpeur-web": CodeIcon,
  "digital-designer": PaintbrushIcon,
  "technicien-reseaux": ServerIcon,
  "animateur-multimedia": MessageSquareIcon,
  "cheques-tic": CircleCheckBigIcon,
  "aventure-digitale": MousePointer2Icon,
};

export const FormationsSection = ({ onNotify, onInfoSession }) => {
  // Formations visibles (publiées ou en recrutement), déjà triées par l'API
  const { donnees, erreur } = useApi((signal) => listerFormations({ signal }), []);
  const formations = donnees ?? [];
  return (
    <section
      id="formations"
      className="py-24 lg:py-32 bg-[#111827] text-white overflow-hidden relative"
    >
      <div className="absolute bottom-0 right-0 w-[600px] h-[600px] bg-[#016baf] rounded-full blur-[150px] opacity-20 translate-y-1/2 translate-x-1/4 pointer-events-none" />
      <div className="container mx-auto px-6 md:px-12 relative z-10">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-end gap-8 mb-16">
          <motion.div
            initial="hidden"
            whileInView="visible"
            viewport={{
              once: true,
            }}
            variants={fadeInUp}
            className="max-w-2xl"
          >
            <h2 className="font-heading text-4xl md:text-5xl font-bold tracking-tight mb-6 leading-tight">
              Trouvez la formation
              <br />
              <span className="text-[#059669]">qui vous correspond.</span>
            </h2>
            <p className="text-gray-400 text-lg max-w-xl">
              Nos programmes sont gratuits et conçus pour répondre aux réalités
              du marché de l'emploi bruxellois.
            </p>
          </motion.div>
        </div>
        <motion.div
          className="grid md:grid-cols-2 lg:grid-cols-3 gap-6"
          initial="hidden"
          whileInView="visible"
          viewport={{
            once: true,
            margin: "-50px",
          }}
          variants={staggerContainer}
        >
          {formations.map((formation) => {
            const couleur = formation.couleurPrincipale ?? ACCENT_PAR_DEFAUT;
            const enRecrutement = estEnRecrutement(formation);
            const Icone = ICONES[formation.slug];
            const infos = [
              formation.prochaineSession && {
                icone: CalendarIcon,
                texte: `Prochaine session : ${formation.prochaineSession}`,
              },
              formation.duree && { icone: ClockIcon, texte: formation.duree },
            ].filter(Boolean);
            return (
              <motion.div key={formation.slug} variants={fadeInUp}>
                <Link
                  to={`/formations/${formation.slug}`}
                  className="block bg-white rounded-3xl h-full transition-all duration-300 group relative overflow-hidden flex flex-col hover:shadow-xl hover:-translate-y-1"
                  style={{ "--couleur-formation": couleur }}
                >
                  {/* Bandeau dans la couleur de la formation, éclaircie vers la droite */}
                  <div
                    className="px-8 pt-7 pb-10 relative"
                    style={{
                      background: `linear-gradient(to right, ${couleur}, ${couleur}bf)`,
                    }}
                  >
                    <div className="flex justify-between items-start">
                      <div className="text-[11px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider bg-white/20 text-white backdrop-blur-sm">
                        {enRecrutement ? "Recrutement en cours" : "Session à venir"}
                      </div>
                    </div>
                    <div
                      className="absolute -bottom-7 right-6 w-14 h-14 bg-white rounded-2xl shadow-lg flex items-center justify-center font-heading text-2xl font-bold group-hover:scale-110 transition-transform duration-300"
                      style={{ color: couleur }}
                    >
                      {Icone ? (
                        <Icone className="w-8 h-8" />
                      ) : formation.logoUrl ? (
                        <img src={formation.logoUrl} alt="" className="w-8 h-8 object-contain" />
                      ) : (
                        formation.titre.charAt(0)
                      )}
                    </div>
                  </div>
                  <div className="px-8 pt-10 pb-8 flex flex-col flex-1">
                    <h3 className="font-heading text-2xl font-bold text-[#111827] mb-3 group-hover:text-(--couleur-formation) transition-colors">
                      {formation.titre}
                    </h3>
                    {formation.descriptionCourte && (
                      <p className="text-[#6b7280] font-medium mb-8 leading-relaxed line-clamp-3">
                        {formation.descriptionCourte}
                      </p>
                    )}
                    <div className="mt-auto pt-5 border-t border-gray-100 flex flex-col gap-4">
                      {infos.length > 0 && (
                        <div className="space-y-2">
                          {infos.map(({ icone: IconeInfo, texte }) => (
                            <div
                              key={texte}
                              className="text-sm text-[#4b5563] font-medium flex items-center gap-2"
                            >
                              <IconeInfo className="w-4 h-4 text-[#9ca3af]" />
                              {texte}
                            </div>
                          ))}
                        </div>
                      )}
                      <span className="w-full bg-[#111827] group-hover:bg-(--couleur-formation) text-white py-3 rounded-xl font-semibold flex justify-center items-center gap-2 transition-colors">
                        En savoir plus
                      </span>
                      {enRecrutement ? (
                        <button
                          className="w-full text-center text-sm font-semibold py-1 hover:underline"
                          style={{ color: couleur }}
                          onClick={(e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            onInfoSession();
                          }}
                        >
                          Prochaine étape : séance d'info
                        </button>
                      ) : (
                        <button
                          className="w-full text-center text-[#6b7280] text-sm font-semibold py-1 hover:underline"
                          onClick={(e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            onNotify();
                          }}
                        >
                          Être prévenu·e
                        </button>
                      )}
                    </div>
                  </div>
                </Link>
              </motion.div>
            );
          })}
        </motion.div>
        {erreur && (
          <p className="text-gray-400 text-center">
            Les formations n'ont pas pu être chargées. Veuillez réessayer plus tard.
          </p>
        )}
      </div>
    </section>
  );
};
