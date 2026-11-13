<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('question', 100)->nullable();
            $table->string('a', 50)->nullable();
            $table->string('b', 50)->nullable();
            $table->string('c', 50)->nullable();
            $table->string('d', 50)->nullable();
            $table->float('lat')->nullable();
            // $table->string('e')->nullable();
            $table->unsignedBigInteger('activity_id')->nullable();
            $table->unsignedBigInteger('modelo_3d_id')->nullable();
            $table->foreign('activity_id')->references('id')->on('activities')->onDelete('cascade');
            $table->foreign('modelo_3d_id')->references('id')->on('modelos_3d')->onDelete('cascade');
            $table->string('answer', 1)->nullable();
            $table->float('lon')->nullable();
            $table->integer('order_position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('questions');
    }
}
