@extends('layouts.loja_exteriores')

@section('title', 'Entrar')

@section('content')
    <div class="form-box">
        <h1>Entrar</h1>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Endereço de email</label>
            <input id="email" name="email" type="email" placeholder="Endereço de email" value="{{ old('email') }}" required autofocus>

            <label for="password">Palavra-passe</label>
            <input id="password" name="password" type="password" placeholder="Palavra-passe" required>

            <label class="check"><input type="checkbox" name="remember"> Manter sessão iniciada</label>

            <div class="form-buttons">
                <a class="btn btn-outline" href="{{ route('products.index') }}">Voltar</a>
                <a class="btn btn-outline" href="{{ route('register') }}">Registo</a>
                <button type="submit" class="btn">Entrar</button>
            </div>
        </form>
    </div>
@endsection
