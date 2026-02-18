<x-layout>
    <x-slot:title>Авторизация</x-slot:title>

    <div>

        <h1 class="text-4xl font-medium text-center">Авторизация</h1>

        <form action="/login" method="POST"
              class="flex flex-col gap-1 bg-slate-800 p-4 rounded-md w-full md:w-1/2 mx-auto mt-8">
            @csrf
            <div class="flex flex-col">
                <label for="login">Логин</label>
                <input minlength="5" pattern="[A-Za-z0-9]{5,}" title="Латиница и цифры не менее 6 символов" class="py-2 bg-slate-600 rounded-md" type="text" id="login" name="login" required>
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


            <div class="flex mt-4 justify-center">
                <button class="rounded-md bg-blue-500 py-2 px-4 w-full md:w-1/2 cursor-pointer hover:bg-blue-600">
                    Авторизироваться
                </button>
            </div>
        </form>
    </div>

</x-layout>
