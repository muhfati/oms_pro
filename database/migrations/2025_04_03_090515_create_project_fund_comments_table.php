<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectFundCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_fund_comments', function (Blueprint $table) {
            $table->bigIncrements('project_fund_comment_id');
            $table->uuid('uuid');
            $table->unsignedBigInteger('project_id');
            $table->string('fund_source_comment')->nullable();
            $table->unsignedBigInteger('fund_source_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('fund_source_id')->references('fund_source_id')->on('fund_sources');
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
        Schema::dropIfExists('project_fund_comments');
    }
}
