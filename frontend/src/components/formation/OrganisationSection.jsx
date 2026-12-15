import { CalendarDaysIcon, ClockIcon, MapPinIcon } from "lucide-react";
import { motion } from "motion/react";
import { useState } from "react";
import { Link } from "react-router";
import { fadeInUp, staggerContainer } from "../../lib/animations";
import { Icone } from "../../lib/icones";

// Photo du panneau CF2M, commune à toutes les formations (fichier servi par Symfony depuis public/images/)
const IMAGE_CENTRE = "/images/centre-cf2m.jpg";

// Coordonnées du CF2M, communes à toutes les formations
const COORDONNEES = [
  {
    libelle: "Adresse",
    contenu: (
      <>
        Avenue du Parc 87–89
        <br />
        1060 Saint-Gilles
      </>
    ),
  },
  { libelle: "Transports", contenu: "Tram 81, 97 · Bus 48, 52" },
  {
    libelle: "Téléphone",
    contenu: (
      <a href="tel:+3225390360" className="underline underline-offset-4 hover:text-white">
        02 539 03 60
      </a>
    ),
  },
  {
    libelle: "E-mail",
    contenu: (
      <a href="mailto:info@cf2m.be" className="underline underline-offset-4 hover:text-white">
        info@cf2m.be
      </a>
    ),
  },
];

/** Carte « Informations & modalités » : texte simple, ou lignes détaillées avec badge (exemple : Préformation · 210 h). */
const CarteInformation = ({ info, accent }) => (
  <motion.div
    variants={fadeInUp}
    className="flex items-start gap-5 p-6 bg-white rounded-2xl border border-[#e5e7eb]"
  >
    <span
      className="w-12 h-12 rounded-xl flex items-center justify-center shrink-0"
      style={{
        color: accent.primary,
        background: `${accent.primary}1a`,
      }}
    >
      {info.icon}
    </span>
    <div className="min-w-0">
      <h3 className="font-heading text-lg font-bold text-[#111827] mb-1">
        {info.titre}
      </h3>
      {info.texte && (
        <p className="text-[#6b7280] font-medium leading-relaxed">
          {info.texte}
        </p>
      )}
      {info.details.length > 0 && (
        <dl className="space-y-2 mt-1">
          {info.details.map((detail) => (
            <div key={detail.libelle}>
              <dt className="flex flex-wrap items-center gap-2 font-bold text-[#111827]">
                {detail.libelle}
                {detail.badge && (
                  <span
                    className="text-xs font-bold px-2 py-0.5 rounded-full"
                    style={{
                      color: accent.primary,
                      background: `${accent.primary}1a`,
                    }}
                  >
                    {detail.badge}
                  </span>
                )}
              </dt>
              {detail.texte && (
                <dd className="text-[#6b7280] font-medium">{detail.texte}</dd>
              )}
            </div>
          ))}
        </dl>
      )}
    </div>
  </motion.div>
);

/** Photo du panneau CF2M ; masquée si le fichier est absent. */
const PhotoCentre = () => {
  const [disponible, setDisponible] = useState(true);
  if (!disponible) {
    return null;
  }
  return (
    <img
      src={IMAGE_CENTRE}
      alt="Mains tapant du code sur un ordinateur portable"
      loading="lazy"
      onError={() => setDisponible(false)}
      className="w-full h-48 lg:h-56 object-cover rounded-2xl"
    />
  );
};

export const OrganisationSection = ({ formation, accent }) => {
  // Cartes saisies en base si la formation en a, sinon cartes calculées
  const infosParDefaut = [
    {
      icon: <CalendarDaysIcon className="w-6 h-6" aria-hidden="true" />,
      titre: "Prochaine rentrée",
      texte:
        formation.prochaineSession &&
        `${formation.prochaineSession} (séances d'information régulières organisées au préalable).`,
      details: [],
    },
    {
      icon: <ClockIcon className="w-6 h-6" aria-hidden="true" />,
      titre: "Horaires de cours",
      texte: formation.horaire,
      details: [],
    },
    {
      icon: <MapPinIcon className="w-6 h-6" aria-hidden="true" />,
      titre: "Lieu de formation",
      texte: formation.lieu,
      details: [],
    },
  ].filter((info) => info.texte);
  const infos =
    formation.informations.length > 0
      ? formation.informations.map((info) => ({
          icon: <Icone nom={info.icone} className="w-6 h-6" />,
          titre: info.titre,
          texte: info.texte,
          details: info.details ?? [],
        }))
      : infosParDefaut;

  return (
    <section className="py-24 lg:py-32 bg-[#FDFBF7]">
      <div className="container mx-auto px-6 md:px-12">
        <div className="grid lg:grid-cols-2 gap-12 lg:gap-16 items-start">
          {infos.length > 0 && (
            <motion.div
              initial="hidden"
              whileInView="visible"
              viewport={{
                once: true,
              }}
              variants={staggerContainer}
            >
              <motion.h2
                variants={fadeInUp}
                className="font-heading text-4xl md:text-5xl font-bold text-[#111827] tracking-tight mb-10 leading-tight"
              >
                {"Informations "}
                <span
                  style={{
                    color: accent.primary,
                  }}
                >
                  & modalités
                </span>
              </motion.h2>
              <div className="space-y-4">
                {infos.map((info) => (
                  <CarteInformation key={info.titre} info={info} accent={accent} />
                ))}
              </div>
            </motion.div>
          )}
          <motion.div
            className={`bg-[#111827] text-white rounded-[2rem] p-8 lg:p-10 shadow-xl relative overflow-hidden ${infos.length === 0 ? "lg:col-span-2" : ""}`}
            initial={{
              opacity: 0,
              x: 30,
            }}
            whileInView={{
              opacity: 1,
              x: 0,
            }}
            viewport={{
              once: true,
            }}
            transition={{
              duration: 0.8,
            }}
          >
            <div className="space-y-4">
              <span
                className="text-sm font-bold uppercase tracking-widest block"
                style={{
                  color: accent.primary,
                }}
              >
                Centre de formation
              </span>
              <h2 className="font-heading text-3xl font-bold tracking-tight">
                Centre de Formation 2000 (CF2M)
              </h2>
              <p className="text-gray-300 font-medium leading-relaxed">
                Le CF2M est un centre d'insertion socioprofessionnelle (OISP)
                agréé, spécialisé dans la formation aux métiers des technologies
                de l'information, du multimédia et du numérique à Bruxelles.
              </p>
            </div>
            <div className="mt-8">
              <PhotoCentre />
            </div>
            <dl className="mt-8 pt-8 border-t border-white/10 grid sm:grid-cols-2 gap-x-8 gap-y-6">
              {COORDONNEES.map((coordonnee) => (
                <div key={coordonnee.libelle}>
                  <dt
                    className="text-xs font-bold uppercase tracking-widest mb-1"
                    style={{
                      color: accent.primary,
                    }}
                  >
                    {coordonnee.libelle}
                  </dt>
                  <dd className="text-gray-200 font-medium">
                    {coordonnee.contenu}
                  </dd>
                </div>
              ))}
            </dl>
            <Link
              to="/contact"
              className="mt-8 inline-flex items-center justify-center text-white font-semibold px-6 py-3 rounded-xl transition-opacity hover:opacity-90"
              style={{
                background: accent.primary,
              }}
            >
              Nous contacter
            </Link>
          </motion.div>
        </div>
      </div>
    </section>
  );
};
