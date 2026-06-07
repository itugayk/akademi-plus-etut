<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('level')->default('lgs'); // lgs, yks, birebir, grup
            $table->string('subtitle')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->json('subjects')->nullable();      // dersler
            $table->string('duration')->nullable();      // süre, ör: "8 ay"
            $table->string('schedule')->nullable();      // gün/saat
            $table->unsignedInteger('capacity')->default(20); // kontenjan
            $table->unsignedInteger('enrolled')->default(0);
            $table->decimal('price', 10, 2)->nullable();
            $table->string('icon')->default('heroicon-o-academic-cap');
            $table->string('color')->default('brand');
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
