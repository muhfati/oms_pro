<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectVendorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_vendors', function (Blueprint $table) {
            $table->bigIncrements('project_vendor_id');
            $table->uuid('uuid');
            $table->date('vendor_start_date');
            $table->date('vendor_end_date')->nullable();
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('proj_fund_source_id')->nullable();
            $table->string('status')->nullable();
            $table->string('vendor_contract')->nullable();           
            $table->unsignedBigInteger('upload_type_id')->nullable();  
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('project_id')->references('project_id')->on('projects');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('project_vendors');
    }
}
