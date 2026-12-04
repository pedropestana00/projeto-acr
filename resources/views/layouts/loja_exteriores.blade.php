<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/base.js"></script>
    <script src="https://upload-widget.cloudinary.com/global/all.js" type="text/javascript"></script>
    <title>Home Outdoors</title>
</head>
<body>
    @stack('scripts')

    <header>
        <h1><a href="{{ route('products.index') }}">Home Outdoors</a></h1>
        <nav>
            <a href="{{ route('products.index') }}">Mobiliário</a>
            <a href="{{ route('categories.index') }}">Categorias</a>
            <a href="{{ route('contact') }}">Contacto</a>
            @auth
                <a href="{{ route('dashboard') }}">Painel</a>
            @endauth
        </nav>

        @guest
            @if(Route::currentRouteName() != 'login' && Route::currentRouteName() != 'register')
                <a href="{{ route('login') }}">
                    <div id="accessButton">Entrar</div>
                </a>
            @endif
        @endguest

        @auth
            <div id="accessButton" onclick="submitForm('logout')">
                <form id="logout" action="{{ route('logout') }}" method="POST">@csrf</form>
                Sair
            </div>
            <div id="userGreet">
                <p>Olá {{ auth()->user()->name }}</p>
            </div>
        @endauth
    </header>

    <div id="content">
        @yield('content')
    </div>

    <footer>
        <p>Home Outdoors &copy; {{ date('Y') }}</p>
    </footer>
</body>
</html>