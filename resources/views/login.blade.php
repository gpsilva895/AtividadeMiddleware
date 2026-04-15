@extends('layout.layout')

@section('title', 'Login')

@section('content')
    <div style="text-align: center;">
        <h3>Login</h3>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div>
                <label>Email</label><br>
                <input type="email" name="email_usuario" required>
            </div><br>

            <div>
                <label>Senha</label><br>
                <input type="password" name="senha_usuario" required>
            </div><br>

            <div>
                <input type="submit" value="Entrar">
            </div>
        </form>
    </div>

    @if($errors->any())
        <div style="color: red; text-align: center;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
@endsection