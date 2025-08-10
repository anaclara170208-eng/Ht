<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Hotel;
use App\Models\Tour;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Buscar pacotes em destaque
        $featuredPackages = Package::where('featured', true)
            ->where('active', true)
            ->with(['packageItems'])
            ->take(6)
            ->get();

        // Buscar pacotes mais recentes
        $latestPackages = Package::where('active', true)
            ->with(['packageItems'])
            ->latest()
            ->take(8)
            ->get();

        // Buscar hotéis em destaque
        $featuredHotels = Hotel::where('active', true)
            ->where('rating', '>=', 4)
            ->take(4)
            ->get();

        // Buscar tours populares
        $popularTours = Tour::where('active', true)
            ->take(6)
            ->get();

        return view('home', compact(
            'featuredPackages',
            'latestPackages', 
            'featuredHotels',
            'popularTours'
        ));
    }
}
