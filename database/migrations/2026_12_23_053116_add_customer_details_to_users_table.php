
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Customer Contact Details
            $table->string('mobile', 20)->nullable();

            // Customer Address
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 10)->nullable();

            // GST Details
            $table->string('gstin', 15)->nullable();
            $table->string('gst_status')
                ->default('not_submitted');

            // Wholesale Account Status
            $table->string('wholesale_status')
                ->default('retail');

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'mobile',
                'address',
                'city',
                'state',
                'pincode',
                'gstin',
                'gst_status',
                'wholesale_status',
            ]);

        });
    }
};
