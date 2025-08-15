<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubActivityCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_activity_comments', function (Blueprint $table) {
            $table->bigIncrements('sub_activity_comment_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('status');          
            $table->string('activity_comment')->nullable();
            $table->unsignedBigInteger('proj_stage_activity_id')->nullable(); 
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('project_request_path_id')->nullable();
            $table->integer('sequence')->nullable();
            $table->string('permision_name')->nullable();
            $table->string('request_file')->nullable();           
            $table->unsignedBigInteger('upload_type_id')->nullable();  
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('proj_stage_activity_id')->references('proj_stage_activity_id')->on('project_stage_activities');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sub_activity_comments');
    }
}
