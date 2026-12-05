<?php

namespace Database\Seeders;

use App\Models\Ads;
use App\Models\Image;
use App\Models\Likes;
use App\Models\Subs;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Sample users, ads, pictures and likes for local development.
 *
 * Run with: php artisan db:seed --class=DemoSeeder
 * It is also run by `php artisan db:seed` when APP_ENV=local.
 *
 * Every demo account uses the password "password".
 */
class DemoSeeder extends Seeder
{
    /**
     * Demo ads per category: [title, price, description].
     *
     * @var array<int, list<array{0: string, 1: float, 2: string}>>
     */
    private const ADS = [
        1 => [
            ['Baju Melayu, navy blue, size M', 85, 'Worn once for Raya. Includes samping. Clean and ironed.'],
            ['Jubah with embroidery', 60, 'Size L, beige colour. Very comfortable cotton material.'],
            ['Bawal tudung bundle (5 pcs)', 35, 'Assorted pastel colours, never used. Selling as a bundle only.'],
            ['Skincare set, sealed', 45, 'Cleanser, toner and moisturiser. Unopened gift set, expiry 2028.'],
            ['Kurung moden, size S', 55, 'Dusty pink. Fits like new, just too small for me now.'],
            ['Men\'s sneakers, size 42', 120, 'White leather sneakers, used for one semester. Box included.'],
        ],
        2 => [
            ['Study table with drawer', 90, 'Sturdy wooden table, fits nicely in a hostel room. Self pick-up.'],
            ['Rechargeable table fan', 40, 'Works perfectly, about 6 hours of battery life.'],
            ['Single mattress topper', 50, 'Memory foam, 2 inch. Washed cover. Great for hostel beds.'],
            ['LED desk lamp', 25, 'Three brightness levels, USB powered.'],
            ['Wall shelf set (3 pcs)', 30, 'Floating shelves, easy to install with screws included.'],
            ['Mini fridge, 50L', 280, 'Good condition, very quiet. Moving out sale.'],
        ],
        3 => [
            ['MacBook Air M1, 8GB/256GB', 2350, 'Battery health 89%. Comes with charger and sleeve. No dents.'],
            ['Logitech wireless mouse', 35, 'Silent click model, battery included.'],
            ['iPhone 12, 128GB', 1450, 'Blue, minor scratches on the frame. Face ID working.'],
            ['Mechanical keyboard', 180, 'Hot-swappable, brown switches, RGB. Barely used.'],
            ['20,000mAh power bank', 55, 'Fast charging, USB-C in/out. Perfect for long lab days.'],
            ['Bluetooth earbuds', 70, 'Noise cancelling, case and spare tips included.'],
        ],
        4 => [
            ['Calculus: Early Transcendentals', 60, '8th edition. Some highlights in chapters 1 to 4.'],
            ['Introduction to Algorithms (CLRS)', 120, '3rd edition hardcover. Like new.'],
            ['Scientific calculator Casio fx-570', 45, 'Allowed in exams. Works perfectly.'],
            ['Novel bundle (6 books)', 50, 'Mix of English and Malay novels. Read once.'],
            ['A4 lecture pad x10', 20, 'Unused, 80 pages each. Leftover from last semester.'],
            ['Engineering drawing set', 40, 'Complete set with compass, scale and templates.'],
        ],
        5 => [
            ['Maths tuition for foundation students', 30, 'RM30 per hour. Calculus and statistics, weekends.'],
            ['Laptop repair and formatting', 50, 'Windows reinstall, SSD upgrade, screen replacement quotes.'],
            ['Arabic language tutoring', 25, 'Beginner to intermediate. Online or face to face.'],
            ['Phone screen protector installation', 15, 'Tempered glass included for most models.'],
            ['Thesis formatting help', 40, 'Table of contents, references and margins per faculty guidelines.'],
            ['Event photography', 150, 'Club events and convocation photos. Edited pictures in 3 days.'],
        ],
    ];

    /**
     * Background colours for the generated placeholder pictures, per category.
     *
     * @var array<int, array{0: int, 1: int, 2: int}>
     */
    private const COLOURS = [
        1 => [236, 72, 153],
        2 => [234, 179, 8],
        3 => [59, 130, 246],
        4 => [16, 185, 129],
        5 => [139, 92, 246],
    ];

