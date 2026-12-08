<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediction_logs', function (Blueprint $table) {
            $table->id();
            $table->string('prediction', 20); // Attack / Normal
            $table->boolean('is_attack');
            $table->float('attack_probability');
            $table->float('normal_probability');
            $table->float('threshold')->default(0.5);
            $table->string('category', 50)->default('Normal');
            $table->string('specific_type')->nullable();
            $table->string('severity', 20)->default('None');
            $table->json('raw_features')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediction_logs');
    }
};

