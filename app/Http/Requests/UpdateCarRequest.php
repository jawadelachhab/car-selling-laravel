<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        
        $carId = $this->route('car')->id ?? null;
        $features = $this->featuresList();

        $rules = [
            'maker_id'      => ['required', 'exists:makers,id'],
            'model_id'      => ['required', 'exists:models,id'],
            'year'          => ['required', 'integer', 'min:1990', 'max:' . now()->year],
            'price'         => ['required', 'integer', 'min:0'],

            'vin' => [
                'required',
                'string',
                'size:17',
                Rule::unique('cars', 'vin')->ignore($carId),
            ],

            'mileage'       => ['required', 'integer', 'min:0'],
            'car_type_id'   => ['required', 'exists:car_types,id'],
            'fuel_type_id'  => ['required', 'exists:fuel_types,id'],
            'city_id'       => ['required', 'exists:cities,id'],
            'address'       => ['required', 'string', 'max:255'],
            'phone'         => ['required', 'string', 'max:45'],
            'description'   => ['nullable', 'string'],
            'published_at'  => ['nullable', 'boolean'],
        ];

        foreach ($features as $feature) {
            $rules[$feature] = ['nullable', 'boolean'];
        }

        return $rules;
    }

     private function featuresList(): array
    {
        return [
            'abs',
            'air_conditioning',
            'power_windows',
            'power_door_locks',
            'cruise_control',
            'bluetooth_connectivity',
            'remote_start',
            'gps_navigation',
            'heater_seats',
            'climate_control',
            'rear_parking_sensors',
            'leather_seats',
        ];
    }
}
