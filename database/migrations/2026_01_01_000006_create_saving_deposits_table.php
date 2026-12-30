<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saving_deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('saving_goal_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wallet_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('direction', ['deposit', 'withdraw'])->default('deposit');
            $table->decimal('amount', 15, 2);
            $table->date('deposit_date');
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['saving_goal_id', 'deposit_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saving_deposits');
    }
};
