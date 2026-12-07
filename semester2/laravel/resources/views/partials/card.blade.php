<article class="service-card"><a href="{{ route('product', $product->slug) }}"><img
            src="{{ asset($product->image) }}" width="600" height="480" alt="{{ $product->name }}"
            loading="lazy"></a>
    <div class="service-card__content">
        <p class="eyebrow">{{ $product->category->name }} · {{ $product->cards }} карт ·
            {{ $product->duration }} минут</p>
        <h3><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
        <p>{{ $product->description }}</p>
        <p>{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
        <form method="post" action="{{ route('cart.add', $product) }}">@csrf<button class="btn"
                @disabled($product->quantity < 1)>В корзину</button></form>
    </div>
</article>
