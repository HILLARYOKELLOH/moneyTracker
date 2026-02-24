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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('wallet_id')
                ->constrained()
                ->cascadeOnDelete();
        
            $table->decimal('amount', 12, 2);
        
            $table->enum('type', ['income', 'expense']);
        
            $table->string('reference')->nullable(); 
            // professional — invoice/ref number
        
            $table->string('category')->nullable(); 
            // optional — food, salary, etc.
        
            $table->text('description')->nullable();
        
            $table->timestamp('transaction_date')
                ->useCurrent();
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
