<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->bigIncrements('project_id');
            $table->uuid('uuid');
            $table->string('project_name', 250);
            $table->string('project_code', 150); 
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('admin_hierarchy_id',10);
            $table->unsignedBigInteger('proj_type_id');
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->string('status');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('proj_type_id')->references('proj_type_id')->on('project_types');
            $table->foreign('admin_hierarchy_id')->references('admin_hierarchy_id')->on('admin_hierarchies');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
