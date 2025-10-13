@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900">
    <div class="w-full max-w-2xl p-8 space-y-6 bg-white dark:bg-gray-800 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-gray-900 dark:text-white">Edit Travel</h2>

        <form method="POST" action="{{ route('travels.update', $travel) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Название</label>
                    <input id="name" type="text" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="name" value="{{ old('name', $travel->name) }}" required autofocus>
                </div>
                <div>
                    <label for="cost" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Цена</label>
                    <input id="cost" type="number" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="cost" value="{{ old('cost', $travel->cost) }}" required>
                </div>
                <div>
                    <label for="latitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Широта</label>
                    <input id="latitude" type="number" step="any" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="latitude" value="{{ old('latitude', $travel->latitude) }}" required>
                </div>
                <div>
                    <label for="longitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Долгота</label>
                    <input id="longitude" type="number" step="any" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="longitude" value="{{ old('longitude', $travel->longitude) }}" required>
                </div>
                <div>
                    <label for="transport_convenience_rating" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Оценка удобства передвижения</label>
                    <input id="transport_convenience_rating" type="number" min="1" max="5" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="transport_convenience_rating" value="{{ old('transport_convenience_rating', $travel->transport_convenience_rating) }}">
                </div>
                <div>
                    <label for="safety_rating" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Оценка безопасности</label>
                    <input id="safety_rating" type="number" min="1" max="5" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="safety_rating" value="{{ old('safety_rating', $travel->safety_rating) }}">
                </div>
                <div>
                    <label for="population_density_rating" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Оценка населенности</label>
                    <input id="population_density_rating" type="number" min="1" max="5" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="population_density_rating" value="{{ old('population_density_rating', $travel->population_density_rating) }}">
                </div>
                <div>
                    <label for="vegetation_rating" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Оценка растительности</label>
                    <input id="vegetation_rating" type="number" min="1" max="5" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" name="vegetation_rating" value="{{ old('vegetation_rating', $travel->vegetation_rating) }}">
                </div>
            </div>

            <div class="mt-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Объекты культурного наследия</h3>
                <div id="cultural-heritage-sites-container" class="mt-4 space-y-4">
                    @foreach($travel->culturalHeritageSites as $index => $site)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label for="cultural_heritage_sites_{{ $index }}_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Название</label>
                                <input id="cultural_heritage_sites_{{ $index }}_name" type="text" name="cultural_heritage_sites[{{ $index }}][name]" value="{{ $site->name }}" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="cultural_heritage_sites_{{ $index }}_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Описание</label>
                                <input id="cultural_heritage_sites_{{ $index }}_description" type="text" name="cultural_heritage_sites[{{ $index }}][description]" value="{{ $site->description }}" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            <div class="flex items-end">
                                <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 remove-site">Удалить</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="add-cultural-heritage-site" class="px-4 py-2 mt-4 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Добавить объект</button>
            </div>

            <div class="mt-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">Места для посещения</h3>
                <div id="places-to-visit-container" class="mt-4 space-y-4">
                    @foreach($travel->placesToVisit as $index => $place)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label for="places_to_visit_{{ $index }}_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Название</label>
                                <input id="places_to_visit_{{ $index }}_name" type="text" name="places_to_visit[{{ $index }}][name]" value="{{ $place->name }}" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="places_to_visit_{{ $index }}_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Описание</label>
                                <input id="places_to_visit_{{ $index }}_description" type="text" name="places_to_visit[{{ $index }}][description]" value="{{ $place->description }}" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            <div class="flex items-end">
                                <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 remove-place">Удалить</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="add-place-to-visit" class="px-4 py-2 mt-4 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Добавить место</button>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('travels.show', $travel) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Отмена</a>
                <button type="submit" class="px-4 py-2 ml-3 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Обновить</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('add-cultural-heritage-site').addEventListener('click', function () {
            const container = document.getElementById('cultural-heritage-sites-container');
            const index = container.children.length;
            const newSite = document.createElement('div');
            newSite.innerHTML = `
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="cultural_heritage_sites_${index}_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input id="cultural_heritage_sites_${index}_name" type="text" name="cultural_heritage_sites[${index}][name]" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="cultural_heritage_sites_${index}_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <input id="cultural_heritage_sites_${index}_description" type="text" name="cultural_heritage_sites[${index}][description]" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div class="flex items-end">
                        <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 remove-site">Remove</button>
                    </div>
                </div>
            `;
            container.appendChild(newSite);
        });

        document.getElementById('add-place-to-visit').addEventListener('click', function () {
            const container = document.getElementById('places-to-visit-container');
            const index = container.children.length;
            const newPlace = document.createElement('div');
            newPlace.innerHTML = `
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label for="places_to_visit_${index}_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input id="places_to_visit_${index}_name" type="text" name="places_to_visit[${index}][name]" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="places_to_visit_${index}_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <input id="places_to_visit_${index}_description" type="text" name="places_to_visit[${index}][description]" class="block w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div class="flex items-end">
                        <button type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 remove-place">Remove</button>
                    </div>
                </div>
            `;
            container.appendChild(newPlace);
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-site')) {
                e.target.closest('.grid').remove();
            }
            if (e.target.classList.contains('remove-place')) {
                e.target.closest('.grid').remove();
            }
        });
    });
</script>
@endsection

