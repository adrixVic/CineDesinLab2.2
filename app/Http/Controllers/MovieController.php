<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = [
            [
                'title' => 'El Viaje Estelar',
                'image' => 'https://picsum.photos/400/250?random=1',
                'schedule' => ['14:00', '17:00', '20:30'],
            ],
            [
                'title' => 'La Sombra del Tiempo',
                'image' => 'https://picsum.photos/400/250?random=2',
                'schedule' => ['15:00', '19:00', '22:00'],
            ],
            [
                'title' => 'Amor y Robots',
                'image' => 'https://picsum.photos/400/250?random=3',
                'schedule' => ['13:30', '18:00', '21:30'],
            ],
        ];

        return view('cartelera', compact('movies'));
    }
}