<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251003212858 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add initial services configuration';
    }

    public function up(Schema $schema): void
    {
        $services = [
            'Ayuda a la autonomía',
            'Ayuda en la vida diaria',
            'Compañía y vida social',
            'Presencia nocturna',
            'Apoyo post-hospitalización',
            'Cuidados especializados (Alzheimer, Parkinson)',
            'Ayuda con la movilidad',
            'Preparación de comidas',
            'Gestión de medicamentos',
            'Acompañamiento médico',
            'Actividades recreativas',
            'Ayuda con higiene personal'
        ];

        $servicesJson = json_encode($services, JSON_UNESCAPED_UNICODE);

        $this->addSql("
            INSERT INTO site_config (config_key, value, type, description, updated_at)
            VALUES ('services', :services, 'json_array', 'Services proposés par les cuidadores sur la plateforme', NOW())
            ON DUPLICATE KEY UPDATE value = :services, updated_at = NOW()
        ", ['services' => $servicesJson]);
    }

    public function down(Schema $schema): void
    {
        $this->addSql("DELETE FROM site_config WHERE config_key = 'services'");
    }
}
