<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Ajoute aux piliers du programme les encadrés « Cours généraux et matières » et « Logiciels et outils »
 * (maquette HTML « Web Developer Full Stack »).
 *
 * Migration écrite à la main : le schéma présente un écart préexistant sans rapport, volontairement non embarqué.
 */
final class Version20261203100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Matières et logiciels des piliers du programme des formations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE formation_pilier ADD matieres JSON DEFAULT '[]' NOT NULL, ADD logiciels JSON DEFAULT '[]' NOT NULL");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation_pilier DROP matieres, DROP logiciels');
    }
}
