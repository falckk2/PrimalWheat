<?php

namespace App\Http\Requests;

use App\Enums\ListingFormat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isApprovedFarmer() ?? false;
    }

    public function rules(): array
    {
        $maxDays = (int) config('marketplace.max_auction_days');

        return [
            'format' => ['required', Rule::enum(ListingFormat::class)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:4096'],
            'grain_type' => ['nullable', 'string', 'max:100'],
            'harvest_year' => ['nullable', 'integer', 'min:2000', 'max:'.now()->year],
            'quantity_total' => ['required', 'numeric', 'min:0.1', 'max:100000'],
            'unit' => ['required', 'in:kg,st'],
            // Prices are entered in kronor and converted to öre in the controller.
            'price' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'buy_now_price' => [
                'required_if:format,'.ListingFormat::Mixed->value,
                'nullable', 'numeric', 'min:1', 'max:1000000', 'gte:price',
            ],
            'min_increment' => ['nullable', 'numeric', 'min:1', 'max:100000'],
            'ends_at' => [
                'required_unless:format,'.ListingFormat::Fixed->value,
                'nullable', 'date', 'after:now', "before:+{$maxDays} days",
            ],
        ];
    }
}
