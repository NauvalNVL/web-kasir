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
        Schema::create('transaction_item_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('menu_option_id')->constrained()->onDelete('restrict');
            $table->string('option_name');
            $table->decimal('option_price', 10, 2);
            $table->timestamps();
            
            $table->index('transaction_item_id');
            $table->index('menu_option_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_item_options');
    }
};
