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
        Schema::create('slas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('priority_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('response_time_minutes');
            $table->unsignedInteger('resolution_time_minutes');
            $table->timestamps();
        });

        $timestamp = now();
        $slaTargets = DB::table('priorities')
            ->whereNotNull('response_time_minutes')
            ->whereNotNull('resolution_time_minutes')
            ->get(['id', 'response_time_minutes', 'resolution_time_minutes']);

        if ($slaTargets->isNotEmpty()) {
            DB::table('slas')->insert($slaTargets->map(
                fn (object $priority): array => [
                    'priority_id' => $priority->id,
                    'response_time_minutes' => $priority->response_time_minutes,
                    'resolution_time_minutes' => $priority->resolution_time_minutes,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]
            )->all());
        }

        Schema::table('priorities', function (Blueprint $table): void {
            $table->dropColumn(['response_time_minutes', 'resolution_time_minutes']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('priorities', function (Blueprint $table): void {
            $table->unsignedInteger('response_time_minutes')->nullable();
            $table->unsignedInteger('resolution_time_minutes')->nullable();
        });

        DB::table('slas')
            ->get(['priority_id', 'response_time_minutes', 'resolution_time_minutes'])
            ->each(function (object $sla): void {
                DB::table('priorities')
                    ->where('id', $sla->priority_id)
                    ->update([
                        'response_time_minutes' => $sla->response_time_minutes,
                        'resolution_time_minutes' => $sla->resolution_time_minutes,
                    ]);
            });

        Schema::dropIfExists('slas');
    }
};
