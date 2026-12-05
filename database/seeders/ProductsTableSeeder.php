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
     * Product images from public/images that match each category (by category name).
     * A category's products take these in order, starting again if there are more products.
     */
    private const CATEGORY_IMAGES = [
      'branded foods'  => [ '1.png', '3.png', '5.png', '6.png' ],
      'households'     => [ '17.png', '18.png', '19.png', '20.png' ],
      'vegetables'     => [ '9.png', '12.png', '30.png', '31.png' ],
      'fruits'         => [ '10.png', '11.png', '29.png', '36.png' ],
      'kitchen'        => [ '21.png', '22.png', '23.png', '24.png' ],
      'soft drinks'    => [ '2.png', '15.png', '16.png', '49.png' ],
      'juices'         => [ '13.png', '14.png', '52.png', '50.png' ],
      'pet food'       => [ '4.png', '26.png', '27.png', '28.png' ],
      'frozen snacks'  => [ '66.png', '75.png', '65.png', '70.png' ],
      'frozen nonveg'  => [ '64.png', '71.png', '73.png', '74.png' ],
      'bread & bakery' => [ '41.png', '43.png', '44.png', '47.png' ],
    ];

    /**
     * Used for a category that has no entry above.
     */
    private const DEFAULT_IMAGE = '1.png';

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
          $images = self::CATEGORY_IMAGES[ $category->name ] ?? [ self::DEFAULT_IMAGE ];

          for ( $i = 1; $i <= self::PRODUCTS_PER_CATEGORY; $i++ ) {
            $actual_price    = rand( 15, 100 );
            $discount_factor = ( 10 / 100 ) * $actual_price; // 10% of actual price
            $discount_price  = $actual_price - $discount_factor;

            DB::table( 'products' )->insert( [
              'title'          => 'Product for ' . $category->name . ( $i > 1 ? ' ' . $i : '' ),
              // The views show the image with asset("images/...").
              'image'          => $images[ ( $i - 1 ) % count( $images ) ],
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
