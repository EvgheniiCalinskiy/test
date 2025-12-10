<?php

namespace App\Http\Requests\Api\Order;

use App\Enums\OrderStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tags' => ['nullable', 'array'],
            'items' => ['nullable', 'array'],
            'status' => ['nullable', 'string', Rule::in(OrderStatusEnum::cases())]
        ];
    }
}
