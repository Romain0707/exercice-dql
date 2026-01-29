<?php

namespace App\Repository;

use App\Entity\Survivant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Survivant>
 */
class SurvivantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Survivant::class);
    }

    public function getSurvivantRace(string $race): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.race', 'r')
            ->addSelect('r')
            ->where('r.race_name = :race')
            ->setParameter('race', $race)
            ->getQuery()
            ->getResult()
        ;
    }

    public function getSurvivantDesc(): array
    {
        return $this->createQueryBuilder('s')
            ->orderBy('s.nom', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function getSurvivantELfe25(): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.race', 'r')
            ->addSelect('r')
            ->where('r.race_name = :race AND s.puissance >= 25')
            ->setParameter('race', 'Elfe')
            ->getQuery()
            ->getResult()
        ;
    }

    public function getSurvivantNonHumain(): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.race', 'r')
            ->addSelect('r')
            ->where('r.race_name != :race')
            ->setParameter('race', 'Humain')
            ->getQuery()
            ->getResult()
        ;
    }

    public function getRacePuissance(): array
    {
        return $this->createQueryBuilder('s')
            ->addSelect('SUM(s.puissance)')
            ->groupBy('s.race')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findWithFilter(int $puissance, array $classe, string $race): array
    {
        $qb = $this->createQueryBuilder('s')
            ->leftJoin('s.race', 'r')
            ->addSelect('r')
            ->leftJoin('s.classe', 'c')
            ->addSelect('c')
            ->where('s.puissance >= :puissance')
            ->setParameter('puissance', $puissance);
            if(!empty($classe)) {
                $qb->andWhere($qb->expr()->in('c.class_name', ':classes'))
                    ->setParameter('classes', $classe);
            };
            
            if(!empty($race)) {
                $qb->andwhere('r.race_name = :race')
                ->setParameter('race', $race);
            };
        return $qb->getQuery()->getResult();
    }



    //    /**
    //     * @return Survivant[] Returns an array of Survivant objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Survivant
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }


}
