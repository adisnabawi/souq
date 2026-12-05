<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Ads extends Model
{
    use HasFactory;

    protected $table = 'ads';
    protected $primaryKey = 'ad_id';

    public function image()
    {
        return $this->hasMany(Image::class, 'ad_id', 'ad_id');
    }

    public function category()
    {
        return $this->hasOne(Category::class, 'cat_id', 'cat_id');
    }

    public function poster()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function subcategory()
    {
        return $this->hasOne(Subs::class, 'sub_id', 'sub_id');
    }

    public function location()
    {
        return $this->hasOne(Location::class, 'loc_id', 'loc_id');
    }

    public function status()
    {
        return $this->hasOne(Status::class, 'stat_id', 'stat_id');
    }

    public function likes()
    {
        $id = 0;
        if (Auth::check()) {
            $id = Auth::user()->id;
        }
        return $this->hasOne(Likes::class, 'ad_id', 'ad_id')->where('user_id', $id);
    }

    /**
     * Price for display, e.g. "RM 1,200" or "RM 12.50".
     *
     * @return Attribute<string, never>
     */
    protected function formattedPrice(): Attribute
    {
        return Attribute::get(function (): string {
            $price = (float) $this->ad_price;
            $decimals = fmod($price, 1) !== 0.0 ? 2 : 0;

            return 'RM ' . number_format($price, $decimals);
        });
    }
}
