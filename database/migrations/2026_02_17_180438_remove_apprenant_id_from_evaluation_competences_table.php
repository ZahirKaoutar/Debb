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
    Schema::table('evaluation_competences', function (Blueprint $table) {
        $table->dropForeign(['apprenant_id']);
        $table->dropColumn('apprenant_id');
    });
}

public function down(): void
{
    Schema::table('evaluation_competences', function (Blueprint $table) {
        $table->foreignId('apprenant_id')->constrained('users')->cascadeOnDelete();
    });
}

};
