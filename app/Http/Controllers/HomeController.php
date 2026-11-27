<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Room;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $rooms = Room::query()
            ->where('is_active', true)
            ->orderBy('price_per_night')
            ->get();

        $reviews = Review::query()
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('rooms', 'reviews'));
    }
}
