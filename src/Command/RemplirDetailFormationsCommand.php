<?php

declare(strict_types=1);

namespace App\Command;

use App\DataFixtures\FormationsDetailFixturesData;
use App\Repository\FormationRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Applique le contenu rédigé des pages détail (FormationsDetailFixturesData) aux formations déjà en base,
 * sans recharger les fixtures. Les volets existants de ces formations sont remplacés.
 * Applique aussi titre, statut, description, logo, auteur et responsables lorsqu'ils sont renseignés.
 */
#[AsCommand(
    name: 'app:formations:remplir-detail',
    description: 'Remplit le contenu de la page détail des formations rédigées dans FormationsDetailFixturesData',
)]
class RemplirDetailFormationsCommand extends Command
{
    public function __construct(
        private readonly FormationRepository $formationRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly UserRepository $userRepository,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $dossierProjet,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('slug', InputArgument::OPTIONAL, 'Slug d\'une seule formation (par défaut : toutes les formations rédigées)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $slug = $input->getArgument('slug');
        $slugs = null === $slug ? array_keys(FormationsDetailFixturesData::FORMATIONS) : [$slug];

        foreach ($slugs as $slugFormation) {
            if (!isset(FormationsDetailFixturesData::FORMATIONS[$slugFormation])) {
                $io->error(sprintf('Aucun contenu rédigé pour « %s ».', $slugFormation));

                return Command::FAILURE;
            }

            $formation = $this->formationRepository->findOneBy(['slug' => $slugFormation]);
            if (null === $formation) {
                $io->warning(sprintf('Formation « %s » absente de la base : ignorée.', $slugFormation));
                continue;
            }

            $avertissements = FormationsDetailFixturesData::remplir($formation, $this->userRepository, $this->dossierProjet);
            foreach ($avertissements as $avertissement) {
                $io->warning($avertissement);
            }
            $io->writeln(sprintf('Contenu appliqué à « %s ».', $formation->getTitle()));
        }

        $this->entityManager->flush();
        $io->success('Terminé.');

        return Command::SUCCESS;
    }
}
