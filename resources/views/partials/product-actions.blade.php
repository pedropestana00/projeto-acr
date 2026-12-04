<div class="actions">
    <a class="btn btn-outline" href="{{ route('products.show', $product->id) }}">Detalhes</a>

    @guest
        <a class="btn" href="{{ route('login') }}">Entrar para comprar</a>
    @endguest

    @auth
        @if(auth()->user()->isAdmin)
            <a class="btn btn-small" href="{{ route('products.edit', $product->id) }}">✏️ Editar</a>
            <form method="POST" action="{{ route('products.destroy', $product->id) }}" class="inline"
                  onsubmit="return confirm('Eliminar este produto?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-small btn-danger">🗑 Eliminar</button>
            </form>
        @else
            <form method="POST" action="{{ route('orders.store', $product->id) }}" class="inline">
                @csrf
                <button type="submit" class="btn">Comprar</button>
            </form>
        @endif
    @endauth
</div>
