@extends('layouts.loja_exteriores')

@section('title', 'Registo')

@section('content')
    <div class="form-box">
        <h1>Registo</h1>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Nome</label>
            <input id="name" name="name" type="text" placeholder="Nome" value="{{ old('name') }}" required autofocus>

            <label for="email">Endereço de email</label>
            <input id="email" name="email" type="email" placeholder="Endereço de email" value="{{ old('email') }}" required>

            <label for="password">Palavra-passe</label>
            <input id="password" name="password" type="password" placeholder="Palavra-passe (mín. 8 caracteres)" required>

            <label for="password_confirmation">Confirmar palavra-passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirmar palavra-passe" required>

            <div class="form-buttons">
                <a class="btn btn-outline" href="{{ route('products.index') }}">Voltar</a>
                <a class="btn btn-outline" href="{{ route('login') }}">Entrar</a>
                <button type="submit" class="btn">Registar</button>
            </div>
        </form>
    </div>
@endsection
