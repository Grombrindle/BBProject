// database/migrations/xxxx_xx_xx_xxxxxx_create_game_seats_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('game_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->onDelete('cascade');
            $table->foreignId('seat_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('available'); // available, reserved, sold, blocked
            $table->timestamps();

            $table->unique(['game_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_seats');
    }
};