<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Relasi sessions -> users
        Schema::table('sessions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // 2. Relasi alerts -> users (analis yang menangani alert)
        Schema::table('alerts', function (Blueprint $table) {
            $table->foreignId('assigned_to')
                ->nullable()
                ->after('status')
                ->constrained('users')
                ->nullOnDelete();
        });

        // 3. Relasi prediction_logs -> users & datasets
        Schema::table('prediction_logs', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('dataset_id')
                ->nullable()
                ->after('user_id')
                ->constrained('datasets')
                ->nullOnDelete();
        });

        // 4. Relasi system_settings -> users (analis yang mengupdate threshold)
        Schema::table('system_settings', function (Blueprint $table) {
            $table->foreignId('updated_by')
                ->nullable()
                ->after('description')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('system_settings', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
            $table->dropColumn('updated_by');
        });

        Schema::table('prediction_logs', function (Blueprint $table) {
            $table->dropForeign(['dataset_id']);
            $table->dropColumn('dataset_id');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
            $table->dropColumn('assigned_to');
        });

        Schema::table('sessions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};

