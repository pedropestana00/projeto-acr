<article class="card">
    <a href="{{ route('products.show', $product->id) }}">
        <img src="{{ img_url($product->img) }}" alt="{{ $product->name }}" loading="lazy">
    </a>
    <div class="card-body">
        <a class="tag" href="{{ route('products.index', ['categoria' => $product->category_id]) }}">{{ $product->category->name }}</a>
        <h3>{{ $product->name }}</h3>
        <p class="price">{{ $product->formatted_price }}</p>
        @include('partials.product-actions', ['product' => $product])
    </div>
</article>
