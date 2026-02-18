<x-layout>
    <x-slot:title>Админ - Заявки пользователей</x-slot:title>

    <div class="p-4">

        <h2 class="text-2xl font-bold">Админ - Заявки пользователей:</h2>

        <form action="/admin-panel" method="get" class="flex flex-col space-y-1 md:space-y-0 md:space-x-2 md:flex-row">
            @csrf

            <div>
                <label for="hiddenDenied">Скрыть отклонённые заявки</label>
                <input type="checkbox" name="hiddenDenied" id="hiddenDenied">
            </div>
            <div>
                <label for="hiddenDone">Скрыть завершённые заявки</label>
                <input type="checkbox" name="hiddenDone" id="hiddenDone">
            </div>
            <div>
                <button class="py-0.5 px-4 bg-blue-500 rounded-md hover:bg-blue-400 text-white cursor-pointer "
                        type="submit">Искать
                </button>
            </div>

        </form>

        <div class="mt-2">
            {{ $applications->links() }}
        </div>

        <div
            class="p-4 bg-slate-700 w-full space-y-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mt-2 rounded-lg">
            @forelse ($applications as $application)
                <div
                    class="w-full p-2 h-full bg-slate-800  rounded-lg flex flex-col
                    {{ $application->status == 'done' ? 'border-green-400 border-2' : '' }}
                    {{ $application->status == 'decline' ? 'border-red-400 border-2 blur-none xl:blur-sm hover:blur-none transition-all ease-in-out duration-300' : '' }}
                    {{ $application->status == 'processing' ? 'border-yellow-400 border-2' : '' }}">
                    <div class="p-2 bg-slate-700 rounded-lg">
                        <p>Логин: {{ $application->user->login }}</p>
                        <p>ФИО: {{ $application->user->fio }}</p>
                        <p>Телефон: {{ $application->user->phone }}</p>
                        <p>Почта: {{ $application->user->email }}</p>
                    </div>
                    <div class="mt-2">
                        <p>Курс: {{ $application->course->title }}</p>
                        <p>Дата начала: {{ $application->start_at }}</p>
                        <p>Способ оплаты: {{ $application->pay_type == 'bank' ? 'Переводом' : 'Наличными' }}</p>
                        <p>Статус:
                            @switch($application->status)
                                @case('new')
                                    Новая
                                    @break

                                @case('processing')
                                    В процессе
                                    @break

                                @case('done')
                                    Завершена
                                    @break

                                @case('decline')
                                    Отклонена
                                    @break
                            @endswitch
                        </p>
                    </div>

                    @if($application->review != null && $application->review != '')
                        <h5 class="mt-3">Отзыв:</h5>
                        <div class="flex flex-col p-2 bg-gray-200 rounded-md">
                            <p>{{$application->review}}</p>
                        </div>
                    @endif

                    <div class="mt-2 flex flex-row space-x-2">
                        @if ($application->status == 'new')
                            <a href="/applications/{{ $application->id }}/update?status=processing"
                               class="px-4 bg-green-400 w-fit rounded-md cursor-pointer">В процессе</a>
                            <a href="/applications/{{ $application->id }}/update?status=decline"
                               class="px-4 bg-red-400 w-fit rounded-md cursor-pointer">Отклонить</a>
                        @elseif($application->status == 'processing')
                            <a href="/applications/{{ $application->id }}/update?status=done"
                               class="px-4 bg-green-400 w-fit rounded-md cursor-pointer">Завершена</a>
                        @endif
                    </div>
                </div>

            @empty
                <p class="text-lg font-medium">Заявок нет</p>

            @endforelse
        </div>

    </div>

</x-layout>
