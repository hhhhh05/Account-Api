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
            $table->enum('type', ['income', 'expense']); // ประเภท: รายรับ / รายจ่าย
            $table->string('title');                      // รายการ
            $table->decimal('amount', 10, 2);             // จำนวนเงิน
            $table->date('date');                         // วันที่ทำรายการ
            $table->text('note')->nullable();             // หมายเหตุ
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
