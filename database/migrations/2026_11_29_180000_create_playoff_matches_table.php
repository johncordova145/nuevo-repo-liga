<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playoff_matches', function (Blueprint $table) {
            $table->id();
            $table->enum('round', ['semifinal', 'third_place', 'final']);
            $table->unsignedTinyInteger('bracket_position')->default(1);
            $table->unsignedTinyInteger('home_seed')->nullable();
            $table->unsignedTinyInteger('away_seed')->nullable();
            $table->foreignId('home_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('away_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->unsignedSmallInteger('home_score')->nullable();
            $table->unsignedSmallInteger('away_score')->nullable();
            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->dateTime('played_at')->nullable();
            $table->string('venue')->nullable()->default('Coliseo Cerrado de Abancay');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'scheduled', 'finished'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playoff_matches');
    }
};
