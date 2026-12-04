@extends('layouts.loja_exteriores')

@section('content')
    <div class="pageHead">
        <h1>As minhas compras</h1>
    </div>

    @forelse($compras as $compra)
        <div class="sale-row">
            <img src="{{ img_url($compra->product->img) }}" alt="{{ $compra->product->Name }}">
            <div class="sale-info">
                <h3>
                    <a href="{{ route('products.show', $compra->product->id) }}">{{ $compra->product->Name }}</a>
                </h3>
                <p class="muted">{{ $compra->date->format('d/m/Y H:i') }}</p>
            </div>
            <p class="price">€{{ $compra->product->Cost }}</p>
        </div>
    @empty
        <p class="empty">Ainda não fez nenhuma compra. <a href="{{ route('products.index') }}">Ver produtos</a></p>
    @endforelse

    @if($compras->count())
        <p class="total">
            Total: <strong>€{{ number_format($compras->sum(fn ($compra) => $compra->product->Cost), 2, ',', '.') }}</strong>
        </p>
    @endif
@endsection
