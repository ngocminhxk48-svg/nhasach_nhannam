<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('author');
        $table->decimal('price', 10, 2);
        $table->integer('stock_quantity');
        $table->string('image')->nullable();
        $table->timestamps();
$table->unsignedBigInteger('category_id')->nullable(); 
$table->foreign('category_id')->references('id')->on('categories');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('books');
    }
};
