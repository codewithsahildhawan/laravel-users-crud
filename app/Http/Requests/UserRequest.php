<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $userId = $this->route('user')?->id;

        return [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email' . ($userId ? ",$userId" : ''),
            'password'   => $userId 
                ? 'nullable|string|min:8|confirmed' 
                : 'required|string|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'first_name.required' => 'First Name is required.',
            'last_name.required'  => 'Last Name is required.',
            'email.required'      => 'Email is required.',
            'email.email'         => 'Email must be valid.',
            'email.unique'        => 'Email already exists.',
            'password.required'   => 'Password is required.',
            'password.min'        => 'Password must be at least 8 characters.',
            'password.confirmed'  => 'Passwords do not match.',
        ];
    }
}
