<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('test_id');

            $table->text('question');

            $table->integer('score')->default(1);

            $table->text('explanation')->nullable();

            $table->timestamps();

            $table->softDeletes();

            $table->foreign('test_id')
                  ->references('id')
                  ->on('tests')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('questions');
    }
}