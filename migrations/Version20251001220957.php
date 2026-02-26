<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251001220957 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE meeting_request (id INT AUTO_INCREMENT NOT NULL, family_id INT NOT NULL, caregiver_id INT NOT NULL, meeting_date DATE NOT NULL, time_slot VARCHAR(50) NOT NULL, address VARCHAR(255) NOT NULL, postal_code VARCHAR(10) NOT NULL, city VARCHAR(100) NOT NULL, notes LONGTEXT DEFAULT NULL, status VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, INDEX IDX_A345C712C35E566A (family_id), INDEX IDX_A345C71241946261 (caregiver_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE meeting_request ADD CONSTRAINT FK_A345C712C35E566A FOREIGN KEY (family_id) REFERENCES family (id)');
        $this->addSql('ALTER TABLE meeting_request ADD CONSTRAINT FK_A345C71241946261 FOREIGN KEY (caregiver_id) REFERENCES caregiver (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE meeting_request DROP FOREIGN KEY FK_A345C712C35E566A');
        $this->addSql('ALTER TABLE meeting_request DROP FOREIGN KEY FK_A345C71241946261');
        $this->addSql('DROP TABLE meeting_request');
    }
}
