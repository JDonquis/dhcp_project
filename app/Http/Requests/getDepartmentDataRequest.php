<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class getDepartmentDataRequest extends FormRequest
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
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|in:10,25,50,100',
            'sort' => 'sometimes|string|in:id,name,user,ip,mac,department.name,group.name',
            'direction' => 'sometimes|string|in:asc,desc',
            'search' => 'sometimes|string|max:255|nullable',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'page' => $this->input('page', 1),
            'per_page' => $this->input('per_page', 10),
            'sort' => $this->input('sort', 'id'),
            'direction' => $this->input('direction', 'asc'),
            'search' => $this->input('search', ''),
        ]);
    }
}
