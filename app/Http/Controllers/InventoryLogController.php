<?php

namespace App\Http\Controllers;

use App\Models\InventoryLog;
use App\Models\Material;
use Illuminate\Http\Request;

class InventoryLogController extends Controller
{
    public function index()
    {
        $logs = InventoryLog::with('material')->paginate(10);
        return view('inventorylog.index', compact('logs'));
    }

    public function create()
    {
        $materials = Material::all();
        return view('inventorylog.create', compact('materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'action' => 'required|in:import,export,adjust',
            'quantity' => 'required|numeric|min:0.001',
            'unit' => 'required|string|max:50',
        ]);

        InventoryLog::create($request->all());

        return redirect()->route('inventory.index')->with('success', 'Thêm nhật ký kho thành công');
    }

    public function edit($id)
    {
        $log = InventoryLog::findOrFail($id);
        $materials = Material::all();
        return view('inventorylog.edit', compact('log', 'materials'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'action' => 'required|in:import,export,adjust',
            'quantity' => 'required|numeric|min:0.001',
            'unit' => 'required|string|max:50',
        ]);

        $log = InventoryLog::findOrFail($id);
        $log->update($request->all());

        return redirect()->route('inventory.index')->with('success', 'Cập nhật nhật ký kho thành công');
    }

    public function destroy($id)
    {
        InventoryLog::destroy($id);
        return redirect()->route('inventory.index')->with('success', 'Xóa nhật ký kho thành công');
    }
}