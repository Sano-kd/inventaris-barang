
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transaction_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_transaction_id')
                  ->constrained('stock_transactions')
                  ->restrictOnDelete();

            $table->foreignId('item_id')
                  ->constrained('items')
                  ->restrictOnDelete();

            $table->unsignedInteger('quantity');

            $table->decimal('unit_price', 15, 2)->nullable();

            $table->timestamps();

            $table->unique(['stock_transaction_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transaction_details');
    }
};
