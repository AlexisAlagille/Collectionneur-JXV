<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261217094600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Correct the invalid zero release year for Super Mario Bros.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE jeux SET annee_sortie = 1985 WHERE titre = 'Super Mario Bros.' AND annee_sortie = 0");
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('The corrected release year cannot be restored to an invalid value.');
    }
}
