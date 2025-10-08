@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Создать новое путешествие</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('travels.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group row mb-3">
                            <label for="latitude" class="col-md-4 col-form-label text-md-right">Широта</label>
                            <div class="col-md-6">
                                <input id="latitude" type="number" class="form-control @error('latitude') is-invalid @enderror" name="latitude" value="{{ old('latitude') }}" required autocomplete="latitude" autofocus>
                                @error('latitude')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="longitude" class="col-md-4 col-form-label text-md-right">Долгота</label>
                            <div class="col-md-6">
                                <input id="longitude" type="number" class="form-control @error('longitude') is-invalid @enderror" name="longitude" value="{{ old('longitude') }}" required autocomplete="longitude" autofocus>
                                @error('longitude')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="cost" class="col-md-4 col-form-label text-md-right">Цена</label>
                            <div class="col-md-6">
                                <input id="cost" type="number" class="form-control @error('cost') is-invalid @enderror" name="cost" value="{{ old('cost') }}" required autocomplete="cost" autofocus>
                                @error('cost')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="transport_convenience_rating" class="col-md-4 col-form-label text-md-right">Оценка удобства передвижения</label>
                            <div class="col-md-6">
                                <input id="transport_convenience_rating" type="number" class="form-control @error('transport_convenience_rating') is-invalid @enderror" name="transport_convenience_rating" value="{{ old('transport_convenience_rating') }}" required autocomplete="transport_convenience_rating" autofocus>
                                @error('transport_convenience_rating')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="safety_rating" class="col-md-4 col-form-label text-md-right">Оценка безопасности</label>
                            <div class="col-md-6">
                                <input id="safety_rating" type="number" class="form-control @error('safety_rating') is-invalid @enderror" name="safety_rating" value="{{ old('safety_rating') }}" required autocomplete="safety_rating" autofocus>
                                @error('safety_rating')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="population_density_rating" class="col-md-4 col-form-label text-md-right">Оценка населенности</label>
                            <div class="col-md-6">
                                <input id="population_density_rating" type="number" class="form-control @error('population_density_rating') is-invalid @enderror" name="population_density_rating" value="{{ old('population_density_rating') }}" required autocomplete="population_density_rating" autofocus>
                                @error('population_density_rating')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="vegetation_rating" class="col-md-4 col-form-label text-md-right">Оценка растительности</label>
                            <div class="col-md-6">
                                <input id="vegetation_rating" type="number" class="form-control @error('vegetation_rating') is-invalid @enderror" name="vegetation_rating" value="{{ old('vegetation_rating') }}" required autocomplete="vegetation_rating" autofocus>
                                @error('vegetation_rating')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Создать
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
