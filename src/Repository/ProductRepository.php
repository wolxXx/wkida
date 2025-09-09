<?php

namespace App\Repository;

use App\Entity\Product;
use App\Entity\Category;
use Doctrine\ORM\EntityRepository;

class ProductRepository extends EntityRepository
{
    /**
     * Find featured products
     *
     * @param int $limit
     * @return array
     */
    public function findFeatured(int $limit = 6): array
    {
        return $this->findBy(['featured' => true], ['createdAt' => 'DESC'], $limit);
    }
    
    /**
     * Find latest products
     *
     * @param int $limit
     * @return array
     */
    public function findLatest(int $limit = 8): array
    {
        return $this->findBy([], ['createdAt' => 'DESC'], $limit);
    }
    
    /**
     * Find products by category
     *
     * @param Category $category
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function findByCategory(Category $category, int $limit = 12, int $offset = 0): array
    {
        return $this->findBy(['category' => $category], ['name' => 'ASC'], $limit, $offset);
    }
    
    /**
     * Search products by name or description
     *
     * @param string $query
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function search(string $query, int $limit = 12, int $offset = 0): array
    {
        $qb = $this->createQueryBuilder('p');
        
        $qb->where($qb->expr()->like('p.name', ':query'))
           ->orWhere($qb->expr()->like('p.description', ':query'))
           ->setParameter('query', '%' . $query . '%')
           ->orderBy('p.name', 'ASC')
           ->setMaxResults($limit)
           ->setFirstResult($offset);
        
        return $qb->getQuery()->getResult();
    }
    
    /**
     * Count products by category
     *
     * @param Category $category
     * @return int
     */
    public function countByCategory(Category $category): int
    {
        return $this->count(['category' => $category]);
    }
}