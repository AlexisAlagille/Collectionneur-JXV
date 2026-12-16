<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216110000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add console manufacturers and link publishers to games.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE fabricant (idFabricant INT AUTO_INCREMENT NOT NULL, nom_fabricant VARCHAR(100) NOT NULL, PRIMARY KEY (idFabricant)) DEFAULT CHARACTER SET utf8 ENGINE=InnoDB');
        $this->addSql('INSERT INTO fabricant (idFabricant, nom_fabricant) SELECT idEditeur, nom_editeur FROM editeur');
        $this->addSql("INSERT INTO fabricant (nom_fabricant) SELECT 'Sony' WHERE NOT EXISTS (SELECT 1 FROM fabricant WHERE LOWER(nom_fabricant) = 'sony')");
        $this->addSql("INSERT INTO fabricant (nom_fabricant) SELECT 'Nintendo' WHERE NOT EXISTS (SELECT 1 FROM fabricant WHERE LOWER(nom_fabricant) = 'nintendo')");
        $this->addSql("INSERT INTO fabricant (nom_fabricant) SELECT 'Xbox' WHERE NOT EXISTS (SELECT 1 FROM fabricant WHERE LOWER(nom_fabricant) = 'xbox')");
        $this->addSql("INSERT INTO fabricant (nom_fabricant) SELECT 'Sega' WHERE NOT EXISTS (SELECT 1 FROM fabricant WHERE LOWER(nom_fabricant) = 'sega')");
        $this->addSql("INSERT INTO fabricant (nom_fabricant) SELECT 'Atari' WHERE NOT EXISTS (SELECT 1 FROM fabricant WHERE LOWER(nom_fabricant) = 'atari')");
        $this->addSql('ALTER TABLE console DROP FOREIGN KEY FK_3603CFB63375BD21');
        $this->addSql('DROP INDEX IDX_3603CFB63375BD21 ON console');
        $this->addSql('ALTER TABLE console CHANGE editeur_id fabricant_id INT NOT NULL');
        $this->addSql('CREATE INDEX IDX_3603CFB6CBAAAAB3 ON console (fabricant_id)');
        $this->addSql('ALTER TABLE console ADD CONSTRAINT FK_3603CFB6CBAAAAB3 FOREIGN KEY (fabricant_id) REFERENCES fabricant (idFabricant)');
        $this->addSql('ALTER TABLE jeux ADD editeur_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_3755B50D3375BD21 ON jeux (editeur_id)');
        $this->addSql('ALTER TABLE jeux ADD CONSTRAINT FK_3755B50D3375BD21 FOREIGN KEY (editeur_id) REFERENCES editeur (idEditeur)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE jeux DROP FOREIGN KEY FK_3755B50D3375BD21');
        $this->addSql('DROP INDEX IDX_3755B50D3375BD21 ON jeux');
        $this->addSql('ALTER TABLE jeux DROP editeur_id');
        $this->addSql('ALTER TABLE console DROP FOREIGN KEY FK_3603CFB6CBAAAAB3');
        $this->addSql('DROP INDEX IDX_3603CFB6CBAAAAB3 ON console');
        $this->addSql('ALTER TABLE console CHANGE fabricant_id editeur_id INT NOT NULL');
        $this->addSql('CREATE INDEX IDX_3603CFB63375BD21 ON console (editeur_id)');
        $this->addSql('ALTER TABLE console ADD CONSTRAINT FK_3603CFB63375BD21 FOREIGN KEY (editeur_id) REFERENCES editeur (idEditeur)');
        $this->addSql('DROP TABLE fabricant');
    }
}
