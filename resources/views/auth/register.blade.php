<x-layout>
    <x-slot:title>Регистрация</x-slot:title>

    <div>

        <h1 class="text-4xl font-medium text-center">Регистрация</h1>

        <form action="/register" method="POST"
              class="flex flex-col gap-1 bg-slate-800 p-4 rounded-md w-full md:w-1/2 mx-auto mt-8">
            @csrf
            <div class="flex flex-col">
                <label for="login">Логин</label>
                <input minlength="6" pattern="[A-Za-z0-9]{6,}" title="Латиница и цифры не менее 6 символов" class="py-2 bg-slate-600 rounded-md" type="text" id="login" name="login" required>
                @error('login')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="password">Пароль</label>
                <input minlength="8" class="py-2 bg-slate-600 rounded-md" type="password" id="password" name="password" required>
                @error('password')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="password_confirmation">Подтверждение пароля</label>
                <input minlength="8" class="py-2 bg-slate-600 rounded-md" type="password" id="password_confirmation" name="password_confirmation" required>
                @error('password_confirmation')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="fio">ФИО (фамилия, имя, отчество)</label>
                <input pattern="[А-Яа-я]{2,25}\s[А-Яа-я]{2,25}\s[А-Яа-я]{2,25}" class="py-2 bg-slate-600 rounded-md" type="text" id="fio" name="fio" required>
                @error('fio')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="phone">Номер телефона (8-800-555-35-35)</label>
                <input class="py-2 bg-slate-600 rounded-md" type="tel" id="phone" name="phone" required
                       pattern="8[0-9]{10}" title="Номер телефона в формате 8(777)666-55-44">
                @error('phone')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="email">Адрес электронной почты</label>
                <input class="py-2 bg-slate-600 rounded-md" type="email" id="email" name="email" required>
                @error('email')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>

            <div class="flex mt-4 justify-center">
                <button class="rounded-md bg-blue-500 py-2 px-4 w-full md:w-1/2 cursor-pointer hover:bg-blue-600">
                    Зарегистрироваться
                </button>
            </div>
        </form>
    </div>

</x-layout>
