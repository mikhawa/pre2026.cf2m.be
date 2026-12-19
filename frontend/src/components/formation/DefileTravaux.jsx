// À remplacer par les travaux des stagiaires (noms d'auteurs fictifs en attendant)
const TRAVAUX_PROVISOIRES = [
  {
    src: "https://images.unsplash.com/photo-1716471330459-063b3baf247e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=600",
    alt: "Nuancier de couleurs pour l'impression",
    auteur: "Sarah Martin",
  },
  {
    src: "https://images.unsplash.com/photo-1529119835860-ce3d90485424?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=600",
    alt: "Portfolio de supports graphiques imprimés",
    auteur: "Yassine El Amrani",
  },
  {
    src: "https://images.unsplash.com/photo-1626785773579-c50bd69824c8?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=600",
    alt: "Échantillons de couleurs Pantone",
    auteur: "Léa Dubois",
  },
  {
    src: "https://images.unsplash.com/photo-1658863025658-4a259cc68fc9?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=600",
    alt: "Mise en page typographique de magazine",
    auteur: "Thomas Janssens",
  },
  {
    src: "https://images.unsplash.com/photo-1616423640778-28d1b53229bd?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=600",
    alt: "Machine d'impression",
    auteur: "Amina Diallo",
  },
  {
    src: "https://images.unsplash.com/photo-1693031630177-b897fb9d7154?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=600",
    alt: "Impression d'une affiche grand format",
    auteur: "Lucas Peeters",
  },
];

const ListeTravaux = ({ images }) => (
  <div className="flex flex-col gap-4 pb-4">
    {images.map((image) => (
      <div
        key={image.src}
        // className="rounded-2xl overflow-hidden shadow-lg bg-[#f3f4f6]"
        className="relative rounded-2xl overflow-hidden"
      >
        <img
          src={image.src}
          alt={image.alt}
          loading="lazy"
          className="w-full aspect-[4/3] object-cover"
        />
        {/* Nom du stagiaire auteur du travail, sur un dégradé sombre pour rester lisible */}
        {image.auteur && (
          <span className="absolute inset-x-0 bottom-0 px-4 pt-10 pb-3 text-sm font-bold tracking-wide text-white bg-[linear-gradient(to_top,rgba(17,24,39,.85),transparent)]">
            {image.auteur}
          </span>
        )}
      </div>
    ))}
  </div>
);

/**
 * Ruban d'images qui monte en boucle (décoratif).
 * La liste est rendue deux fois : la translation de -50 % ramène
 * exactement au point de départ, sans saut visible.
 */
export const DefileTravaux = ({ images = TRAVAUX_PROVISOIRES, className = "" }) => (
  <div
    aria-hidden="true"
    className={`overflow-hidden [mask-image:linear-gradient(to_bottom,transparent,black_15%,black_85%,transparent)] ${className}`}
  >
    <div className="flex flex-col animate-defile-vertical hover:[animation-play-state:paused] motion-reduce:animate-none">
      <ListeTravaux images={images} />
      <ListeTravaux images={images} />
    </div>
  </div>
);
