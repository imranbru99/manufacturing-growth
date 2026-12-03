<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0195_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->boolean('preferred')->default(false);
            $table->string('warehouse_name');
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0195_supply');
    }
};
