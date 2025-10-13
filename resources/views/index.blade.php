@extends('layouts.app')

@section('content')
    @auth
        <div class="mb-5">
            <a class="rounded block border w-[200px] p-2" href="/create">Добавить путешествие</a>
        </div>
    @else
    @endauth
    <div class="w-full lg:max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($travels as $travel)
                <a href="{{ route('travels.show', $travel) }}"
                   class="block bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow duration-300 ease-in-out">
                    <div class="p-6">
                        <h2 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">{{ $travel->name }}</h2>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            <span>Created by: {{ $travel->user->name }}</span>
                            <span class="ml-4">{{ $travel->created_at->format('M d, Y') }}</span>
                        </div>

                        @if($travel->culturalHeritageSites->count() > 0)
                            <div class="mb-4">
                                <h3 class="font-semibold text-lg text-gray-800 dark:text-gray-200">Cultural Heritage
                                    Sites:</h3>
                                <ul class="list-disc list-inside text-gray-600 dark:text-gray-300">
                                    @foreach($travel->culturalHeritageSites as $site)
                                        <li>{{ $site->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if($travel->placesToVisit->count() > 0)
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800 dark:text-gray-200">Places to Visit:</h3>
                                <ul class="list-disc list-inside text-gray-600 dark:text-gray-300">
                                    @foreach($travel->placesToVisit as $place)
                                        <li>{{ $place->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $travels->links() }}
        </div>
    </div>

    @if (Route::has('login'))
        <div class="h-14.5 hidden lg:block"></div>
    @endif
@endsection
