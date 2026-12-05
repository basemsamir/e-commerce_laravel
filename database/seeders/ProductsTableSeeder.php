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
     * Sample products for each category (by category name): a name and a matching
     * product image from public/images.
     */
    private const CATEGORY_PRODUCTS = [
      'branded foods'  => [
        [ 'Fortune Sunflower Oil', '1.png' ],
        [ 'India Gate Basmati Rice', '3.png' ],
        [ 'Knorr Manchow Cup Soup', '5.png' ],
        [ "Ching's Manchurian Mix", '6.png' ],
      ],
      'households'     => [
        [ 'Vim Dishwash Liquid', '17.png' ],
        [ 'Vim Dishwash Bar', '18.png' ],
        [ 'Odonil Room Freshener', '19.png' ],
        [ 'Domex Toilet Cleaner', '20.png' ],
      ],
      'vegetables'     => [
        [ 'Fresh Spinach', '9.png' ],
        [ 'Broccoli', '12.png' ],
        [ 'Cauliflower', '30.png' ],
        [ 'Eggplant', '31.png' ],
      ],
      'fruits'         => [
        [ 'Mangoes', '10.png' ],
        [ 'Red Apples', '11.png' ],
        [ 'Bananas', '29.png' ],
        [ 'Strawberries', '36.png' ],
      ],
      'kitchen'        => [
        [ 'Princeware Fridge Containers', '21.png' ],
        [ 'Plastic Storage Bowl', '22.png' ],
        [ 'Stainless Steel Saucepan', '23.png' ],
        [ 'Stainless Steel Storage Tin', '24.png' ],
      ],
      'soft drinks'    => [
        [ 'Pepsi 2 L Bottle', '2.png' ],
        [ 'Coca-Cola Zero Can', '15.png' ],
        [ 'Sprite 2 L Bottle', '16.png' ],
        [ 'Mirinda Orange Can', '49.png' ],
      ],
      'juices'         => [
        [ 'Tropicana Mixed Fruit Juice', '13.png' ],
        [ 'Sunsweet Prune Juice', '14.png' ],
        [ 'Ceres Orange Juice', '52.png' ],
        [ 'Paper Boat Aamras', '50.png' ],
      ],
      'pet food'       => [
        [ 'Royal Canin Junior', '4.png' ],
        [ 'Pedigree Puppy Food', '26.png' ],
        [ 'Whiskas Cat Food', '27.png' ],
        [ 'Pedigree Adult Chicken', '28.png' ],
      ],
      'frozen snacks'  => [
        [ 'Yummiez Lasooni Tikki', '66.png' ],
        [ 'McCain Veggie Fingers', '75.png' ],
        [ 'Sumeru Green Peas', '65.png' ],
        [ 'Frozen Sweet Corn', '70.png' ],
      ],
      'frozen nonveg'  => [
        [ 'Yummiez Pepper Salami', '64.png' ],
        [ "Venky's Chicken Nuggets", '71.png' ],
        [ 'IFB Fish Fingers', '73.png' ],
        [ 'Chicken Fingers', '74.png' ],
      ],
      'bread & bakery' => [
        [ 'Sliced Bread', '41.png' ],
        [ 'Bread Buns', '43.png' ],
        [ 'Fresho Baguette', '44.png' ],
        [ 'Sesame Bagels', '47.png' ],
      ],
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
          $products = self::CATEGORY_PRODUCTS[ $category->name ] ?? [];

          for ( $i = 1; $i <= self::PRODUCTS_PER_CATEGORY; $i++ ) {
            // A category with no sample list gets a generic name and the default image.
            [ $title, $image ] = $products[ $i - 1 ]
              ?? [ 'Product for ' . $category->name . ( $i > 1 ? ' ' . $i : '' ), self::DEFAULT_IMAGE ];

            $actual_price    = rand( 15, 100 );
            $discount_factor = ( 10 / 100 ) * $actual_price; // 10% of actual price
            $discount_price  = $actual_price - $discount_factor;

            DB::table( 'products' )->insert( [
              'title'          => $title,
              'image'          => $image, // shown with asset("images/...")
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
