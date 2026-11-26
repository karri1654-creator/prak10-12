<?php

namespace App\Http\Controllers\Prak12;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function home()
    {
        return '<h1>Каталог книг - Практика 12</h1><p>Главная страница практической работы №12.</p>';
    }

    public function about()
    {
        return '<h1>О проекте</h1><p>Страница практики №12: маршруты вынесены в контроллер.</p>';
    }

    public function show(string $id)
    {
        return "<h1>Карточка книги</h1><p>ID книги: {$id}</p>";
    }

    public function hello(string $name = 'гость')
    {
        return view('prak12.hello', ['name' => $name]);
    }

    public function comment(string $post, string $comment)
    {
        return "<h1>Комментарий к записи</h1><p>Пост: {$post}</p><p>Комментарий: {$comment}</p>";
    }

    public function postShow(string $id)
    {
        return "<h1>Запись №{$id}</h1><p>Страница записи из каталога.</p>";
    }
}
