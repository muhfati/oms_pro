<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeaveCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leave_comments', function (Blueprint $table) {
            $table->bigIncrements('leave_comment_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('leave_request_id')->nullable();
            $table->string('app_comment')->nullable();
            $table->unsignedBigInteger('leave_request_path_id')->nullable();
            $table->integer('sequence')->nullable();
            $table->string('permision_name')->nullable();
            $table->string('status');       
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('leave_request_id')->references('leave_request_id')->on('leave_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_comments');
    }
}
