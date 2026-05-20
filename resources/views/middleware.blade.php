@extends('layout.layout')

@section('title', 'middleware')

@section('content')
    <div style="text-align: center;">
        <h3>Atividade do Dia 20 do 05 de 26</h3>
        <h3>Middleware</h3>
        <h4>Sou aluno do 3ºDS da Manhã e sou do Grupo A</h4>

        {{-- MOSTRA USUÁRIO --}}
        @if(session('usuario_nome'))
            <p><strong>Usuário:</strong> {{ session('usuario_nome') }}</p>

            {{-- FORMULÁRIO --}}
            <form method="POST" action="{{ route('postar') }}">
                @csrf
                <textarea name="texto" rows="3" cols="40" placeholder="Digite algo..." required></textarea><br><br>
                <button type="submit">Postar</button>
            </form>

            <hr>

            {{-- MOSTRAR POSTS --}}
            @if(session('posts'))
                @foreach(session('posts') as $post)
                    <div style="border:1px solid black; margin:10px; padding:10px;">
                        {{ $post }}
                    </div>
                @endforeach
            @endif
        @endif
    </div>
@endsection