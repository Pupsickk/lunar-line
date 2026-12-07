<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'self' => Category::firstOrCreate(['slug' => 'self'], ['name' => 'О себе']),
            'love' => Category::firstOrCreate(['slug' => 'love'], ['name' => 'Отношения']),
            'work' => Category::firstOrCreate(['slug' => 'work'], ['name' => 'Работа']),
        ];

        $products = [
            [
                'slug' => 'one-question',
                'category_id' => $categories['self']->id,
                'name' => 'Один вопрос',
                'description' => 'Бережный взгляд на один конкретный вопрос. Подойдёт для первого знакомства с форматом.',
                'price' => 790,
                'image' => 'img/one-question.webp',
                'cards' => 3,
                'duration' => 15,
            ],
            [
                'slug' => 'relationships',
                'category_id' => $categories['love']->id,
                'name' => 'Об отношениях',
                'description' => 'Ваши ожидания, границы и общение. Посмотрите на отношения с новой стороны.',
                'price' => 1490,
                'image' => 'img/relationships.webp',
                'cards' => 7,
                'duration' => 30,
            ],
            [
                'slug' => 'choice',
                'category_id' => $categories['self']->id,
                'name' => 'На перекрёстке',
                'description' => 'Два варианта, ваши сомнения и ресурсы. Пространство для осознанного выбора.',
                'price' => 1290,
                'image' => 'img/choice.webp',
                'cards' => 5,
                'duration' => 25,
            ],
            [
                'slug' => 'career',
                'category_id' => $categories['work']->id,
                'name' => 'Дело по душе',
                'description' => 'Вопросы работы, творчества и личных приоритетов. Исследуйте то, что для вас важно.',
                'price' => 1790,
                'image' => 'img/career.webp',
                'cards' => 9,
                'duration' => 40,
            ],
            [
                'slug' => 'month',
                'category_id' => $categories['self']->id,
                'name' => 'Мой месяц',
                'description' => 'Темы ближайшего месяца как повод для рефлексии: отношения, занятия и забота о себе.',
                'price' => 1990,
                'image' => 'img/month.webp',
                'cards' => 10,
                'duration' => 45,
            ],
            [
                'slug' => 'deep',
                'category_id' => $categories['self']->id,
                'name' => 'Большая картина',
                'description' => 'Развёрнутая сессия вокруг вашего запроса с временем на уточняющие вопросы.',
                'price' => 2990,
                'image' => 'img/deep.webp',
                'cards' => 12,
                'duration' => 60,
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $item['category_id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'image' => $item['image'],
                    'cards' => $item['cards'],
                    'duration' => $item['duration'],
                    'status' => true,
                    'is_hit' => true,
                    'is_new' => true,
                    'quantity' => 100,
                ]
            );
        }

        if (!User::where('email', 'demo@example.test')->exists()) {
            $user = User::factory()->create([
                'email' => 'demo@example.test',
                'name' => 'Учебный пользователь',
            ]);
            $user->profile()->create(['phone' => null]);

            foreach (Product::all() as $product) {
                Review::factory()->create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                ]);
            }
        }
    }
}
