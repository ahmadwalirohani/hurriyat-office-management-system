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
        Schema::create('item_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');
            $table->string('model');
            $table->string('department')->nullable();
            $table->string('code')->unique();
            $table->string('image')->nullable();
            $table->double('current_stock')->default(0);
            $table->double('reserve_stock')->default(0);
            $table->double('opening_stock')->default(0);
            $table->text('remarks')->nullable();
            $table->decimal('price',20,2)->default(0);
            $table->boolean('is_first_stock')->default(false);
            $table->boolean('status')->default(true);
            $table->foreignId('created_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_inventories');
    }
};
