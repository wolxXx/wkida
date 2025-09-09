<?php

namespace App\Repository;

use App\Entity\Order;
use Doctrine\ORM\EntityRepository;

class OrderRepository extends EntityRepository
{
    /**
     * Find orders with their items
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function findWithItems(int $limit = 20, int $offset = 0): array
    {
        $qb = $this->createQueryBuilder('o');
        
        $qb->orderBy('o.createdAt', 'DESC')
           ->leftJoin('o.orderItems', 'items')
           ->addSelect('items')
           ->setMaxResults($limit)
           ->setFirstResult($offset);
        
        return $qb->getQuery()->getResult();
    }
    
    /**
     * Find order by ID with items
     *
     * @param int $id
     * @return Order|null
     */
    public function findWithItemsById(int $id): ?Order
    {
        $qb = $this->createQueryBuilder('o');
        
        $qb->where('o.id = :id')
           ->setParameter('id', $id)
           ->leftJoin('o.orderItems', 'items')
           ->leftJoin('items.product', 'product')
           ->addSelect('items')
           ->addSelect('product');
        
        return $qb->getQuery()->getOneOrNullResult();
    }
    
    /**
     * Find orders by customer email
     *
     * @param string $email
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function findByCustomerEmail(string $email, int $limit = 20, int $offset = 0): array
    {
        $qb = $this->createQueryBuilder('o');
        
        $qb->where('o.customerEmail = :email')
           ->setParameter('email', $email)
           ->orderBy('o.createdAt', 'DESC')
           ->setMaxResults($limit)
           ->setFirstResult($offset);
        
        return $qb->getQuery()->getResult();
    }
    
    /**
     * Find recent orders
     *
     * @param int $limit
     * @return array
     */
    public function findRecent(int $limit = 10): array
    {
        return $this->findBy([], ['createdAt' => 'DESC'], $limit);
    }
    
    /**
     * Count orders by status
     *
     * @param string $status
     * @return int
     */
    public function countByStatus(string $status): int
    {
        return $this->count(['status' => $status]);
    }
}