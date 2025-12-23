<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
    $userId = $this->route('id');
    $guard = $this->route('guard');
    $provider   = config("auth.guards.$guard.provider");
    $modelClass = config("auth.providers.$provider.model");
    $table      = (new $modelClass)->getTable();

    $rule= [ 'required','min:10','max:150','string','regex:/^[a-zA-Z][a-zA-Z0-9._]*$/',"unique:$table,username"
    ];
    if($this->method != 'POST'){
        $rule= [ 'required','min:10','max:150','string','regex:/^[a-zA-Z][a-zA-Z0-9._]*$/',"unique:$table,username,$userId"
    ];
    }
    return [
        'username' => $rule,
        'fullname' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'country' => 'nullable|string|max:100',
        'bio' => 'nullable|string|max:1000',
        'avatar' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048'
    ];

    }
    public function messages()
    {
        return [
            'username.required' => 'اسم المستخدم مطلوب',
            'username.regex'    => 'اسم المستخدم يجب أن يحتوي على حروف وفاصلة فقط',
            'username.unique'   => 'اسم المستخدم مستخدم بالفعل',
        ];
    }
}
