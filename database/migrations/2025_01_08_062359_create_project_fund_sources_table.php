<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectFundSourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_fund_sources', function (Blueprint $table) {
            $table->bigIncrements('proj_fund_source_id');
            $table->uuid('uuid');
            $table->date('fund_start_date');
            $table->date('fund_end_date')->nullable();
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('fund_source_id');
            $table->decimal('fund_source_budget', 10, 2); 
            $table->string('unit');
            $table->string('status');
            $table->string('fund_contract')->nullable();           
            $table->unsignedBigInteger('upload_type_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();
            
            $table->foreign('project_id')->references('project_id')->on('projects');
            $table->foreign('fund_source_id')->references('fund_source_id')->on('fund_sources');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('project_fund_sources');
    }
}
