<?php

namespace Database\Seeders;

use App\HotProduct;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class HotProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        HotProduct::truncate();
        $product_id=1;
        for ($i=1; $i <= 40; $i=$i+10) {
          HotProduct::create( [
            'product_id' => $i,
            'created_at' => Carbon::now(),
          ] );
        }

    }
}
