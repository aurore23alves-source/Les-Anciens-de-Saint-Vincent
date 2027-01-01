<?php

namespace App\Repository;

use App\Entity\Formation;
use App\Entity\PersonFormation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PersonFormation>
 */
class PersonFormationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PersonFormation::class);
    }

    public function hasDuplicate(
    string $firstName,
    string $lastName,
    Formation $formation,
    int $year
    ): bool
    {
        $result = $this->createQueryBuilder('pf')
            ->join('pf.person', 'p')
            ->andWhere('p.firstName = :firstName')
            ->andWhere('p.lastName = :lastName')
            ->andWhere('pf.formation = :formation')
            ->andWhere('pf.graduationYear = :year')
            ->setParameter('firstName', $firstName)
            ->setParameter('lastName', $lastName)
            ->setParameter('formation', $formation)
            ->setParameter('year', $year)
            ->getQuery()
            ->getResult();

        return count($result) > 0;
    }

//    /**
//     * @return PersonFormation[] Returns an array of PersonFormation objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?PersonFormation
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
