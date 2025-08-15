<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConfidentialDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('confidential_documents', function (Blueprint $table) {
            $table->bigIncrements('confidential_document_id');
            $table->uuid('uuid');
            $table->string('file_name'); 
            $table->string('app_comment');     
            $table->string('status', 30);     
            $table->unsignedBigInteger('upload_type_id')->nullable();   
            $table->unsignedBigInteger('forwaard_to')->nullable();  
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
        Schema::dropIfExists('confidential_documents');
    }
}
