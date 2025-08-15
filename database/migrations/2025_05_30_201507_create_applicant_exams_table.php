<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantExamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicant_exams', function (Blueprint $table) {
            $table->bigIncrements('applicant_exam_id');
            $table->uuid('uuid');
            $table->integer('exam_remak')->nullable();
            $table->date('exam_date')->nullable();
            $table->string('exam_comment')->nullable();
            $table->string('exam_status');
            $table->unsignedBigInteger('applicant_advert_id');
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('applicant_advert_id')->references('applicant_advert_id')->on('applicant_advertisements');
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
        Schema::dropIfExists('applicant_exams');
    }
}
