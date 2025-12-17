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
        Schema::create('folder_package', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('folder_id')->constrained('folder')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('package')->cascadeOnDelete();
            $table->foreignId('discount_code_id')->nullable()->constrained('discount_code')->nullOnDelete();
            $table->integer('original_price');
            $table->integer('discount_amount')->default(0);
            $table->integer('final_price');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_packages');
    }
};
