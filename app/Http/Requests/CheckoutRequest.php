<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'amount'  => ['required', 'integer', 'min:1000'],
        ];
    }

    public function userId(): int
    {
        return (int) $this->validated('user_id');
    }

    public function amount(): int
    {
        return (int) $this->validated('amount');
    }
}
