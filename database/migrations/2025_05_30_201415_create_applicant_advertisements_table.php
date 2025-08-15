<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantAdvertisementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicant_advertisements', function (Blueprint $table) {
           $table->bigIncrements('applicant_advert_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('advertisement_id')->nullable();
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->unsignedBigInteger('programs_id')->nullable();
            $table->string('app_status');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('forward_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('advertisement_id')->references('advertisement_id')->on('advertisements');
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
