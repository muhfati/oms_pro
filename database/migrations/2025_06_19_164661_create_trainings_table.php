<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->bigIncrements('training_id');
            $table->uuid('uuid');
            $table->string('training_name');
            $table->string('training_hall');
            $table->date('start_date');
            $table->date('expire_date');
            $table->string('special_consideration')->nullable();
            $table->boolean('is_training')->default(false)->after('expire_date');
            $table->boolean('is_published')->default(false)->after('is_training');
            $table->longText('description');
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('organization_id')->references('organization_id')->on('organizations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advertisements');
    }
}
