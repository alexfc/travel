<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $travel->name }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        <div class="container mx-auto p-8">
            <div class="flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-blue-500 hover:underline">&larr; к путешествиям</a>
                @can('update', $travel)
                    <a href="{{ route('travels.edit', $travel) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Редактировать</a>
                @endcan
            </div>

            <div class="mt-8 bg-white dark:bg-gray-800 shadow-lg rounded-lg p-6">
                <h1 class="text-4xl font-bold mb-4">{{ $travel->name }}</h1>
                <p class="text-gray-600 dark:text-gray-300 mb-6">{{ $travel->description }}</p>

                <div class="mb-6">
                    <h2 class="text-2xl font-semibold mb-4">Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="font-semibold">Широта:</span>
                            <span>{{ $travel->latitude }}</span>
                        </div>
                        <div>
                            <span class="font-semibold">Долгота:</span>
                            <span>{{ $travel->longitude }}</span>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl font-semibold mb-4">Рейтинги</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <div class="text-sm text-gray-500">Транспорт</div>
                            @include('partials.stars', ['rating' => $travel->transport_convenience_rating])
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Безопасность</div>
                            @include('partials.stars', ['rating' => $travel->safety_rating])
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Населенность</div>
                            @include('partials.stars', ['rating' => $travel->population_density_rating])
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Растительность</div>
                            @include('partials.stars', ['rating' => $travel->vegetation_rating])
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h2 class="text-2xl font-semibold mb-4">Объекты культурного наследия</h2>
                        @if($travel->culturalHeritageSites->count() > 0)
                            <ul class="list-disc list-inside space-y-2">
                                @foreach($travel->culturalHeritageSites as $site)
                                    <li>{{ $site->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>Объекты не добавлены</p>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold mb-4">Места для посещения</h2>
                        @if($travel->placesToVisit->count() > 0)
                            <ul class="list-disc list-inside space-y-2">
                                @foreach($travel->placesToVisit as $place)
                                    <li>{{ $place->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>Места не добавлены</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
