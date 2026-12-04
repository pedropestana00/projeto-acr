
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

<h1>Detalhes da Mobília</h1>

<div id="detailsBox">
    <div class="productDetailsImage">
        <img src="{{ img_url($item->img) }}" alt="{{ $item->Name }}">
    </div>
    <div class="productDetailsName">
        <h2>{{ $item->Name }}</h2>
    </div>
    <div class="productDetailsCategory">
        <p>Categoria: <a href="{{ route('categories.show', $categoria->id) }}">{{ $categoria->Name }}</a></p>
    </div>
    @if($item->Material)
        <p>Material: {{ $item->Material }}</p>
    @endif
    <div class="productDetailsDescription">
        <p>{{ $item->Description }}</p>
    </div>
    <div class="productDetailsCost">
        <h2>€{{ $item->Cost }}</h2>
    </div>

    <div class="productDetailsButtons">
        <a href="{{ route('products.index') }}">
            <div class="button">Voltar</div>
        </a>
        @auth
            @if(!Auth::user()->isAdmin)
                <form id="buy_detail_{{ $item->id }}" action="{{ route('orders.store', $item->id) }}" method="POST">
                    @csrf
                </form>
                <div class="button" onclick="submitForm('buy_detail_{{ $item->id }}')">Comprar</div>
            @endif
        @endauth
    </div>
</div>
@endsection