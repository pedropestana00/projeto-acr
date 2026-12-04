@extends('layouts.loja_exteriores')

@php $editar = isset($categoria); @endphp

@section('content')
    <div class="pageHead">
        <h1>{{ $editar ? 'Editar categoria' : 'Nova categoria' }}</h1>
    </div>

    <div class="form-box">
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $editar ? route('categories.update', $categoria->id) : route('categories.store') }}">
            @csrf
            @if($editar)
                @method('PUT')
            @endif

            <label for="name">Nome da categoria</label>
            <input id="name" name="name" type="text" placeholder="Ex: Mesas"
                   value="{{ old('name', $categoria->Name ?? '') }}" required>

            <label for="desc">Descrição (opcional)</label>
            <textarea id="desc" name="desc" rows="3" maxlength="255"
                      placeholder="Breve descrição da categoria">{{ old('desc', $categoria->Description ?? '') }}</textarea>

            <div class="form-buttons">
                <a class="button" href="{{ route('categories.index') }}">Voltar</a>
                <button type="submit" class="button">Gravar</button>
            </div>
        </form>
    </div>
@endsection
