<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216110001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add optional release dates to games and consoles.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE jeux ADD date_sortie DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE console ADD date_sortie DATE DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE jeux DROP date_sortie');
        $this->addSql('ALTER TABLE console DROP date_sortie');
    }
}
