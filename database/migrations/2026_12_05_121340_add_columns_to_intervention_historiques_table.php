<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('intervention_historiques', function (Blueprint $table) {
            $table->foreignId('intervention_id')
                ->constrained('interventions')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('ancien_statut')->nullable();
            $table->string('nouveau_statut');
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('intervention_historiques', function (Blueprint $table) {
            $table->dropForeign(['intervention_id']);
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'intervention_id',
                'user_id',
                'ancien_statut',
                'nouveau_statut',
                'description',
            ]);
        });
    }
};
