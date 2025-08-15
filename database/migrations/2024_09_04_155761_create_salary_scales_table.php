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
        Schema::create('salary_scales', function (Blueprint $table) {
            $table->bigIncrements('salary_scale_id');
            $table->uuid('uuid');
            $table->string('scale_code'); 
            $table->decimal('salary_amount', 10, 2); 
            $table->string('unit'); 
            $table->decimal('stipend_percent', 5, 2)->nullable(); 
            $table->decimal('tax_percent', 5, 2)->nullable(); 
            $table->unsignedBigInteger('ssf_id')->nullable(); 
            $table->decimal('ssf_percent', 5, 2)->nullable(); 
            $table->unsignedBigInteger('hsf_id')->nullable();  
            $table->decimal('hsf_percent', 5, 2)->nullable(); 
            $table->unsignedBigInteger('education_level_id')->nullable(); 
            $table->unsignedBigInteger('organization_id')->nullable(); 
            $table->unsignedBigInteger('fund_source_id')->nullable(); 
            $table->unsignedBigInteger('created_by');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venders');
    }
};
