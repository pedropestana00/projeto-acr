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
    <h1>Mobiliário de Exterior</h1>
    @auth
        @if(Auth::user()->isAdmin)
            <a href="{{ route('products.create') }}" class="button">+ Novo mobiliário</a>
        @endif
    @endauth
</div>

<div class="filterBar">
    <a href="{{ route('products.index', ['sort' => $sort]) }}"
       @if($idCategoriaAtiva == 0) class="selected" @endif>Todos</a>

    @foreach ($categorias as $categoria)
        <a href="{{ route('categories.products', ['id' => $categoria->id, 'sort' => $sort]) }}"
           @if($categoria->id == $idCategoriaAtiva) class="selected" @endif>
            {{ $categoria->Name }}
        </a>
    @endforeach
</div>

<div class="sortBar">
    <span>Ordenar por preço:</span>
    <a href="{{ request()->fullUrlWithQuery(['sort' => 'asc']) }}"
       @if(($sort ?? 'asc') == 'asc') class="selected" @endif>Ascendente</a>
    <a href="{{ request()->fullUrlWithQuery(['sort' => 'desc']) }}"
       @if(($sort ?? 'asc') == 'desc') class="selected" @endif>Descendente</a>
</div>

<div id="contentBox">
    @foreach ($produtos as $produto)
        <div class="productBox">
            <div class="productImage">
                <img src="{{ img_url($produto->img) }}" alt="{{ $produto->Name }}">
            </div>
            <div class="productName">
                <h2>{{ $produto->Name }}</h2>
            </div>
            <div class="productCost">
                <h2>€{{ $produto->Cost }}</h2>
            </div>

            <div class="productButtons">
                <a href="{{ route('products.show', $produto->id) }}">
                    <div class="button">Detalhes</div>
                </a>

                @auth
                    @if(!Auth::user()->isAdmin)
                        <form id="buy_{{ $produto->id }}" action="{{ route('orders.store', $produto->id) }}" method="POST">
                            @csrf
                        </form>
                        <div class="button" onclick="submitForm('buy_{{ $produto->id }}')">Comprar</div>
                    @endif
                @endauth
            </div>

            @auth
                @if(Auth::user()->isAdmin)
                    <div class="productAdmin">
                        <a href="{{ route('products.edit', $produto->id) }}">
                            <div class="editButton" title="Editar {{ $produto->Name }}">
                                <span>Editar</span>
                                <img src="/img/edit.svg" alt="">
                            </div>
                        </a>

                        <div class="deleteButton" onclick="submitForm('destroy_{{ $produto->id }}')"
                             title="Eliminar {{ $produto->Name }}">
                            <span>Eliminar</span>
                            <img src="/img/delete.svg" alt="">
                            <form id="destroy_{{ $produto->id }}" action="{{ route('products.destroy', $produto->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                @endif
            @endauth
        </div>
    @endforeach
</div>
@endsection