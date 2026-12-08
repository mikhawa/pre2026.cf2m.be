<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Nombre de derniers mots du titre affichés en couleur d'accent dans le hero de la page formation
 * (exemple : « Full Stack » pour « Web Developer Full Stack »). Nullable : 1 mot par défaut.
 */
final class Version20261203160000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Nombre de mots du titre en couleur dans le hero des formations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation ADD titre_mots_accent SMALLINT UNSIGNED DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation DROP titre_mots_accent');
    }
}
