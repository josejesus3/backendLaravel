<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;


class UpdateProductRequest extends ApiFormRequest {
    /**
    * Determine if the user is authorized to make this request.
    */

    public function authorize(): bool {
        return true;
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array<string, ValidationRule|array<mixed>|string>
    */

    public function rules(): array {
        return [
            'name'=>'required|string|max:255',
            'description'=>'required|max:2000',
            'precio'=>'required|numeric',
            'category_id'=>'required|exists:category,id'
        ];
    }

    
}
