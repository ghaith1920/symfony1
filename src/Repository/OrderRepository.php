<?php

namespace App\Repository;

use App\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    public function getGlobalStats(): array
    {
        return $this->createQueryBuilder('o')
            ->select('COUNT(o.id) AS ordersCount, SUM(o.total) AS revenue')
            ->getQuery()
            ->getSingleResult();
    }
}
