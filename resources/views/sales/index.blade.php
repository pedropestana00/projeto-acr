@extends('layouts.oasis')

@section('title', 'As minhas compras')

@section('content')
    <h1>As minhas compras</h1>

    @forelse($sales as $sale)
        <div class="sale-row">
            <img src="{{ $sale->product->img }}" alt="{{ $sale->product->name }}">
            <div class="sale-info">
                <h3><a href="{{ route('products.show', $sale->product->id) }}">{{ $sale->product->name }}</a></h3>
                <p class="muted">{{ $sale->date->format('d/m/Y H:i') }}</p>
            </div>
            <p class="price">{{ $sale->product->formatted_price }}</p>
        </div>
    @empty
        <p class="empty">Ainda não fez nenhuma compra. <a href="{{ route('products.index') }}">Ver produtos</a></p>
    @endforelse

    @if($sales->count())
        <p class="total">Total: <strong>{{ number_format($sales->sum(fn ($s) => $s->product->price), 2, ',', '.') }} €</strong></p>
    @endif
@endsection
