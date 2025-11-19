<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'image' => ['image','mimes:jpeg,png,jpg,gif'],
            'instagram' => ['max:255'],
            'facebook' => ['max:255'],
            'youtube' => ['max:255'],
            'about_me' => ['min:5, max:100000'],
            'status' => ['required'],
            'is_admin' => ['required'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->id)],
        ];
    }
}
