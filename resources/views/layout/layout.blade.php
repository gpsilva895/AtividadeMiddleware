<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layout - @yield('title')</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: darkblue;
            color: white;
            padding: 30px;
            text-align: center;
            font-size: 16px;
            font-family: 'Times New Roman', Times, serif;
        }

        main {
            flex: 1;
        }

        footer {
            background-color: darkblue;
            color: white;
            padding: 30px;
            text-align: center;
            font-size: 16px;
            font-family: 'Times New Roman', Times, serif;
        }

        nav {
            display: flex;
            align-items: center;
            position: relative;
        }

        .title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .menu {
            margin-left: auto;
            display: flex;
            gap: 10px;
        }

        .btn {
            background-color: #f0f8ff;
            color: #000080;
            border: 1px solid black;
            padding: 10px 20px;
            text-decoration: none;
            text-decoration: none;
            cursor: pointer;
        }
        
        input {
            padding: 8px;
            width: 200px;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <span class="title">Chiper - Twitter</span>
            <div class="menu">
                <a href="{{ route('logout') }}" class="btn">Sair</a>
                <a href="{{ route('welcome') }}" class="btn">Home</a>
                <a href="{{ route('login') }}" class="btn">Login</a>
                <a href="{{ route('cadastro') }}" class="btn">Cadastro</a>
                <a href="{{ route('middleware') }}" class="btn">Middleware</a>
            </div>
        </nav>
    </header>

    <main>
        @if(session('success'))
            <div id="msg-success" style="color: green; text-align: center;">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(function() {
                    const msg = document.getElementById('msg-success');
                        if (msg) {
                            msg.style.display = 'none';
                        }
                }, 3000); // 3 segundos
            </script>
        @endif
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2026 Minha Empresa</p>
    </footer>
</body>
</html>