<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
        Schema::create('ussd_session_data', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->string('phone_number');
            $table->string('param_name')->nullable();
            $table->string('param_value')->nullable();
            $table->string('in_selection')->nullable();
            $table->string('response')->nullable();
            $table->string('level')->nullable();
            $table->string('position')->nullable();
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
        Schema::dropIfExists('u_s_s_d_session_data');
    }
};
