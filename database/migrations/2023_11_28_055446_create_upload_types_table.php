<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUploadTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('upload_types', function (Blueprint $table) {
            $table->bigIncrements('upload_type_id');
            $table->uuid('uuid');
            $table->string('upload_name',100);
            $table->string('upload_code',50)->unique();
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->integer('for_all');
            $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('upload_types');
    }
}
