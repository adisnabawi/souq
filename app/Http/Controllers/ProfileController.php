<?php

namespace App\Http\Controllers;

use App\Models\Ads;
use App\Models\User;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(int $id): View
    {
        $poster = User::select('name', 'id', 'email', 'phone')->findOrFail($id);
        $ads = Ads::with('image', 'status', 'category', 'location', 'likes')
            ->whereNotIn('stat_id', [4])
            ->where('user_id', $poster->id)
            ->latest()
            ->paginate(12);

        return view('profile.public', compact('poster', 'ads'));
    }
}
