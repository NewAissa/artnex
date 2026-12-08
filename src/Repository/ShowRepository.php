<?php

namespace App\Repository;

use App\Entity\Show;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Show>
 */
class ShowRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Show::class);
    }

    /**
     * Returns only the productions of one page (newest first).
     * LIMIT / OFFSET are applied by MySQL, not by PHP or JavaScript.
     */


    /**
     * Total number of productions (needed to compute the number of pages).
     */
    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('s')
            ->select('COUNT(s.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
 * Returns productions ordered by appearance date (newest first).
 * Pagination is applied directly by MySQL.
 */
public function findPage(int $page, int $limit): array
{
    return $this->createQueryBuilder('s')
        ->orderBy('s.appearedAt', 'DESC')
        ->addOrderBy('s.id', 'DESC')
        ->setFirstResult(($page - 1) * $limit)
        ->setMaxResults($limit)
        ->getQuery()
        ->getResult();
}
}