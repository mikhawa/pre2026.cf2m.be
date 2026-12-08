<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Factory\CommentFactory;
use App\Factory\ContactMessageFactory;
use App\Factory\FormationFactory;
use App\Factory\InscriptionFactory;
use App\Factory\PageFactory;
use App\Factory\PartenaireFactory;
use App\Factory\RatingFactory;
use App\Factory\UserFactory;
use App\Factory\WorksFactory;
use App\Service\RevisionService;
use App\Service\StagiaireService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use faker\Factory as Faker;

class AppFixtures extends Fixture implements FixtureGroupInterface
{
    public function __construct(
        private readonly RevisionService $revisionService,
        private readonly StagiaireService $stagiaireService,
    ) {
    }

    public static function getGroups(): array
    {
        return ['app'];
    }

    public function load(ObjectManager $manager): void
    {
        // Initialiser Faker pour générer du contenu réaliste
        $faker = Faker::create('fr_FR');

        // ── Acteur Super administrateur de test ────────────────────────────────────────
        $usersManuel = [];
        $usersManuel[] = UserFactory::createOne([
            'email' => 'mikhawa@cf2m.be',
            'userName' => 'Mikhawa',
            'roles' => ['ROLE_SUPER_ADMIN', 'ROLE_USER', 'ROLE_ADMIN', 'ROLE_PEDAGO', 'ROLE_FORMATEUR', 'ROLE_STAGIAIRE'],
            'status' => 1,
            'plainPassword' => '123mikhawa',
        ]);
        // ── Acteur Administrateur de test ────────────────────────────────────────
        $usersManuel[] = UserFactory::createOne([
            'email' => 'thejoe@cf2m.be',
            'userName' => 'TheJoe',
            'roles' => ['ROLE_ADMIN'],
            'status' => 1,
            'plainPassword' => '123joe321',
        ]);
        // ── Acteur Administrateur Pédagogique de test ────────────────────────────────────────
        $usersManuel[] = UserFactory::createOne([
            'email' => 'thelee@cf2m.be',
            'userName' => 'TheLee',
            'roles' => ['ROLE_ADMIN', 'ROLE_PEDAGO'],
            'status' => 1,
            'plainPassword' => '123lee',
        ]);
        // ── Acteur Administrateur Pédagogique de test ────────────────────────────────────────
        $usersManuel[] = UserFactory::createOne([
            'email' => 'thenoemie@cf2m.be',
            'userName' => 'TheNoemie',
            'roles' => ['ROLE_PEDAGO'],
            'status' => 1,
            'plainPassword' => '123noemie',
        ]);
        // ── Acteur Administrateur Pédagogique et Formateur de test ──────────────
        // ──────────────────────────
        $formateurs[] = $usersManuel[] = UserFactory::createOne([
            'email' => 'therick@cf2m.be',
            'userName' => 'TheRick',
            'roles' => ['ROLE_PEDAGO', 'ROLE_FORMATEUR'],
            'status' => 1,
            'plainPassword' => '123rick',
        ]);
        // ── Acteur Administrateur Pédagogique Formateur de test ────────────────────────────────────────
        $formateurs[] = $usersManuel[] = UserFactory::createOne([
            'email' => 'piet@cf2m.be',
            'userName' => 'ThePiet',
            'roles' => ['ROLE_ADMIN', 'ROLE_PEDAGO', 'ROLE_FORMATEUR'],
            'status' => 1,
            'plainPassword' => '123piet',
        ]);
        // ── Acteur Administrateur Pédagogique Formateur de test ────────────────────────────────────────
        $formateurs[] = $usersManuel[] = UserFactory::createOne([
            'email' => 'alex@cf2m.be',
            'userName' => 'TheAlexandra',
            'roles' => ['ROLE_FORMATEUR'],
            'status' => 1,
            'plainPassword' => '123alex',
        ]);
        // ── Acteur Administrateur Pédagogique Formateur de test ────────────────────────────────────────
        $formateurs[] = $usersManuel[] = UserFactory::createOne([
            'email' => 'greg@cf2m.be',
            'userName' => 'TheGreg',
            'roles' => ['ROLE_FORMATEUR'],
            'status' => 1,
            'plainPassword' => '123greg',
        ]);
        // ── Acteur Stagiaire de test ────────────────────────────────────────
        $stagiaireDemo = $usersManuel[] = UserFactory::createOne([
            'email' => 'magib@cf2m.be',
            'userName' => 'TheMagib',
            'roles' => ['ROLE_STAGIAIRE'],
            'status' => 1,
            'plainPassword' => '123magib',
        ]);
        // ── Acteur Stagiaire de test ────────────────────────────────────────
        $usersManuel[] = UserFactory::createOne([
            'email' => 'nabil@cf2m.be',
            'userName' => 'TheNab',
            'roles' => ['ROLE_USER'],
            'status' => 1,
            'plainPassword' => '123nabil',
        ]);

        // ── Fakers Utilisateurs ────────────────────────────────────────────────
        // $admins     = UserFactory::createMany(2, ['roles' => ['ROLE_ADMIN']]);
        // $formateurs = UserFactory::createMany(15, fn () => ['roles' => ['ROLE_FORMATEUR']]);
        $stagiaires = UserFactory::createMany(30, fn () => ['roles' => ['ROLE_STAGIAIRE']]);
        $commentateurs = UserFactory::createMany(10);

        // Regrouper les utilisateurs manuels, admins et formateurs pour les associer à des formations
        // Ne plus ajouter les admins et formateurs fakers.
        $adminsAndFormateurs = [...$usersManuel/* ...$admins, ...$formateurs */];

        // Regrouper tous les utilisateurs pour les associer à des commentaires, notations, etc.
        $tousLesUsers = [...$usersManuel, /*  ...$admins, ...$formateurs, */ ...$stagiaires, ...$commentateurs];

        // ── Partenaires ─────────────────────────────────────────────────
        PartenaireFactory::createOne(['nom' => 'ACTIRIS Formation',          'url' => 'https://www.actiris.brussels/fr/citoyens/',         'active' => true]);
        PartenaireFactory::createOne(['nom' => 'Bruxelles Formation',        'url' => 'https://www.bruxellesformation.brussels/',          'active' => true]);
        PartenaireFactory::createOne(['nom' => 'Fédération Wallonie Bruxelles', 'url' => 'https://www.federation-wallonie-bruxelles.be/', 'active' => true]);
        PartenaireFactory::createOne(['nom' => 'Fond Social Européen',       'url' => 'https://fse.be/',                                  'active' => true]);
        PartenaireFactory::createMany(2);
        PartenaireFactory::createMany(2, fn () => ['active' => false]);

        // ── Pages CMS ───────────────────────────────────────────────────
        $pagesManuel = [];
        $pagesManuel[] = PageFactory::createOne([
            'title' => 'A propos de notre centre',
            'slug' => 'about',
            'content' => '<p>'.$faker->realText(300).'</p><p>'.$faker->realText(300).'</p><p>'.$faker->realText(200).'</p>',
            'status' => 'published',
            'publishedAt' => new \DateTimeImmutable('-3 month'),
        ]);
        $pagesManuel[] = PageFactory::createOne([
            'title' => 'RGPD et confidentialité',
            'slug' => 'rgpd',
            'content' => '<p>'.$faker->realText(300).'</p><p>'.$faker->realText(300).'</p><p>'.$faker->realText(200).'</p>',
            'status' => 'published',
            'publishedAt' => new \DateTimeImmutable('-2 months'),
        ]);
        $pagesManuel[] = PageFactory::createOne([
            'title' => 'Nos valeurs et notre mission',
            'slug' => 'nos-valeurs-et-notre-mission',
            'content' => '<p>'.$faker->realText(300).'</p><p>'.$faker->realText(300).'</p><p>'.$faker->realText(200).'</p>',
            'status' => 'published',
            'publishedAt' => new \DateTimeImmutable('-2 months'),
        ]);
        // les pages doivent être créées PAR le ROLE_SUPER_ADMIN
        // tant qu'on a des pages
        foreach ($pagesManuel as $page) {
            $page->addUser($usersManuel[0]);
        }

        // PageFactory::createMany(3);

        // ── Formations ──────────────────────────────────────────────────
        $formations = [];
        // AD
        $formations[] = FormationFactory::createOne([
            'title' => 'Aventure digitale',
            'slug' => 'aventure-digitale',
            'description' => $faker->realText(1200),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-3 years', '-1 year')
            ),
            'status' => 'published',
            'publishedAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-11 months', '-3 months')
            ),
            'createdBy' => $adminsAndFormateurs[array_rand($adminsAndFormateurs)],
            'colorPrimary' => '#25365f',
            'colorSecondary' => '#00589a',
        ]);
        // AM
        $formations[] = FormationFactory::createOne([
            'title' => 'Animateur.rice Digital',
            'slug' => 'animateur-multimedia',
            'description' => $faker->realText(1200),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-3 years', '-1 year')
            ),
            'status' => 'published',
            'publishedAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-11 months', '-3 months')
            ),
            'createdBy' => $adminsAndFormateurs[array_rand($adminsAndFormateurs)],
            'colorPrimary' => '#f54160',
            'colorSecondary' => '#00589a',
        ]);
        // TR
        $formations[] = FormationFactory::createOne([
            'title' => 'Technicien.ne PC & réseaux',
            'slug' => 'technicien-reseaux',
            'description' => $faker->realText(1200),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-3 years', '-1 year')
            ),
            'status' => 'published',
            'publishedAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-11 months', '-3 months')
            ),
            'createdBy' => $adminsAndFormateurs[array_rand($adminsAndFormateurs)],
            'colorPrimary' => '#6d74f4',
            'colorSecondary' => '#00589a',
        ]);
        // DD
        $formations[] = FormationFactory::createOne([
            'title' => 'Digital Designer',
            'slug' => 'digital-designer',
            'description' => $faker->realText(1200),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-3 years', '-1 year')
            ),
            'status' => 'published',
            'publishedAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-11 months', '-3 months')
            ),
            'createdBy' => $adminsAndFormateurs[array_rand($adminsAndFormateurs)],
            'colorPrimary' => '#0ca675',
            'colorSecondary' => '#00589a',
        ]);
        // Web Dev
        $formations[] = FormationFactory::createOne([
            'title' => 'Web Developer Full Stack',
            'slug' => 'developpeur-web',
            'description' => $faker->realText(1200),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-3 years', '-1 year')
            ),
            'status' => 'recruiting',
            'publishedAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-11 months', '-3 months')
            ),
            'createdBy' => $adminsAndFormateurs[array_rand($adminsAndFormateurs)],
            'colorPrimary' => '#027fc2',
            'colorSecondary' => '#00589a',
        ]);
        // Chèques TIC
        $formations[] = FormationFactory::createOne([
            'title' => 'Chèques TIC',
            'slug' => 'cheques-tic',
            'description' => $faker->realText(1200),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-3 years', '-1 year')
            ),
            'status' => 'published',
            'publishedAt' => \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-11 months', '-3 months')
            ),
            'createdBy' => $adminsAndFormateurs[array_rand($adminsAndFormateurs)],
            'colorPrimary' => '#8d5ff6',
            'colorSecondary' => '#00589a',
        ]);

        FormationFactory::createMany(2, fn () => [
            'status' => 'draft',
            'createdBy' => $adminsAndFormateurs[array_rand($adminsAndFormateurs)],
            'colorPrimary' => '#00589a',
            'colorSecondary' => '#00589a',
        ]);

        // Associer des responsables (formateurs) à chaque formation
        foreach ($formations as $formation) {
            $nbResponsables = random_int(1, 3);
            $responsables = array_slice($formateurs, 0, $nbResponsables);
            foreach ($responsables as $responsable) {
                $formation->addResponsable($responsable);
            }
            FormationsDetailFixturesData::remplir($formation);
        }
        $manager->flush();

        // ── Révisions initiales des Pages ────────────────────────────────
        // Créées explicitement car avec flush_once, les entrées page_user
        // sont insérées APRÈS le flush initial de chaque Page.
        foreach ($pagesManuel as $page) {
            $this->revisionService->createRevision($page, $usersManuel[0], true, isCreation: true);
        }
        $manager->flush();

        // ── Travaux (Works) ─────────────────────────────────────────────
        $works = [];
        foreach ($formations as $formation) {
            $nbWorks = random_int(1, 3);
            $newWorks = WorksFactory::createMany($nbWorks, fn () => [
                'createdAt' => \DateTimeImmutable::createFromMutable(
                    $faker->dateTimeBetween('-3 years', '-1 year')
                ),
                'status' => 'published',
                'publishedAt' => new \DateTimeImmutable('-2 months'),
                'formation' => $formation,
            ]);
            $works = [...$works, ...$newWorks];

            // Associer des étudiants comme auteurs du travail
            foreach ($newWorks as $work) {
                $nbAuteurs = random_int(1, 3);
                $auteurs = array_slice($stagiaires, 0, $nbAuteurs);
                foreach ($auteurs as $auteur) {
                    $work->addUser($auteur);
                }
            }
        }
        $manager->flush();

        // ── Stagiaires rattachés aux formations (FormationStagiaire) ─────
        // Un stagiaire auteur d'un Works d'une formation est considéré comme
        // inscrit à cette formation, plus quelques stagiaires supplémentaires
        // par formation pour simuler des inscrits n'ayant pas encore de travail.
        foreach ($formations as $formation) {
            $membres = [];
            foreach ($formation->getWorks() as $work) {
                foreach ($work->getUsers() as $auteur) {
                    $membres[$auteur->getId()] = $auteur;
                }
            }

            $nbSupplementaires = random_int(2, 5);
            foreach (array_slice($stagiaires, 0, $nbSupplementaires) as $supplementaire) {
                $membres[$supplementaire->getId()] = $supplementaire;
            }

            $responsable = $formation->getResponsables()->first();
            $addedBy = false !== $responsable ? $responsable : $usersManuel[0];

            foreach ($membres as $membre) {
                $this->stagiaireService->ajouterStagiaire($formation, $membre, $addedBy);
            }
        }

        // Stagiaire de démonstration explicitement rattaché à la première formation
        $this->stagiaireService->ajouterStagiaire($formations[0], $stagiaireDemo, $usersManuel[0]);

        // ── Révisions initiales des Works ────────────────────────────────
        // Créées explicitement pour la même raison que les Pages.
        foreach ($works as $work) {
            $firstUser = $work->getUsers()->first();
            if ($firstUser) {
                $this->revisionService->createRevision($work, $firstUser, true, isCreation: true);
            }
        }
        $manager->flush();

        // ── Commentaires ────────────────────────────────────────────────
        foreach (array_slice($works, 0, 20) as $work) {
            $nbComments = random_int(1, 4);
            CommentFactory::createMany($nbComments, fn () => [
                'works' => $work,
                'user' => $tousLesUsers[array_rand($tousLesUsers)],
                'approved' => (bool) random_int(0, 1),
            ]);
        }

        // ── Notations (Ratings) ─────────────────────────────────────────
        foreach (array_slice($works, 0, 15) as $work) {
            $nbRatings = random_int(1, 5);
            for ($i = 0; $i < $nbRatings; ++$i) {
                $rating = RatingFactory::createOne([
                    'user' => $commentateurs[array_rand($commentateurs)],
                    'value' => random_int(1, 5),
                ]);
                $rating->addWork($work);
            }
        }
        $manager->flush();

        // ── Inscriptions ────────────────────────────────────────────────
        foreach (array_slice($formations, 0, 6) as $formation) {
            $nbInscriptions = random_int(3, 8);
            InscriptionFactory::createMany((int) ($nbInscriptions * 0.6), fn () => [
                'formation' => $formation,
                'treat' => true,
                'treatAt' => new \DateTimeImmutable(sprintf('-%d days', random_int(1, 90))),
            ]);
            InscriptionFactory::createMany((int) ceil($nbInscriptions * 0.4), fn () => [
                'formation' => $formation,
                'treat' => false,
                'treatAt' => null,
            ]);
        }

        // ── Messages de contact ─────────────────────────────────────────
        ContactMessageFactory::createMany(8);
        ContactMessageFactory::createMany(4, fn () => ['read' => true]);

        $manager->flush();
    }
}
