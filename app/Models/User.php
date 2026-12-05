<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'phone',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Validation rules for the optional phone number.
     *
     * @return list<string>
     */
    public static function phoneRules(): array
    {
        return ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-]{6,18}$/'];
    }

    /**
     * Phone number in international digits only (e.g. 60123456789), for
     * tel: and WhatsApp links. Malaysian local numbers starting with 0 get
     * the 60 country code.
     */
    public function phoneDigits(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->phone);

        return str_starts_with($digits, '0') ? '6' . $digits : $digits;
    }

    /**
     * The ads posted by this user.
     *
     * @return HasMany<Ads, $this>
     */
    public function ads(): HasMany
    {
        return $this->hasMany(Ads::class, 'user_id', 'id');
    }
}
