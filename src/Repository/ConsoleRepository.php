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

    public function findConsoleByIdForUser(int $id, User $user): ?Console
    {
        return $this->createQueryBuilder('console')
            ->innerJoin('console.collectionneurs', 'owner')
            ->leftJoin('console.fabricant', 'manufacturer')
            ->addSelect('manufacturer')
            ->leftJoin('console.image', 'image')
            ->addSelect('image')
            ->leftJoin('console.etats', 'state')
            ->addSelect('state')
            ->andWhere('owner = :user')
            ->andWhere('console.id = :id')
            ->setParameter('user', $user)
            ->setParameter('id', $id)
            ->distinct()
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return array<int, string>
     */
    public function findManufacturersByUser(User $user): array
    {
        $rows = $this->createQueryBuilder('console')
            ->select('DISTINCT fabricant.id AS manufacturer_id', 'fabricant.nomFabricant AS manufacturer_name')
            ->innerJoin('console.fabricant', 'fabricant')
            ->innerJoin('console.collectionneurs', 'owner')
            ->andWhere('owner = :user')
            ->setParameter('user', $user)
            ->orderBy('LOWER(fabricant.nomFabricant)', 'ASC')
            ->getQuery()
            ->getArrayResult();

        $manufacturers = [];
        foreach ($rows as $row) {
            $manufacturers[(int) $row['manufacturer_id']] = $row['manufacturer_name'];
        }

        return $manufacturers;
    }

    /**
     * @return array<string, string>
     */
    public function findTypesByUser(User $user): array
    {
        $rows = $this->createQueryBuilder('console')
            ->select('DISTINCT console.typeConsole AS type_name')
            ->innerJoin('console.collectionneurs', 'owner')
            ->andWhere('owner = :user')
            ->andWhere("console.typeConsole IS NOT NULL AND console.typeConsole != ''")
            ->setParameter('user', $user)
            ->orderBy('LOWER(console.typeConsole)', 'ASC')
            ->getQuery()
            ->getArrayResult();

        $types = [];
        foreach ($rows as $row) {
            $type = $row['type_name'];
            $types[$type] = $type;
        }

        return $types;
    }
}
