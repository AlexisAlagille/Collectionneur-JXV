<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211082655 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Convert schema tables to InnoDB and add foreign keys.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE console ENGINE = InnoDB');
        $this->addSql('ALTER TABLE avoir_etat_console ENGINE = InnoDB');
        $this->addSql('ALTER TABLE editeur ENGINE = InnoDB');
        $this->addSql('ALTER TABLE etat ENGINE = InnoDB');
        $this->addSql('ALTER TABLE image ENGINE = InnoDB');
        $this->addSql('ALTER TABLE jeux ENGINE = InnoDB');
        $this->addSql('ALTER TABLE appartenir ENGINE = InnoDB');
        $this->addSql('ALTER TABLE avoir_etat_jeu ENGINE = InnoDB');
        $this->addSql('ALTER TABLE message ENGINE = InnoDB');
        $this->addSql('ALTER TABLE type_jeu ENGINE = InnoDB');
        $this->addSql('ALTER TABLE utilisateur ENGINE = InnoDB');
        $this->addSql('ALTER TABLE collection_jeux ENGINE = InnoDB');
        $this->addSql('ALTER TABLE collection_consoles ENGINE = InnoDB');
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
        $this->addSql('ALTER TABLE appartenir DROP FOREIGN KEY FK_A2A0D90CEC2AA9D2');
        $this->addSql('ALTER TABLE appartenir DROP FOREIGN KEY FK_A2A0D90C72F9DD9F');
        $this->addSql('ALTER TABLE avoir_etat_console DROP FOREIGN KEY FK_4017D34672F9DD9F');
        $this->addSql('ALTER TABLE avoir_etat_console DROP FOREIGN KEY FK_4017D346D5E86FF');
        $this->addSql('ALTER TABLE avoir_etat_jeu DROP FOREIGN KEY FK_556DBF43EC2AA9D2');
        $this->addSql('ALTER TABLE avoir_etat_jeu DROP FOREIGN KEY FK_556DBF43D5E86FF');
        $this->addSql('ALTER TABLE collection_consoles DROP FOREIGN KEY FK_C8BA144DFB88E14F');
        $this->addSql('ALTER TABLE collection_consoles DROP FOREIGN KEY FK_C8BA144D72F9DD9F');
        $this->addSql('ALTER TABLE collection_jeux DROP FOREIGN KEY FK_7D2299E3FB88E14F');
        $this->addSql('ALTER TABLE collection_jeux DROP FOREIGN KEY FK_7D2299E3EC2AA9D2');
        $this->addSql('ALTER TABLE console DROP FOREIGN KEY FK_3603CFB63375BD21');
        $this->addSql('ALTER TABLE console DROP FOREIGN KEY FK_3603CFB63DA5256D');
        $this->addSql('ALTER TABLE jeux DROP FOREIGN KEY FK_3755B50DAF495216');
        $this->addSql('ALTER TABLE jeux DROP FOREIGN KEY FK_3755B50D3DA5256D');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F19EB6921');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F7EE5403C');
        $this->addSql('ALTER TABLE console ENGINE = MyISAM');
        $this->addSql('ALTER TABLE avoir_etat_console ENGINE = MyISAM');
        $this->addSql('ALTER TABLE editeur ENGINE = MyISAM');
        $this->addSql('ALTER TABLE etat ENGINE = MyISAM');
        $this->addSql('ALTER TABLE image ENGINE = MyISAM');
        $this->addSql('ALTER TABLE jeux ENGINE = MyISAM');
        $this->addSql('ALTER TABLE appartenir ENGINE = MyISAM');
        $this->addSql('ALTER TABLE avoir_etat_jeu ENGINE = MyISAM');
        $this->addSql('ALTER TABLE message ENGINE = MyISAM');
        $this->addSql('ALTER TABLE type_jeu ENGINE = MyISAM');
        $this->addSql('ALTER TABLE utilisateur ENGINE = MyISAM');
        $this->addSql('ALTER TABLE collection_jeux ENGINE = MyISAM');
        $this->addSql('ALTER TABLE collection_consoles ENGINE = MyISAM');
    }
}
