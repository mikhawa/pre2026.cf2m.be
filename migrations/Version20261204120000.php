<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Accroche du hero de la page formation (phrase en gras sous le titre).
 */
final class Version20261204120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Accroche du hero des formations';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation ADD accroche VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE formation DROP accroche');
    }
}
