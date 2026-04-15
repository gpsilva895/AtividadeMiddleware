@extends('layout.layout')

@section('title', 'Cadastro')

@section('content')
    <div style="text-align: center;">
        <h3>Cadastro</h3>

        <form method="POST" action="{{ route('cadastro.store') }}">
            @csrf

            <div>
                <label>Nome</label><br>
                <input type="text" name="nome_usuario" required>
            </div><br>

            <div>
                <label>Telefone</label><br>
                <input type="text" name="telefone_usuario" id="telefone_usuario" required>
            </div><br>

            <div>
                <label>Email</label><br>
                <input type="email" name="email_usuario" required>
            </div><br>

            <div>
                <label>Data de Nascimento</label><br>
                <input type="date" name="data_nascimento_usuario" required>
            </div><br>

            <div>
                <label>Senha</label><br>
                <input type="password" name="senha_usuario" required>
            </div><br>

            <div>
                <input type="submit" value="Cadastrar">
            </div>
        </form>
    </div>
        @if($errors->any())
            <div style="color: red;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
    <script>
        document.getElementById('telefone_usuario').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');

            if (value.length > 11) value = value.slice(0, 11);

            if (value.length > 6) {
                value = value.replace(/(\d{2})(\d{5})(\d+)/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/(\d{2})(\d+)/, '($1) $2');
            } else {
                value = value.replace(/(\d*)/, '($1');
            }

            e.target.value = value;
        });
    </script>
@endsection