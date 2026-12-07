@extends('layouts.app')
@section('title', 'Расклады Таро — Лунная линия')
@section('content')<section class="hero">
        <div>
            <p class="eyebrow">Индивидуальные расклады онлайн</p>
            <h1>У каждого вопроса есть своя глубина</h1>
            <p>Посмотрите на свою историю через символы Таро. Решения остаются за вами.</p><a class="btn"
                href="{{ route('catalog') }}">Выбрать расклад</a>
        </div><img src="{{ asset('img/hero.webp') }}" width="760" height="800" alt="Карты Лунной линии">
    </section>
    <section>
        <h2>Темы раскладов</h2>
        @foreach ($categories as $category)
            <p><a href="{{ route('catalog', ['category' => $category->slug]) }}">{{ $category->name }}
                    ({{ $category->products_count }})</a></p>
        @endforeach
    </section>
    <section>
        <h2>Расклады</h2>
        <div class="product-grid">
            @foreach ($hits as $product)
                @include('partials.card')
            @endforeach
        </div>
    </section>
    <section>
        <h2>Новые форматы</h2>
        <div class="product-grid">
            @foreach ($newProducts as $product)
                @include('partials.card')
            @endforeach
        </div>
</section>@endsection
