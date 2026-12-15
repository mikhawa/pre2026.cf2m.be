<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Photo de chaque volet du programme (téléversée dans EasyAdmin, affichée à droite du volet
 * sur la page formation). updated_at permet à VichUploader d'enregistrer un nouveau fichier.
 */
final class Version20261204100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Photo des volets du programme des formations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation_volet ADD image VARCHAR(255) DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation_volet DROP image, DROP updated_at');
    }
}
