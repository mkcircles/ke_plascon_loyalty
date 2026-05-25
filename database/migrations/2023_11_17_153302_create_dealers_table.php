<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dealers', function (Blueprint $table) {
            $table->id();
            $table->string('dealer_name');
            $table->string('dealer_location');
            $table->string('dealer_district');
            $table->string('dealer_phone');
            $table->string('dealer_email')->nullable();
            $table->enum('status',['pending','approved','rejected'])->default('pending');
            $table->string('registered_by');
            $table->enum('category',['dealer','sub-dealer'])->default('dealer')->nullable();
            $table->string('parent_dealer')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dealers');
    }
};
