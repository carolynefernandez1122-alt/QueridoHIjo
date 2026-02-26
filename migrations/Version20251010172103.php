<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251010172103 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payments ADD claim_period_ends_at DATETIME DEFAULT NULL, ADD transferred_to_caregiver TINYINT(1) DEFAULT 0 NOT NULL, ADD transferred_at DATETIME DEFAULT NULL, ADD transfer_reference VARCHAR(255) DEFAULT NULL, ADD transfer_notes LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payments DROP claim_period_ends_at, DROP transferred_to_caregiver, DROP transferred_at, DROP transfer_reference, DROP transfer_notes');
    }
}
