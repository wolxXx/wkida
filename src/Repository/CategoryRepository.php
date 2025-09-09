<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\ORM\EntityRepository;

class CategoryRepository extends EntityRepository
{
    /**
     * Find root categories (categories without a parent)
     *
     * @return array
     */
    public function findRootCategories(): array
    {
        return $this->findBy(['parent' => null], ['name' => 'ASC']);
    }
    
    /**
     * Find categories with their subcategories
     *
     * @return array
     */
    public function findWithSubcategories(): array
    {
        $qb = $this->createQueryBuilder('c');
        
        $qb->where('c.parent IS NULL')
           ->orderBy('c.name', 'ASC')
           ->leftJoin('c.children', 'children')
           ->addSelect('children');
        
        return $qb->getQuery()->getResult();
    }
    
    /**
     * Find category by slug
     *
     * @param string $slug
     * @return Category|null
     */
    public function findBySlug(string $slug): ?Category
    {
        $qb = $this->createQueryBuilder('c');
        
        $qb->where($qb->expr()->eq('LOWER(c.name)', ':slug'))
           ->setParameter('slug', strtolower(str_replace('-', ' ', $slug)));
        
        return $qb->getQuery()->getOneOrNullResult();
    }
    
    /**
     * Find categories with product counts
     *
     * @return array
     */
    public function findWithProductCounts(): array
    {
        $qb = $this->createQueryBuilder('c');
        
        $qb->select('c', 'COUNT(p.id) as productCount')
           ->leftJoin('c.products', 'p')
           ->groupBy('c.id')
           ->orderBy('c.name', 'ASC');
        
        return $qb->getQuery()->getResult();
    }
}