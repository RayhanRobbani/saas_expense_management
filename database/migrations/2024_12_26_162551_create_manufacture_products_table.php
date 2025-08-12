<?php

use App\Models\Factory;
use App\Models\ManufactureBatch;
use App\Models\ProductStock;
use App\Models\User;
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
        Schema::create('manufacture_products', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Factory::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ManufactureBatch::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ProductStock::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacture_products');
    }
};
