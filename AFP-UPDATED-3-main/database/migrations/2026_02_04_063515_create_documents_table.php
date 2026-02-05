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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('document_number')->unique();
            $table->string('title');
            $table->string('document_type');
            $table->string('sender_unit');
            $table->string('receiving_unit');

            $table->string('file_path')->nullable();

            $table->enum('status', [
                'incoming',
                'received',
                'outgoing',
                'rejected',
            ])->default('incoming');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
