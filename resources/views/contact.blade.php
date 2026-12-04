@extends('layouts.loja_exteriores')

@section('content')
@isset($destaque)
    <div class="highlightBox">
        <img src="{{ img_url($destaque->img) }}" alt="{{ $destaque->Name }}">
        <div class="highlightInfo">
            <span>Destaque do momento:</span>
            <a href="{{ route('products.show', $destaque->id) }}">
                <strong>{{ $destaque->Name }}</strong> — €{{ $destaque->Cost }}
            </a>
        </div>
    </div>
@endisset

<div class="pageHead">
    <h1>Contacto</h1>
</div>

<div class="contact-wrap">
    <div class="contact-info">
        <h3>Home Outdoors</h3>
        <p>📍 Rua do Jardim, 123 – 9000-000 Funchal, Madeira</p>
        <p>📞 +351 291 000 000</p>
        <p>✉️ geral@mobiliaexteriores.pt</p>
        <p>🕘 Seg–Sáb: 09h00–19h00</p>
    </div>

    <div class="form-box">
        <h3>Envie-nos uma mensagem</h3>

        @if(session('success'))
            <div class="alert alert-success">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('contact.send') }}">
            @csrf
            <label for="name">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name ?? '') }}" required>

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>

            <label for="message">Mensagem</label>
            <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>

            <div class="form-buttons">
                <button type="submit" class="button">Enviar</button>
            </div>
        </form>
    </div>
</div>
@endsection
