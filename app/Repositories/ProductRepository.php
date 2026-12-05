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
      return Product::with('category')
                    ->where('id',$product_id)
                    ->first();
  }
  public function searchByTitle($title)
  {
      return Product::search_title($title)
                    ->get();
  }
}
