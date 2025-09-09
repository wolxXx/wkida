<?php

namespace App\Repository;

use App\Entity\ProductImage;
use App\Entity\Product;
use Doctrine\ORM\EntityRepository;

class ProductImageRepository extends EntityRepository
{
    /**
     * Find images by product
     *
     * @param Product $product
     * @return array
     */
    public function findByProduct(Product $product): array
    {
        return $this->findBy(['product' => $product], ['createdAt' => 'DESC']);
    }
    
    /**
     * Count images by product
     *
     * @param Product $product
     * @return int
     */
    public function countByProduct(Product $product): int
    {
        return $this->count(['product' => $product]);
    }
}