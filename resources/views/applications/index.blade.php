<x-layout>
    <x-slot:title>Мои заявки</x-slot:title>

    <div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
            @forelse ($applications as $application)
                <div
                    class="p-3 bg-slate-800 h-full rounded-lg flex flex-col justify-between
                    {{ $application->status == 'done' ? 'border-green-400 border-2' : '' }}
                    {{ $application->status == 'decline' ? 'border-red-400 border-2' : '' }}
                    {{ $application->status == 'processing' ? 'border-yellow-400 border-2' : '' }}">
                    <div>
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
                    @if($application->status == 'done' && $application->review == null)
                        <div>
                            <form
                                class="flex flex-col space-y-2 mt-3"
                                action="applications/{{$application->id}}/review"
                                method="post">
                                @csrf
                                <div class="flex flex-col">
                                    <label>Отзыв:</label>
                                    <textarea class="border-2" name="review" required></textarea>
                                    @error('review')
                                    <div class="flex bg-red-200 text-red-500 mt-1 rounded-md p-2">
                                        <p>{{ $message }}</p>
                                    </div>
                                    @enderror
                                </div>
                                <button
                                    class="px-2 w-full md:w-1/2 self-center py-1 bg-blue-500 rounded-md hover:bg-blue-300 cursor-pointer">
                                    Оставить отзыв
                                </button>
                            </form>
                        </div>

                    @elseif($application->review)
                        <div class="">
                            <h5 class="mt-3">Отзыв:</h5>
                            <div class="flex flex-col p-2 bg-slate-600 rounded-md">
                                <p>{{$application->review}}</p>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xl font-medium">Нет заявок... создайте</p>
            @endforelse
        </div>
    </div>

</x-layout>
