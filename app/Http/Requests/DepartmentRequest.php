<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Department;
use Illuminate\Support\Facades\Log;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $department = $this->route('department');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                'min:3',
                Rule::unique('departments')->ignore($department),
            ],
            'ip_range_start' => [
                'required',
                'ipv4',
                function ($attribute, $value, $fail) {
                    if (!filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                        $fail('La IP inicial no es una dirección IPv4 válida.');
                    }
                },
            ],
            'ip_range_end' => [
                'required',
                'ipv4',
                function ($attribute, $value, $fail) {
                    if (!filter_var($value, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                        $fail('La IP final no es una dirección IPv4 válida.');
                    }

                    if ($this->ip_range_start && $this->ipToLong($value) < $this->ipToLong($this->ip_range_start)) {
                        $fail('La IP final debe ser mayor o igual que la IP inicial.');
                    }

                    $this->validateIpRange($attribute, $value, $fail);
                },
            ],
        ];
    }

    /**
     * Convierte IP a número long (maneja correctamente IPs grandes)
     */
    protected function ipToLong(string $ip): float
    {
        return (float) sprintf('%u', ip2long($ip));
    }

    protected function validateIpRange($attribute, $value, $fail)
    {
        try {
            $department = $this->route('department');
            $start = $this->ip_range_start;
            $end = $this->ip_range_end;

            // Validación básica de IPs
            if (!$start || !$end || !filter_var($start, FILTER_VALIDATE_IP) || !filter_var($end, FILTER_VALIDATE_IP)) {
                return;
            }

            $startLong = $this->ipToLong($start);
            $endLong = $this->ipToLong($end);

            // Obtener TODOS los departamentos para comparar en PHP
            // (Esto es eficiente si no tienes miles de departamentos)
            $allDepartments = Department::when($department, function ($query) use ($department) {
                $query->where('id', '!=', $department->id);
            })->get(['id', 'name', 'ip_range_start', 'ip_range_end']);

            // Buscar rangos que se solapen
            foreach ($allDepartments as $existingDept) {
                $existingStartLong = $this->ipToLong($existingDept->ip_range_start);
                $existingEndLong = $this->ipToLong($existingDept->ip_range_end);

                // Verificar solapamiento
                $overlaps = (
                    ($startLong >= $existingStartLong && $startLong <= $existingEndLong) || // Nuevo inicio dentro de rango existente
                    ($endLong >= $existingStartLong && $endLong <= $existingEndLong)   || // Nuevo fin dentro de rango existente
                    ($startLong <= $existingStartLong && $endLong >= $existingEndLong)    // Nuevo rango engloba al existente
                );

                if ($overlaps) {
                    $fail("El rango de IPs se solapa con el departamento existente: {$existingDept->name} ({$existingDept->ip_range_start} - {$existingDept->ip_range_end})");
                    break; // Encuentra el primer conflicto y sale
                }
            }
        } catch (\Exception $e) {
            Log::error('Error en validación de rango IP', [
                'error' => $e->getMessage(),
                'data' => [
                    'start' => $this->ip_range_start,
                    'end' => $this->ip_range_end
                ]
            ]);
            $fail('Ocurrió un error al validar el rango de IPs.');
        }
    }

    public function messages(): array
    {
        return [
            'ip_range_start.required' => 'La IP inicial es obligatoria.',
            'ip_range_end.required' => 'La IP final es obligatoria.',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'ip_range_start' => trim($this->ip_range_start),
            'ip_range_end' => trim($this->ip_range_end),
        ]);
    }
}
