<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Textes de la page détail propres à chaque formation (maquette « Web Developer Full Stack ») :
 * bandeau du hero, titre de la section métier, bloc qualités, intros du programme, de l'auto-évaluation et de l'admission,
 * étapes et note d'admission, cartes « Informations & modalités ». Colonnes nullables : la SPA garde ses textes par défaut.
 */
final class Version20261203140000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Textes personnalisables de la page détail des formations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation ADD bandeau_titre VARCHAR(255) DEFAULT NULL, ADD bandeau_texte LONGTEXT DEFAULT NULL, ADD metier_titre VARCHAR(150) DEFAULT NULL, ADD metier_titre_accent VARCHAR(150) DEFAULT NULL, ADD qualites_titre VARCHAR(255) DEFAULT NULL, ADD qualites_points JSON DEFAULT NULL, ADD programme_description LONGTEXT DEFAULT NULL, ADD auto_evaluation_description LONGTEXT DEFAULT NULL, ADD admission_description LONGTEXT DEFAULT NULL, ADD admission_etapes JSON DEFAULT NULL, ADD admission_note LONGTEXT DEFAULT NULL, ADD informations JSON DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation DROP bandeau_titre, DROP bandeau_texte, DROP metier_titre, DROP metier_titre_accent, DROP qualites_titre, DROP qualites_points, DROP programme_description, DROP auto_evaluation_description, DROP admission_description, DROP admission_etapes, DROP admission_note, DROP informations');
    }
}
