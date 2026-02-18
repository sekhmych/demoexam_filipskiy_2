<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{$title}}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="p-3 bg-slate-950 text-white flex flex-col h-full">

    <header class="w-full bg-red-800 p-2 rounded-md flex flex-col">
        <div>
            <a href="/">Корочки.есть</a>
        </div>
        @auth
            <div class="flex flex-col">
                <p>Приветствую, <i>{{\Illuminate\Support\Facades\Auth::user()->email}}</i>!</p>
                @if(\Illuminate\Support\Facades\Auth::user()->role == 'admin')
                    <div class="mt-2">
                        <a href="/admin-panel">Админ-панель</a>
                    </div>
                @else
                    <div class="mt-2">
                        <a href="/applications">Мои заявки</a>
                        <a href="/applications/create">Создать заявку</a>
                    </div>
                @endif
                <a href="/logout">Выйти</a>
            </div>
        @else
            <div>
                <p>Приветствую, <i>Гость</i>!</p>
                <div class="mt-2 md:space-x-2">
                    <a href="/register">Зарегистрироваться</a>
                    <a href="/login">Авторизироваться</a>
                </div>
            </div>
        @endauth
    </header>

    <main class="w-full bg-slate-600 min-h-screen mt-3 p-2 rounded-md py-6">
        {{$slot}}
    </main>

    <footer class="w-full p-2 mt-3 bg-slate-800 flex flex-col md:flex-row rounded-md justify-between">
        <div>
            <p>&copy;Корочки.есть 2026</p>
        </div>
        <div class="flex flex-col mt-2 md:mt-0">
            <p>Адрес электронной почты: <a href="mailto:example@mail.ru" class="underline">example@mail.ru</a></p>
            <p>Номер техподдержки: <a href="tel:89248605316" class="underline">8 (924) 860-53-16</a></p>
        </div>
        <div class="flex flex-col mt-2 md:mt-0">
            <p>Основные разделы сайта:</p>
            <ul>
                <li><a href="/" class="font-light">Главная</a></li>
                <li><a href="/register" class="font-light">Регистрация</a></li>
                <li><a href="/login" class="font-light">Авторизация</a></li>
            </ul>
        </div>
    </footer>

</body>
</html>

