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
        $products = Ads::with('image', 'status')
            ->whereNotIn('stat_id', [4])
            ->latest()
            ->limit(8)
            ->get();

        return view('welcome', compact('cats', 'products'));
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
