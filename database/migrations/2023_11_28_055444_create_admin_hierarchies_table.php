<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminHierarchiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_hierarchies', function (Blueprint $table) {
            $table->string('admin_hierarchy_id',10)->primary()->uniqid();
            $table->uuid('uuid');
            $table->string('admin_hierarchy_name', 150);           
            $table->string('parent_id',10)->nullable();
            $table->boolean('is_working_area')->default(false)->after('parent_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('organization_id')->nullable();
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
        Schema::dropIfExists('admin_hierarchies');
    }
}
