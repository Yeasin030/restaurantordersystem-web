<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TableController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        return view('admin.tables.index', [
            'tables' => DiningTable::query()
                ->whereIn('branch_id', $user->accessibleBranchIds())
                ->where('is_active', true)
                ->with('branch:id,name')
                ->orderBy('branch_id')
                ->orderBy('name')
                ->get(),
            'branches' => $user->accessibleBranchIds()->isEmpty()
                ? collect()
                : \App\Models\Branch::query()->whereIn('id', $user->accessibleBranchIds())->orderBy('name')->get(['id', 'name']),
            'defaultBranchId' => $user->defaultBranchId(),
            'counts' => DiningTable::query()
                ->whereIn('branch_id', $user->accessibleBranchIds())
                ->where('is_active', true)
                ->selectRaw('status, COUNT(*) as aggregate')
                ->groupBy('status')
                ->pluck('aggregate', 'status'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $branchId = $this->validatedBranchId($request, $user);
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('dining_tables', 'name')->where('branch_id', $branchId),
            ],
            'capacity' => ['required', 'integer', 'between:1,100'],
        ]);

        DiningTable::query()->create([
            'branch_id' => $branchId,
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
            'qr_token' => Str::random(40),
            'status' => 'available',
            'is_active' => true,
        ]);

        return redirect()->route('admin.tables.index')->with('status', 'Table created.');
    }

    public function update(Request $request, int $table): RedirectResponse
    {
        $user = $request->user();
        $record = DiningTable::query()
            ->whereIn('branch_id', $user->accessibleBranchIds())
            ->findOrFail($table);
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('dining_tables', 'name')
                    ->where('branch_id', $record->branch_id)
                    ->ignore($record->id),
            ],
            'capacity' => ['required', 'integer', 'between:1,100'],
            'status' => ['required', Rule::in(['available', 'reserved'])],
        ]);

        if ($validated['status'] === 'available' && \DB::table('table_sessions')
            ->where('dining_table_id', $record->id)->where('status', 'open')->exists()) {
            throw ValidationException::withMessages([
                'status' => 'Close the active table session before making this table available.',
            ]);
        }

        $record->update($validated);

        return redirect()->route('admin.tables.index')->with('status', 'Table updated.');
    }

    public function destroy(Request $request, int $table): RedirectResponse
    {
        $record = DiningTable::query()
            ->whereIn('branch_id', $request->user()->accessibleBranchIds())
            ->findOrFail($table);

        if (\DB::table('table_sessions')->where('dining_table_id', $record->id)->where('status', 'open')->exists()) {
            throw ValidationException::withMessages([
                'table' => 'Close the active table session before removing this table.',
            ]);
        }

        $record->update(['is_active' => false]);

        return redirect()->route('admin.tables.index')->with('status', 'Table deactivated.');
    }

    private function validatedBranchId(Request $request, \App\Models\User $user): int
    {
        $branchId = $user->branch_id ?? $request->input('branch_id') ?? $user->defaultBranchId();
        abort_unless($branchId && $user->accessibleBranchIds()->contains((int) $branchId), 403);

        return (int) $branchId;
    }
}
