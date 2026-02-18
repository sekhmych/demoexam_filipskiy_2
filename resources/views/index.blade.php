<x-layout>

    <x-slot:title>Главная</x-slot:title>

    <div>

        {{-- Hero --}}
        <div>
            <h1 class="text-center text-4xl">Корочки.есть</h1>
            <h4 class="text-center mt-1">Удобный доступ к повышению квалификации</h4>
        </div>

        {{--Carousel--}}
        <div class="relative w-full max-w-4xl mx-auto bg-gray-600 mt-6 rounded-md">
            <!-- Carousel wrapper -->
            <div class="overflow-hidden relative rounded-md">
                <div
                    class="flex transition-transform duration-500 ease-in-out transform rounded-md"
                    id="carousel"
                >
                    <!-- Slide 1 -->
                    <div class="min-w-full">
                        <img
                            src="/uploads/images/slide-1.png"
                            alt="Slide 1"
                            class="w-full h-[200px] md:h-[300px] object-cover"
                        />
                    </div>
                    <!-- Slide 2 -->
                    <div class="min-w-full">
                        <img
                            src="/uploads/images/slide-2.png"
                            alt="Slide 2"
                            class="w-full h-[200px] md:h-[300px] object-cover"
                        />
                    </div>
                    <!-- Slide 3 -->
                    <div class="min-w-full">
                        <img
                            src="/uploads/images/slide-3.png"
                            alt="Slide 3"
                            class="w-full h-[200px] md:h-[300px] object-cover"
                        />
                    </div>
                    <!-- Slide 4 -->
                    <div class="min-w-full">
                        <img
                            src="/uploads/images/slide-5.png"
                            alt="Slide 3"
                            class="w-full h-[200px] md:h-[300px] object-cover"
                        />
                    </div>
                </div>
            </div>

            <div class="px-6">
                <!-- Navigation buttons -->
                <button
                    class="cursor-pointer w-12 h-12 absolute top-1/2 left-5 transform -translate-y-1/2 p-3 bg-gray-700 bg-opacity-50 rounded-full text-white"
                    onclick="scrollCarousel(-1)"
                >
                    <
                </button>
                <button
                    class="cursor-pointer w-12 h-12 absolute top-1/2 right-5 transform -translate-y-1/2 p-3 bg-gray-700 bg-opacity-50 rounded-full text-white"
                    onclick="scrollCarousel(1)"
                >
                    >
                </button>
            </div>
        </div>

        {{--Courses--}}
        <div class="mt-12">
            <h1 class="text-center text-2xl">Открытый набор на курсы</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 mt-3">
                @foreach($courses as $course)
                    <div class="w-full p-2 bg-slate-500 rounded-md flex flex-col">
                        <div>
                            <img src="{{$course->image}}" class="h-[144px] w-full object-cover rounded-md" alt="">
                        </div>
                        <div class="mb-3">
                            <h5 class="font-medium mt-1">{{$course->title}}</h5>
                            <p>{{$course->description}}</p>
                            <p class="mt-2">Стоимость: {{$course->price}}</p>
                        </div>
                        <div class="mt-auto bottom">
                            <button class="py-2 px-1 bg-blue-600 rounded-md w-full"><a
                                    href="/applications/create?course_id={{$course->id}}">Записаться на курс</a>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{--Reviews--}}
        <div class="mt-6">
            <h1 class="text-center text-2xl">Отзывы наших учащихся</h1>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                @forelse($reviews as $review)

                    <div class="bg-slate-800 h-full w-full mx-auto self-center rounded-md p-4">
                        <h5 class="font-medium">{{$review['title']}}</h5>
                        <p class="">{{$review['review']}}</p>
                        <p class="font-light mt-1">{{$review['user']}}</p>
                    </div>

                @empty

                    <p class="mt-2 text-center font-light">Пока отзывов нет...</p>

                @endforelse
            </div>
        </div>


    </div>

    <script>
        let currentIndex = 0;

        function scrollCarousel(direction) {
            const carousel = document.getElementById("carousel");
            const totalSlides = carousel.children.length;
            currentIndex =
                (currentIndex + direction + totalSlides) % totalSlides;
            carousel.style.transform = `translateX(-${
                currentIndex * 100
            }%)`;
        }

        function autoScroll() {
            scrollCarousel(1);
        }

        setInterval(autoScroll, 3000);
    </script>


</x-layout>
