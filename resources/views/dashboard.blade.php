@extends('layouts.loja_exteriores')

@section('content')
<h1>Painel de Controlo</h1>
<div id="dashboardBox">
    <a href="{{ route('products.index') }}"><p>Ver mobiliário</p></a>
    <a href="{{ route('categories.index') }}"><p>Ver categorias</p></a>

    @if(Auth::user()->isAdmin)
        <a href="{{ route('products.create') }}"><p>Criar mobiliário</p></a>
        <a href="{{ route('categories.create') }}"><p>Criar categoria</p></a>
    @else
        <a href="{{ route('orders.index') }}"><p>As minhas compras</p></a>
    @endif
</div>
@endsection