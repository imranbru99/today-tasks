<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('today_items', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->boolean('must')->default(false);
            $table->unsignedInteger('order_no')->default(0);
            $table->boolean('carried')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('today_items');
    }
};
