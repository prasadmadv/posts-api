<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncidentsCategoriesPeopleTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('incident_categories', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id')->unique();
            $table->string('title');
            $table->timestamps();

            $table->index('category_id');
        });

        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_category_id');
            //$table->integer('incident_category_id');
            $table->string('location');
            $table->string('title');
            $table->text('comments',500);
            $table->timestamp('incident_date');
            $table->timestamps();

            //$table->index('incident_category_id');
            //$table->foreign('incident_category_id')->references('category_id')->on('incident_categories');
        });

        Schema::create('incident_people', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id');
            //$table->bigInteger('incident_id')->unsigned();
            $table->string('name');
            $table->enum('type',['staff','witness']);
            $table->timestamps();

            //$table->index('incident_id');
            //$table->foreign('incident_id')->references('id')->on('incidents');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('incident_people');
        Schema::dropIfExists('incidents');
        Schema::dropIfExists('incident_categories');
    }
}
