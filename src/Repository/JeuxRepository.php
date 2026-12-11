<?php

namespace App\Repository;

use App\Entity\Jeux;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Jeux>
 */
class JeuxRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Jeux::class);
    }

    /**
     * @return list<Jeux>
     */
    public function findForCollection(User $user): array
    {
        return $this->createQueryBuilder('game')
            ->innerJoin('game.collectionneurs', 'collector')
            ->andWhere('collector = :user')
            ->setParameter('user', $user)
            ->leftJoin('game.consoles', 'platform')
            ->addSelect('platform')
            ->leftJoin('game.typeJeu', 'genre')
            ->addSelect('genre')
            ->leftJoin('game.etats', 'state')
            ->addSelect('state')
            ->leftJoin('game.image', 'image')
            ->addSelect('image')
            ->distinct()
            ->orderBy('game.dateMiseEnCollection', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
