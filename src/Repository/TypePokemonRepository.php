<?php

namespace App\Repository;

use App\Entity\TypePokemon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TypePokemon>
 *
 * @method TypePokemon|null find($id, $lockMode = null, $lockVersion = null)
 * @method TypePokemon|null findOneBy(array $criteria, array $orderBy = null)
 * @method TypePokemon[]    findAll()
 * @method TypePokemon[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TypePokemonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TypePokemon::class);
    }

//    /**
//     * @return TypePokemon[] Returns an array of TypePokemon objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('t.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?TypePokemon
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
