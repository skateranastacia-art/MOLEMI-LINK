<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produce_listings', function (Blueprint $table) {
            $table->id();
            $table->string('farmer_phone');
            $table->string('crop');
            $table->decimal('quantity', 10, 2);
            $table->string('unit')->default('kg');
            $table->decimal('price', 10, 2);
            $table->string('currency')->default('BWP');
            $table->string('status')->default('available'); // available, sold, reserved
            $table->timestamps();

            $table->index('farmer_phone');
            $table->index('crop');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produce_listings');
    }
};
