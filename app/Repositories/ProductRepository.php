<?php

namespace App\Repositories;

use App\Product;
/**
 *
 */
class ProductRepository
{

  public function getProductWithCategory($product_id)
  {
      // Throws ModelNotFoundException, which Laravel turns into a 404 page.
      return Product::with('category')
                    ->findOrFail($product_id);
  }
  public function searchByTitle($title)
  {
      return Product::search_title($title)
                    ->get();
  }
}
