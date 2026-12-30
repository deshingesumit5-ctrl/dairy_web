<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCentreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('centres', 'edit') ?? false;
    }

    public function rules(): array
    {
        $centreId = $this->route('centre')?->id;

        return [
            'centre_code' => ['nullable', 'string', 'max:30', Rule::unique('centres', 'centre_code')->ignore($centreId)],
            'name_marathi' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'village' => ['required', 'string', 'max:100'],
            'taluka' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'address_marathi' => ['nullable', 'string', 'max:255'],
            'block_id' => ['nullable', 'exists:blocks,id'],
            'chilling_center_id' => ['nullable', 'exists:chilling_centers,id'],
            'vehicle_route_id' => ['nullable', 'exists:vehicle_routes,id'],
            'collection_type' => ['required', 'string', Rule::in(config('dairy.collection_types'))],
            'milk_type' => ['required', 'string', Rule::in(config('dairy.milk_types'))],
            'collection_shift' => ['required', 'string', Rule::in(config('dairy.collection_shifts'))],
            'payment_period' => ['required', 'string', Rule::in(config('dairy.payment_periods'))],
            'admin_user_id' => ['nullable', 'exists:users,id'],
            'user_limit' => ['required', 'integer', 'min:1', 'max:10000'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
