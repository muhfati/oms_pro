<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->bigIncrements('organization_id');
            $table->uuid('uuid');
            $table->string('organization_name',100);
            $table->string('abraviation',10);
            $table->string('organization_email', 30);
            $table->string('organization_phone_no',12);
            $table->string('org_bank_account');
            $table->string('location_id')->nullable(); 
            $table->string('registration_no',80);
            $table->string('website',80);
            $table->string('organization_logo')->nullable();
            $table->string('post_office_box')->nullable();
            $table->unsignedBigInteger('ssf_id')->nullable(); 
            $table->double('ssf_percent')->nullable(); 
            $table->unsignedBigInteger('hsf_id')->nullable(); 
            $table->double('hsf_percent')->nullable(); 
            $table->unsignedBigInteger('parent_id')->nullable();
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
        Schema::dropIfExists('organizations');
    }
}
