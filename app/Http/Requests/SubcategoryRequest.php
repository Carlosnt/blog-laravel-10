<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubcategoryRequest extends FormRequest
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
        $roles = [
            'name' => 'required|min:3|max:255|unique:categories',
            'category_id' => 'required',
            'description' => 'min:3|max:10000'
        ];

        if($this->method() === 'PUT' || $this->method() === 'PATCH'){
            $roles = [
                'name' => ['required','min:3','max:255', Rule::unique('categories')->ignore($this->category ?? $this->id)],
                'category_id' => 'required',
                'description' => 'min:3|max:10000'
            ];
        }

        return $roles;
    }
}
