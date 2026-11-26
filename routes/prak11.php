<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1>Каталог книг - Практика 11</h1><p>Главная страница практической работы №11.</p>';
})->name('home');

Route::get('/about', function () {
    return '<h1>О проекте</h1><p>Учебная страница для практики по маршрутизации в Laravel.</p>';
});

Route::get('/catalog/{id}', function (string $id) {
    return "<h1>Карточка книги</h1><p>ID книги: {$id}</p>";
})->whereNumber('id');

Route::get('/hello/{name?}', function (string $name = 'гость') {
    return "<h1>Привет, {$name}!</h1><p>Добро пожаловать на страницу практики.</p>";
})->name('hello');

Route::get('/posts/{post}/comments/{comment}', function (string $post, string $comment) {
    return "<h1>Комментарий к записи</h1><p>Пост: {$post}</p><p>Комментарий: {$comment}</p>";
});

Route::get('/posts/{id}', function (string $id) {
    return "<h1>Запись №{$id}</h1><p>Страница записи из каталога.</p>";
})->whereNumber('id')->name('posts.show');
