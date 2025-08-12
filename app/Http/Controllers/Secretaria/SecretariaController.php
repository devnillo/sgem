<?php

namespace App\Http\Controllers\Secretaria;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSecretariaRequest;
use App\Models\Escola;
use App\Models\Pessoa;
use App\Models\Secretarias;
use App\Models\Turma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SecretariaController extends Controller
{
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate(
                [
                    'nome' => 'required|string|max:255|unique:escolas,nome,' . $request->id,
                    'email' => 'required|email|max:255|unique:escolas,email,' . $request->id,
                    'telefone' => 'string|max:255',
                    'municipio' => 'string|max:255',
                    'estado' => 'string|max:255',
                    'bairro' => 'max:255',
                    'endereco' => 'required|string|max:255',
                    'cep' => 'required|string|max:255',
                    'numero' => 'max:255',
                    'password' => 'required',
                ]
            );
            $secrataria = Secretarias::findOrFail($id);
            $secrataria->update([
                'nome' => $validated['nome'],
                'email' => $validated['email'],
                'telefone' => $validated['telefone'],
                'municipio' => $validated['municipio'],
                'estado' => $validated['estado'],
                'bairro' => $validated['bairro'],
                'endereco' => $validated['endereco'],
                'cep' => $validated['cep'],
                'numero' => $validated['numero'],
                'password' => Hash::make($validated['password']),
            ]);
            return back()->with('success', 'Secretaria atualizada com sucesso!');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function register(StoreSecretariaRequest $request)
    {
        $validated = $request->validated();

        try {
            Secretarias::create([
                'nome'      => $validated['nome'],
                'email'     => $validated['email'],
                'telefone'  => $validated['telefone'] ?? null, // Campo opcional
                'municipio' => $validated['municipio'] ?? null, // Campo opcional
                'estado'    => $validated['estado'] ?? null, // Campo opcional
                'bairro'    => $validated['bairro'] ?? null, // Campo opcional
                'endereco'  => $validated['endereco'],
                'cep'       => $validated['cep'],
                'numero'    => $validated['numero'] ?? null, // Campo opcional
                'password'  => Hash::make($validated['password']), // Hash da senha
            ]);

            return redirect()
                ->route('secretaria.register')
                ->with('success', 'Secretaria cadastrada com sucesso!');
        } catch (\Exception $e) {

            return redirect()
                ->route('secretaria.register')
                ->with('error', 'Ocorreu um erro ao cadastrar a secretaria. Tente novamente.');
        }
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email é obrigatório',
            'email.email' => 'Informe um email válido',
            'password.required' => 'Senha é obrigatória',
        ]);
        try {
            if (auth('secretaria')->attempt($credentials)) {
                $request->session()->regenerate();

                return redirect()->route('secretaria.home');
            }
            return back()->withErrors([
                'email' => 'Email ou senha inválidos',
            ])->withInput();
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
    public function home()
    {
        try {
            $secretariaId = auth('secretaria')->id();
            $secretaria = auth('secretaria')->user();
            $escolas = Escola::where('secretaria_id', $secretariaId)
                ->get();
            $turmas = Turma::whereHas('escola', function ($query) use ($secretariaId) {
                $query->where('secretaria_id', $secretariaId);
            })
                ->get();
            $alunos = Pessoa::where('secretaria_id', $secretariaId)
                ->where('role', 'aluno')
                ->get();
            $professores = Pessoa::where('secretaria_id', $secretariaId)
                ->where('role', 'professor')
                ->get();
            dd([$escolas]);
            // return view('secretaria.home', compact(
            //     'secretaria',
            //     'escolas',
            //     'turmas',
            //     'alunos',
            //     'professores'
            // ));
        } catch (\Exception $e) {
            dd($e);
            // return redirect()->route('secretaria.register')->with('error', 'Secretaria não encontrada!');
        }
    }
}
