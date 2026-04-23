<?php
namespace App\Http\Controllers;

use App\Models\Car;

class HomeController extends Controller
{
    public function index()
    {
        $cars = Car::where('published_at', '<', now())
            ->orderByDesc('published_at')
            ->limit(30)->get();
        return view('home.index', [
            'cars' => $cars,
        ]);
    }
}
