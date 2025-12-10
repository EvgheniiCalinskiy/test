<?php

namespace App\Http\Requests\Api\Order;

use App\Enums\OrderStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['nullable', 'string', Rule::in(OrderStatusEnum::cases())],
            'tags' => ['nullable', 'array'],
        ];
    }
}
