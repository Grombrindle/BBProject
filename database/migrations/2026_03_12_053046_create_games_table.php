// database/migrations/xxxx_xx_xx_xxxxxx_create_games_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('away_team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('stadium_id')->constrained()->onDelete('cascade');
            $table->dateTime('date_time');
            $table->string('status')->default('scheduled'); // scheduled, ongoing, finished, cancelled
            $table->dateTime('ticket_sale_start')->nullable();
            $table->dateTime('ticket_sale_end')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};