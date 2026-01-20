<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class PaymentWebhookRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:SUCCESS,FAILED,PENDING'],
            'order_id' => ['required', 'string', 'max:255'],
            'reference_id' => ['required', 'string', 'max:255'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function status(): string
    {
        return (string) $this->validated('status');
    }

    public function orderId(): string
    {
        return (string) $this->validated('order_id');
    }

    public function referenceId(): string
    {
        return (string) $this->validated('reference_id');
    }
}