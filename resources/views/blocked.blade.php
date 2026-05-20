@extends('layout.layout')

@section('title', 'blocked')

@section('content')
    <div style="text-align: center;">
        <h1>Acesso Bloqueado</h1>
<p>Somente entre 08:00 e 18:00.</p>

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