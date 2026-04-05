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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_code')->unique(); // e.g., MEM-2024-001
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('identity_number')->nullable(); // NIS/NIP/KTP
            $table->enum('member_type', ['student', 'teacher', 'staff', 'general'])->default('student');
            $table->string('institution')->nullable(); // School/University name
            $table->date('join_date');
            $table->date('expiry_date')->nullable();
            $table->string('qr_code')->nullable(); // Path to QR code image
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['member_code', 'is_active']);
            $table->index(['member_type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
