<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('msisdn')->unique();
            $table->string('location')->nullable();
            $table->string('password');
            $table->enum('status', ['pending', 'approved', 'suspended'])->default('pending');
            $table->string('approved_by')->nullable();
            $table->string('otp')->nullable();
            $table->timestamps();

            $table->index('msisdn');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
