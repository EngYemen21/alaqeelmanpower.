<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('flag_path')->nullable();
            $table->string('badge_text')->default('متاح الآن');
            $table->unsignedInteger('price')->default(0);
            $table->boolean('is_tax_inclusive')->default(true);
            $table->string('short_note')->nullable();
            $table->string('arrival_duration')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_summer_offer')->default(false);
            $table->unsignedInteger('offer_price')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
