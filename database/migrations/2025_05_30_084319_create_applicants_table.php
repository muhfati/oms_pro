<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicants', function (Blueprint $table) {
           $table->bigIncrements('applicant_id');
            $table->uuid('uuid');
             $table->string('first_name');
            $table->string('middle_name');
            $table->string('last_name');
            $table->string('address')->nullable(); 
            $table->string('gender');
            $table->string('phone_no')->unique();
            $table->string('email')->unique();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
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
