<?php

namespace Beerfranz\LicenceClientBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Beerfranz\LicenceClientBundle\Entity\LicenceInstance;
use Symfony\Component\Uid\Uuid;

class LicenceInstanceRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private string $rootDir,
    )
    {
        parent::__construct($registry, LicenceInstance::class);
    }

    /**
     * Returns the singleton record or null
     */
    public function findSingleton(): ?LicenceInstance
    {
        $licenceInstance = $this->createQueryBuilder('c')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($licenceInstance !== null)
        {
            return $licenceInstance;
        }

        $id = Uuid::v4()->toRfc4122();
        return LicenceInstance($id);
    }

    public function generateCodeVersion(): ?string
    {
        $directories = ['src', 'templates', 'migrations'];
        $hashes = [];

        foreach ($directories as $directory) {
            $dir = $this->rootDir . '/' . $directory;
            if (!is_dir($dir)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $hashes[] = md5_file($file->getPathname());
                }
            }
        }

        // Sort to ensure deterministic order
        sort($hashes);

        // Compute global checksum
        $checksum = md5(implode("\n", $hashes) . "\n");

        return $checksum;
    }

    public function generateVersion(): ?string
    {
        $filename = $this->rootDir . '/composer.json';
        $composerData = json_decode(file_get_contents($filename), true);

        return $composerData['version'];
    }
}
