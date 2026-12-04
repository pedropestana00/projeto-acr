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
    <h1>Categorias</h1>
    @auth
        @if(Auth::user()->isAdmin)
            <a href="{{ route('categories.create') }}" class="button">+ Nova categoria</a>
        @endif
    @endauth
</div>

<div id="contentBox" class="categoryGrid">
    @forelse($categorias as $categoria)
        <div class="categoryBox">
            <a class="categoryMain" href="{{ route('categories.products', $categoria->id) }}">
                <h2>{{ $categoria->Name }}</h2>
                @if($categoria->Description)
                    <p>{{ $categoria->Description }}</p>
                @endif
                <span class="categoryCount">{{ $categoria->product_count }} produto(s)</span>
                <span class="button">Ver produtos</span>
            </a>

            @auth
                @if(Auth::user()->isAdmin)
                    <div class="categoryAdmin">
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
        </div>
    @empty
        <p>Não existem categorias registadas.</p>
    @endforelse
</div>
@endsection
