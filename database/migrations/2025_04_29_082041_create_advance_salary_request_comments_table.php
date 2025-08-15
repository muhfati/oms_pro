<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvanceSalaryRequestCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advance_salary_request_comments', function (Blueprint $table) {
            $table->bigIncrements('adv_sala_requ_comment_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('advance_salary_request_id')->nullable();
            $table->string('app_comment')->nullable();
            $table->unsignedBigInteger('adv_sala_req_path_id')->nullable();
            $table->integer('sequence')->nullable();
            $table->string('permision_name')->nullable();
            $table->string('status');       
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('advance_salary_request_id')->references('advance_salary_request_id')->on('advance_salary_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advance_salary_request_comments');
    }
}
