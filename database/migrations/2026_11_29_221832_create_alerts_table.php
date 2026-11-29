<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();        // e.g. A-104
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();
            $table->string('source');                     // which rule or model triggered it
            $table->string('risk');                       // low, moderate, high
            $table->string('status')->default('New');     // New, Under Review, Resolved
            $table->text('details');                      // supporting data
            $table->timestamp('detected_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};