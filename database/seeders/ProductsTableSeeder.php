<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    /**
     * Number of sample products created for each category that receives products.
     * The home page references hot products 1, 11, 21 and 31, so at least 31
     * products must exist.
     */
    private const PRODUCTS_PER_CATEGORY = 4;

    /**
     * Run the database seeds.
     *
     * Products are inserted under the child (sub) categories. A main category
     * that has no child categories receives the products itself.
     */
    public function run(): void
    {
        // Ids of main categories that have at least one child category.
        $parent_ids = DB::table( 'categories' )
          ->whereNotNull( 'main_category_id' )
          ->distinct()
          ->pluck( 'main_category_id' );

        // Target categories: every child category, plus every main category without children.
        $categories = DB::table( 'categories' )
          ->whereNotIn( 'id', $parent_ids )
          ->orderBy( 'id' )
          ->get();

        foreach ( $categories as $category ) {
          for ( $i = 1; $i <= self::PRODUCTS_PER_CATEGORY; $i++ ) {
            $actual_price    = rand( 15, 100 );
            $discount_factor = ( 10 / 100 ) * $actual_price; // 10% of actual price
            $discount_price  = $actual_price - $discount_factor;

            DB::table( 'products' )->insert( [
              'title'          => 'Product for ' . $category->name . ( $i > 1 ? ' ' . $i : '' ),
              'image'          => 'http://via.placeholder.com/600x400',
              'category_id'    => $category->id,
              'original_price' => $actual_price,
              'discount_price' => $discount_price,
              'in_stock'       => 1,
              'status'         => 1,
              'created_at'     => Carbon::now(),
            ] );
          }
        }
    }
}
