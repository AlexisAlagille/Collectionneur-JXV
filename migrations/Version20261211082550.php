<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211082550 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE console (idConsole INT AUTO_INCREMENT NOT NULL, nom_console VARCHAR(100) NOT NULL, type_console VARCHAR(100) NOT NULL, date_mise_en_collection DATETIME NOT NULL, editeur_id INT NOT NULL, image_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_3603CFB63DA5256D (image_id), INDEX IDX_3603CFB63375BD21 (editeur_id), PRIMARY KEY (idConsole)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE avoir_etat_console (console_id INT NOT NULL, etat_id INT NOT NULL, INDEX IDX_4017D34672F9DD9F (console_id), INDEX IDX_4017D346D5E86FF (etat_id), PRIMARY KEY (console_id, etat_id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE editeur (idEditeur INT AUTO_INCREMENT NOT NULL, nom_editeur VARCHAR(100) NOT NULL, PRIMARY KEY (idEditeur)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE etat (idEtat INT AUTO_INCREMENT NOT NULL, libelle_etat VARCHAR(100) NOT NULL, PRIMARY KEY (idEtat)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE image (idImage INT AUTO_INCREMENT NOT NULL, lien VARCHAR(2048) NOT NULL, PRIMARY KEY (idImage)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE jeux (idJeux INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, prix_brocante NUMERIC(10, 2) NOT NULL, prix_marche NUMERIC(10, 2) NOT NULL, date_mise_en_collection DATETIME NOT NULL, type_jeu_id INT NOT NULL, image_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_3755B50D3DA5256D (image_id), INDEX IDX_3755B50DAF495216 (type_jeu_id), PRIMARY KEY (idJeux)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE appartenir (jeux_id INT NOT NULL, console_id INT NOT NULL, INDEX IDX_A2A0D90CEC2AA9D2 (jeux_id), INDEX IDX_A2A0D90C72F9DD9F (console_id), PRIMARY KEY (jeux_id, console_id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE avoir_etat_jeu (jeux_id INT NOT NULL, etat_id INT NOT NULL, INDEX IDX_556DBF43EC2AA9D2 (jeux_id), INDEX IDX_556DBF43D5E86FF (etat_id), PRIMARY KEY (jeux_id, etat_id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE message (idMessage INT AUTO_INCREMENT NOT NULL, description LONGTEXT NOT NULL, client_id INT NOT NULL, administrateur_id INT NOT NULL, INDEX IDX_B6BD307F19EB6921 (client_id), INDEX IDX_B6BD307F7EE5403C (administrateur_id), PRIMARY KEY (idMessage)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE type_jeu (idType INT AUTO_INCREMENT NOT NULL, nom_type VARCHAR(100) NOT NULL, PRIMARY KEY (idType)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE utilisateur (idUtilisateur INT AUTO_INCREMENT NOT NULL, mail VARCHAR(180) NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, login VARCHAR(100) NOT NULL, roles JSON NOT NULL, mdp VARCHAR(255) NOT NULL, type_utilisateur VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (mail), PRIMARY KEY (idUtilisateur)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE collection_jeux (utilisateur_id INT NOT NULL, jeux_id INT NOT NULL, INDEX IDX_7D2299E3FB88E14F (utilisateur_id), INDEX IDX_7D2299E3EC2AA9D2 (jeux_id), PRIMARY KEY (utilisateur_id, jeux_id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('CREATE TABLE collection_consoles (utilisateur_id INT NOT NULL, console_id INT NOT NULL, INDEX IDX_C8BA144DFB88E14F (utilisateur_id), INDEX IDX_C8BA144D72F9DD9F (console_id), PRIMARY KEY (utilisateur_id, console_id)) DEFAULT CHARACTER SET utf8');
        $this->addSql('ALTER TABLE console ADD CONSTRAINT FK_3603CFB63375BD21 FOREIGN KEY (editeur_id) REFERENCES editeur (idEditeur)');
        $this->addSql('ALTER TABLE console ADD CONSTRAINT FK_3603CFB63DA5256D FOREIGN KEY (image_id) REFERENCES image (idImage) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE avoir_etat_console ADD CONSTRAINT FK_4017D34672F9DD9F FOREIGN KEY (console_id) REFERENCES console (idConsole)');
        $this->addSql('ALTER TABLE avoir_etat_console ADD CONSTRAINT FK_4017D346D5E86FF FOREIGN KEY (etat_id) REFERENCES etat (idEtat)');
        $this->addSql('ALTER TABLE jeux ADD CONSTRAINT FK_3755B50DAF495216 FOREIGN KEY (type_jeu_id) REFERENCES type_jeu (idType)');
        $this->addSql('ALTER TABLE jeux ADD CONSTRAINT FK_3755B50D3DA5256D FOREIGN KEY (image_id) REFERENCES image (idImage) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE appartenir ADD CONSTRAINT FK_A2A0D90CEC2AA9D2 FOREIGN KEY (jeux_id) REFERENCES jeux (idJeux)');
        $this->addSql('ALTER TABLE appartenir ADD CONSTRAINT FK_A2A0D90C72F9DD9F FOREIGN KEY (console_id) REFERENCES console (idConsole)');
        $this->addSql('ALTER TABLE avoir_etat_jeu ADD CONSTRAINT FK_556DBF43EC2AA9D2 FOREIGN KEY (jeux_id) REFERENCES jeux (idJeux)');
        $this->addSql('ALTER TABLE avoir_etat_jeu ADD CONSTRAINT FK_556DBF43D5E86FF FOREIGN KEY (etat_id) REFERENCES etat (idEtat)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F19EB6921 FOREIGN KEY (client_id) REFERENCES utilisateur (idUtilisateur)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F7EE5403C FOREIGN KEY (administrateur_id) REFERENCES utilisateur (idUtilisateur)');
        $this->addSql('ALTER TABLE collection_jeux ADD CONSTRAINT FK_7D2299E3FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (idUtilisateur)');
        $this->addSql('ALTER TABLE collection_jeux ADD CONSTRAINT FK_7D2299E3EC2AA9D2 FOREIGN KEY (jeux_id) REFERENCES jeux (idJeux)');
        $this->addSql('ALTER TABLE collection_consoles ADD CONSTRAINT FK_C8BA144DFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (idUtilisateur)');
        $this->addSql('ALTER TABLE collection_consoles ADD CONSTRAINT FK_C8BA144D72F9DD9F FOREIGN KEY (console_id) REFERENCES console (idConsole)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE console DROP FOREIGN KEY FK_3603CFB63375BD21');
        $this->addSql('ALTER TABLE console DROP FOREIGN KEY FK_3603CFB63DA5256D');
        $this->addSql('ALTER TABLE avoir_etat_console DROP FOREIGN KEY FK_4017D34672F9DD9F');
        $this->addSql('ALTER TABLE avoir_etat_console DROP FOREIGN KEY FK_4017D346D5E86FF');
        $this->addSql('ALTER TABLE jeux DROP FOREIGN KEY FK_3755B50DAF495216');
        $this->addSql('ALTER TABLE jeux DROP FOREIGN KEY FK_3755B50D3DA5256D');
        $this->addSql('ALTER TABLE appartenir DROP FOREIGN KEY FK_A2A0D90CEC2AA9D2');
        $this->addSql('ALTER TABLE appartenir DROP FOREIGN KEY FK_A2A0D90C72F9DD9F');
        $this->addSql('ALTER TABLE avoir_etat_jeu DROP FOREIGN KEY FK_556DBF43EC2AA9D2');
        $this->addSql('ALTER TABLE avoir_etat_jeu DROP FOREIGN KEY FK_556DBF43D5E86FF');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F19EB6921');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F7EE5403C');
        $this->addSql('ALTER TABLE collection_jeux DROP FOREIGN KEY FK_7D2299E3FB88E14F');
        $this->addSql('ALTER TABLE collection_jeux DROP FOREIGN KEY FK_7D2299E3EC2AA9D2');
        $this->addSql('ALTER TABLE collection_consoles DROP FOREIGN KEY FK_C8BA144DFB88E14F');
        $this->addSql('ALTER TABLE collection_consoles DROP FOREIGN KEY FK_C8BA144D72F9DD9F');
        $this->addSql('DROP TABLE console');
        $this->addSql('DROP TABLE avoir_etat_console');
        $this->addSql('DROP TABLE editeur');
        $this->addSql('DROP TABLE etat');
        $this->addSql('DROP TABLE image');
        $this->addSql('DROP TABLE jeux');
        $this->addSql('DROP TABLE appartenir');
        $this->addSql('DROP TABLE avoir_etat_jeu');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE type_jeu');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE collection_jeux');
        $this->addSql('DROP TABLE collection_consoles');
    }
}
