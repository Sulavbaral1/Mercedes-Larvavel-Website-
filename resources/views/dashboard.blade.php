<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800">
                👋 Welcome Back
            </h2>

            <a href="/" class="px-5 py-2 bg-black text-white rounded-full text-sm hover:bg-gray-800 transition">
                Explore Showroom
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-gray-100 to-gray-200 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="relative overflow-hidden rounded-3xl shadow-xl bg-black text-white p-10 mb-10">
                <div class="absolute inset-0 opacity-20">
                    <img src="https://images.unsplash.com/photo-1619767886558-efdc259cde1a"
                         class="w-full h-full object-cover">
                </div>

                <div class="relative z-10">
                    <h3 class="text-4xl font-bold">Drive the Future 🚗</h3>
                    <p class="text-gray-300 mt-3 max-w-xl">
                        Explore luxury Mercedes-Benz vehicles, compare models, and experience performance like never before.
                    </p>

                    <div class="mt-6 flex gap-4">
                        <a href="/showroom"
                           class="px-6 py-3 bg-white text-black font-semibold rounded-full hover:scale-105 transition">
                            Browse Cars
                        </a>
                        <a href="/cars"
                           class="px-6 py-3 border border-white text-white rounded-full hover:bg-white hover:text-black transition">
                            Latest Models
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                    <p class="text-gray-500 text-sm">Available Cars</p>
                    <h2 class="text-4xl font-bold mt-2 text-black">
                        {{ \App\Models\Car::count() }}
                    </h2>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                    <p class="text-gray-500 text-sm">Your Favorites</p>
                    <h2 class="text-4xl font-bold mt-2 text-black">0</h2>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                    <p class="text-gray-500 text-sm">Account Status</p>
                    <h2 class="text-2xl font-bold mt-3 text-green-600">
                        ● Active
                    </h2>
                </div>
            </div>

            <div class="mb-10">
                <h3 class="text-2xl font-bold text-gray-800 mb-8 px-2">Featured Models</h3>

                <div class="flex flex-col gap-8">
                    @foreach(\App\Models\Car::latest()->take(3)->get() as $car)

                        <div class="flex flex-col md:flex-row bg-white rounded-[2.5rem] overflow-hidden shadow-lg border border-gray-100 hover:shadow-2xl transition-shadow duration-500">

                            <div class="md:w-2/5 relative h-64 md:h-auto overflow-hidden">
                                <img src="{{ $car->image }}"
                                     class="w-full h-full object-cover">
                                <div class="absolute top-5 left-5 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-bold tracking-tighter text-black uppercase">
                                    New Arrival
                                </div>
                            </div>

                            <div class="md:w-3/5 p-8 md:p-10 flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start mb-4">
                                        <h4 class="text-3xl font-bold text-black tracking-tight">
                                            {{ $car->name }}
                                        </h4>
                                        <span class="text-sm font-medium text-gray-400">Ref: #MB-{{ $car->id }}</span>
                                    </div>

                                    <p class="text-gray-500 text-lg leading-relaxed line-clamp-3">
                                        {{ $car->description }}
                                    </p>
                                </div>

                                <div class="mt-8 pt-6 border-t border-gray-50 flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] uppercase text-gray-400 font-bold tracking-widest mb-1">MSRP Starting At</p>
                                        <p class="text-3xl font-black text-black">
                                            ${{ number_format($car->price) }}
                                        </p>
                                    </div>

                                    <a href="#" class="px-8 py-4 bg-black text-white font-bold rounded-2xl hover:bg-gray-800 transition-all flex items-center group">
                                        View Details
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
