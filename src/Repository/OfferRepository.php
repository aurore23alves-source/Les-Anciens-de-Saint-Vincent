<?php

namespace App\Repository;

use App\Entity\Offer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Offer>
 */
class OfferRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Offer::class);
    }


  public function findOnlineOffers(
        string $keyword = '',
        int $category = 0,
        int $department = 0
    ): array
    {
        $qb = $this->createQueryBuilder('o')
            ->join('o.company', 'c')
            ->join('o.category', 'cat')
            ->join('o.department', 'd')
            ->andWhere('o.status = :status')
            ->setParameter('status', 'published')
            ->orderBy('o.publishedAt', 'DESC');

        if ($keyword !== '') {
            $qb->andWhere(
                'o.title LIKE :keyword OR c.name LIKE :keyword OR o.summary LIKE :keyword'
            )
            ->setParameter('keyword', '%' . $keyword . '%');
        }

        if ($category !== 0) {
            $qb->andWhere('cat.id = :category')
                ->setParameter('category', $category);
        }

        if ($department !== 0) {
            $qb->andWhere('d.id = :department')
                ->setParameter('department', $department);
        }

        $offers = $qb->getQuery()->getResult();

        $result = [];

        foreach ($offers as $offer) {
            if ($offer->isOnline()) {
                $result[] = $offer;
            }
        }

        return $result;
    }

public function findLatestOffers(): array
{
    return array_slice($this->findOnlineOffers(), 0, 5);
}
//    /**
//     * @return Offer[] Returns an array of Offer objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('o.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Offer
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
