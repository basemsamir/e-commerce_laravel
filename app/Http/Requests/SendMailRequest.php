<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendMailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'Name' => 'required|string|max:100',
            'Email' => 'required|email|max:255',
            'Telephone' => 'required|string|max:30',
            'Subject' => 'required|string|max:150',
            'Message' => 'required|string|max:5000',
        ];
    }
}
