<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    // Danh sách vật liệu
    public function index()
    {
        $materials = Material::paginate(10);
        return view('material.index', compact('materials'));
    }

    // Form thêm mới
    public function create()
    {
        return view('material.create');
    }

    // Lưu vật liệu mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
        ]);

        Material::create($request->all());

        return redirect()->route('materials.index')->with('success', 'Vật liệu đã được thêm thành công');
    }

    // Form chỉnh sửa
    public function edit($id)
    {
        $material = Material::findOrFail($id);
        return view('material.edit', compact('material'));
    }

    // Cập nhật vật liệu
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
        ]);

        $material = Material::findOrFail($id);
        $material->update($request->all());

        return redirect()->route('materials.index')->with('success', 'Vật liệu đã được cập nhật');
    }

    // Xóa vật liệu
    public function destroy($id)
    {
        Material::destroy($id);
        return redirect()->route('materials.index')->with('success', 'Vật liệu đã được xóa');
    }
}