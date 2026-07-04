<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BlogCommentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'post_id'=> "required|unique:post,title,{$this->input('id')}",
            'auther'=> 'required',
            'content' => 'required',
        ];
    }

    public function messages(){
        return [
            // 'title.required' => "filed is req",
            'auther.required' => "filed is req",
            'content.required' => "filed is req",
        ];
    }
}
