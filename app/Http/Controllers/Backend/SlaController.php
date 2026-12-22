<?php

namespace App\Http\Controllers\Backend;

use Closure;
use App\Http\Controllers\Controller;
use App\Models\Priority;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SlaController extends Controller
{
    public function index(): View
    {
        return view('backend.slas.index', [
            'priorities' => Priority::query()
                ->with('sla')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request, Priority $priority): RedirectResponse
    {
        $validated = $request->validate([
            'response_time_minutes' => ['required', 'string', 'max:32', $this->durationRule('waktu respons')],
            'resolution_time_minutes' => ['required', 'string', 'max:32', $this->durationRule('waktu penyelesaian')],
        ], [
            'response_time_minutes.required' => 'Target waktu respons wajib diisi.',
            'response_time_minutes.max' => 'Target waktu respons maksimal 32 karakter.',
            'resolution_time_minutes.required' => 'Target waktu penyelesaian wajib diisi.',
            'resolution_time_minutes.max' => 'Target waktu penyelesaian maksimal 32 karakter.',
        ]);

        $validated['response_time_minutes'] = $this->durationToMinutes($validated['response_time_minutes']);
        $validated['resolution_time_minutes'] = $this->durationToMinutes($validated['resolution_time_minutes']);

        $priority->sla()->updateOrCreate([], $validated);

        return redirect()
            ->route('slas.index')
            ->with('status', 'SLA untuk prioritas '.$priority->name.' berhasil diperbarui.');
    }

    private function durationRule(string $label): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($label): void {
            if (! is_string($value) || $this->durationToMinutes($value) === null) {
                $fail('Format target '.$label.' tidak valid. Contoh: 15 menit, 2 jam, atau 1 hari.');
            }
        };
    }

    private function durationToMinutes(string $duration): ?int
    {
        if (preg_match('/^\s*(\d+)\s*(menit|mnt|jam|hari)?\s*$/iu', $duration, $matches) !== 1) {
            return null;
        }

        $amountDigits = ltrim($matches[1], '0');

        if ($amountDigits === '' || strlen($amountDigits) > 10) {
            return null;
        }

        $multiplier = match (strtolower($matches[2] ?? 'menit')) {
            'jam' => 60,
            'hari' => 1440,
            'menit', 'mnt' => 1,
        };
        $amount = (int) $amountDigits;

        if ($amount > intdiv(4294967295, $multiplier)) {
            return null;
        }

        return $amount * $multiplier;
    }
}
