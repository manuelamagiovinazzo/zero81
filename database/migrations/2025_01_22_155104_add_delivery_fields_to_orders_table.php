<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_time')->nullable(); // Fascia oraria di consegna
            $table->enum('payment_method', ['contanti', 'pos'])->default('contanti'); // Metodo di pagamento
            $table->string('delivery_address')->nullable(); // Indirizzo di consegna
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_time', 'payment_method', 'delivery_address']);
        });
    }
};
