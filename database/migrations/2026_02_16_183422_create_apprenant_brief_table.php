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
        Schema::create('apprenant_brief', function (Blueprint $table) {
        $table->id();
        $table->foreignId('apprenant_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('brief_id')->constrained()->cascadeOnDelete();
        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apprenant_brief');
    }
};
