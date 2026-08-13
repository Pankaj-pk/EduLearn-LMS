<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('refund_amount', 10, 2)->nullable()->after('amount');
            $table->string('refund_id')->nullable()->after('refund_amount');
            $table->timestamp('refund_date')->nullable()->after('refund_id');
            $table->string('refund_status')->nullable()->after('refund_date');
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['refund_amount', 'refund_id', 'refund_date', 'refund_status']);
        });
    }
};