<!DOCTYPE html>
<html lang="ru">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="referrer" content="no-referrer">
        <title>@yield('title', 'Лунная линия')</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <style>
            nav.server-nav {
                display: flex;
                gap: 16px;
                flex-wrap: wrap;
                padding: 16px 0
            }

            .errors {
                color: #a32933;
                padding: 20px
            }

            .server-form {
                display: grid;
                gap: 12px;
                max-width: 620px
            }

            .server-form input,
            .server-form textarea,
            .server-form select {
                padding: 12px;
                border: 1px solid #84758b;
                max-width: 100%
            }

            .server-form button {
                width: fit-content
            }

            .page-main {
                padding-top: 32px
            }

            .product-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
                gap: 24px
            }

            .order-box {
                padding: 24px;
                border: 1px solid #dcd4da;
                margin: 24px 0
            }
        </style>
        <link rel="stylesheet" href="{{ asset('css/server.css') }}">
    </head>

    <body><a class="skip" href="#main">Перейти к содержимому</a>
        <header class="wrap server-header"><a class="logo" href="{{ route('home') }}">☾ Лунная линия</a>
            <nav class="server-nav" aria-label="Навигация"><a href="{{ route('catalog') }}">Каталог</a><a
                    href="{{ route('cart') }}">Корзина ({{ array_sum(session('cart', [])) }})</a><a
                    href="{{ route('support') }}">Чат поддержки</a><a
                    href="{{ route('admin.orders') }}">Заказы продавца</a><a
                    href="{{ route('privacy') }}">Конфиденциальность</a></nav>
        </header>
        <main id="main" class="wrap page-main">
            @if (session('success'))
                <p role="status">{{ session('success') }}</p>
                @endif @if ($errors->any())
                    <div class="errors" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif @yield('content')
        </main>
        <footer class="footer">
            <div class="wrap">© 2026 Лунная линия. Учебный магазин. Оплата не подключена.</div>
        </footer>
    </body>

</html>
