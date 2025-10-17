<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251008130124 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE fruit ADD of_profile_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE fruit ADD CONSTRAINT FK_A00BD29725AED32D FOREIGN KEY (of_profile_id) REFERENCES profile (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_A00BD29725AED32D ON fruit (of_profile_id)');
        $this->addSql('ALTER TABLE vegetable ADD of_profile_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE vegetable ADD CONSTRAINT FK_DB9894F725AED32D FOREIGN KEY (of_profile_id) REFERENCES profile (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_DB9894F725AED32D ON vegetable (of_profile_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE vegetable DROP CONSTRAINT FK_DB9894F725AED32D');
        $this->addSql('DROP INDEX IDX_DB9894F725AED32D');
        $this->addSql('ALTER TABLE vegetable DROP of_profile_id');
        $this->addSql('ALTER TABLE fruit DROP CONSTRAINT FK_A00BD29725AED32D');
        $this->addSql('DROP INDEX IDX_A00BD29725AED32D');
        $this->addSql('ALTER TABLE fruit DROP of_profile_id');
    }
}
