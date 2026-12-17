<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261217084506 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store game and console release years as year values.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE console ADD annee_sortie SMALLINT DEFAULT NULL');
        $this->addSql('UPDATE console SET annee_sortie = YEAR(date_sortie) WHERE date_sortie IS NOT NULL');
        $this->addSql('ALTER TABLE console DROP date_sortie');
        $this->addSql('ALTER TABLE jeux ADD annee_sortie SMALLINT DEFAULT NULL');
        $this->addSql('UPDATE jeux SET annee_sortie = YEAR(date_sortie) WHERE date_sortie IS NOT NULL');
        $this->addSql('ALTER TABLE jeux DROP date_sortie');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE console ADD date_sortie DATE DEFAULT NULL');
        $this->addSql("UPDATE console SET date_sortie = STR_TO_DATE(CONCAT(LPAD(annee_sortie, 4, '0'), '-01-01'), '%Y-%m-%d') WHERE annee_sortie IS NOT NULL");
        $this->addSql('ALTER TABLE console DROP annee_sortie');
        $this->addSql('ALTER TABLE jeux ADD date_sortie DATE DEFAULT NULL');
        $this->addSql("UPDATE jeux SET date_sortie = STR_TO_DATE(CONCAT(LPAD(annee_sortie, 4, '0'), '-01-01'), '%Y-%m-%d') WHERE annee_sortie IS NOT NULL");
        $this->addSql('ALTER TABLE jeux DROP annee_sortie');
    }
}
