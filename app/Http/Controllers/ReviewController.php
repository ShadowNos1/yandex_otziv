<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
        'reviews' => Review::latest()->paginate(10),
        'stats' => [
            'average' => round(Review::avg('rating') ?? 0, 1),
            'total' => Review::count(),
        ],
        'yandex_url' => \App\Models\Setting::where('key', 'yandex_url')->value('value') ?? ''
    ]);
    }
}