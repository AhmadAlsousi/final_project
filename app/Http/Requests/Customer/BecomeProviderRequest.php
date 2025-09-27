<?php

namespace App\Http\Requests\Customer;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class BecomeProviderRequest extends FormRequest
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
            'name' => 'required',
            'shop_name'=>'required',
                'description' => 'required',
            'phone' => 'required|max:10|min:10',
            'category_id'=>'required|exists:categories,id',
            'subcategory_id'=>'required|exists:subcategories,id',
            'city_id'=>'required|exists:cities,id',
            'state_id'=>'required|exists:states,id',
            'image'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:10048',

            'facebook'=>'sometimes|url',
            'instagram'=>'sometimes|url',
            'whatsapp'=>'sometimes',
            'password'=>'required|min:8',
        ];
    }
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors()
        ], 422));
    }
}
