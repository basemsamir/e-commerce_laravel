<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $product = DB::table( 'products' )->where( 'title', '=',trim( strtolower( 'Product for branded foods' ) ) )->get();

        $product_id = $product[0]->id;
        DB::table( 'top_products' )->insert( [
          'product_id' => $product_id,
          'created_at' => Carbon::now(),
        ] );
    }
}
