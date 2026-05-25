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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->integer('user_reference');
            $table->enum('wallet_category', ['customer', 'dealer', 'staff'])->default('customer');
            $table->string('wallet_identifier');
            $table->integer('wallet_balance')->default(0);
            $table->integer('accessible_balance')->default(0);
            $table->enum('status', ['active', 'suspended', 'pending', 'rejected'])->default('active');
            $table->timestamps();

            $table->index('user_reference');
            $table->index('wallet_identifier');
        });

        // Seed the users table
        \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--class' => 'DealerSeeder',
            '--force' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wallets');
    }
};
