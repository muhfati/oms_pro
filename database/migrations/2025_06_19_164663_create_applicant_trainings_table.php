<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantTrainingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicant_trainings', function (Blueprint $table) {
           $table->bigIncrements('applicant_training_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('training_id')->nullable();
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->unsignedBigInteger('programs_id')->nullable();
            $table->string('app_status');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('forward_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('training_id')->references('training_id')->on('trainings');
            $table->foreign('applicant_id')->references('applicant_id')->on('applicants');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('applicant_advertisements');
    }
}
