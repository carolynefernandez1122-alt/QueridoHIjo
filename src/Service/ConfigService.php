<?php

namespace App\Service;

use App\Entity\SiteConfig;
use Doctrine\ORM\EntityManagerInterface;

class ConfigService
{
    private array $cache = [];

    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Get a config value by key
     */
    public function get(string $key, mixed $default = null): mixed
    {
        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        $config = $this->entityManager->getRepository(SiteConfig::class)
            ->findOneBy(['configKey' => $key]);

        if (!$config) {
            return $default;
        }

        $value = $config->getDecodedValue();
        $this->cache[$key] = $value;

        return $value;
    }

    /**
     * Get available services
     */
    public function getServices(): array
    {
        return $this->get('services', [
            'Ayuda a la autonomía',
            'Ayuda en la vida diaria',
            'Compañía y vida social',
            'Presencia nocturna',
            'Apoyo post-hospitalización',
        ]);
    }
}
