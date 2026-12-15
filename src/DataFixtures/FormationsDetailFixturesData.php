<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Formation;
use App\Entity\FormationVolet;
use App\Repository\UserRepository;

/**
 * Contenu réel des pages détail (textes validés de la maquette HTML), indexé par slug BDD.
 * Utilisé par les fixtures de dev (AppFixtures) et de production (ProdFixtures).
 * Formations rédigées : Aventure Digitale, Animateur.rice Digital, Technicien PC & Réseaux, Digital Designer et Web Developer Full Stack ; les autres restent sans contenu détaillé.
 * Couleurs principale et secondaire incluses (colorPrimary / colorSecondary, format #rrggbb).
 * Champs de base également gérés : titre, statut, description (HTML), logo (fichier de assets/images/formations/),
 * creePar (email de l'auteur) et responsables (liste d'emails). Une valeur null laisse la base inchangée.
 * Icônes : noms d'icônes lucide.
 */
final class FormationsDetailFixturesData
{
    /** Dossier source des logos, relatif à la racine du projet */
    private const DOSSIER_LOGOS_SOURCE = '/assets/images/formations/';

    /** Dossier de destination des logos (mapping VichUploader formation_logo) */
    private const DOSSIER_LOGOS_UPLOAD = '/public/uploads/formation-logos/';

    /**
     * Renseigne le contenu de la page détail d'une formation, si ce contenu est rédigé.
     * Les volets existants sont remplacés.
     * Auteur et responsables ne sont appliqués que si le dépôt des utilisateurs est fourni,
     * le logo que si le dossier du projet est fourni.
     *
     * @return list<string> avertissements (utilisateur ou logo introuvable…)
     */
    public static function remplir(Formation $formation, ?UserRepository $utilisateurs = null, ?string $dossierProjet = null): array
    {
        $detail = self::FORMATIONS[$formation->getSlug()] ?? null;

        if (null === $detail) {
            return [];
        }

        $avertissements = [];

        $formation->setDescriptionCourte($detail['descriptionCourte'])
            ->setProchaineSession($detail['prochaineSession'])
            ->setModalite($detail['modalite'])
            ->setPointsForts($detail['pointsForts'])
            ->setDuree($detail['duree'])
            ->setHeuresTotales($detail['heuresTotales'])
            ->setRythme($detail['rythme'])
            ->setCout($detail['cout'])
            ->setHoraire($detail['horaire'])
            ->setLieu($detail['lieu'])
            ->setMetierDescription($detail['metierDescription'])
            ->setMissions($detail['missions'])
            ->setQualitesDescription($detail['qualitesDescription'])
            ->setOrganismeConditions($detail['organismeConditions'])
            ->setConditions($detail['conditions'])
            ->setAffirmationsProfil($detail['affirmationsProfil'])
            ->setTitreMotsAccent($detail['titreMotsAccent'] ?? null)
            ->setBandeauTitre($detail['bandeauTitre'] ?? null)
            ->setAccroche($detail['accroche'] ?? null)
            ->setBandeauTexte($detail['bandeauTexte'] ?? null)
            ->setMetierTitre($detail['metierTitre'] ?? null)
            ->setMetierTitreAccent($detail['metierTitreAccent'] ?? null)
            ->setQualitesTitre($detail['qualitesTitre'] ?? null)
            ->setQualitesPoints($detail['qualitesPoints'] ?? [])
            ->setProgrammeDescription($detail['programmeDescription'] ?? null)
            ->setAutoEvaluationDescription($detail['autoEvaluationDescription'] ?? null)
            ->setAdmissionDescription($detail['admissionDescription'] ?? null)
            ->setAdmissionEtapes($detail['admissionEtapes'] ?? [])
            ->setAdmissionNote($detail['admissionNote'] ?? null)
            ->setInformations($detail['informations'] ?? [])
        ;

        // Couleurs de la formation : appliquées seulement si elles sont renseignées
        if (isset($detail['colorPrimary'])) {
            $formation->setColorPrimary($detail['colorPrimary']);
        }
        if (isset($detail['colorSecondary'])) {
            $formation->setColorSecondary($detail['colorSecondary']);
        }

        // Champs de base : une valeur null laisse la base inchangée
        if (isset($detail['titre'])) {
            $formation->setTitle($detail['titre']);
        }
        if (isset($detail['description'])) {
            $formation->setDescription($detail['description']);
        }
        if (isset($detail['statut'])) {
            $formation->setStatus($detail['statut']);
            if (\in_array($detail['statut'], ['published', 'recruiting'], true) && null === $formation->getPublishedAt()) {
                $formation->setPublishedAt(new \DateTimeImmutable());
            }
        }
        array_push($avertissements, ...self::appliquerUtilisateurs($formation, $detail, $utilisateurs));
        array_push($avertissements, ...self::appliquerLogo($formation, $detail, $dossierProjet));

        foreach ($formation->getVolets()->toArray() as $volet) {
            $formation->removeVolet($volet);
        }

        foreach ($detail['volets'] as $position => $volet) {
            $formation->addVolet((new FormationVolet())
                ->setPosition($position + 1)
                ->setLibelleOnglet($volet['libelleOnglet'])
                ->setTitre($volet['titre'])
                ->setIcone($volet['icone'])
                ->setDescription($volet['description'])
                ->setMisEnAvant($volet['misEnAvant'])
                ->setBadge($volet['badge'])
                ->setElements($volet['elements'])
                ->setMatieres($volet['matieres'] ?? [])
                ->setLogiciels($volet['logiciels'] ?? [])
            );
        }

        return $avertissements;
    }

    /**
     * Auteur (creePar) et responsables, désignés par email.
     *
     * @param array<string, mixed> $detail
     *
     * @return list<string>
     */
    private static function appliquerUtilisateurs(Formation $formation, array $detail, ?UserRepository $utilisateurs): array
    {
        $avertissements = [];
        $creePar = $detail['creePar'] ?? null;
        $responsables = $detail['responsables'] ?? null;

        if (null === $creePar && null === $responsables) {
            return [];
        }
        if (null === $utilisateurs) {
            return [sprintf('« %s » : auteur et responsables non appliqués (dépôt des utilisateurs non fourni).', $formation->getSlug())];
        }

        if (null !== $creePar) {
            $auteur = $utilisateurs->findOneBy(['email' => $creePar]);
            if (null === $auteur) {
                $avertissements[] = sprintf('« %s » : auteur %s introuvable, non modifié.', $formation->getSlug(), $creePar);
            } else {
                $formation->setCreatedBy($auteur);
            }
        }

        if (null !== $responsables) {
            $nouveaux = [];
            foreach ($responsables as $email) {
                $utilisateur = $utilisateurs->findOneBy(['email' => $email]);
                if (null === $utilisateur) {
                    $avertissements[] = sprintf('« %s » : responsable %s introuvable, ignoré.', $formation->getSlug(), $email);
                    continue;
                }
                $nouveaux[] = $utilisateur;
            }
            foreach ($formation->getResponsables()->toArray() as $actuel) {
                if (!\in_array($actuel, $nouveaux, true)) {
                    $formation->removeResponsable($actuel);
                }
            }
            foreach ($nouveaux as $utilisateur) {
                $formation->addResponsable($utilisateur);
            }
        }

        return $avertissements;
    }

    /**
     * Copie le logo depuis assets/images/formations/ vers le dossier d'upload, sans écraser un fichier existant.
     *
     * @param array<string, mixed> $detail
     *
     * @return list<string>
     */
    private static function appliquerLogo(Formation $formation, array $detail, ?string $dossierProjet): array
    {
        $logo = $detail['logo'] ?? null;
        if (null === $logo) {
            return [];
        }
        if (null === $dossierProjet) {
            return [sprintf('« %s » : logo non appliqué (dossier du projet non fourni).', $formation->getSlug())];
        }

        $source = $dossierProjet.self::DOSSIER_LOGOS_SOURCE.$logo;
        if (!is_file($source)) {
            return [sprintf('« %s » : logo %s introuvable dans assets/images/formations/.', $formation->getSlug(), $logo)];
        }

        $destination = $dossierProjet.self::DOSSIER_LOGOS_UPLOAD.$logo;
        if (!is_file($destination)) {
            if (!is_dir(\dirname($destination))) {
                mkdir(\dirname($destination), 0775, true);
            }
            copy($source, $destination);
        }
        $formation->setLogo($logo);

        return [];
    }

