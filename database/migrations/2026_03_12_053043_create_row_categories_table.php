// database/migrations/xxxx_xx_xx_xxxxxx_create_row_categories_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('row_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stadium_id')->constrained()->onDelete('cascade');
            $table->string('name'); // VIP, Category 1, etc.
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('row_categories');
    }
};