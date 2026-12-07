@extends('layouts.app')
@section('content')
    <h1>Чат поддержки</h1>
    <p>Запустите отдельный учебный WebSocket-сервер командой npm start из semester2/chat.</p><a class="btn"
        href="http://127.0.0.1:8080" rel="noreferrer">Открыть локальный чат</a>
    <p>Адрес относится к компьютеру, на котором открыт браузер. При удалённом развёртывании потребуется адрес
        сервера и HTTPS/WSS.</p>
@endsection
