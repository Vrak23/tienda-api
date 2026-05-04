<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => 'required|exists:client,id',
            'order_date' => 'required|date',
            'total' => 'required|numeric',
            'status' => 'nullable|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ];
    }
}