<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    // Fix old values (NULL, empty, invalid)
    DB::statement("UPDATE orders SET payment_method = 'cod' WHERE payment_method IS NULL OR payment_method = '' OR payment_method NOT IN ('cod','razorpay')");
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