    public function run(): void
    {
        $users = collect([
            ['name' => 'Demo User', 'email' => 'demo@souq.test', 'phone' => '012-345 6789'],
            ['name' => 'Aisyah Rahman', 'email' => 'aisyah@souq.test', 'phone' => '013-222 3344'],
            ['name' => 'Hakim Ismail', 'email' => 'hakim@souq.test', 'phone' => '019-876 5432'],
            ['name' => 'Nurul Izzah', 'email' => 'nurul@souq.test', 'phone' => null],
        ])->map(fn (array $data) => User::firstOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'phone' => $data['phone'],
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        ));

        if (Ads::whereIn('user_id', $users->pluck('id'))->exists()) {
            $this->command?->info('Demo ads already exist, skipping.');

            return;
        }

        $subsByCategory = Subs::get()->groupBy('cat_id');
        $statuses = [1, 1, 1, 1, 1, 1, 3, 2];
        $created = collect();

        foreach (self::ADS as $catId => $ads) {
            foreach ($ads as $i => [$title, $price, $description]) {
                $ad = new Ads();
                $ad->ad_title = $title;
                $ad->ad_price = $price;
                $ad->ad_description = $description;
                $ad->cat_id = $catId;
                $ad->sub_id = $subsByCategory[$catId]->random()->sub_id;
                $ad->loc_id = fake()->numberBetween(2, 6);
                $ad->stat_id = fake()->randomElement($statuses);
                $ad->user_id = $users[($catId + $i) % $users->count()]->id;
                $ad->created_at = now()->subHours(fake()->numberBetween(1, 24 * 30));
                $ad->updated_at = $ad->created_at;
                $ad->save();

                $this->attachPicture($ad, $title, self::COLOURS[$catId]);
                $created->push($ad);
            }
        }

        foreach ($users as $user) {
            $created->where('user_id', '!=', $user->id)->random(5)->each(
                fn (Ads $ad) => Likes::firstOrCreate(['ad_id' => $ad->ad_id, 'user_id' => $user->id])
            );
        }

        $this->command?->info('Demo data ready. Log in as demo@souq.test with password "password".');
    }

    /**
     * Generate a simple placeholder picture so the demo listings are not empty.
     *
     * @param array{0: int, 1: int, 2: int} $rgb
     */
    private function attachPicture(Ads $ad, string $title, array $rgb): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            return;
        }

        $width = 800;
        $height = 600;
        $canvas = imagecreatetruecolor($width, $height);

        // Vertical gradient from the category colour to a darker shade.
        for ($y = 0; $y < $height; $y++) {
            $t = $y / $height;
            $colour = imagecolorallocate(
                $canvas,
                (int) ($rgb[0] * (1 - 0.45 * $t)),
                (int) ($rgb[1] * (1 - 0.45 * $t)),
                (int) ($rgb[2] * (1 - 0.45 * $t)),
            );
            imageline($canvas, 0, $y, $width, $y, $colour);
        }

        // GD's built-in font is tiny, so draw the title on a small canvas and
        // scale it up onto the picture.
        $scale = 3;
        $font = 5;
        $lines = explode("\n", wordwrap($title, 22, "\n", true));
        $lineHeight = imagefontheight($font) + 4;
        $textWidth = (int) ceil($width / $scale);
        $textHeight = count($lines) * $lineHeight + 4;
        $text = imagecreatetruecolor($textWidth, $textHeight);
        imagesavealpha($text, true);
        imagefill($text, 0, 0, imagecolorallocatealpha($text, 0, 0, 0, 127));
        $white = imagecolorallocate($text, 255, 255, 255);

        foreach ($lines as $index => $line) {
            $x = (int) (($textWidth - imagefontwidth($font) * strlen($line)) / 2);
            imagestring($text, $font, $x, 2 + $index * $lineHeight, $line, $white);
        }

        $destHeight = $textHeight * $scale;
        imagecopyresampled(
            $canvas,
            $text,
            0,
            (int) (($height - $destHeight) / 2),
            0,
            0,
            $width,
            $destHeight,
            $textWidth,
            $textHeight,
        );
        imagedestroy($text);

        ob_start();
        imagejpeg($canvas, null, 85);
        $jpeg = (string) ob_get_clean();
        imagedestroy($canvas);

        $filename = 'demo-' . Str::random(32) . '.jpg';
        Storage::disk('public')->put($filename, $jpeg);

        $image = new Image();
        $image->im_url = $filename;
        $image->ad_id = $ad->ad_id;
        $image->user_id = $ad->user_id;
        $image->save();
    }
}
