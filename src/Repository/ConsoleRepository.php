<?php

namespace App\Repository;

use App\Entity\Console;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Console>
 */
class ConsoleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Console::class);
    }

    /**
     * @return list<Console>
     */
    public function findConsoleByUser(User $user): array
    {
        return $this->createQueryBuilder('console')
            ->innerJoin('console.collectionneurs', 'owner')
            ->andWhere('owner = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }
}
