<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use App\Models\Category;
use App\Models\Likes;
use App\Models\Location;
use App\Models\Subs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        // Invalid filter values are dropped rather than rejected, so a bad
        // query string still shows the listing instead of redirecting.
        $filters = Validator::make($request->query(), [
            'category' => ['nullable', 'integer'],
            'subcategory' => ['nullable', 'integer'],
            'location' => ['nullable', 'integer'],
            'q' => ['nullable', 'string', 'max:200'],
            'minprice' => ['nullable', 'numeric', 'min:0'],
            'maxprice' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:newest,pricelowtohigh,pricehightolow,oldest'],
        ])->valid();

        $categories = Category::get();
        $subcategories = Subs::get();
        $locations = Location::get();
        $catname = null;
        $locname = null;

        $ads = Ads::with('image', 'category', 'subcategory', 'poster', 'location', 'status', 'likes')
            ->whereNotIn('stat_id', [4]);

        if (isset($filters['category'])) {
            $ads->where('cat_id', $filters['category']);
            $subcategories = Subs::where('cat_id', $filters['category'])->get();
            $catname = Category::where('cat_id', $filters['category'])->select('cat_name')->first();
        }

        if (isset($filters['subcategory'])) {
            $ads->where('sub_id', $filters['subcategory']);
        }

        if (isset($filters['location']) && $filters['location'] != 1) {
            $ads->where('loc_id', $filters['location']);
            $locname = Location::where('loc_id', $filters['location'])->first();
        }

        if (isset($filters['q'])) {
            $term = addcslashes($filters['q'], '\\%_');
            $ads->where('ad_title', 'like', '%' . $term . '%');
        }

        if (isset($filters['minprice'])) {
            $ads->where('ad_price', '>=', $filters['minprice']);
        }

        if (isset($filters['maxprice'])) {
            $ads->where('ad_price', '<=', $filters['maxprice']);
        }

        $ads->orderBy('stat_id', 'ASC');
        match ($filters['sort'] ?? null) {
            'pricelowtohigh' => $ads->orderBy('ad_price', 'ASC'),
            'pricehightolow' => $ads->orderBy('ad_price', 'DESC'),
            'oldest' => $ads->orderBy('created_at', 'ASC'),
            default => $ads->orderBy('created_at', 'DESC'),
        };

        $ads = $ads->paginate(12);

        return view('listing', compact('ads', 'categories', 'subcategories', 'catname', 'locations', 'locname'));
    }

    public function product(int $id): View
    {
        $product = Ads::with('image', 'category', 'subcategory', 'poster', 'location', 'status', 'likes')
            ->where('ad_id', $id)
            ->whereNotIn('stat_id', [4])
            ->firstOrFail();

        $others = Ads::with('image', 'status', 'location', 'likes')
            ->where('stat_id', 1)
            ->where('cat_id', $product->cat_id)
            ->where('ad_id', '!=', $product->ad_id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        $totallike = Likes::where('ad_id', $product->ad_id)->count();

        return view('product', compact('product', 'others', 'totallike'));
    }

    public function mylikes(Request $request): View
    {
        $ads = Likes::with('ads.image', 'ads.status', 'ads.location', 'ads.likes')
            ->where('user_id', $request->user()->id)
            ->whereHas('ads')
            ->latest()
            ->paginate(12);

        return view('mylike', compact('ads'));
    }
}
