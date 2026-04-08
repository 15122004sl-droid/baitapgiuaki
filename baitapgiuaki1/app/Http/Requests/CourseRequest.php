<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:1', // Giá > 0
            'description' => 'nullable',
            'status' => 'required|in:draft,published',
            'image' => 'nullable|image|max:2048'
        ];
    }
}