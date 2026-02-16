<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required','integer','exists:customers,id'],
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status'      => ['nullable','in:pending,in_progress,completed,cancelled'],
            'price'       => ['nullable','numeric','min:0'],
            'started_at'  => ['nullable','date'],
            'ended_at'    => ['nullable','date','after_or_equal:started_at'],
        ];
    }
}
