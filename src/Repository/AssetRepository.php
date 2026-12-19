<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Asset;
use App\Enum\AssetStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Asset>
 */
class AssetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Asset::class);
    }

    /**
     * @return list<Asset>
     */
    public function search(string $query = '', ?AssetStatus $status = null): array
    {
        $qb = $this->createQueryBuilder('a')
            ->orderBy('a.updatedAt', 'DESC');

        if ($query !== '') {
            $qb->andWhere('LOWER(a.name) LIKE :q OR LOWER(a.code) LIKE :q OR LOWER(a.location) LIKE :q')
                ->setParameter('q', '%' . mb_strtolower($query) . '%');
        }

        if ($status !== null) {
            $qb->andWhere('a.status = :status')
                ->setParameter('status', $status);
        }

        /** @var list<Asset> $result */
        $result = $qb->getQuery()->getResult();
        return $result;
    }

    /**
     * @return array{total: int, in_service: int, maintenance: int, retired: int}
     */
    public function getSummaryCounts(): array
    {
        $all = $this->findAll();

        $counts = [
            'total' => count($all),
            'in_service' => 0,
            'maintenance' => 0,
            'retired' => 0,
        ];

        foreach ($all as $asset) {
            match ($asset->getStatus()) {
                AssetStatus::IN_SERVICE => $counts['in_service']++,
                AssetStatus::MAINTENANCE => $counts['maintenance']++,
                AssetStatus::RETIRED => $counts['retired']++,
            };
        }

        return $counts;
    }
}