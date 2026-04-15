<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $col) {
            $col->id();
            $col->string('name');
            $col->text('description');
            $col->longText('embedding')->nullable();
            $col->decimal('price', 10, 2);
            $col->string('image')->nullable();
            $col->timestamps();

            $col->fullText(['name', 'description']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
