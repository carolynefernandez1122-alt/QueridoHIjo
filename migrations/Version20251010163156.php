<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251010163156 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE payments (id INT AUTO_INCREMENT NOT NULL, family_id INT NOT NULL, caregiver_id INT NOT NULL, work_schedule_id INT DEFAULT NULL, stripe_session_id VARCHAR(255) NOT NULL, stripe_payment_intent_id VARCHAR(255) DEFAULT NULL, amount NUMERIC(10, 2) NOT NULL, platform_commission NUMERIC(10, 2) NOT NULL, caregiver_amount NUMERIC(10, 2) NOT NULL, status VARCHAR(50) NOT NULL, description LONGTEXT DEFAULT NULL, metadata JSON DEFAULT NULL, created_at DATETIME NOT NULL, completed_at DATETIME DEFAULT NULL, INDEX IDX_65D29B32C35E566A (family_id), INDEX IDX_65D29B3241946261 (caregiver_id), INDEX IDX_65D29B32BBCA2216 (work_schedule_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE payments ADD CONSTRAINT FK_65D29B32C35E566A FOREIGN KEY (family_id) REFERENCES family (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE payments ADD CONSTRAINT FK_65D29B3241946261 FOREIGN KEY (caregiver_id) REFERENCES caregiver (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE payments ADD CONSTRAINT FK_65D29B32BBCA2216 FOREIGN KEY (work_schedule_id) REFERENCES work_schedules (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payments DROP FOREIGN KEY FK_65D29B32C35E566A');
        $this->addSql('ALTER TABLE payments DROP FOREIGN KEY FK_65D29B3241946261');
        $this->addSql('ALTER TABLE payments DROP FOREIGN KEY FK_65D29B32BBCA2216');
        $this->addSql('DROP TABLE payments');
    }
}
