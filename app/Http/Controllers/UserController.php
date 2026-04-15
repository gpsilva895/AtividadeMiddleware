<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function store(Request $request)
    {

        $request->validate([
            'nome_usuario' => 'required|string|max:255',
            'email_usuario' => 'required|email|unique:usuario,email_usuario',
            'telefone_usuario' => ['required', 'regex:/^\(\d{2}\) \d{5}-\d{4}$/'],
            'data_nascimento_usuario' => 'required|date',
            'senha_usuario' => 'required|min:6',
        ]);

        Usuario::create([
            'nome_usuario' => $request->nome_usuario,
            'email_usuario' => $request->email_usuario,
            'telefone_usuario' => $request->telefone_usuario,
            'data_nascimento_usuario' => $request->data_nascimento_usuario,
            'senha_usuario' => Hash::make($request->senha_usuario),
        ]);

        return redirect('/')->with('success', 'Cadastro realizado!');
    }

    public function login(Request $request)
    {
        $request->validate([
        'email_usuario' => 'required|email',
        'senha_usuario' => 'required',
    ]);

    $usuario = Usuario::where('email_usuario', $request->email_usuario)->first();

    if (!$usuario) {
        return back()->withErrors([
            'email_usuario' => 'Email não encontrado'
        ])->withInput();
    }

    if (!Hash::check($request->senha_usuario, $usuario->senha_usuario)) {
        return back()->withErrors([
            'senha_usuario' => 'Senha incorreta'
        ])->withInput();
    }

    session([
        'usuario_id' => $usuario->id,
        'usuario_nome' => $usuario->nome_usuario
    ]);

    return redirect('/')->with('success', 'Login realizado!');
    }
}