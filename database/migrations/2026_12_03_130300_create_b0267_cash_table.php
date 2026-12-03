<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0267_cash', function (Blueprint $table) {
            $table->id();
            $table->string('payer_name');
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->string('method_name');
            $table->string('reference_code');
            $table->string('currency_code');
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0267_cash');
    }
};
