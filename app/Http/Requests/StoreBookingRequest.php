<?php
// app/Http/Requests/StoreBookingRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'workshop_id' => 'required|exists:workshops,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'customer_email' => 'nullable|email|max:255',
            'seats' => 'required|integer|min:1',
            'status' => 'nullable|in:pending,confirmed,canceled,completed',
            'total_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'nullable|in:unpaid,paid,refunded',
            'note' => 'nullable|string',
        ];
    }
    protected function prepareForValidation()
{
    $this->merge([
        'customer_email' => $this->customer_email === '' ? null : $this->customer_email,
        'customer_phone' => $this->customer_phone === '' ? null : $this->customer_phone,
        'note' => $this->note === '' ? null : $this->note,
    ]);

}


}