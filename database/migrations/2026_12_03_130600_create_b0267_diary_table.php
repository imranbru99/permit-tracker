<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0267_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->date('follow_up_on')->nullable();
            $table->boolean('closed_flag')->default(false);
            $table->text('entry_body')->nullable();
            $table->text('diary_note')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0267_diary');
    }
};
