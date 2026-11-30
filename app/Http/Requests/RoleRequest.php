<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        
      
        $roleId = $this->route('role') ?? $this->route('id');

        return [
            'name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:255',
                
                $isUpdate ? 'unique:roles,name,' . $roleId : 'unique:roles,name'
            ],
            'description' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del rol es obligatorio.',
            'name.string' => 'El nombre debe ser una cadena de texto.',
            'name.max' => 'El nombre no puede superar los 255 caracteres.',
            
            'name.unique' => 'El nombre del rol ya está creado. Por favor, determine otro rol.',
            
            'description.required' => 'La descripción del rol es obligatoria.',
            'description.string' => 'La descripción debe ser texto.',
        ];
    }
}