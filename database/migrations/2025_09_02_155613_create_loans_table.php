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
        Schema::create('loans', function (Blueprint $table) {
        $table->id();
        $table->string('borrower_name');
        $table->string('borrower_id'); // NIM / No Identitas
        $table->foreignId('book_id')->constrained()->cascadeOnDelete();
        $table->date('borrowed_at');
        $table->date('due_at')->nullable();       // estimasi kembali
        $table->date('returned_at')->nullable();  // terisi saat dikembalikan
        $table->enum('status', ['borrowed','returned'])->default('borrowed');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
