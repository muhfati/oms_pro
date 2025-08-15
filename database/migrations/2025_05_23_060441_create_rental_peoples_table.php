<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRentalPeoplesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rental_peoples', function (Blueprint $table) {
            $table->bigIncrements('rental_people_id');
            $table->uuid('uuid');
            $table->string('first_name');
            $table->string('middle_name');
            $table->string('last_name');
            $table->string('address')->nullable(); 
            $table->string('gender');
            $table->string('phone_no');
            $table->string('email');
            $table->string('identity_file_name')->nullable(); 
            $table->unsignedBigInteger('upload_type_id')->nullable(); 
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('rental_asset_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('asset_registration_id')->references('asset_registration_id')->on('asset_registrations');
            $table->foreign('rental_asset_id')->references('rental_asset_id')->on('rental_assets');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rental_people');
    }
}
