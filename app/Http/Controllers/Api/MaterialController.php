<?php

// app/Http/Controllers/Api/MaterialController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterialRequest;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request) {
        $materials = Material::query()
            ->orderBy('name')
            ->paginate($request->input('limit', 10));
        return response()->json($materials);
    }

    public function store(StoreMaterialRequest $request) {
        $material = Material::create($request->validated());
        return response()->json(['message'=>'Created','data'=>$material], 201);
    }

    public function show($id) {
        $material = Material::find($id);
        if (!$material) return response()->json(['error'=>'Not found'], 404);
        return response()->json($material);
    }

    public function update(StoreMaterialRequest $request, $id) {
        $material = Material::find($id);
        if (!$material) return response()->json(['error'=>'Not found'], 404);
        $data = $request->validated();
        // nếu unique sku, cần bỏ qua id hiện tại
        if (isset($data['sku'])) {
            $request->validate([
                'sku' => 'nullable|string|max:100|unique:materials,sku,'.$material->id
            ]);
        }
        $material->update($data);
        return response()->json(['message'=>'Updated','data'=>$material]);
    }

    public function destroy($id) {
        $material = Material::find($id);
        if (!$material) return response()->json(['error'=>'Not found'], 404);
        $material->delete();
        return response()->json(['message'=>'Deleted']);
    }
}