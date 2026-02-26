<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251003183002 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE work_schedules (id INT AUTO_INCREMENT NOT NULL, meeting_request_id INT NOT NULL, schedule JSON NOT NULL, status VARCHAR(50) NOT NULL, family_message LONGTEXT DEFAULT NULL, caregiver_message LONGTEXT DEFAULT NULL, caregiver_modifications JSON DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, start_date DATE DEFAULT NULL, next_review_date DATE DEFAULT NULL, INDEX IDX_533374DBFBEE461B (meeting_request_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE work_schedules ADD CONSTRAINT FK_533374DBFBEE461B FOREIGN KEY (meeting_request_id) REFERENCES meeting_request (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work_schedules DROP FOREIGN KEY FK_533374DBFBEE461B');
        $this->addSql('DROP TABLE work_schedules');
    }
}