    public const FORMATIONS = [
        'aventure-digitale' => [
            'titre' => 'Aventure digitale',
            'statut' => 'published',
            'description' => null,
            'logo' => null,
            'creePar' => null,
            'responsables' => null,
            'colorPrimary' => '#00a099',
            'colorSecondary' => '#00589a',
            'accroche' => 'Huit semaines pour découvrir les métiers du numérique et choisir le vôtre.',
            'descriptionCourte' => 'Vous avez envie de travailler dans le numérique, le web ou l’informatique, mais vous ne savez pas encore quel métier choisir ? Aventure Digitale (Approche des métiers du numérique et du web) est un parcours de détermination de 8 semaines. Vous testez plusieurs métiers en pratique, vous renforcez vos bases et vous construisez un projet professionnel solide avant d’entrer en formation qualifiante.',
            'prochaineSession' => '4 janvier 2027',
            'modalite' => 'Bruxelles',
            'duree' => '8 semaines',
            'heuresTotales' => null,
            'rythme' => 'En journée (9 h - 16 h 30)',
            'cout' => 'Gratuit',
            'horaire' => 'En journée, de 9 h à 16 h 30',
            'lieu' => 'CF2M, avenue du Parc 87–89, 1060 Saint-Gilles (Bruxelles)',
            'metierDescription' => 'Aventure Digitale vous fait toucher du doigt les principaux métiers du numérique et du web, et vous donne les bases en français, arithmétique et logique pour entrer ensuite en formation qualifiante.',
            'qualitesDescription' => 'Pas besoin d’avoir déjà un projet précis ni de connaître l’informatique. Ce parcours est fait pour celles et ceux qui veulent s’orienter vers le numérique et le web : vous avancez en groupe, vous essayez, et vous repartez avec une idée claire du métier qui vous correspond. « Change d’orientation, change de vie, change le monde. »',
            'organismeConditions' => 'Actiris',
            'bandeauTitre' => 'Recrutements en cours.',
            'bandeauTexte' => 'Les inscriptions pour la session du 4 janvier 2027 sont ouvertes. Envoyez votre candidature et inscrivez-vous à une séance d’information pour découvrir le parcours.',
            'metierTitre' => 'Qu’allez-vous',
            'metierTitreAccent' => 'découvrir et apprendre ?',
            'qualitesTitre' => 'Votre curiosité est votre meilleur point de départ',
            'programmeDescription' => 'En 8 semaines, de 9 h à 16 h 30, vous passez par les grandes familles de métiers du numérique, vous consolidez vos bases et vous terminez avec un projet professionnel et un plan de formation concrets.',
            'autoEvaluationDescription' => 'Vous n’avez pas besoin de savoir déjà quel métier vous voulez faire : c’est justement le but du parcours. Ce questionnaire sert à réfléchir, pas à vous sélectionner.',
            'admissionDescription' => 'Le parcours s’adresse aux personnes de 18 ans ou plus, inscrites comme chercheuses d’emploi chez Actiris et sans diplôme de l’enseignement supérieur. Les personnes titulaires du CESS ne sont pas prioritaires. Les conditions d’entrée sont vérifiées lors de la candidature.',
            'admissionNote' => 'Recrutements en cours pour la session du 4 janvier 2027. Contact : 02 541 84 57 ou 0497 06 58 55.',
            'pointsForts' => [
                ['icone' => 'Target', 'libelle' => 'Vous découvrez', 'valeur' => 'Les métiers du numérique et du web'],
                ['icone' => 'Rocket', 'libelle' => 'Vous construisez', 'valeur' => 'Votre projet et votre suite de formation'],
            ],
            'missions' => [
                ['icone' => 'Target', 'titre' => 'Explorer les métiers du numérique', 'description' => 'Comprendre ce que font concrètement un technicien, un développeur web ou un designer, et ce que chaque métier demande.', 'misEnAvant' => false],
                ['icone' => 'Cpu', 'titre' => 'Monter et démonter un PC', 'description' => 'S’initier à l’informatique en ouvrant une machine, en reconnaissant ses composants et en la remontant.', 'misEnAvant' => false],
                ['icone' => 'Code', 'titre' => 'Coder vos premières pages web', 'description' => 'Découvrir la logique de programmation et créer des pages simples en HTML et CSS.', 'misEnAvant' => false],
                ['icone' => 'PenTool', 'titre' => 'Créer des visuels', 'description' => 'Aborder la communication digitale avec Photoshop et Illustrator : retoucher une image, composer un visuel.', 'misEnAvant' => false],
                ['icone' => 'Video', 'titre' => 'S’initier à la vidéo', 'description' => 'Découvrir la vidéographie : filmer, choisir ses plans et raconter une idée en images.', 'misEnAvant' => false],
                ['icone' => 'Monitor', 'titre' => 'Utiliser les outils bureautiques', 'description' => 'Rechercher l’information sur Internet, gérer ses e-mails et travailler avec Word, PowerPoint et Excel.', 'misEnAvant' => false],
                ['icone' => 'Hash', 'titre' => 'Renforcer français, calcul et logique', 'description' => 'Communiquer à l’oral et à l’écrit, et vous préparer aux tests d’entrée des formations qualifiantes.', 'misEnAvant' => false],
                ['icone' => 'Sparkles', 'titre' => 'Construire votre projet professionnel', 'description' => 'Gérer un projet, rencontrer des professionnels, visiter des centres de formation et préparer la suite de votre parcours.', 'misEnAvant' => false],
            ],
            'conditions' => [
                ['titre' => 'Demandeur d’emploi inscrit', 'detail' => 'Obligatoirement chez Actiris'],
                ['titre' => 'Diplôme', 'detail' => 'Sans diplôme de l’enseignement supérieur (titulaires du CESS non prioritaires)'],
                ['titre' => 'Âge minimal', 'detail' => 'Avoir au moins 18 ans'],
            ],
            'affirmationsProfil' => [
                'Le numérique, le web ou l’informatique m’attirent, mais je ne sais pas encore quel métier choisir.',
                'J’ai envie d’essayer plusieurs choses : monter un PC, coder une page web, créer un visuel ou une vidéo.',
                'Je veux renforcer mon français, mon calcul et ma logique pour réussir les tests d’entrée d’une formation.',
                'J’aime travailler en équipe et découvrir de nouvelles personnes et de nouveaux lieux.',
                'Je peux m’investir dans un parcours de 8 semaines en journée, de 9 h à 16 h 30.',
            ],
            'qualitesPoints' => [
                'Être curieux·se de découvrir le monde de l’informatique',
                'Savoir travailler en équipe',
                'Avoir envie de faire évoluer son projet',
            ],
            'admissionEtapes' => [
                ['titre' => 'Candidature', 'description' => 'Envoyez votre candidature et inscrivez-vous à une séance d’information.'],
                ['titre' => 'Séance d’information', 'description' => 'Une heure pour découvrir le parcours, son organisation et poser toutes vos questions.'],
                ['titre' => 'Entretien individuel', 'description' => 'Trente minutes pour échanger sur vos attentes et vos projets.'],
                ['titre' => 'Confirmation & démarrage', 'description' => 'Validation de votre inscription et début du parcours le 4 janvier 2027.'],
            ],
            'informations' => [
                ['icone' => 'CalendarDays', 'titre' => 'Session · à partir du 4 janvier 2027', 'texte' => 'Un parcours de détermination de 8 semaines pour découvrir les métiers du numérique et du web et préparer votre entrée en formation qualifiante.'],
                ['icone' => 'Clock', 'titre' => 'Horaires', 'texte' => 'En journée, de 9 h à 16 h 30.'],
                ['icone' => 'Rocket', 'titre' => 'Et après le parcours ?', 'texte' => 'Vous repartez avec un projet professionnel et un plan de formation. Vous pouvez ensuite viser une formation qualifiante, par exemple au CF2M : Technicien(ne) PC & Réseaux, Web Developer ou Digital Designer.'],
            ],
            'volets' => [
                [
                    'libelleOnglet' => 'Informatique & web',
                    'titre' => 'Du PC à la page web',
                    'icone' => 'Cpu',
                    'description' => 'Vous commencez par l’intérieur de la machine, puis vous passez à l’écran : deux portes d’entrée vers les métiers techniques et le développement web.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Ouvrir et remonter un PC', 'description' => 'Reconnaître les composants, démonter une machine et la remonter pour comprendre comment elle fonctionne.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Prendre en main l’ordinateur', 'description' => 'Se repérer dans le système, organiser ses fichiers et adopter les bons réflexes au quotidien.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Penser comme un développeur', 'description' => 'Découvrir la logique de programmation : décomposer un problème et donner des instructions claires.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Créer une première page web', 'description' => 'Écrire du HTML pour structurer une page et du CSS pour la mettre en forme.'],
                    ],
                    'matieres' => [
                        'Initiation informatique',
                        'Découverte montage / démontage PC',
                        'Découverte Web : logique',
                        'Coding HTML et CSS',
                    ],
                    'logiciels' => [
                        ['nom' => 'Windows', 'description' => 'Prise en main du poste de travail et organisation des fichiers.'],
                        ['nom' => 'HTML et CSS', 'description' => 'Premières pages web, structure et mise en forme.'],
                        ['nom' => 'Éditeur de code (VS Code…)', 'description' => 'Écrire et tester son code ; outil précis à valider.'],
                        ['nom' => 'Navigateur web', 'description' => 'Afficher et vérifier ses pages, consulter la documentation.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Création numérique',
                    'titre' => 'Image, communication et vidéo',
                    'icone' => 'Palette',
                    'description' => 'Vous explorez le côté créatif du numérique : composer un visuel, retoucher une photo et raconter une idée en vidéo.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Retoucher une image', 'description' => 'Recadrer, corriger et améliorer une photo avec Photoshop.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Dessiner un visuel', 'description' => 'Créer un logo ou une affiche simple avec Illustrator.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Comprendre la communication digitale', 'description' => 'Découvrir comment une marque communique en ligne et les métiers qui y travaillent.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Tourner une courte vidéo', 'description' => 'S’initier à la vidéographie : cadrage, prise de vue et premiers montages.'],
                    ],
                    'matieres' => [
                        'Découverte Communication Digitale',
                        'Découverte vidéographie',
                    ],
                    'logiciels' => [
                        ['nom' => 'Adobe Photoshop', 'description' => 'Retouche et composition d’images.'],
                        ['nom' => 'Adobe Illustrator', 'description' => 'Création de visuels vectoriels simples.'],
                        ['nom' => 'Logiciel de montage vidéo', 'description' => 'Premiers montages ; logiciel précis à valider.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Bureautique & recherche',
                    'titre' => 'Les outils de tous les métiers du numérique',
                    'icone' => 'Laptop',
                    'description' => 'Quel que soit le métier choisi, vous aurez besoin de chercher l’information, de communiquer par écrit et de présenter votre travail.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Rechercher l’information', 'description' => 'Utiliser Internet efficacement, trier les sources et garder une trace de ses recherches.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Communiquer par e-mail', 'description' => 'Rédiger, envoyer et organiser ses messages dans un cadre professionnel.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Rédiger et présenter', 'description' => 'Mettre en page un document avec Word et préparer une présentation claire avec PowerPoint.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Organiser des données', 'description' => 'Créer un tableau simple dans Excel, calculer et présenter des chiffres.'],
                    ],
                    'matieres' => [
                        'Recherche documentaire Internet',
                        'Messagerie électronique',
                        'Word',
                        'PowerPoint',
                        'Excel',
                    ],
                    'logiciels' => [
                        ['nom' => 'Word', 'description' => 'Rédaction et mise en page de documents.'],
                        ['nom' => 'PowerPoint', 'description' => 'Présentations orales appuyées sur des diapositives.'],
                        ['nom' => 'Excel', 'description' => 'Tableaux, calculs simples et graphiques.'],
                        ['nom' => 'Navigateur et messagerie', 'description' => 'Recherche documentaire et e-mails professionnels.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Français & logique',
                    'titre' => 'Consolider vos bases pour la suite',
                    'icone' => 'BookOpen',
                    'description' => 'Ces cours vous préparent directement aux tests d’entrée des formations qualifiantes du numérique et du web.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'S’exprimer à l’oral', 'description' => 'Présenter son projet, prendre la parole en groupe et argumenter avec assurance.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Écrire en contexte professionnel', 'description' => 'Rédiger des messages, un CV ou une lettre dans un français clair et correct.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Arithmétique appliquée', 'description' => 'Revoir les calculs utiles au quotidien et dans les métiers du numérique.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Logique et préparation aux tests', 'description' => 'S’entraîner aux exercices de logique et aux tests d’entrée en formation qualifiante.'],
                    ],
                    'matieres' => [
                        'Français : expression orale et écrite',
                        'Arithmétique appliquée',
                        'Logique',
                        'Préparation aux tests d’entrée en formation qualifiante',
                    ],
                    'logiciels' => [
                        ['nom' => 'Exercices sur papier et en ligne', 'description' => 'Entraînement régulier en français, calcul et logique.'],
                        ['nom' => 'Tests d’entraînement', 'description' => 'Mises en situation proches des tests d’entrée réels.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Projet & orientation',
                    'titre' => 'Choisir votre métier et préparer la suite',
                    'icone' => 'Target',
                    'description' => 'Tout au long des 8 semaines, vous construisez votre projet professionnel et vous préparez concrètement les étapes de votre parcours de formation.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Gérer un projet', 'description' => 'Planifier, se répartir les tâches en équipe et mener un projet jusqu’au bout.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'S’orienter', 'description' => 'Faire le point sur vos envies, vos atouts et les métiers qui vous correspondent.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Visiter et rencontrer', 'description' => 'Visiter des centres de formation et des entreprises pour voir les métiers sur le terrain.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préparer votre parcours', 'description' => 'Choisir une formation qualifiante et préparer votre candidature.'],
                    ],
                    'matieres' => [
                        'Gestion de projet',
                        'Orientation professionnelle',
                        'Visites de centres de formation',
                        'Visites d’entreprises',
                    ],
                    'logiciels' => [
                        ['nom' => 'Outils de présentation', 'description' => 'Présenter votre projet professionnel au groupe.'],
                        ['nom' => 'Outils de planification', 'description' => 'Organiser les étapes d’un projet d’équipe ; outil à valider.'],
                    ],
                ],
            ],
        ],
        'animateur-multimedia' => [
            'titre' => 'Animateur.rice Digital',
            'statut' => 'published',
            'description' => null,
            'logo' => null,
            'creePar' => null,
            'responsables' => null,
            'colorPrimary' => '#542583',
            'colorSecondary' => '#00589a',
            'accroche' => 'Animer des ateliers, transmettre le numérique et créer du contenu.',
            'descriptionCourte' => 'Vous aimez le numérique et le contact avec les publics ? Cette formation vous prépare à concevoir et animer des ateliers d’initiation au numérique, à accompagner les personnes dans l’utilisation des outils et à créer des contenus multimédias adaptés à différents publics. Elle ouvre notamment des perspectives dans l’animation en espace public numérique (EPN), la médiation numérique et la création de contenus.',
            'prochaineSession' => '18 janvier 2027',
            'modalite' => 'Bruxelles',
            'duree' => '12 mois + 6 semaines de stage',
            'heuresTotales' => null,
            'rythme' => 'Temps plein (9h - 16h30)',
            'cout' => 'Gratuit',
            'horaire' => 'Cours du jour, de 9h à 16h30',
            'lieu' => 'CF2M, avenue du Parc 87–89, 1060 Saint-Gilles (Bruxelles)',
            'metierDescription' => 'Vous apprenez à concevoir et animer des ateliers autour des outils numériques, à accompagner différents publics et à créer des contenus multimédias adaptés à leurs besoins.',
            'qualitesDescription' => 'L’animateur ou l’animatrice digital(e) fait le lien entre les outils numériques et les personnes qui les utilisent. Vous accompagnez les publics dans leur découverte du numérique, animez des ateliers et créez des contenus pour faciliter la transmission. « Change d’orientation, change de vie, change le monde. »',
            'organismeConditions' => 'Actiris',
            'bandeauTitre' => 'Recrutement en cours.',
            'bandeauTexte' => 'Formation gratuite pour chercheur ou chercheuse d’emploi habitant la Région bruxelloise. La préformation commence le 18 janvier 2027, en cours du jour à Bruxelles.',
            'metierTitre' => 'Qu’allez-vous',
            'metierTitreAccent' => 'apprendre ?',
            'qualitesTitre' => 'Un métier où l’on crée et où l’on transmet',
            'programmeDescription' => 'Une préformation de 2 mois, une formation qualifiante de 10 mois, puis un stage de 6 semaines en entreprise. Cours du jour, de 9 h à 16 h 30. Découvrez les matières et les outils de chaque volet.',
            'autoEvaluationDescription' => 'Cochez les affirmations qui vous ressemblent. Ce questionnaire sert à réfléchir à votre projet, pas à vous sélectionner.',
            'admissionDescription' => 'La formation est gratuite et s’adresse aux personnes de 18 ans ou plus, inscrites comme chercheuses d’emploi chez Actiris, habitant la Région bruxelloise et sans diplôme de l’enseignement supérieur. Les personnes titulaires du CESS ne sont pas prioritaires. Les conditions d’entrée sont vérifiées lors de la candidature.',
            'admissionNote' => 'Recrutement en cours pour la session qui démarre le 18 janvier 2027. Contact formation : 02 539 03 60.',
            'pointsForts' => [
                ['icone' => 'Users', 'libelle' => 'Vous animez', 'valeur' => 'Des ateliers d’initiation au numérique'],
                ['icone' => 'Video', 'libelle' => 'Vous créez', 'valeur' => 'Vidéos, visuels et contenus pour les réseaux'],
            ],
            'missions' => [
                ['icone' => 'Lightbulb', 'titre' => 'Concevoir et planifier des animations', 'description' => 'Préparer un projet d’animation, de l’objectif pédagogique au déroulé de la séance.', 'misEnAvant' => false],
                ['icone' => 'Users', 'titre' => 'Animer des ateliers numériques', 'description' => 'Initier un groupe à l’utilisation des outils numériques dans le cadre d’un projet multimédia.', 'misEnAvant' => false],
                ['icone' => 'MessagesSquare', 'titre' => 'Communiquer efficacement', 'description' => 'Expression écrite et orale, pédagogie générale et utilisation professionnelle des outils bureautiques.', 'misEnAvant' => false],
                ['icone' => 'Target', 'titre' => 'Créer du contenu pour votre cible', 'description' => 'Identifier votre public et adapter vos messages, vos images et vos vidéos à ses besoins.', 'misEnAvant' => false],
                ['icone' => 'Video', 'titre' => 'Filmer et monter des vidéos', 'description' => 'Prise de vue, montage numérique et création de vidéos adaptées à différents publics.', 'misEnAvant' => false],
                ['icone' => 'Camera', 'titre' => 'Être à l’aise face caméra', 'description' => 'Travailler votre présence, votre voix et votre façon de vous adresser au public à l’écran.', 'misEnAvant' => false],
                ['icone' => 'Hash', 'titre' => 'Animer une communauté en ligne', 'description' => 'Communiquer via les réseaux sociaux et YouTube et faire vivre une communauté (community management).', 'misEnAvant' => false],
                ['icone' => 'PenTool', 'titre' => 'Traiter des images numériques', 'description' => 'Retoucher, recadrer et préparer vos visuels avec Affinity.', 'misEnAvant' => false],
            ],
            'conditions' => [
                ['titre' => 'Demandeur d’emploi inscrit', 'detail' => 'Obligatoirement chez Actiris'],
                ['titre' => 'Domicile', 'detail' => 'Habiter la Région bruxelloise'],
                ['titre' => 'Diplôme', 'detail' => 'Sans diplôme de l’enseignement supérieur (titulaires du CESS non prioritaires)'],
                ['titre' => 'Âge minimal', 'detail' => 'Avoir au moins 18 ans'],
            ],
            'affirmationsProfil' => [
                'J’aime créer du contenu : vidéos, photos, publications pour les réseaux sociaux.',
                'Je suis à l’aise pour expliquer quelque chose à un groupe, ou j’ai envie de le devenir.',
                'Aider d’autres personnes à utiliser les outils numériques me motive.',
                'Je suis curieux·se de découvrir le montage vidéo, YouTube et le community management.',
                'Je peux suivre une formation en journée, de 9 h à 16 h 30, puis effectuer un stage de 6 semaines.',
            ],
            'qualitesPoints' => [
                'Créateur·rice de contenu multimédia',
                'Monteur·se vidéo',
                'Community manager',
                'Animateur·rice numérique',
                'Animateur·rice EPN',
                'Et d’autres métiers du numérique',
            ],
            'admissionEtapes' => [
                ['titre' => 'Séance d’information', 'description' => 'Présentation du métier, du parcours, du cadre de formation et réponses à vos questions.'],
                ['titre' => 'Tests de prérequis', 'description' => 'Évaluation des connaissances de base utiles pour suivre la formation.'],
                ['titre' => 'Entretien collectif', 'description' => 'Réalisation en groupe d’une tâche autour d’un sujet imposé, pour observer la collaboration et la participation.'],
                ['titre' => 'Entretien individuel', 'description' => 'Échange sur votre motivation, votre projet professionnel et vos disponibilités.'],
                ['titre' => 'Décision & inscription', 'description' => 'Validation du dossier et entrée en préformation le 18 janvier 2027.'],
            ],
            'informations' => [
                ['icone' => 'CalendarDays', 'titre' => 'Préformation · du 18 janvier au 19 mars 2027', 'texte' => '2 mois pour poser les bases. Elle se termine par un travail d’intégration et par l’interview d’un travailleur du secteur qui vous intéresse, avec la présentation de son entreprise.'],
                ['icone' => 'Clock', 'titre' => 'Formation qualifiante · du 30 mars au 24 décembre 2027', 'texte' => '10 mois en cours du jour, de 9 h à 16 h 30. Quatre fois dans l’année, quelques jours de travail d’intégration permettent de vérifier les compétences acquises.'],
                ['icone' => 'Briefcase', 'titre' => 'Stage et attestation de compétences', 'texte' => 'Un stage de 6 semaines en entreprise est prévu entre janvier et février 2028. Une attestation de compétences vous est remise après le stage, selon les compétences acquises.'],
            ],
            'volets' => [
                [
                    'libelleOnglet' => 'Vidéo & face caméra',
                    'titre' => 'Filmer, monter et se mettre en scène',
                    'icone' => 'Video',
                    'description' => 'Vous apprenez à produire des vidéos de A à Z : préparer un tournage, filmer, monter et diffuser, mais aussi parler face caméra avec aisance.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Prise de vue', 'description' => 'Cadrer, éclairer et enregistrer le son pour obtenir des images propres et lisibles.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Montage vidéo numérique', 'description' => 'Assembler les plans, rythmer le récit et exporter une vidéo prête à diffuser.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Créer des vidéos adaptées à un public', 'description' => 'Réaliser des contenus vidéo clairs et adaptés à un objectif.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Jouer face caméra', 'description' => 'Travailler sa présence, sa voix et son regard pour s’adresser au public à l’écran.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Enregistrer et éditer du son', 'description' => 'Découvrir l’enregistrement et le montage audio avec Audacity, notamment pour réaliser des podcasts.'],
                    ],
                    'matieres' => [
                        'Vidéographie : prise de vue et montage',
                        'Création de vidéos',
                        'Chaîne YouTube',
                        'Jeu face caméra',
                        'Enregistrement et édition du son',
                        'Création de podcasts',
                    ],
                    'logiciels' => [
                        ['nom' => 'YouTube', 'description' => 'Publication et gestion d’une chaîne vidéo.'],
                        ['nom' => 'Logiciel de montage vidéo', 'description' => 'Montage des vidéos et tutoriels ; logiciel précis à valider.'],
                        ['nom' => 'Caméra et matériel de tournage', 'description' => 'Prise de vue et prise de son ; équipement à valider.'],
                        ['nom' => 'Audacity', 'description' => 'Enregistrement et édition du son, avec une possibilité de création de podcasts.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Réseaux sociaux',
                    'titre' => 'Communiquer et animer une communauté',
                    'icone' => 'Megaphone',
                    'description' => 'Vous découvrez le métier de community manager : publier au bon moment, avec le bon ton, pour la bonne cible, et porter un regard critique sur les médias.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Créer pour sa cible', 'description' => 'Définir son public et adapter le contenu, le format et le ton de chaque message.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Community management', 'description' => 'Planifier les publications, répondre à la communauté et faire vivre une page.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Communiquer via YouTube et les réseaux', 'description' => 'Choisir le bon réseau pour chaque message et soigner la présentation.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Éducation aux médias', 'description' => 'Comprendre comment l’information circule et la vérifier avant de la partager.'],
                    ],
                    'matieres' => [
                        'Community management',
                        'Communication via les réseaux sociaux et YouTube',
                        'Éducation aux médias',
                    ],
                    'logiciels' => [
                        ['nom' => 'Réseaux sociaux et YouTube', 'description' => 'Diffusion du contenu et échanges avec la communauté.'],
                        ['nom' => 'Outil de planification de publications', 'description' => 'Programmer et suivre les publications ; outil à valider.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Image & bureautique',
                    'titre' => 'Les outils numériques du quotidien',
                    'icone' => 'Laptop',
                    'description' => 'Pour créer et pour animer, vous maîtrisez les outils de base : traiter une image, préparer un support, organiser votre poste de travail.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Traiter des images', 'description' => 'Retoucher, recadrer et préparer des visuels avec Affinity.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préparer des présentations', 'description' => 'Construire un support clair et attractif avec PowerPoint.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Word et Excel', 'description' => 'Rédiger des documents et organiser des données dans un tableur.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Messagerie, recherche et poste de travail', 'description' => 'Utiliser professionnellement l’e-mail et un moteur de recherche, gérer son ordinateur et travailler de façon ergonomique.'],
                    ],
                    'matieres' => [
                        'Traitement d’images numériques (Affinity)',
                        'PowerPoint',
                        'Word et Excel',
                        'Messagerie électronique et moteur de recherche',
                        'Gestion du poste de travail',
                        'Ergonomie',
                    ],
                    'logiciels' => [
                        ['nom' => 'Affinity', 'description' => 'Traitement et retouche d’images numériques.'],
                        ['nom' => 'PowerPoint', 'description' => 'Supports de présentation et d’atelier.'],
                        ['nom' => 'Word et Excel', 'description' => 'Traitement de texte et tableur.'],
                        ['nom' => 'Messagerie et moteur de recherche', 'description' => 'Usage professionnel au quotidien.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Animation & pédagogie',
                    'titre' => 'Concevoir et animer des ateliers',
                    'icone' => 'Users',
                    'description' => 'C’est le cœur du métier : transmettre. Vous apprenez à préparer une animation, à guider un groupe et à initier chacun aux outils numériques.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Concevoir un projet d’animation', 'description' => 'Définir les objectifs, le public et le déroulé d’une séance ou d’un cycle d’ateliers.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Animer un atelier multimédia', 'description' => 'Guider un groupe dans un projet concret, en gérant le temps et la dynamique.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Initier aux outils numériques', 'description' => 'Expliquer simplement et accompagner chaque participant à son rythme.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Gérer un projet', 'description' => 'Planifier les étapes, répartir les tâches et mener un projet jusqu’au bout.'],
                    ],
                    'matieres' => [
                        'Animation',
                        'Communication et pédagogie générale',
                        'Expression écrite et orale',
                        'Gestion de projet',
                    ],
                    'logiciels' => [
                        ['nom' => 'PowerPoint', 'description' => 'Supports visuels pour les ateliers.'],
                        ['nom' => 'Outils numériques d’atelier', 'description' => 'Outils utilisés en animation (EPN, ateliers) ; liste à valider.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Parcours & emploi',
                    'titre' => 'De la préformation au stage',
                    'icone' => 'Briefcase',
                    'description' => 'La formation s’organise en deux modules, suivis d’un stage en entreprise. À chaque étape, vous préparez votre insertion professionnelle.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préformation · 2 mois', 'description' => 'Du 18 janvier au 19 mars 2027. Un travail d’intégration et l’interview d’un travailleur du secteur concluent ce module.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Formation qualifiante · 10 mois', 'description' => 'Du 30 mars au 24 décembre 2027, avec quatre périodes de travail d’intégration dans l’année.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Stage en entreprise', 'description' => 'Six semaines entre janvier et février 2028, suivies d’une attestation de compétences.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préparer votre emploi', 'description' => 'Orientation professionnelle et techniques de recherche d’emploi pour construire la suite.'],
                    ],
                    'matieres' => [
                        'Orientation professionnelle',
                        'Techniques de recherche d’emploi',
                        'Travaux d’intégration',
                        'Stage de 6 semaines',
                    ],
                    'logiciels' => [
                        ['nom' => 'Messagerie et outils bureautiques', 'description' => 'Candidatures, CV et lettres de motivation.'],
                        ['nom' => 'Outils de présentation', 'description' => 'Présenter l’entreprise et l’interview réalisées en préformation.'],
                    ],
                ],
            ],
        ],
        'technicien-reseaux' => [
            'titre' => 'Technicien.ne PC & réseaux',
            'statut' => 'published',
            'description' => null,
            'logo' => null,
            'creePar' => null,
            'responsables' => null,
            'colorPrimary' => '#e62c25',
            'colorSecondary' => '#00589a',
            'accroche' => 'Comprendre, réparer et connecter : un métier utile au quotidien.',
            'descriptionCourte' => 'Vous aimez comprendre comment les choses fonctionnent et trouver la solution quand rien ne marche ? Apprenez à assembler et configurer un ordinateur, installer des systèmes, déployer un réseau et accompagner les utilisateurs. Vous travaillerez sur du matériel réel, en atelier, puis en entreprise pendant six semaines de stage.',
            'prochaineSession' => 'Août 2027',
            'modalite' => 'Bruxelles',
            'duree' => 'Formation + 6 semaines de stage',
            'heuresTotales' => '350 h + 1 260 h',
            'rythme' => 'Temps plein (9h - 16h30)',
            'cout' => 'Gratuit',
            'horaire' => 'Du lundi au vendredi, de 9 h à 16 h 30',
            'lieu' => 'CF2M, avenue du Parc 87–89, 1060 Saint-Gilles (Bruxelles)',
            'metierDescription' => 'Le ou la technicien(ne) PC & Réseaux installe, entretient et dépanne le matériel informatique, les systèmes et les réseaux d’une organisation. Voici les gestes professionnels que vous pourrez maîtriser pendant la formation.',
            'qualitesDescription' => 'Être technicien(ne) PC & Réseaux, ce n’est pas seulement connaître des machines. Vous apprendrez à écouter l’utilisateur, analyser une situation avec méthode, respecter les procédures et trouver l’information utile. Votre curiosité vous permettra de continuer à apprendre et de rester à jour dans un métier qui évolue sans cesse.',
            'organismeConditions' => 'Actiris',
            'bandeauTitre' => 'Le réflexe sécurité au cœur du métier.',
            'bandeauTexte' => 'En plus du support PC et réseaux, vous développez les bons réflexes pour protéger les postes et les données : gestion des accès, mises à jour, sauvegardes et premiers contrôles de sécurité.',
            'metierTitre' => 'Qu’allez-vous',
            'metierTitreAccent' => 'apprendre à faire ?',
            'qualitesTitre' => 'Votre sens du service fait la différence',
            'programmeDescription' => 'La formation suit une progression claire : une préformation pour poser les bases, puis une formation qualifiante qui vous mène du poste de travail au réseau, aux serveurs et aux fondamentaux de la sécurité informatique, jusqu’au stage en entreprise.',
            'autoEvaluationDescription' => 'Vous n’avez pas besoin de connaître tous les mots du métier pour vous projeter. Dites simplement ce qui vous attire : ce questionnaire sert à réfléchir, pas à vous sélectionner.',
            'admissionDescription' => 'La formation est gratuite et s’adresse aux personnes de 18 ans ou plus, inscrites comme chercheuses d’emploi chez Actiris, habitant la Région bruxelloise et sans diplôme de l’enseignement supérieur. Les personnes titulaires du CESS ne sont pas prioritaires. Les conditions d’entrée sont vérifiées lors de la candidature.',
            'admissionNote' => 'Recrutement actuellement clôturé : prochaine session prévue en août 2027. Consultez régulièrement le site du CF2M pour connaître les dates des séances d’information.',
            'pointsForts' => [
                ['icone' => 'Wrench', 'libelle' => 'Vous diagnostiquez', 'valeur' => 'Pannes matérielles, logicielles et réseau'],
                ['icone' => 'Briefcase', 'libelle' => 'Vous pratiquez', 'valeur' => 'Atelier, projets et stage en entreprise'],
            ],
            'missions' => [
                ['icone' => 'Cpu', 'titre' => 'Assembler et configurer un PC', 'description' => 'Identifier les composants, monter un ordinateur, mettre à jour le BIOS et installer les périphériques.', 'misEnAvant' => false],
                ['icone' => 'Monitor', 'titre' => 'Installer des systèmes d’exploitation', 'description' => 'Installer, configurer et mettre à jour Windows et Linux, puis les logiciels utiles au travail.', 'misEnAvant' => false],
                ['icone' => 'Wrench', 'titre' => 'Diagnostiquer et résoudre une panne', 'description' => 'Chercher la cause d’un problème, qu’il soit matériel, logiciel ou réseau, et appliquer la bonne solution.', 'misEnAvant' => false],
                ['icone' => 'MessagesSquare', 'titre' => 'Assister les utilisateurs à distance', 'description' => 'Répondre au help desk, prendre la main à distance et guider l’utilisateur avec des mots simples.', 'misEnAvant' => false],
                ['icone' => 'Network', 'titre' => 'Déployer et gérer un réseau', 'description' => 'Câbler, raccorder et configurer les équipements réseau d’une petite structure, puis en assurer le suivi.', 'misEnAvant' => false],
                ['icone' => 'Hash', 'titre' => 'Planifier un adressage IP', 'description' => 'Organiser les adresses d’un réseau, configurer les postes et vérifier que tout communique correctement.', 'misEnAvant' => false],
                ['icone' => 'Server', 'titre' => 'Administrer des serveurs', 'description' => 'Déployer, configurer et administrer Windows Server et Linux pour gérer utilisateurs, partages et services.', 'misEnAvant' => false],
                ['icone' => 'ShieldCheck', 'titre' => 'Appliquer les bases de la cybersécurité', 'description' => 'Sécuriser les postes et les comptes, appliquer les mises à jour, protéger les données et repérer les premiers signes d’un incident.', 'misEnAvant' => false],
            ],
            'conditions' => [
                ['titre' => 'Demandeur d’emploi inscrit', 'detail' => 'Obligatoirement chez Actiris'],
                ['titre' => 'Domicile', 'detail' => 'Habiter la Région bruxelloise'],
                ['titre' => 'Diplôme', 'detail' => 'Sans diplôme de l’enseignement supérieur (titulaires du CESS non prioritaires)'],
                ['titre' => 'Âge minimal', 'detail' => 'Avoir au moins 18 ans'],
            ],
            'affirmationsProfil' => [
                'J’aime comprendre comment fonctionne un ordinateur, l’ouvrir ou le monter.',
                'Quand quelque chose ne fonctionne pas, j’aime chercher la cause et trouver une solution.',
                'J’aimerais apprendre à installer des réseaux, administrer des serveurs et mieux protéger les systèmes informatiques, même si je débute.',
                'J’aime aider les autres et expliquer calmement une solution.',
                'Je peux m’investir dans une formation intensive en journée, suivie d’un stage en entreprise.',
            ],
            'qualitesPoints' => [
                'Écouter l’utilisateur et comprendre son besoin',
                'Analyser avec méthode et respecter les procédures',
                'Rester curieux et continuer à apprendre',
            ],
            'admissionEtapes' => [
                ['titre' => 'Séance d’information', 'description' => 'Présentation du métier, du parcours, du cadre de formation et réponses à vos questions.'],
                ['titre' => 'Tests de prérequis', 'description' => 'Évaluation des connaissances de base en français, calcul et logique.'],
                ['titre' => 'Entretien individuel', 'description' => 'Échange sur votre motivation, votre projet professionnel et vos disponibilités.'],
                ['titre' => 'Décision & inscription', 'description' => 'Validation du dossier et communication des étapes avant l’entrée en préformation.'],
            ],
            'informations' => [
                ['icone' => 'CalendarDays', 'titre' => 'Session prévue · à partir d’août 2027', 'texte' => 'Une préformation pour poser les bases (350 h), une formation qualifiante (1 260 h), puis six semaines de stage. Dates et organisation définitives à confirmer.'],
                ['icone' => 'Clock', 'titre' => 'Horaires de cours', 'texte' => 'Cours du jour, du lundi au vendredi, de 9 h à 16 h 30.'],
                ['icone' => 'Briefcase', 'titre' => 'Stage et attestation de compétences', 'texte' => 'Vous réalisez un stage de six semaines en entreprise en fin de parcours. Une attestation de compétences vous est remise après le stage, selon les compétences acquises.'],
            ],
            'volets' => [
                [
                    'libelleOnglet' => 'Bases & matériel',
                    'titre' => 'Poser les bases : le PC de A à Z',
                    'icone' => 'Cpu',
                    'description' => 'La préformation (350 h) vous fait découvrir le métier en pratique : vous ouvrez, assemblez et configurez un ordinateur, et vous apprenez la logique qui fait fonctionner l’informatique.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Assembler un PC', 'description' => 'Reconnaître les composants, monter une machine complète et installer ses périphériques.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Installer et mettre à jour', 'description' => 'Installer Windows, configurer un système d’exploitation et mettre à jour le BIOS en toute sécurité.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Comprendre la logique informatique', 'description' => 'Découvrir le binaire et le raisonnement logique qui servent ensuite au réseau et au dépannage.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Un premier bilan concret', 'description' => 'En fin de préformation, un travail d’intégration mesure vos progrès et vous réalisez l’interview d’un professionnel du secteur, avec la présentation de son entreprise.'],
                    ],
                    'matieres' => [
                        'Atelier pédagogique',
                        'Logique informatique et binaire',
                        'Initiation PC / assemblage hardware',
                        'Configuration et installation d’OS',
                        'Mise à jour du BIOS',
                        'Initiation Office (Word, Excel)',
                    ],
                    'logiciels' => [
                        ['nom' => 'Windows 10 / 11', 'description' => 'Installation, configuration et premiers réglages du poste de travail.'],
                        ['nom' => 'BIOS / UEFI', 'description' => 'Paramétrage du démarrage et mise à jour du firmware.'],
                        ['nom' => 'Word et Excel', 'description' => 'Bases de la bureautique utilisées au quotidien par les utilisateurs.'],
                        ['nom' => 'Outils de diagnostic matériel', 'description' => 'Tester la mémoire, le disque et l’alimentation avant d’intervenir.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Systèmes & support',
                    'titre' => 'Installer, maintenir et assister l’utilisateur',
                    'icone' => 'Monitor',
                    'description' => 'Vous apprenez à faire fonctionner durablement un poste de travail et à aider les utilisateurs, sur place comme à distance, en suivant une méthode claire.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Maîtriser Windows et Linux', 'description' => 'Installer, configurer et administrer les deux grandes familles de systèmes d’exploitation.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Automatiser avec la ligne de commande', 'description' => 'Utiliser les commandes DOS et PowerShell pour gagner du temps et intervenir plus vite.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Assurer le help desk', 'description' => 'Recueillir une demande, diagnostiquer, résoudre ou escalader, puis documenter l’intervention.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Entretenir le parc', 'description' => 'Maintenance hardware, mise à jour et utilisation des logiciels, configuration de la messagerie et des utilitaires Internet.'],
                    ],
                    'matieres' => [
                        'Système d’exploitation Windows',
                        'Installation de Windows',
                        'Commandes DOS et PowerShell',
                        'Linux',
                        'Maintenance hardware',
                        'Utilisation et maintenance des logiciels',
                        'Assistance et maintenance sur postes de travail',
                        'Windows Help Desk',
                        'Initiation Internet / Outlook',
                        'Utilitaires Internet',
                    ],
                    'logiciels' => [
                        ['nom' => 'Windows 10 / 11', 'description' => 'Configuration avancée, comptes, sécurité et dépannage.'],
                        ['nom' => 'Linux (Ubuntu, Debian…)', 'description' => 'Installation, commandes de base et administration.'],
                        ['nom' => 'PowerShell / invite de commandes', 'description' => 'Scripts simples et commandes de diagnostic.'],
                        ['nom' => 'Outil de prise en main à distance', 'description' => 'Assistance à distance de l’utilisateur ; outil précis à valider.'],
                        ['nom' => 'Outil de ticketing', 'description' => 'Suivi des demandes et documentation des interventions.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Réseaux & serveurs',
                    'titre' => 'Déployer un réseau et administrer des serveurs',
                    'icone' => 'Network',
                    'description' => 'Vous passez du poste isolé à l’infrastructure : câblage, équipements, adressage et serveurs qui permettent à toute une équipe de travailler ensemble.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Comprendre l’architecture', 'description' => 'Savoir comment circulent les données entre postes, commutateurs, routeurs et Internet.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Planifier et configurer l’IP', 'description' => 'Construire un plan d’adressage, configurer les postes et vérifier la connectivité.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Installer les périphériques réseau', 'description' => 'Raccorder et paramétrer commutateurs, routeurs, points d’accès et imprimantes réseau.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Administrer des serveurs', 'description' => 'Déployer Windows Server et Linux : utilisateurs, droits, partages de fichiers et services réseau.'],
                    ],
                    'matieres' => [
                        'Architecture PC et réseaux',
                        'Installation et configuration des périphériques réseau',
                        'Déploiement, configuration et administration de Windows Server',
                        'Linux : installation, configuration, administration',
                    ],
                    'logiciels' => [
                        ['nom' => 'Windows Server', 'description' => 'Rôles, utilisateurs, partages et services réseau.'],
                        ['nom' => 'Linux serveur', 'description' => 'Services réseau et administration en ligne de commande.'],
                        ['nom' => 'Simulateur réseau (Packet Tracer…)', 'description' => 'S’entraîner à configurer un réseau avant le matériel réel ; outil à valider.'],
                        ['nom' => 'Analyseur de trafic (Wireshark…)', 'description' => 'Observer les échanges pour comprendre et dépanner.'],
                        ['nom' => 'Virtualisation (VirtualBox, Hyper-V…)', 'description' => 'Créer des machines de test sans risque pour le parc.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Sécurité informatique',
                    'titre' => 'Protéger les postes, les comptes et les données',
                    'icone' => 'ShieldCheck',
                    'description' => 'Vous découvrez les pratiques essentielles pour réduire les risques au quotidien : sécuriser les postes de travail, contrôler les accès, maintenir les systèmes à jour et protéger les données d’une organisation.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Sécuriser les postes de travail', 'description' => 'Appliquer les mises à jour, configurer les protections intégrées et adopter des pratiques de sécurité adaptées aux utilisateurs.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Gérer les comptes et les accès', 'description' => 'Comprendre les droits des utilisateurs, appliquer le principe du moindre privilège et renforcer les mots de passe.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Protéger les données', 'description' => 'Découvrir les sauvegardes, vérifier qu’elles sont exploitables et comprendre les bons réflexes face à une perte de données.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Repérer et signaler un incident', 'description' => 'Identifier des comportements inhabituels, effectuer les premières vérifications et documenter ou transmettre l’incident.'],
                    ],
                    'matieres' => [
                        'Fondamentaux de la cybersécurité',
                        'Sécurité des systèmes et des postes de travail',
                        'Gestion des comptes et des droits',
                        'Sauvegarde et protection des données',
                    ],
                    'logiciels' => [
                        ['nom' => 'Outils de sécurité intégrés à Windows', 'description' => 'Paramètres de protection, mises à jour et vérifications de base.'],
                        ['nom' => 'Gestion des utilisateurs et des droits', 'description' => 'Contrôler les comptes et limiter les accès aux ressources.'],
                        ['nom' => 'Outils de sauvegarde', 'description' => 'Planifier et vérifier des sauvegardes de données.'],
                        ['nom' => 'Analyseur de trafic (Wireshark…)', 'description' => 'Observer des échanges réseau dans un cadre pédagogique et repérer des anomalies simples.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Stage & emploi',
                    'titre' => 'Préparer son insertion professionnelle',
                    'icone' => 'Briefcase',
                    'description' => 'Les cours généraux, les travaux d’intégration et le stage font le lien entre vos apprentissages et le monde du travail.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Valider ses compétences', 'description' => 'Plusieurs fois dans l’année, quelques jours de travail d’intégration permettent de vérifier les compétences acquises.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Communiquer en milieu professionnel', 'description' => 'Rédiger, expliquer une intervention et lire une documentation technique en anglais.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Vivre six semaines de stage', 'description' => 'Mettre en pratique ses acquis dans une entreprise, en fin de formation.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préparer ses candidatures', 'description' => 'Travailler le CV, les lettres et les entretiens, puis recevoir une attestation de compétences après le stage.'],
                    ],
                    'matieres' => [
                        'Français — techniques de recherche d’emploi',
                        'Anglais technique',
                        'Atelier pédagogique',
                    ],
                    'logiciels' => [
                        ['nom' => 'Suite bureautique', 'description' => 'CV, rapports d’intervention et documentation.'],
                        ['nom' => 'Outils de candidature et de présentation', 'description' => 'Dossiers, candidatures et entraînement aux entretiens.'],
                    ],
                ],
            ],
        ],
        'digital-designer' => [
            'titre' => 'Digital Designer',
            'statut' => 'recruiting',
            'description' => null,
            'logo' => null,
            'creePar' => null,
            'responsables' => null,
            'colorPrimary' => '#d63384',
            'colorSecondary' => '#00589a',
            'accroche' => 'La créativité, avec la technique comme alliée.',
            'descriptionCourte' => 'Vous aimez les images, les couleurs et les idées qui prennent vie ? Apprenez à observer, comprendre une demande et transformer vos idées en affiches, identités visuelles et campagnes de communication. Vous créerez des projets concrets, apprendrez à travailler en équipe et à présenter vos choix avec assurance.',
            'bandeauTitre' => 'L’IA est aussi intégrée à la formation.',
            'bandeauTexte' => 'Découvrez comment l’utiliser pour explorer des idées, améliorer des images et gagner du temps, tout en gardant votre regard et vos décisions créatives.',
            'prochaineSession' => 'Mars 2027',
            'modalite' => 'Cours du jour (Bruxelles)',
            'pointsForts' => [
                ['icone' => 'Palette', 'libelle' => 'Vous imaginez', 'valeur' => 'Votre créativité prend forme'],
                ['icone' => 'Users', 'libelle' => 'Vous apprenez ensemble', 'valeur' => 'Projets en équipe et stage'],
            ],
            'duree' => '13 mois',
            'heuresTotales' => '1 225 heures',
            'rythme' => 'Temps plein (9h - 16h30)',
            'cout' => 'Gratuit (+ Prime 1€/h)',
            'horaire' => 'Du lundi au vendredi, de 09h00 à 16h30 (Formation à temps plein)',
            'lieu' => 'Centre CF2M – 87-89 Avenue du Parc, 1060 Saint-Gilles (Bruxelles). Accès facile en transports en commun (Tram/Métro Porte de Hal / Barrière de St-Gilles).',
            'metierDescription' => 'Le Digital Designer est un créatif polyvalent qui conçoit les éléments visuels nécessaires à la communication web, imprimée et réseaux sociaux. Il combine réflexion graphique, ergonomie et maîtrise des technologies modernes.',
            'missions' => [
                ['icone' => 'Palette', 'titre' => 'Créer une identité reconnaissable', 'description' => 'Imaginer un logo, choisir des couleurs et construire le style visuel d’une marque ou d’un événement.', 'misEnAvant' => false],
                ['icone' => 'Hash', 'titre' => 'Créer pour les réseaux sociaux', 'description' => 'Préparer des images et messages adaptés à différents écrans et publics.', 'misEnAvant' => false],
                ['icone' => 'Layers', 'titre' => 'Améliorer et transformer des images', 'description' => 'Corriger des photos, réunir plusieurs éléments et composer des images soignées, adaptées à un message et à un public.', 'misEnAvant' => false],
                ['icone' => 'Smartphone', 'titre' => 'Imaginer des concepts et prototypes', 'description' => 'Développer une idée créative et la rendre concrète grâce à des maquettes et prototypes : interfaces web, applications ou objets.', 'misEnAvant' => false],
                ['icone' => 'Printer', 'titre' => 'Concevoir des supports physiques', 'description' => 'Créer des affiches, brochures, emballages et supports de communication imprimés, puis préparer des maquettes pour les présenter.', 'misEnAvant' => false],
                ['icone' => 'Film', 'titre' => 'Créer des vidéos et animations', 'description' => 'Réaliser des vidéos courtes, animer des textes et des éléments graphiques, assembler des séquences et produire des contenus dynamiques.', 'misEnAvant' => false],
                ['icone' => 'Sparkles', 'titre' => 'Découvrir l’IA comme outil créatif', 'description' => 'Explorer des pistes, tester des variantes et améliorer certains visuels, puis sélectionner et vérifier les résultats.', 'misEnAvant' => false],
                ['icone' => 'MessagesSquare', 'titre' => 'Travailler et présenter vos idées', 'description' => 'Comprendre la demande d’une personne, échanger, expliquer vos choix et améliorer votre projet grâce aux retours.', 'misEnAvant' => false],
            ],
            'qualitesTitre' => 'Votre regard fait la différence',
            'programmeDescription' => 'La formation est organisée autour de 5 grands volets complémentaires. Ils se renforcent les uns les autres et vous permettent de développer à la fois votre créativité, votre méthode et votre pratique du métier.',
            'qualitesDescription' => 'Être Digital Designer, ce n’est pas seulement maîtriser des outils. Vous apprendrez à écouter une demande, observer, imaginer des solutions, collaborer avec les autres et expliquer vos choix. Les projets, les échanges et les retours des formateurs feront progresser votre travail.',
            'qualitesPoints' => [
                'Écouter un brief et comprendre un besoin',
                'Collaborer, présenter et défendre ses idées',
                'Faire évoluer un projet grâce aux retours',
            ],
            'organismeConditions' => 'Actiris',
            'conditions' => [
                ['titre' => 'Demandeur d\'emploi inscrit', 'detail' => 'Obligatoirement chez Actiris'],
                ['titre' => 'Diplôme requis', 'detail' => 'Sans CESS ou diplôme supérieur non reconnu'],
                ['titre' => 'Résidence', 'detail' => 'Habiter en Région de Bruxelles-Capitale'],
                ['titre' => 'Âge minimal', 'detail' => 'Avoir au moins 18 ans au démarrage'],
            ],
            'informations' => [
                ['icone' => 'CalendarDays', 'titre' => 'Session proposée · février 2027 à février 2028', 'texte' => 'Une première phase pour se familiariser avec le métier (210 h), une formation professionnelle (1 225 h), puis six semaines de stage. Dates et organisation définitives à confirmer.'],
                ['icone' => 'Clock', 'titre' => 'Horaires de cours', 'texte' => 'Formation en journée, du lundi au vendredi. Horaires 9 h–16 h 30 indiqués dans la maquette d’origine, à confirmer auprès du CF2M.'],
                ['icone' => 'Briefcase', 'titre' => 'Stage en entreprise', 'texte' => 'Vous réalisez un stage de six semaines. Le parcours comprend déjà de l’aide pour créer votre dossier de candidature, préparer des entretiens et montrer vos créations aux employeurs.'],
            ],
            'autoEvaluationDescription' => 'Vous n’avez pas besoin de connaître tous les mots du métier pour vous projeter. Dites simplement ce qui vous attire : ce questionnaire sert à réfléchir, pas à vous sélectionner.',
            'affirmationsProfil' => [
                'J’aime imaginer des affiches, des images ou des idées de communication.',
                'J’aime observer, poser des questions et chercher des solutions créatives.',
                'J’aimerais apprendre à utiliser des outils créatifs, même si je débute.',
                'J’ai envie d’échanger, de travailler avec d’autres et de montrer mes réalisations.',
                'Je peux m’investir dans une formation intensive, suivie d’un stage en entreprise.',
            ],
            'volets' => [
                [
                    'libelleOnglet' => 'Imaginer & créer',
                    'titre' => 'Imaginer et clarifier une idée créative',
                    'icone' => 'PenTool',
                    'description' => 'Ce volet aide à transformer une première intuition en intention claire : observer, comprendre le message et définir une direction visuelle.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Comprendre une demande', 'description' => 'Identifier l’objectif, le public et le ton à adopter avant de commencer à créer.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Chercher des références', 'description' => 'Explorer des pistes graphiques, des univers visuels et des idées de composition.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Structurer une intention', 'description' => 'Faire émerger un concept visuel cohérent et expliquer pourquoi il fonctionne.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Découvrir et tester avec l’IA', 'description' => 'Demander différentes idées, comparer des propositions et choisir ce qui correspond vraiment au projet. L’IA est présente dans les cinq volets, mais elle ne remplace ni les bases du graphisme, ni l’entraînement, ni la relation avec un client.'],
                    ],
                    'matieres' => [
                        'Ergonomie',
                        'Typographie',
                        'Communication visuelle',
                        'Éducation aux médias',
                        'Méthodologie — ateliers pédagogiques personnalisés',
                    ],
                    'logiciels' => [
                        ['nom' => 'Photoshop / Illustrator', 'description' => 'Explorer des pistes graphiques, composer et réaliser des essais.'],
                        ['nom' => 'ChatGPT', 'description' => 'Recherche, structuration, reformulation et vérification des idées.'],
                        ['nom' => 'ChatGPT Images', 'description' => 'Essais visuels et retouches assistées.'],
                        ['nom' => 'NotebookLM', 'description' => 'Recherche et organisation à partir de documents de référence.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Stratégie créative',
                    'titre' => 'Créer des images et définir une stratégie créative',
                    'icone' => 'Layers',
                    'description' => 'Vous apprenez à réfléchir au message et au public visé avant de créer : choisir une idée, un style et les images qui feront passer votre message.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Améliorer une photographie', 'description' => 'Recadrer, améliorer la lumière et les couleurs, retirer un élément gênant, détourer une personne ou adapter une photo à différents supports.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Concevoir un logo optimisé', 'description' => 'Créer un logo clair et reconnaissable, qui fonctionne aussi bien en petit qu’en grand, avec des variantes adaptées au papier et aux écrans.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préparer une affiche ou une brochure', 'description' => 'Organiser textes, visuels et hiérarchie pour rendre l’information agréable à lire.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Construire une cohérence visuelle', 'description' => 'Définir couleurs, typographies et principes graphiques pour donner une identité forte à un projet.'],
                    ],
                    'matieres' => [
                        'Branding & Packaging',
                        'Chaîne graphique',
                        'Devis et coûts de production',
                        'Droits d’auteur',
                    ],
                    'logiciels' => [
                        ['nom' => 'Photoshop', 'description' => 'Retouche photo, photomontage et préparation des visuels.'],
                        ['nom' => 'Illustrator', 'description' => 'Logo, pictogrammes, tracés et variantes vectorielles.'],
                        ['nom' => 'InDesign', 'description' => 'Mise en page, affiches, brochures et fichiers pour impression.'],
                        ['nom' => 'Figma', 'description' => 'Maquettes, composants et interfaces adaptatives.'],
                        ['nom' => 'Visual Studio Code + HTML/CSS', 'description' => 'Lire et ajuster des pages simples, sans gestion de CMS.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Contenus & vidéos',
                    'titre' => 'Adapter un message à plusieurs supports',
                    'icone' => 'WandSparkles',
                    'description' => 'À partir d’une même idée, vous apprenez à décliner un contenu pour les réseaux sociaux, l’impression, le web et des formats vidéo courts.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Créer pour les réseaux sociaux', 'description' => 'Préparer des visuels adaptés aux différents formats et publics.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Concevoir des contenus variés', 'description' => 'Associer image, texte et mise en forme pour renforcer l’impact d’un message.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Créer de courtes vidéos', 'description' => 'Assembler quelques plans, ajouter du texte et réaliser des animations simples.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Garder une même identité', 'description' => 'Veiller à la cohérence d’une campagne sur plusieurs supports.'],
                    ],
                    'matieres' => [
                        'Digital Marketing',
                        'Marketing viral & communication outdoor',
                    ],
                    'logiciels' => [
                        ['nom' => 'Photoshop / Illustrator', 'description' => 'Visuels de campagnes, publications et bannières.'],
                        ['nom' => 'After Effects', 'description' => 'Motion design et animations courtes.'],
                        ['nom' => 'CapCut ou DaVinci Resolve', 'description' => 'Montage vidéo court, format vertical et sous-titrage.'],
                        ['nom' => 'Brevo ou Mailchimp', 'description' => 'Conception et tests d’une newsletter.'],
                        ['nom' => 'Meta Business Suite', 'description' => 'Initiation à la diffusion et aux indicateurs.'],
                        ['nom' => 'Excel ou Google Sheets', 'description' => 'Données vérifiées pour infographies et graphiques.'],
                        ['nom' => 'Canva', 'description' => 'Modèles réutilisables pour une équipe de communication.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Projets & échanges',
                    'titre' => 'Collaborer, présenter et défendre un projet',
                    'icone' => 'Workflow',
                    'description' => 'Le Digital Designer ne travaille pas seul : il échange, explique ses choix, reçoit des retours et améliore ses propositions.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Travailler en équipe', 'description' => 'Partager les tâches, écouter les autres et construire une réponse commune.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Présenter ses idées', 'description' => 'Expliquer une piste créative, justifier ses choix et répondre aux questions.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Améliorer avec les retours', 'description' => 'Faire évoluer un projet en tenant compte des remarques d’un formateur ou d’un client.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Se rapprocher du terrain', 'description' => 'Produire des projets concrets, proches de situations réelles de communication.'],
                    ],
                    'matieres' => [
                        'Gestion de projet',
                        'Français — expression écrite et orale',
                    ],
                    'logiciels' => [
                        ['nom' => 'Figma / suite Adobe', 'description' => 'Présenter les propositions et préparer les livrables.'],
                        ['nom' => 'Modèles et automatisation', 'description' => 'Gabarits, traitements répétitifs et cohérence de production.'],
                        ['nom' => 'Contrôle qualité et accessibilité', 'description' => 'Vérifier lisibilité, formats et conformité des supports.'],
                        ['nom' => 'ChatGPT / NotebookLM', 'description' => 'Aide à structurer un brief et préparer une présentation, avec vérification humaine.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Stage & emploi',
                    'titre' => 'Préparer son insertion professionnelle',
                    'icone' => 'Briefcase',
                    'description' => 'Le portfolio, le stage et la préparation aux candidatures permettent de faire le lien entre les apprentissages et le monde professionnel.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Constituer un portfolio', 'description' => 'Sélectionner ses meilleurs travaux et raconter sa démarche.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préparer ses candidatures', 'description' => 'Travailler le CV, les candidatures et les entretiens.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Vivre une expérience de stage', 'description' => 'Mettre en pratique ses acquis dans un cadre professionnel.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Se projeter dans le métier', 'description' => 'Comprendre les attentes du secteur et valoriser ses compétences.'],
                    ],
                    'matieres' => [
                        'Techniques de recherche de stage et d’emploi',
                    ],
                    'logiciels' => [
                        ['nom' => 'Photoshop, Illustrator, InDesign et Figma', 'description' => 'Valoriser les projets et produire un portfolio professionnel.'],
                        ['nom' => 'Outils de candidature et de présentation', 'description' => 'CV, dossiers, candidatures et entraînement aux entretiens.'],
                    ],
                ],
            ],
        ],
        'developpeur-web' => [
            'titre' => 'Web Developer Full Stack',
            'statut' => 'recruiting',
            'description' => null,
            'logo' => null,
            'creePar' => null,
            'responsables' => null,
            'colorPrimary' => '#027fc2',
            'colorSecondary' => '#00589a',
            'descriptionCourte' => 'Apprenez à coder. Apprenez à maîtriser l’IA. Construisez le web de demain. Apprenez à concevoir, développer et mettre en ligne des sites et des applications web complètes, de l’interface visible par l’utilisateur jusqu’au serveur et à la base de données. Vous coderez sur des projets concrets, puis en entreprise pendant six semaines de stage.',
            'prochaineSession' => 'Janvier 2027',
            'modalite' => 'Bruxelles',
            'pointsForts' => [
                ['icone' => 'Code', 'libelle' => 'Vous codez', 'valeur' => 'Du front-end au back-end, avec l’IA'],
                ['icone' => 'Briefcase', 'libelle' => 'Vous pratiquez', 'valeur' => 'Projets, travaux d’intégration et stage'],
            ],
            'duree' => 'Janvier 2027 – février 2028',
            'heuresTotales' => '210 h + 1 225 h',
            'rythme' => 'Temps plein (9h - 16h30)',
            'cout' => 'Gratuit',
            'horaire' => 'Cours du jour à Bruxelles, de 9 h à 16 h 30',
            'lieu' => 'CF2M, avenue du Parc 87–89, 1060 Saint-Gilles (Bruxelles)',
            'metierDescription' => 'Le Web Developer réalise l’ensemble des fonctionnalités d’un site internet. Après analyse des besoins du client, il ou elle conçoit un site sur mesure ou adapte une solution existante. Voici les gestes professionnels que vous pourrez maîtriser pendant la formation.',
            'missions' => [
                ['icone' => 'Layers', 'titre' => 'Concevoir l’architecture du site', 'description' => 'Analyser les besoins du client et la faisabilité technique, puis organiser les pages, les données et les fonctionnalités.', 'misEnAvant' => false],
                ['icone' => 'Code', 'titre' => 'Développer et intégrer les modules', 'description' => 'Écrire le code des fonctionnalités, côté interface comme côté serveur, et les assembler en un site cohérent.', 'misEnAvant' => false],
                ['icone' => 'ShieldCheck', 'titre' => 'Tester le bon fonctionnement', 'description' => 'Vérifier chaque fonctionnalité, repérer les erreurs dans le code et les corriger avant la livraison.', 'misEnAvant' => false],
                ['icone' => 'Rocket', 'titre' => 'Mettre le site en ligne', 'description' => 'Déployer le site sur un serveur, le rendre accessible au public et suivre ses premières mises à jour.', 'misEnAvant' => false],
                ['icone' => 'Search', 'titre' => 'Référencer le site', 'description' => 'Optimiser le contenu et la structure pour que le site soit bien trouvé par les moteurs de recherche.', 'misEnAvant' => false],
                ['icone' => 'Lightbulb', 'titre' => 'Développer de solides bases en logique de conception', 'description' => 'Analyser un problème, construire l’algorithme qui le résout et l’écrire en pseudo-code avant de passer au code.', 'misEnAvant' => false],
                ['icone' => 'Smartphone', 'titre' => 'Adapter les sites aux mobiles', 'description' => 'Concevoir des interfaces responsives qui restent claires et agréables sur smartphone, tablette et ordinateur.', 'misEnAvant' => false],
                ['icone' => 'Users', 'titre' => 'Travailler en groupe en méthode agile', 'description' => 'Mener un projet à plusieurs, se répartir les tâches et avancer par étapes courtes avec les méthodes Agile et SCRUM.', 'misEnAvant' => false],
            ],
            'qualitesDescription' => 'Être Web Developer, ce n’est pas seulement écrire du code. Calme, minutieux et précis, vous apprendrez à garder votre sang-froid face à un bug et à écouter votre client pour comprendre son besoin. Ces qualités ne sont pas forcément innées : la formation vous aide à les développer.',
            'organismeConditions' => 'Actiris',
            'conditions' => [
                ['titre' => 'Demandeur d\'emploi inscrit', 'detail' => 'Obligatoirement chez Actiris'],
                ['titre' => 'Diplôme', 'detail' => 'Sans diplôme de l’enseignement supérieur (titulaires du CESS non prioritaires)'],
                ['titre' => 'Résidence', 'detail' => 'Habiter en Région de Bruxelles-Capitale'],
                ['titre' => 'Âge minimal', 'detail' => 'Avoir au moins 18 ans'],
            ],
            'affirmationsProfil' => [
                'Je me demande souvent comment fonctionne un site ou une application que j’utilise.',
                'J’aime les énigmes logiques et chercher pas à pas pourquoi quelque chose ne marche pas.',
                'J’aimerais apprendre à coder et à utiliser l’IA comme outil de travail, même si je débute.',
                'Je peux rester concentré(e) longtemps devant un écran et travailler avec précision.',
                'Je peux m’investir pendant un an dans une formation intensive en journée, puis dans un stage de six semaines en entreprise.',
            ],
            'titreMotsAccent' => 2,
            'bandeauTitre' => 'Devenez développeur web à l’ère de l’intelligence artificielle.',
            'bandeauTexte' => 'Vous apprenez à utiliser l’IA comme soutien au développement, avec des outils comme Claude Code, tout en gardant la maîtrise de votre code : comprendre, vérifier et corriger ce que vous livrez.',
            'metierTitre' => 'Qu’allez-vous',
            'metierTitreAccent' => 'apprendre à développer ?',
            'qualitesTitre' => 'Votre rigueur et votre sens de l’écoute font la différence',
            'programmeDescription' => 'La formation suit une progression claire : une préformation pour poser les bases du web et de la logique, puis une formation qualifiante qui vous mène de l’interface au serveur, aux frameworks et au développement assisté par l’IA, jusqu’au stage en entreprise.',
            'autoEvaluationDescription' => 'Vous n’avez pas besoin de savoir déjà coder pour vous projeter. Dites simplement ce qui vous attire : ce questionnaire sert à réfléchir, pas à vous sélectionner.',
            'admissionDescription' => 'La formation est gratuite et s’adresse aux personnes de 18 ans ou plus, inscrites comme chercheuses d’emploi chez Actiris, habitant la Région bruxelloise et sans diplôme de l’enseignement supérieur. Les personnes titulaires du CESS ne sont pas prioritaires. Les conditions d’entrée sont vérifiées lors de la candidature.',
            'admissionNote' => 'Recrutement en cours pour la session qui débute le 4 janvier 2027.',
            'qualitesPoints' => [
                'Garder son calme et chercher l’erreur avec méthode',
                'Écouter le client et comprendre son besoin',
                'Découper un problème et le résoudre étape par étape',
            ],
            'admissionEtapes' => [
                ['titre' => 'Séance d’information', 'description' => 'Présentation du métier, du parcours, du cadre de formation et réponses à vos questions.'],
                ['titre' => 'Tests de prérequis', 'description' => 'Évaluation des connaissances de base en français, calcul et logique.'],
                ['titre' => 'Entretien individuel', 'description' => 'Échange sur votre motivation, votre projet professionnel et vos disponibilités.'],
                ['titre' => 'Décision & inscription', 'description' => 'Validation du dossier et communication des étapes avant l’entrée en préformation.'],
            ],
            'informations' => [
                [
                    'icone' => 'CalendarDays',
                    'titre' => 'Session · janvier 2027 à février 2028',
                    'texte' => null,
                    'details' => [
                        ['libelle' => 'Préformation', 'badge' => '210 h', 'texte' => '4 janvier → 12 février 2027 · poser les bases'],
                        ['libelle' => 'Formation qualifiante', 'badge' => '1 225 h', 'texte' => '22 février 2027 → 18 février 2028 · stage compris'],
                    ],
                ],
                ['icone' => 'Clock', 'titre' => 'Horaires de cours', 'texte' => 'Cours du jour à Bruxelles, de 9 h à 16 h 30.'],
                ['icone' => 'Award', 'titre' => 'Stage et attestation de compétences', 'texte' => 'Vous réalisez un stage de six semaines en entreprise, prévu en février 2028. Une attestation de compétences vous est remise après le stage, selon les compétences acquises.'],
            ],
            'volets' => [
                [
                    'libelleOnglet' => 'Bases du web',
                    'titre' => 'Poser les bases : du code à la page web',
                    'icone' => 'Globe',
                    'description' => 'La préformation (210 h, du 4 janvier au 12 février 2027) vous fait découvrir le métier en pratique : vous écrivez vos premières pages, vous comprenez comment un site est organisé et vous entraînez votre logique.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Écrire ses premières pages', 'description' => 'Structurer un contenu en HTML et le mettre en forme avec CSS.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Comprendre l’architecture d’un site', 'description' => 'Savoir comment s’organisent les pages, les liens, la navigation et les interfaces.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Penser comme un développeur', 'description' => 'Découvrir l’algorithmique et la logique : découper un problème en étapes, l’écrire en pseudo-code, puis comprendre comment il se traduit en code.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Un premier bilan concret', 'description' => 'En fin de préformation, un travail d’intégration mesure vos progrès et vous réalisez l’interview d’un professionnel du secteur, avec la présentation de son entreprise.'],
                    ],
                    'matieres' => ['HTML, CSS de base', 'Architecture d’un site', 'Algorithmique', 'Navigation et interfaces', 'Logique', 'Apprendre à apprendre'],
                    'logiciels' => [
                        ['nom' => 'HTML et CSS', 'description' => 'Les deux langages de base de toute page web.'],
                        ['nom' => 'Éditeur de code (VS Code)', 'description' => 'Écrire, organiser et relire son code avec VS Code.'],
                        ['nom' => 'Navigateur et outils de développement', 'description' => 'Inspecter une page et comprendre ce qui s’affiche.'],
                        ['nom' => 'GitHub', 'description' => 'Déposer, partager et suivre ses travaux.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Algorithmique & logique',
                    'titre' => 'Penser la logique avant le code',
                    'icone' => 'Brain',
                    'description' => 'L’algorithmique est le fil rouge de la formation. Dès la préformation, puis tout au long de la formation qualifiante, vous apprenez à analyser un problème, à construire la logique qui le résout et à la traduire en code.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Découper un problème', 'description' => 'Analyser une demande et la décomposer en étapes simples et ordonnées.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Écrire en pseudo-code', 'description' => 'Décrire la solution en langage clair avant de la coder, pour la discuter et la vérifier.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Construire une logique complète', 'description' => 'Utiliser conditions, boucles, fonctions et structures de données.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Comprendre le code, même généré par l’IA', 'description' => 'Lire un programme, en suivre la logique pas à pas et repérer ce qui ne va pas.'],
                    ],
                    'matieres' => ['Algorithmique', 'Logique', 'Pseudo-code', 'Structures de données'],
                    'logiciels' => [
                        ['nom' => 'Pseudo-code', 'description' => 'Écrire la logique d’un programme avant de le coder.'],
                        ['nom' => 'JavaScript, PHP et Python', 'description' => 'Langages de mise en pratique des algorithmes.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Front-end',
                    'titre' => 'Créer des interfaces claires et responsives',
                    'icone' => 'Monitor',
                    'description' => 'Vous développez la partie visible du site : des pages dynamiques, agréables à utiliser et adaptées à tous les écrans, en trouvant l’équilibre entre esthétique et possibilités techniques.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Maîtriser HTML et CSS avancés', 'description' => 'Construire des mises en page solides, accessibles et faciles à faire évoluer.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Rendre les pages interactives', 'description' => 'Utiliser JavaScript, AJAX et jQuery pour réagir aux actions de l’utilisateur sans recharger la page.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Développer avec React', 'description' => 'Créer des interfaces modernes à partir de composants réutilisables.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Penser mobile et référencement', 'description' => 'Adapter les sites aux smartphones et tablettes, soigner l’ergonomie et le référencement naturel.'],
                    ],
                    'matieres' => ['HTML, CSS avancé', 'Ergonomie', 'Responsive design', 'Référencement'],
                    'logiciels' => [
                        ['nom' => 'JavaScript, AJAX, jQuery', 'description' => 'Interactivité et échanges avec le serveur.'],
                        ['nom' => 'React JS', 'description' => 'Bibliothèque d’interfaces par composants.'],
                        ['nom' => 'Bootstrap', 'description' => 'Mises en page responsives rapides et cohérentes.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Back-end & données',
                    'titre' => 'Programmer le serveur et gérer les données',
                    'icone' => 'Database',
                    'description' => 'Vous passez de l’autre côté de l’écran : la logique qui fait tourner le site, les bases de données qui stockent l’information et les méthodes qui rendent un projet solide.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Programmer côté serveur', 'description' => 'Écrire la logique d’une application avec PHP 8, Python et Node.js.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Concevoir une base de données', 'description' => 'Modéliser, créer et interroger des données avec SQL (MySQL, MariaDB) et MongoDB.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Structurer son code', 'description' => 'Maîtriser l’algorithmique complète derrière chaque bloc de code, puis appliquer la POO et le modèle MVC pour un code clair et maintenable.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Modéliser avant de coder', 'description' => 'Représenter une application avec UML pour la discuter et la planifier.'],
                    ],
                    'matieres' => ['UML', 'POO (programmation orientée objet)', 'MVC (model view controller)'],
                    'logiciels' => [
                        ['nom' => 'PHP 8', 'description' => 'Langage serveur très utilisé pour les sites web.'],
                        ['nom' => 'Python', 'description' => 'Langage polyvalent, aussi utilisé avec Django.'],
                        ['nom' => 'Node.js', 'description' => 'JavaScript côté serveur.'],
                        ['nom' => 'SQL : MySQL / MariaDB', 'description' => 'Bases de données relationnelles.'],
                        ['nom' => 'MongoDB', 'description' => 'Base de données orientée documents.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Frameworks & IA',
                    'titre' => 'Développer comme en entreprise, avec l’IA',
                    'icone' => 'Sparkles',
                    'description' => 'Vous travaillez avec les outils des équipes professionnelles : frameworks, CMS, versionnage, conteneurs et méthodes agiles. Vous apprenez aussi à utiliser l’IA comme soutien au développement, en gardant un regard critique sur le code produit.',
                    'misEnAvant' => true,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Utiliser des frameworks', 'description' => 'Construire plus vite des applications robustes avec Symfony, Django et Express.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Créer avec un CMS', 'description' => 'Mettre en place et personnaliser un site WordPress que le client pourra gérer seul.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Travailler en équipe', 'description' => 'Versionner son code avec Git et GitHub, conteneuriser avec Docker et gérer un projet en Agile et SCRUM.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Coder avec l’IA', 'description' => 'Utiliser Claude Code et d’autres IA pour expliquer, générer, tester et corriger du code, tout en vérifiant le résultat.'],
                    ],
                    'matieres' => ['Gestion de projets avec Agile et SCRUM', 'Utilisation des IA comme soutien au développement', 'CMS (WordPress)'],
                    'logiciels' => [
                        ['nom' => 'Symfony (PHP / SQL)', 'description' => 'Framework PHP pour des applications web structurées.'],
                        ['nom' => 'Django (Python - PostgreSQL)', 'description' => 'Framework Python avec base PostgreSQL.'],
                        ['nom' => 'Express (JavaScript)', 'description' => 'Framework serveur pour Node.js.'],
                        ['nom' => 'WordPress', 'description' => 'CMS le plus répandu pour les sites clients.'],
                        ['nom' => 'Git / GitHub', 'description' => 'Versionnage et travail collaboratif sur le code.'],
                        ['nom' => 'Docker', 'description' => 'Environnements de développement reproductibles.'],
                        ['nom' => 'Claude Code', 'description' => 'Assistant de développement par IA.'],
                    ],
                ],
                [
                    'libelleOnglet' => 'Stage & emploi',
                    'titre' => 'Préparer son insertion professionnelle',
                    'icone' => 'Briefcase',
                    'description' => 'Les cours généraux, les travaux d’intégration et le stage font le lien entre vos apprentissages et le monde du travail.',
                    'misEnAvant' => false,
                    'badge' => null,
                    'elements' => [
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Valider ses compétences', 'description' => 'Plusieurs fois dans l’année, quelques jours de travail d’intégration permettent de vérifier les compétences acquises.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Communiquer en milieu professionnel', 'description' => 'Expliquer un choix technique et lire une documentation en anglais.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Vivre six semaines de stage', 'description' => 'Mettre en pratique ses acquis dans une entreprise, en février 2028.'],
                        ['etiquette' => null, 'icone' => null, 'titre' => 'Préparer ses candidatures', 'description' => 'Travailler le CV, les lettres et les entretiens, puis recevoir une attestation de compétences après le stage.'],
                    ],
                    'matieres' => ['Technique de recherche d’emploi', 'Anglais technique', 'Apprendre à apprendre'],
                    'logiciels' => [
                        ['nom' => 'GitHub (portfolio de projets)', 'description' => 'Montrer vos réalisations aux employeurs.'],
                        ['nom' => 'Outils de candidature et de présentation', 'description' => 'Dossiers, candidatures et entraînement aux entretiens.'],
                    ],
                ],
            ],
        ],
    ];
}
