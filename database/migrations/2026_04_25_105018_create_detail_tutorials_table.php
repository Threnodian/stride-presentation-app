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
        Schema::create('detail_tutorials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_tutorial_id')->constrained()->onDelete('cascade');
            
            $table->text('content_text')->nullable();
            $table->string('image_path')->nullable();
            $table->text('content_code')->nullable();
            $table->string('external_url')->nullable();
            
            $table->integer('order_priority')->default(0);
            $table->enum('status', ['show', 'hide'])->default('hide');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_tutorials');
    }
};
