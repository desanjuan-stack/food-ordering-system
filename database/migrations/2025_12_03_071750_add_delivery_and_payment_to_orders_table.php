<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryAndPaymentToOrdersTable extends Migration
{
    public function up()
    {
       Schema::table('orders', function (Blueprint $table) {
            $table->integer('quantity')->default(1)->change(); 
            $table->string('customer_name')->nullable();
            $table->text('address')->nullable();
            $table->enum('payment_method', ['Cash on Delivery', 'GCash'])->nullable();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'address', 'payment_method']);
        });
    }
}
