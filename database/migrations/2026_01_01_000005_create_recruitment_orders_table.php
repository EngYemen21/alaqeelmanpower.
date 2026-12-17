<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recruitment_orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('phone', 30);
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('service_name')->nullable();
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete();
            $table->string('country_name')->nullable();
            $table->foreignId('cv_id')->nullable()->constrained('cvs')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->string('source', 30)->default('home'); // home, contact, cv, offer
            $table->string('status', 30)->default('new'); // new, contacted, in_progress, completed, cancelled
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recruitment_orders');
    }
};
