<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicant_attachments', function (Blueprint $table) {
             $table->bigIncrements('applicant_attachment_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->string('upload_file_name')->nullable();
            $table->unsignedBigInteger('upload_type_id')->nullable(); 
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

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
        Schema::dropIfExists('applicant_attachments');
    }
}
