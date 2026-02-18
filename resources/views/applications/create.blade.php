<x-layout>
    <x-slot:title>Создание заявки</x-slot:title>

    <div>
        <h1 class="text-4xl font-medium text-center">Создание заявки</h1>

        <form action="/applications/create" method="POST"
              class="flex flex-col bg-slate-800 p-4 rounded-md w-full md:w-1/2 mx-auto mt-8">
            @csrf
            <div class="flex flex-col">
                <label for="course">Курс</label>
                <select required name="course" id="course" class="py-2 bg-slate-600 rounded-md">
                    @foreach($courses as $course)
                        <option value="{{$course->id}}">{{$course->title}}</option>
                    @endforeach
                </select>
                @error('course')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>


            <div class="flex flex-col">
                <label for="start_at">Дата начала обучения (не ранее чем завтра)</label>
                <input class="py-2 bg-slate-600 rounded-md" type="date" id="start_at" name="start_at" required>
                @error('start_at')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>

            <div class="flex flex-col">
                <label for="payment_type">Способ оплаты</label>
                <select required name="payment_type" id="payment_type" class="py-2 bg-slate-600 rounded-md">
                    <option value="bank">Переводом</option>
                    <option value="cash">Наличными</option>
                </select>
                @error('payment_type')
                <p class="text-red-500 font-light">{{$message}}</p>
                @enderror
            </div>


            <div class="flex mt-4 justify-center">
                <button class="rounded-md bg-blue-500 py-2 px-4 w-full md:w-1/2">
                    Создать заявку
                </button>
            </div>
        </form>
    </div>

</x-layout>
