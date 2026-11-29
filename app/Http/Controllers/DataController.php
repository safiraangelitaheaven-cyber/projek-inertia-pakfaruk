<?php

namespace App\Http\Controllers;

use App\Models\DataRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataController extends Controller
{
    public function index(Request $request): View
    {
        $records = $request->user()->dataRecords()->latest()->paginate(10);

        return view('data.index', compact('records'));
    }

    public function create(): View
    {
        return view('data.create', ['data' => new DataRecord]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->dataRecords()->create($this->validatedData($request));

        return redirect()->route('data.index')->with('status', 'Data berhasil ditambahkan.');
    }

    public function show(Request $request, DataRecord $data): View
    {
        $this->ensureOwnedBy($request, $data);

        return view('data.show', compact('data'));
    }

    public function edit(Request $request, DataRecord $data): View
    {
        $this->ensureOwnedBy($request, $data);

        return view('data.edit', compact('data'));
    }

    public function update(Request $request, DataRecord $data): RedirectResponse
    {
        $this->ensureOwnedBy($request, $data);
        $data->update($this->validatedData($request));

        return redirect()->route('data.index')->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(Request $request, DataRecord $data): RedirectResponse
    {
        $this->ensureOwnedBy($request, $data);
        $data->delete();

        return redirect()->route('data.index')->with('status', 'Data berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
    }

    private function ensureOwnedBy(Request $request, DataRecord $data): void
    {
        abort_unless($data->user_id === $request->user()->id, 404);
    }
}
