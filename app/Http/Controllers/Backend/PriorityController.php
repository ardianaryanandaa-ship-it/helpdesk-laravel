<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Priority;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PriorityController extends Controller
{
    public function index(): View
    {
        return view('backend.priorities.index', [
            'priorities' => Priority::query()
                ->withCount('tickets')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('priorities', 'code')],
            'name' => ['required', 'string', 'max:100', Rule::unique('priorities', 'name')],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ], [
            'code.unique' => 'Kode prioritas sudah digunakan.',
            'name.unique' => 'Nama prioritas sudah digunakan.',
        ]);

        Priority::create($validated);

        return redirect()
            ->route('priorities.index')
            ->with('status', 'Prioritas berhasil ditambahkan.');
    }

    public function update(Request $request, Priority $priority): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('priorities', 'name')->ignore($priority)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ], [
            'name.unique' => 'Nama prioritas sudah digunakan.',
        ]);

        $priority->update($validated);

        return redirect()
            ->route('priorities.index')
            ->with('status', 'Prioritas berhasil diperbarui.');
    }

    public function destroy(Priority $priority): RedirectResponse
    {
        if (in_array($priority->code, Priority::SYSTEM_CODES, true) || $priority->tickets()->exists()) {
            return back()->withErrors([
                'priority' => 'Prioritas sistem atau yang masih digunakan oleh tiket tidak dapat dihapus.',
            ]);
        }

        $priority->delete();

        return redirect()
            ->route('priorities.index')
            ->with('status', 'Prioritas berhasil dihapus.');
    }
}
