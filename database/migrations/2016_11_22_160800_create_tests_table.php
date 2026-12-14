<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestsTable extends Migration
{
    public function up()
    {
        Schema::create('tests', function (Blueprint $table) {

            $table->id();

            $table->string('title');

            $table->text('description')->nullable();

            $table->integer('duration')->default(30);

            $table->unsignedBigInteger('user_id')->nullable();

            $table->timestamps();

            $table->softDeletes();

        });
    }

    public function down()
    {
        Schema::dropIfExists('tests');
    }
}