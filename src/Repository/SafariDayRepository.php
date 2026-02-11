<?php

namespace App\Repository;

use App\Entity\SafariDay;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SafariDay>
 */
class SafariDayRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SafariDay::class);
    }

    /**
     * @return SafariDay[]
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('s')
            ->orderBy('s.day', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByDayNumber(int $day): ?SafariDay
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.day = :day')
            ->setParameter('day', $day)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return SafariDay[]
     */
    public function findDaysInRange(int $start, int $end): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.day >= :start')
            ->andWhere('s.day <= :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy('s.day', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
