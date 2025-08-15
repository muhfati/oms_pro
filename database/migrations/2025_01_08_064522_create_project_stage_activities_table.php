<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectStageActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_stage_activities', function (Blueprint $table) {
            $table->bigIncrements('proj_stage_activity_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('stage_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->unsignedBigInteger('project_stage_id')->nullable();
            $table->string('activity_name')->nullable();  
            $table->integer('participant')->nullable(); 
            $table->integer('number_day')->nullable(); 
            $table->decimal('total_budget', 10, 2)->nullable(); 
            $table->decimal('unit_cost', 10, 2)->nullable(); 
            $table->boolean('is_activity')->default(false)->after('total_budget');
            $table->string('activty_report')->nullable();           
            $table->unsignedBigInteger('upload_type_id')->nullable();  
            $table->unsignedBigInteger('parent_id')->nullable(); 
            $table->unsignedBigInteger('project_request_path_id')->nullable();
            $table->integer('sequence')->nullable();
            $table->string('permision_name')->nullable();
            $table->boolean('is_published')->default(false)->after('total_budget');
            $table->string('status'); 
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('project_id')->references('project_id')->on('projects');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('project_stage_activities');
    }
}
