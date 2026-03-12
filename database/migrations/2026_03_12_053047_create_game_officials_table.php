// database/migrations/xxxx_xx_xx_xxxxxx_create_game_official_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('game_official', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->onDelete('cascade');
            $table->foreignId('official_id')->constrained()->onDelete('cascade');
            $table->string('role'); // referee, analyst, commentator
            $table->timestamps();

            $table->unique(['game_id', 'official_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_official');
    }
};