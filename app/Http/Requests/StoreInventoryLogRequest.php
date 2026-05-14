<?php
// app/Http/Requests/StoreInventoryLogRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryLogRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'material_id' => 'required|exists:materials,id',
            'type' => 'required|in:in,out,adjust',
            'quantity' => 'required|numeric|min:0.001',
            'unit' => 'nullable|string|max:20',
            'workshop_id' => 'nullable|exists:workshops,id',
            'reference' => 'nullable|string|max:255',
            'note' => 'nullable|string',
        ];
    }
}