<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Renomme les « piliers » du programme d'une formation en « volets » : table formation_pilier → formation_volet.
 * Les données sont conservées (RENAME TABLE) ; l'index et la clé étrangère prennent les noms générés par Doctrine.
 */
final class Version20261203120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Renommage de la table formation_pilier en formation_volet';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation_pilier DROP FOREIGN KEY FK_9EAC80955200282E');
        $this->addSql('RENAME TABLE formation_pilier TO formation_volet');
        $this->addSql('ALTER TABLE formation_volet RENAME INDEX IDX_9EAC80955200282E TO IDX_AB5183D15200282E');
        $this->addSql('ALTER TABLE formation_volet ADD CONSTRAINT FK_AB5183D15200282E FOREIGN KEY (formation_id) REFERENCES formation (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation_volet DROP FOREIGN KEY FK_AB5183D15200282E');
        $this->addSql('RENAME TABLE formation_volet TO formation_pilier');
        $this->addSql('ALTER TABLE formation_pilier RENAME INDEX IDX_AB5183D15200282E TO IDX_9EAC80955200282E');
        $this->addSql('ALTER TABLE formation_pilier ADD CONSTRAINT FK_9EAC80955200282E FOREIGN KEY (formation_id) REFERENCES formation (id) ON DELETE CASCADE');
    }
}
