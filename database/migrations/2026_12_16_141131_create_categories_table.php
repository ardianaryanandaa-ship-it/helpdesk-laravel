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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        $categoryNames = array_unique(array_merge(
            ['Akun & Akses', 'Aplikasi & Sistem', 'Perangkat', 'Jaringan', 'Lainnya'],
            DB::table('tickets')->whereNotNull('category')->distinct()->pluck('category')->all(),
        ));
        $timestamp = now();

        DB::table('categories')->insert(array_map(
            static fn (string $name): array => [
                'name' => $name,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            $categoryNames,
        ));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
