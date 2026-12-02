<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Marks the first product of the "branded foods" category as a top product.
     */
    public function run(): void
    {
        // Look the product up through its category instead of matching the title text.
        // The title is stored as "Product for branded foods" (capital P), so the old
        // lowercase title match found nothing on case-sensitive databases (SQLite,
        // or MySQL with a binary collation) and crashed with "Undefined array key 0".
        $category = DB::table( 'categories' )->where( 'name', 'branded foods' )->first();
        $product  = $category
          ? DB::table( 'products' )->where( 'category_id', $category->id )->orderBy( 'id' )->first()
          : null;

        if ( ! $product ) {
          $this->command?->warn( 'No product found for "branded foods". Run ProductsTableSeeder first.' );
          return;
        }

        DB::table( 'top_products' )->truncate();
        DB::table( 'top_products' )->insert( [
          'product_id' => $product->id,
          'created_at' => Carbon::now(),
        ] );
    }
}
