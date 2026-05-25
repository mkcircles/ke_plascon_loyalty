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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('phone');
            $table->string('amount');
            $table->enum('status',['Pending','Processing','Sent','Success','Failed'])->default('Pending');
            $table->string('transaction_id')->nullable();
            $table->string('description')->nullable();
            $table->string('provider')->nullable();
            $table->string('provider_ref_id')->nullable();
            $table->string('provider_reason')->nullable();
            $table->string('provider_transaction_time')->nullable();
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
        Schema::dropIfExists('payments');
    }
};
