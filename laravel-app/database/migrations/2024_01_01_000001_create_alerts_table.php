<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('alert_code')->unique();
            $table->string('protocol_type', 10)->nullable();
            $table->string('service', 50)->nullable();
            $table->string('flag', 20)->nullable();
            $table->double('src_bytes')->default(0);
            $table->double('dst_bytes')->default(0);
            $table->double('count')->default(0);
            $table->float('attack_prob');
            $table->string('category', 50); // DoS, Probe, R2L, U2R
            $table->string('specific_type')->nullable();
            $table->enum('severity', ['Critical', 'High', 'Medium', 'Low', 'None'])->default('Medium');
            $table->enum('status', ['New', 'Investigating', 'Resolved'])->default('New');
            $table->text('analyst_notes')->nullable();
            $table->json('top_factors')->nullable();
            $table->json('raw_features')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};

