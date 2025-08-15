<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetMaintenancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_maintenances', function (Blueprint $table) {
            $table->bigIncrements('asset_maintenance_id');
            $table->uuid('uuid');
            $table->date('maintenance_date');
            $table->date('next_maint_date');
            $table->decimal('maintenances_cost', 10, 2)->nullable(); 
            $table->string('file_name')->nullable(); 
            $table->string('maint_class')->nullable(); 
            $table->unsignedBigInteger('upload_type_id')->nullable();  
            $table->unsignedBigInteger('condition_id');
            $table->longText('description');
            $table->string('replaceable_device')->nullable(); 
            $table->unsignedBigInteger('asset_registration_id');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('asset_registration_id')->references('asset_registration_id')->on('asset_registrations');
            $table->foreign('condition_id')->references('condition_id')->on('conditions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('asset_maintenances');
    }
}
