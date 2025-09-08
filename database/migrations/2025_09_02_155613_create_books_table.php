<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('author')->nullable();
        $table->string('isbn')->nullable()->index();
        $table->year('year')->nullable();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->foreignId('shelf_id')->constrained()->cascadeOnDelete();
        $table->unsignedInteger('stock')->default(0);
        $table->string('cover_path')->nullable();
        $table->text('description')->nullable();
        $table->timestamps();
        $table->index(['title']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
