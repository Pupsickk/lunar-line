@extends('layouts.app')
@section('title', $product->name . ' — Лунная линия')
@section('content')<nav aria-label="Хлебные крошки">
        <a href="{{ route('home') }}">Главная</a> / <a href="{{ route('catalog') }}">Каталог</a> /
        {{ $product->name }}
    </nav>
    <h1>{{ $product->name }}</h1>
    <div class="product-detail"><img src="{{ asset($product->image) }}" width="600" height="480"
            alt="{{ $product->name }}">
        <div>
            <p>{{ $product->description }}</p>
            <p>Тема: {{ $product->category->name }}</p>
            <p>{{ $product->cards }} карт · {{ $product->duration }} минут</p>
            <p>{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
            <form method="post" action="{{ route('cart.add', $product) }}">@csrf<button class="btn"
                    @disabled($product->quantity < 1)>В корзину</button></form>
        </div>
    </div>
    <section>
        <h2>Примеры отзывов</h2>
        <p>Учебные данные, не реальные отзывы клиентов.</p>
        @foreach ($product->reviews as $review)
            <article>
                <h3>{{ $review->user->name }}</h3>
                <p>{{ $review->rating }} / 5 — {{ $review->comment }}</p>
            </article>
        @endforeach
    </section>
    <section>
        <h2>Похожие расклады</h2>
        <div class="product-grid">
            @foreach ($similar as $product)
                @include('partials.card')
            @endforeach
        </div>
</section>@endsection
