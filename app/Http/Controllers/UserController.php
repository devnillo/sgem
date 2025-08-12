<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Pessoas;
use App\Models\User;
use Error;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
    public function register(Request $request)
    {
        try {
            $credentials = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string',
                'secretary_id' => 'string|max:255',   
                'role' => 'string',
            ], [
                'name.required' => 'Nome é obrigatório',
                'email.required' => 'Email é obrigatório',
                'email.email' => 'Informe um email válido',
                'email.unique' => 'Email já cadastrado',
                'password.required' => 'Senha é obrigatória',
            ]);
            $user = User::create([
                'name' => $credentials['name'],
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'secretary_id' => $credentials['secretary_id'] ?? null,
            ]);
            return redirect()->route('registerweb')->with('success', 'Usuário cadastrado com sucesso');
        } catch (ValidationException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
   
}
