<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRentalAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rental_assets', function (Blueprint $table) {
            $table->bigIncrements('rental_asset_id');
            $table->uuid('uuid');
            $table->string('rent_period');
            $table->decimal('rent_cost', 10, 2)->nullable();
            $table->string('rent_si_unit');
            $table->date('rent_start_date')->default(DB::raw('CURRENT_DATE'));
            $table->date('rent_end_date')->nullable(); 
            $table->string('rent_file_name')->nullable(); 
            $table->unsignedBigInteger('upload_type_id')->nullable(); 
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('asset_registration_id')->references('asset_registration_id')->on('asset_registrations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rental_assets');
    }
}
