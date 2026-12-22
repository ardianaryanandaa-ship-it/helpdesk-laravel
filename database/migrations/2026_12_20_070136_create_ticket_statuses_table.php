<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticket_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100)->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('ticket_statuses')->insert([
            ['code' => 'open', 'name' => 'Terbuka', 'sort_order' => 1, 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['code' => 'in_progress', 'name' => 'Dalam Proses', 'sort_order' => 2, 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['code' => 'resolved', 'name' => 'Selesai', 'sort_order' => 3, 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ]);

        Schema::table('tickets', function (Blueprint $table): void {
            $table->foreign('status')->references('code')->on('ticket_statuses')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table): void {
            $table->dropForeign(['status']);
        });

        Schema::dropIfExists('ticket_statuses');
    }
};
