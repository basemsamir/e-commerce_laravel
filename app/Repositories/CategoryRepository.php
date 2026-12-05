<?php

namespace App\Repositories;

use App\Category;
/**
 *
 */
class CategoryRepository
{

  public function getCategoryWithProducts($category_id)
  {
      // Throws ModelNotFoundException, which Laravel turns into a 404 page.
      return Category::with('parentcategory','products')
                   ->findOrFail($category_id);
  }
  public function getSubCategories($number_of_rows=0)
  {
      return Category::with('subcategories')
                     ->whereNull('main_category_id')
                     ->take($number_of_rows)
                     ->get();
  }
}
