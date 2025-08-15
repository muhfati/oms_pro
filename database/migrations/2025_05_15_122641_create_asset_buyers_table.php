<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetBuyersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asset_buyers', function (Blueprint $table) {
            $table->bigIncrements('asset_buyer_id');
            $table->uuid('uuid');
            $table->string('first_name');
            $table->string('middle_name');
            $table->string('last_name');
            $table->string('address')->nullable(); 
            $table->string('gender');
            $table->string('phone_no');
            $table->string('sale_file_name')->nullable(); 
            $table->unsignedBigInteger('upload_type_id')->nullable(); 
            $table->unsignedBigInteger('asset_registration_id');
            $table->decimal('price_cost', 10, 2)->nullable(); 
            $table->date('sold_date');
            $table->longText('sale_comment');
            $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('asset_buyers');
    }
}
