<?php

declare(strict_types=1);

namespace App\State;

use ApiPlatform\Metadata\CollectionOperationInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\ApiResource\FormationResource;
use App\Entity\Formation;
use App\Entity\FormationVolet;
use App\Repository\FormationRepository;
use Symfony\Component\Asset\Packages;

/**
 * Fournit les formations visibles sur le site (publiées ou en recrutement).
 * Une formation en brouillon n'est jamais renvoyée : le détail répond alors 404.
 *
 * @implements ProviderInterface<FormationResource>
 */
final class FormationProvider implements ProviderInterface
{
    private const STATUTS_VISIBLES = ['published', 'recruiting'];

    public function __construct(
        private readonly FormationRepository $formationRepository,
        private readonly Packages $packages,
    ) {
    }

    /**
     * @return FormationResource[]|FormationResource|null
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array|FormationResource|null
    {
        if ($operation instanceof CollectionOperationInterface) {
            return array_map($this->versRessource(...), $this->formationRepository->findAllPublished());
        }

        $formation = $this->formationRepository->findOneBySlug((string) ($uriVariables['slug'] ?? ''));

        if (null === $formation || !\in_array($formation->getStatus(), self::STATUTS_VISIBLES, true)) {
            return null;
        }

        return $this->versRessource($formation, avecDetail: true);
    }

    /**
     * Le détail n'est lu que pour une seule formation : la liste ne charge pas les volets.
     */
    private function versRessource(Formation $formation, bool $avecDetail = false): FormationResource
    {
        $logo = $formation->getLogo();

        return new FormationResource(
            slug: (string) $formation->getSlug(),
            titre: (string) $formation->getTitle(),
            descriptionCourte: $formation->getDescriptionCourte(),
            statut: $formation->getStatus(),
            logoUrl: $logo ? $this->packages->getUrl('uploads/formation-logos/'.$logo) : null,
            couleurPrincipale: $formation->getColorPrimary(),
            couleurSecondaire: $formation->getColorSecondary(),
            publieLe: $formation->getPublishedAt(),
            duree: $formation->getDuree(),
            prochaineSession: $formation->getProchaineSession(),
            modalite: $formation->getModalite(),
            pointsForts: $formation->getPointsForts(),
            heuresTotales: $formation->getHeuresTotales(),
            rythme: $formation->getRythme(),
            cout: $formation->getCout(),
            horaire: $formation->getHoraire(),
            lieu: $formation->getLieu(),
            metierDescription: $formation->getMetierDescription(),
            missions: $formation->getMissions(),
            qualitesDescription: $formation->getQualitesDescription(),
            organismeConditions: $formation->getOrganismeConditions(),
            conditions: $formation->getConditions(),
            affirmationsProfil: $formation->getAffirmationsProfil(),
            volets: $avecDetail ? array_map(fn (FormationVolet $volet): array => [
                'libelleOnglet' => (string) $volet->getLibelleOnglet(),
                'titre' => (string) $volet->getTitre(),
                'icone' => $volet->getIcone(),
                'description' => $volet->getDescription(),
                'misEnAvant' => $volet->isMisEnAvant(),
                'badge' => $volet->getBadge(),
                'elements' => $volet->getElements(),
                'matieres' => $volet->getMatieres(),
                'logiciels' => $volet->getLogiciels(),
                'imageUrl' => $volet->getImage() ? $this->packages->getUrl('uploads/formation-volets/'.$volet->getImage()) : null,
            ], $formation->getVolets()->toArray()) : [],
            titreMotsAccent: $formation->getTitreMotsAccent(),
            bandeauTitre: $formation->getBandeauTitre(),
            accroche: $formation->getAccroche(),
            bandeauTexte: $formation->getBandeauTexte(),
            metierTitre: $formation->getMetierTitre(),
            metierTitreAccent: $formation->getMetierTitreAccent(),
            qualitesTitre: $formation->getQualitesTitre(),
            qualitesPoints: $formation->getQualitesPoints(),
            programmeDescription: $formation->getProgrammeDescription(),
            autoEvaluationDescription: $formation->getAutoEvaluationDescription(),
            admissionDescription: $formation->getAdmissionDescription(),
            admissionEtapes: $formation->getAdmissionEtapes(),
            admissionNote: $formation->getAdmissionNote(),
            informations: $formation->getInformations(),
        );
    }
}
