<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->date('played_on');
            $table->string('opponent');
            $table->string('scoreline');
            $table->string('result'); // Win or Loss
            $table->string('location')->nullable();
            $table->string('surface')->nullable();
            $table->integer('duration_min')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
