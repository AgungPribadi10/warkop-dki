<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('number')->paginate(20);
        $locations = config('warkop.table_locations');
        return view('admin.tables.index', compact('tables', 'locations'));
    }

    public function create()
    {
        $locations = config('warkop.table_locations');
        return view('admin.tables.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'number'    => ['required', 'string', 'max:10', 'unique:tables,number'],
            'capacity'  => ['required', 'integer', 'min:1', 'max:50'],
            'location'  => ['required', 'string', 'in:' . implode(',', array_keys(config('warkop.table_locations')))],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        Table::create($data);

        return redirect()->route('admin.meja.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Table $table)
    {
        $locations = config('warkop.table_locations');
        return view('admin.tables.edit', compact('table', 'locations'));
    }

    public function update(Request $request, Table $table)
    {
        $data = $request->validate([
            'number'    => ['required', 'string', 'max:10', 'unique:tables,number,' . $table->id],
            'capacity'  => ['required', 'integer', 'min:1', 'max:50'],
            'location'  => ['required', 'string', 'in:' . implode(',', array_keys(config('warkop.table_locations')))],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $table->update($data);

        return redirect()->route('admin.meja.index')
            ->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Table $table)
    {
        if ($table->reservations()->active()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus meja yang masih memiliki reservasi aktif.');
        }
        $table->delete();

        return redirect()->route('admin.meja.index')
            ->with('success', 'Meja berhasil dihapus.');
    }
}
