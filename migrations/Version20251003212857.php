<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251003212857 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create site_config table for storing platform configuration';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE IF NOT EXISTS site_config (
                id INT AUTO_INCREMENT NOT NULL,
                config_key VARCHAR(100) NOT NULL,
                value TEXT NOT NULL,
                type VARCHAR(50) NOT NULL DEFAULT "string",
                description VARCHAR(255) DEFAULT NULL,
                updated_at DATETIME NOT NULL,
                UNIQUE INDEX UNIQ_CONFIG_KEY (config_key),
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE site_config');
    }
}
