<?php

namespace App\Http\Requests\Owner;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRestaurantSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isRestaurant() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $restaurant = $this->user()?->restaurant;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('restaurants', 'email')->ignore($restaurant?->id),
            ],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'currency' => ['sometimes', 'required', 'string', 'size:3'],
            'logo' => ['sometimes', 'nullable', 'image', 'max:2048'],
            'banner' => ['sometimes', 'nullable', 'image', 'max:4096'],
            'menu_appearance' => ['sometimes', 'array'],
            'menu_appearance.theme' => ['sometimes', 'in:light,dark,cream'],
            'menu_appearance.accent' => ['sometimes', 'string', 'regex:/^(default|#[0-9a-fA-F]{6})$/'],
            'menu_appearance.layout' => ['sometimes', 'in:grid,list,large,compact'],
            'menu_appearance.textSize' => ['sometimes', 'integer', 'in:100,115,130,150'],
            'menu_appearance.highContrast' => ['sometimes', 'boolean'],
            'menu_appearance.readableFont' => ['sometimes', 'boolean'],
            'menu_appearance.textSpacing' => ['sometimes', 'boolean'],
            'menu_appearance.highlightControls' => ['sometimes', 'boolean'],
            'menu_appearance.reduceMotion' => ['sometimes', 'boolean'],
        ];
    }
}
