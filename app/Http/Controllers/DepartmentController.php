<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Http\Requests\getDepartmentDataRequest;
use App\Models\Department;
use App\Services\DepartmentService;
use Exception;
use Illuminate\Support\Facades\Log;

class DepartmentController extends Controller
{
    private DepartmentService $departmentService;

    public function __construct()
    {
        $this->departmentService = new DepartmentService;
    }

    public function index()
    {
        return view('admin.departments.index');
    }

    public function data(getDepartmentDataRequest $request)
    {

        [$departments, $transformedData]  = $this->departmentService->get($request->validated());


        return response()->json([
            'data' => $transformedData,
            'total' => $departments->total(),
            'current_page' => $departments->currentPage(),
            'per_page' => $departments->perPage(),
            'last_page' => $departments->lastPage(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DepartmentRequest $request)
    {
        try {

            $newDepartment = $this->departmentService->create($request->validated());

            return redirect()
                ->route('departments.index')
                ->with([
                    'success' => 'Departamento creado exitosamente',
                    'notification' => [
                        'type' => 'success',
                        'message' => 'El departamento ' . $newDepartment->name . ' ha sido registrado correctamente'
                    ]
                ]);
        } catch (Exception $e) {


            Log::error('Error al crear department: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'error' => 'Ocurrió un error al crear el departamento. Por favor intente nuevamente',
                ]);
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        return view('admin.departments.edit')
            ->with(compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DepartmentRequest $request, Department $department)
    {
        try {

            $updatedDepartment = $this->departmentService->update($request->validated(), $department);

            return redirect()
                ->route('departments.index')
                ->with([
                    'succes' => 'Departamento actualizado exitosamente',
                    'notification' => [
                        'type' => 'success',
                        'message' => 'El departamento ' . $updatedDepartment->name . ' ha sido actualizado correctamente'
                    ]
                ]);
        } catch (Exception $e) {

            Log::erro('Error al actualizar departamento: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->validated(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'error' => 'Ocurrio un error al actualizar. Por favor intente nuevamente'
                ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        try {

            $name = $department->name;
            $this->departmentService->delete($department);

            return response()->json([
                'success' => true,
                'message' => 'El departamento ' . $name . ' ha sido eliminado exitosamente'
            ]);
        } catch (Exception $e) {

            Log::error('Error al eliminar departamento: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $department->toArray(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al eliminar el departamento. Por favor intente nuevamente'
            ], 500);
        }
    }
}
