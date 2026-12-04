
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

<h1>Categoria: {{ $categoria->Name }}</h1>
@if($categoria->Description)
    <p>{{ $categoria->Description }}</p>
@endif

@auth
    @if(Auth::user()->isAdmin)
        <div class="categoryAdmin" style="border-top:0; padding-top:0; margin-bottom:20px;">
            <a class="adminAction" href="{{ route('categories.edit', $categoria->id) }}">Editar</a>
            <form method="POST" action="{{ route('categories.destroy', $categoria->id) }}"
                  onsubmit="return confirm('Eliminar a categoria {{ $categoria->Name }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="adminAction danger">Eliminar</button>
            </form>
        </div>
    @endif
@endauth

<h2>Mobília nesta categoria</h2>
<div id="contentBox">
    @forelse ($produtos as $produto)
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
            </div>
        </div>
    @empty
        <p>Não existem peças registadas nesta categoria.</p>
    @endforelse
</div>

<a href="{{ route('categories.index') }}">
    <div class="button">Voltar às Categorias</div>
</a>
@endsection