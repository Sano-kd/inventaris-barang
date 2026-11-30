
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
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();

            $table->string('transaction_code', 30)->unique();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('supplier_id')
                  ->nullable()
                  ->constrained('suppliers')
                  ->restrictOnDelete();

            $table->enum('type', ['masuk', 'keluar']);

            $table->date('transaction_date');

            $table->string('recipient', 150)->nullable();
            $table->text('notes')->nullable();

            $table->enum('status', ['aktif', 'dibatalkan'])
                  ->default('aktif');

            $table->timestamps();

            $table->index(['type', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
