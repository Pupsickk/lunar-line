<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('app:seed-catalog-if-empty', function () {
    if (Product::exists()) {
        $this->info('Catalogue already exists; orders and availability preserved.');
        return;
    }

    $this->call('db:seed', ['--force' => true]);
});

Artisan::command('app:create-admin {email} {--name=Администратор}', function () {
    $email = $this->argument('email');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return $this->error('Неверный email');
    }

    if (User::where('email', $email)->exists()) {
        return $this->error('Пользователь уже существует. Учётная запись не изменена.');
    }

    $password = $this->secret('Пароль администратора (минимум 12 символов)');
    if (strlen((string) $password) < 12) {
        return $this->error('Пароль слишком короткий');
    }

    $user = new User();
    $user->name = $this->option('name');
    $user->email = $email;
    $user->password = Hash::make($password);
    $user->role = 'admin';
    $user->save();

    $this->info('Администратор создан');
});
