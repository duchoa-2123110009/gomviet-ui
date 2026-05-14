<?php
// app/Http/Controllers/Api/InventoryLogController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryLogRequest;
use App\Models\InventoryLog;
use App\Models\Material;
use Illuminate\Http\Request;

class InventoryLogController extends Controller
{
    public function index(Request $request) {
        $logs = InventoryLog::query()
            ->with(['material','workshop'])
            ->orderBy('created_at','desc')
            ->paginate($request->input('limit', 20));
        return response()->json($logs);
    }

    public function store(StoreInventoryLogRequest $request) {
        $data = $request->validated();
        $log = InventoryLog::create($data);

        // cập nhật tồn kho theo type
        $material = Material::findOrFail($data['material_id']);
        $delta = $data['quantity'];
        if ($data['type'] === 'in') {
            $material->stock += $delta;
        } elseif ($data['type'] === 'out') {
            $material->stock -= $delta;
        } else { // adjust
            // adjust: quantity là giá trị tuyệt đối mới? hoặc chênh lệch? ở đây giả sử chênh lệch
            $material->stock += $delta; 
        }
        if ($material->stock < 0) $material->stock = 0;
        $material->save();

        return response()->json(['message'=>'Created','data'=>$log], 201);
    }
}