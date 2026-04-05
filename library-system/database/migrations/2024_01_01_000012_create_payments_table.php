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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code')->unique();
            $table->foreignId('fine_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Processed by
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['fine', 'donation', 'other'])->default('fine');
            $table->enum('payment_method', ['cash', 'transfer', 'e_wallet'])->default('cash');
            $table->string('reference_number')->nullable(); // For bank transfer
            $table->text('description')->nullable();
            $table->date('payment_date');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['payment_code', 'type']);
            $table->index(['member_id', 'payment_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
