<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_registrations', function (Blueprint $table) {
            $table->bigIncrements('asset_registration_id');
            $table->uuid('uuid');
            $table->string('serial_number')->unique();
            $table->decimal('salvage_value', 10, 2)->nullable();
            $table->integer('useful_life')->nullable();
            $table->string('registration_number')->unique();
            $table->decimal('purchase_cost', 10, 2)->nullable(); 
            $table->boolean('is_external_device')->default(false)->after('registration_number');
            $table->boolean('has_external_device')->default(false)->after('purchase_cost');
            $table->boolean('is_rental')->default(false)->after('serial_number');
            $table->string('unit')->nullable(); 
            $table->date('purchase_date')->default(DB::raw('CURRENT_DATE'));
            $table->date('warrant_end_date')->nullable(); 
            $table->date('return_date')->nullable(); 
            $table->string('return_office')->nullable(); 
            $table->longText('asset_description')->nullable(); 
            $table->unsignedBigInteger('asset_type_id');
            $table->unsignedBigInteger('fund_source_id');
            $table->unsignedBigInteger('vendor_id');
            $table->string('warrant_document')->nullable(); 
            $table->unsignedBigInteger('upload_type_id')->nullable();  
            $table->unsignedBigInteger('depreciation_type_id')->nullable();  
            $table->unsignedBigInteger('asset_id');
            $table->unsignedBigInteger('project_id')->nullable();  
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('asset_id')->references('asset_id')->on('assets');
            $table->foreign('fund_source_id')->references('fund_source_id')->on('fund_sources');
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
        Schema::dropIfExists('asset_specifications');
    }
}
