<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function index(): View
    {
        $cats = Category::get();
        $products = Ads::with('image', 'status', 'location', 'likes')
            ->whereNotIn('stat_id', [4])
            ->latest()
            ->limit(8)
            ->get();

        $stats = [
            'ads' => Ads::where('stat_id', 1)->count(),
            'sellers' => Ads::distinct()->count('user_id'),
        ];

        return view('welcome', compact('cats', 'products', 'stats'));
    }

    public function howTo(): View
    {
        return view('how-to');
    }

    public function dashboard(Request $request): View
    {
        $products = Ads::with('image', 'category', 'status')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(3);

        return view('dashboard', compact('products'));
    }
}
