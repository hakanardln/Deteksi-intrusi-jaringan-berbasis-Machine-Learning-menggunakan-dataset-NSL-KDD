<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            $table->foreignId('prediction_log_id')
                ->nullable()
                ->after('id')
                ->constrained('prediction_logs')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            $table->dropForeign(['prediction_log_id']);
            $table->dropColumn('prediction_log_id');
        });
    }
};


