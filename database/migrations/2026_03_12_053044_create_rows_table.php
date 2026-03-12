// database/migrations/xxxx_xx_xx_xxxxxx_create_rows_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stadium_id')->constrained()->onDelete('cascade');
            $table->foreignId('block_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('row_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name'); // A, 1, VIP Row, etc.
            $table->unsignedInteger('capacity'); // number of seats
            $table->unsignedInteger('sort_order')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rows');
    }
};