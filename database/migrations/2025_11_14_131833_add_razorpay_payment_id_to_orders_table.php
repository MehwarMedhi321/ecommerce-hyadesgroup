<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // add nullable string column for storing razorpay payment id
            if (!Schema::hasColumn('orders', 'razorpay_payment_id')) {
                $table->string('razorpay_payment_id')->nullable()->after('id');
            }
            // optional: also make sure razorpay_order_id exists (used by your controller)
            if (!Schema::hasColumn('orders', 'razorpay_order_id')) {
                $table->string('razorpay_order_id')->nullable()->after('razorpay_payment_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'razorpay_payment_id')) {
                $table->dropColumn('razorpay_payment_id');
            }
            if (Schema::hasColumn('orders', 'razorpay_order_id')) {
                $table->dropColumn('razorpay_order_id');
            }
        });
    }
};
