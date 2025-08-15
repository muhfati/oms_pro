<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvanceSalaryRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advance_salary_requests', function (Blueprint $table) {
            $table->bigIncrements('advance_salary_request_id');
            $table->uuid('uuid');
            $table->string('request_month');
            $table->string('request_year');
            $table->string('app_comment')->nullable(); 
            $table->unsignedBigInteger('staff_salary_scale_id'); 
            $table->unsignedBigInteger('user_hierarche_id');
            $table->unsignedBigInteger('staff_id');
            $table->string('request_file')->nullable();           
            $table->unsignedBigInteger('upload_type_id')->nullable();  
            $table->unsignedBigInteger('adv_sala_req_path_id');
            $table->integer('sequence')->nullable();
            $table->string('permision_name')->nullable();
            $table->string('status');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('staff_id')->references('staff_id')->on('staffs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advance_salary_requests');
    }
}
