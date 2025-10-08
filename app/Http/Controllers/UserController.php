<?php

namespace App\Http\Controllers;

use App\Http\Requests\getUserDataRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RecoverPasswordRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = new UserService;
    }

    public function login(LoginRequest $request)
    {
        try {
            $data = ['username' => $request->username, 'password' => $request->password];
            $this->userService->tryLogin($data);

            return redirect('/admin');
        } catch (Exception $e) {

            return redirect('/')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function logout()
    {

        Auth::logout();

        return redirect('/');
    }

    public function index()
    {
        return view('admin.users.index');
    }

    public function data(getUserDataRequest $request)
    {

        [$users, $transformedData] = $this->userService->get($request->all());

        return response()->json([
            'data' => $transformedData,
            'total' => $users->total(),
            'current_page' => $users->currentPage(),
            'per_page' => $users->perPage(),
            'last_page' => $users->lastPage(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        try {

            $newUser = $this->userService->create($request->validated());

            return redirect()
                ->route('users.index')
                ->with([
                    'success' => 'Usuario creado exitosamente',
                    'notification' => [
                        'type' => 'success',
                        'message' => 'El usuario ' . $newUser->name . ' ha sido registrado correctamente'
                    ]
                ]);
        } catch (Exception $e) {


            Log::error('Error al crear usuario: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'error' => 'Ocurrió un error al crear el usuario. Por favor intente nuevamente',
                ]);
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit')
            ->with(compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        try {

            $updatedUser = $this->userService->update($request->validated(), $user);

            return redirect()
                ->route('users.index')
                ->with([
                    'succes' => 'Usuario actualizado exitosamente',
                    'notification' => [
                        'type' => 'success',
                        'message' => 'El usuario ' . $updatedUser->name . ' ha sido actualizado correctamente'
                    ]
                ]);
        } catch (Exception $e) {

            Log::error('Error al actualizar usuario: ' . $e->getMessage(), [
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
    public function destroy(User $user)
    {
        try {

            $userAuth = Auth::user();
            if ($user->id == $userAuth->id)
                throw new Exception("No puede eliminarse a si mismo", 400);


            $name = $user->name;
            $this->userService->delete($user);

            return redirect()
                ->route('users.index')
                ->with([
                    'success' => 'Usuario eliminado exitosamente',
                    'notification' => [
                        'type' => 'success',
                        'message' => 'El usuario ' . $name . ' ha sido eliminado correctamente'
                    ]
                ]);
        } catch (Exception $e) {

            Log::error('Error al eliminar usuario: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $user->toArray(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'error' => 'Ocurrió un error al eliminar el usuario. Por favor intente nuevamente',
                ]);
        }
    }

    public function resetPassword(RecoverPasswordRequest $request)
    {
        try {

            $this->userService->recoverPassword($request->validated());

            return back()
                ->with([
                    'success' => 'Contraseña reseteada exitosamente',
                    'notification' => [
                        'type' => 'success',
                        'message' => 'Su contraseña ahora es su username, recuerde cambiarlo por seguirdad'
                    ]
                ]);
        } catch (Exception $e) {


            Log::error('Error al resetear contraseña: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'error' => 'Ocurrió un error al resetear la contraseña. Por favor intente nuevamente',
                ]);
        }
    }

    public function username()
    {
        return 'username';
    }
}
