<?php
namespace App\Http\Controllers;

use App\Models\Car;

class HomeController extends Controller
{
    public function index()
    {
        $query = Car::whereNotNull('published_at')
            ->with(['maker', 'model', 'city', 'carType', 'fuelType', 'primaryImage'])
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');

        $featuredCars = (clone $query)
            ->take(3)
            ->get();

        $cars = (clone $query)
            ->take(30)
            ->get();

        return view('home.index', [
            'featuredCars' => $featuredCars,
            'cars'         => $cars,
        ]);
    }
}
