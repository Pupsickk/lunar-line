@extends('layouts.app')
@section('title', 'Каталог — Лунная линия')
@section('content')<h1>
        Найдите свой расклад</h1>
    <form class="server-form" method="get"><label for="category">Тема</label><select id="category" name="category">
            <option value="">Все темы</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <label for="min_price">Цена от</label><input id="min_price" name="min_price" type="number" min="0"
            value="{{ request('min_price') }}"><label for="max_price">Цена до</label><input id="max_price"
            name="max_price" type="number" min="0" value="{{ request('max_price') }}"><label
            for="sort">Сортировка</label><select id="sort" name="sort">
            @foreach (['popular' => 'По умолчанию', 'price_asc' => 'Сначала дешевле', 'price_desc' => 'Сначала дороже', 'new' => 'Новые'] as $key => $label)
                <option value="{{ $key }}" @selected(request('sort') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn">Применить</button>
    </form>
    <p>Найдено: {{ $products->total() }}</p>
    <div class="product-grid">
        @forelse($products as $product)
            @include('partials.card')@empty
            <p>По этим условиям ничего нет.</p>
        @endforelse
    </div>{{ $products->links('pagination::simple-default') }}@endsection
