@extends('layouts.app')

@section('title', 'Cartelera de Películas')

@section('content')
<div class="container">
    <h1 style="text-align:center; color:#d9b3ff;">🎬 Cartelera de Películas</h1>
    <div class="movie-grid">
        @foreach($movies as $movie)
        <div class="movie-card">
            <img src="{{ $movie['image'] }}" alt="{{ $movie['title'] }}">
            <div class="movie-info">
                <h3>{{ $movie['title'] }}</h3>
                <div class="schedules">
                    @foreach($movie['schedule'] as $hour)
                        <span>{{ $hour }}</span>
                    @endforeach
                </div>
                <a href="{{ url('/login') }}">
                    <button class="buy-btn"> Comprar</button>
                    </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection