<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
          $table->increments( 'id' );
          $table->string( 'product_name', 200 );
          $table->string( 'session_id' )->default( '0' );
          $table->integer( 'product_id' )->default( 0 );
          $table->float( 'price' )->default( 0 );
          $table->integer( 'qty' )->default( 0 );
          $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
