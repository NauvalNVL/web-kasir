<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->nullable()->after('transaction_id');
            $table->string('payment_method')->default('cash')->after('order_id');
            $table->decimal('amount_paid', 12, 2)->default(0)->after('payment_method');
            $table->decimal('change_amount', 12, 2)->default(0)->after('amount_paid');

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
            $table->index('order_id');
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropColumn(['order_id', 'payment_method', 'amount_paid', 'change_amount']);
        });
    }
};
