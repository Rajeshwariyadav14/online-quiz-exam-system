<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsOptionsTable extends Migration
{
    public function up()
    {
        Schema::create('questions_options', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('question_id')->nullable();

            $table->string('option')->nullable();

            $table->tinyInteger('correct')->default(0);

            $table->timestamps();

            $table->softDeletes();

            $table->foreign('question_id')
                  ->references('id')
                  ->on('questions')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('questions_options');
    }
}