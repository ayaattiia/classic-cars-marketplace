<?php

namespace App\Repository;

use App\Entity\Voiture;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Voiture>
 */
class VoitureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Voiture::class);
    }

//    /**
//     * @return Voiture[] Returns an array of Voiture objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('v.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Voiture
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }





public function rechercher(
    string $recherche = '',
    ?int $marque = null,
    ?int $puissance = null,
    string $tri = 'recent'
): array
{
    $qb = $this->createQueryBuilder('v')
        ->join('v.marque', 'm')
        ->addSelect('m');



    if ($recherche !== '') {

        $qb->andWhere(
            'LOWER(v.nomVoiture) LIKE LOWER(:recherche)
            OR LOWER(m.nomMarque) LIKE LOWER(:recherche)'
        )
        ->setParameter('recherche', '%' . $recherche . '%');

    }




    if ($marque !== null) {

        $qb->andWhere('m.id = :marque')
           ->setParameter('marque', $marque);

    }




    if ($puissance !== null) {

        $qb->andWhere('v.puissance >= :puissance')
           ->setParameter('puissance', $puissance);

    }



    
    switch ($tri) {

        case 'puissance_asc':
            $qb->orderBy('v.puissance', 'ASC');
            break;

        case 'puissance_desc':
            $qb->orderBy('v.puissance', 'DESC');
            break;

        case 'nom':
            $qb->orderBy('v.nomVoiture', 'ASC');
            break;

        default:
            $qb->orderBy('v.id', 'DESC');
            break;
    }

    return $qb->getQuery()->getResult();
}







}
