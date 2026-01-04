<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');      // user yang bertanya
            $table->unsignedBigInteger('konsultan_id')->nullable(); // konsultan/ahli
            $table->string('title');                    // judul pertanyaan
            $table->text('question');                   // pertanyaan user
            $table->text('answer')->nullable();         // jawaban expert
            $table->enum('status', ['pending', 'done'])->default('pending'); // status
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};