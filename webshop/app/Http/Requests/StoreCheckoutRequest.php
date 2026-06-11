<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // guest checkout is allowed
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'delivery_method' => ['required', 'in:home,pickup_point'],
            'carrier' => ['required_if:delivery_method,pickup_point', 'nullable', 'in:postnord,dsv,instabox'],
            'pickup_point' => ['required_if:delivery_method,pickup_point', 'nullable', 'string', 'max:255'],
            'street' => ['required_if:delivery_method,home', 'nullable', 'string', 'max:255'],
            'postal_code' => ['required_if:delivery_method,home', 'nullable', 'string', 'max:16'],
            'city' => ['required_if:delivery_method,home', 'nullable', 'string', 'max:255'],
        ];
    }
}
