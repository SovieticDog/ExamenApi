<?php

namespace App\Http\Requests;

use App\Models\Eventos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class EventosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'user_id' => [$required, 'integer', 'exists:usuarios,id'],
            'titulo' => [$required, 'string', 'max:150'],
            'descripcion' => [$required, 'string'],
            'fecha_inicio' => [$required, 'date'],
            'fecha_fin' => [$required, 'date'],
            'lugar' => [$required, 'string', 'max:150'],
            'cupo' => [$required, 'integer', 'min:1'],
            'estado' => [$required, 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $fechaInicio = $this->input('fecha_inicio');
            $fechaFin = $this->input('fecha_fin');

            if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
                $evento = Eventos::find($this->route('evento'));
                $fechaInicio = $fechaInicio ?? $evento?->fecha_inicio?->toDateTimeString();
                $fechaFin = $fechaFin ?? $evento?->fecha_fin?->toDateTimeString();
            }

            if (
                $fechaInicio !== null
                && $fechaFin !== null
                && strtotime($fechaFin) <= strtotime($fechaInicio)
            ) {
                $validator->errors()->add(
                    'fecha_fin',
                    'La fecha de finalización debe ser posterior a la fecha de inicio.',
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'El id del usuario es obligatorio.',
            'user_id.exists' => 'El usuario no existe en el sistema.',
            'titulo.required' => 'El título es obligatorio.',
            'titulo.max' => 'El título no puede superar los 150 caracteres.',
            'descripcion.required' => 'La descripción del evento es obligatoria.',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_fin.required' => 'La fecha de finalización es obligatoria.',
            'fecha_fin.after' => 'La fecha de finalización debe ser posterior a la fecha de inicio.',
            'lugar.required' => 'El lugar del evento es obligatorio.',
            'lugar.max' => 'El lugar no puede superar los 150 caracteres.',
            'cupo.required' => 'El cupo es obligatorio.',
            'cupo.integer' => 'El cupo debe ser un número entero.',
            'cupo.min' => 'El cupo debe ser como mínimo 1.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.boolean' => 'El estado debe ser verdadero o falso.',
        ];
    }
}
