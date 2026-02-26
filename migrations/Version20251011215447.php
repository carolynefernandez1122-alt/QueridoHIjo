<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251011215447 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add trabajo interno (live-in work) fields to Caregiver and WorkSchedule entities';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE caregiver ADD work_mode VARCHAR(20) DEFAULT \'hourly\' NOT NULL, ADD monthly_rate NUMERIC(10, 2) DEFAULT NULL, ADD accepts_pets TINYINT(1) DEFAULT NULL, ADD is_smoker TINYINT(1) DEFAULT NULL, ADD dietary_regime VARCHAR(50) DEFAULT NULL, ADD has_driver_license TINYINT(1) DEFAULT NULL, ADD available_immediately TINYINT(1) DEFAULT NULL, ADD available_from DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE work_schedules ADD work_mode VARCHAR(20) DEFAULT \'hourly\' NOT NULL, ADD agreed_rate NUMERIC(10, 2) DEFAULT NULL, ADD days_off LONGTEXT DEFAULT NULL, ADD accommodation_details JSON DEFAULT NULL, ADD end_reason VARCHAR(50) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE caregiver DROP work_mode, DROP monthly_rate, DROP accepts_pets, DROP is_smoker, DROP dietary_regime, DROP has_driver_license, DROP available_immediately, DROP available_from');
        $this->addSql('ALTER TABLE work_schedules DROP work_mode, DROP agreed_rate, DROP days_off, DROP accommodation_details, DROP end_reason');
    }
}
