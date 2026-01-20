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
        Schema::table('coupons', function (Blueprint $table) {
            // ✅ Add cat_name column only if it doesn't exist
            if (!Schema::hasColumn('coupons', 'cat_name')) {
                $table->string('cat_name')->nullable()->after('value');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // ✅ Drop cat_name column only if it exists
            if (Schema::hasColumn('coupons', 'cat_name')) {
                $table->dropColumn('cat_name');
            }
        });
    }
};
