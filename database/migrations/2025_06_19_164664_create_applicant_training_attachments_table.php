<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantTrainingAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicant_training_attachments', function (Blueprint $table) {
            $table->bigIncrements('app_training_attach_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('applicant_training_id')->nullable();
            $table->unsignedBigInteger('training_id')->nullable();
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->string('app_file_name')->nullable();
            $table->unsignedBigInteger('upload_type_id')->nullable(); 
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('applicant_training_id')->references('applicant_training_id')->on('applicant_trainings');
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
