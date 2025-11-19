<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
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
            'title' => 'required|min:3|unique:posts',
            'description' => 'min:3|max:10000',
            'category_id' => 'required',
            'image' => ['image','mimes:jpeg,png,jpg,gif'],
        ];

        if($this->method() === 'PUT' || $this->method() === 'PATCH'){
            $roles = [
                'title' => ['required','min:3','max:255', Rule::unique('posts')->ignore($this->post ?? $this->id)],
                'category_id' => 'required',
                'description' => 'min:3|max:10000',
                'image' => ['image','mimes:jpeg,png,jpg,gif'],
            ];
        }

        return $roles;
    }
}
