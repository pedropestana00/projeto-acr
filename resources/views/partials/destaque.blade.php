@if($destaque)
    <section class="featured">
        <img src="{{ $destaque->img }}" alt="{{ $destaque->name }}">
        <div class="featured-info">
            <span class="badge">⭐ Destaque</span>
            <h2>{{ $destaque->name }}</h2>
            <p>{{ \Illuminate\Support\Str::limit($destaque->description, 120) }}</p>
            <p class="price">{{ $destaque->formatted_price }}</p>
            <a class="btn" href="{{ route('products.show', $destaque->id) }}">Ver produto</a>
        </div>
    </section>
@endif
