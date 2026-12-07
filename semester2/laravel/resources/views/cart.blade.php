@extends('layouts.app')
@section('title', 'Корзина — Лунная линия')
@section('content')<h1>Ваши расклады</h1>
    @forelse($rows as $row)
        <article class="order-box">
            <h2>{{ $row['product']->name }}</h2>
            <p>{{ $row['product']->price }} ₽ за сессию</p>
            <form method="post" action="{{ route('cart.update', $row['product']) }}">@csrf @method('PATCH')<label
                    for="qty-{{ $row['product']->id }}">Количество</label><input id="qty-{{ $row['product']->id }}"
                    type="number" name="quantity" min="0" max="9" value="{{ $row['quantity'] }}"><button
                    class="btn">Обновить</button><button class="quiet-link" type="submit" name="quantity"
                    value="0">Удалить</button></form>
    </article>@empty<p>Корзина пуста. <a href="{{ route('catalog') }}">Перейти в каталог</a></p>
        @endforelse @if ($rows->isNotEmpty())
            <p>Итого:
                {{ number_format($rows->sum(fn($r) => (float) $r['product']->price * $r['quantity']), 2, ',', ' ') }} ₽
            </p><a class="btn" href="{{ route('checkout') }}">Оформить</a>
        @endif @endsection
