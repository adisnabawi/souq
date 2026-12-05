<?php

namespace Tests\Feature;

use App\Models\Ads;
use App\Models\Image;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdsSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function makeAd(User $owner, array $attributes = []): Ads
    {
        $ad = new Ads();
        $ad->ad_title = $attributes['ad_title'] ?? 'Used textbook';
        $ad->ad_description = $attributes['ad_description'] ?? 'Good condition';
        $ad->ad_price = 10;
        $ad->cat_id = 1;
        $ad->sub_id = 1;
        $ad->loc_id = 1;
        $ad->user_id = $owner->id;
        $ad->save();

        return $ad;
    }

    public function test_home_and_listing_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/list')->assertOk();
    }

    public function test_listing_ignores_invalid_filters_instead_of_erroring(): void
    {
        $this->get('/list?minprice=abc&category[]=1&sort=drop')->assertOk();
    }

    public function test_ad_description_is_escaped_on_product_page(): void
    {
        $ad = $this->makeAd(User::factory()->create(), [
            'ad_description' => "<script>alert(1)</script>\nsecond line",
        ]);

        $this->get(route('product', ['id' => $ad->ad_id]))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;<br />', false);
    }

    public function test_user_cannot_edit_someone_elses_ad(): void
    {
        $ad = $this->makeAd(User::factory()->create());
        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->get(route('ads.edit', ['id' => $ad->ad_id]))
            ->assertNotFound();

        $this->actingAs($intruder)
            ->post(route('ads.edit.submit', ['id' => $ad->ad_id]), [
                'title' => 'hijacked',
                'description' => 'x',
                'category' => 1,
                'subcategory' => 1,
                'location' => 1,
                'status' => 1,
                'price' => '1',
            ])
            ->assertNotFound();

        $this->assertSame('Used textbook', $ad->fresh()->ad_title);
    }

    public function test_ad_creation_rejects_unknown_category(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('ads.submit'), [
                'title' => 'Bike',
                'description' => 'Fast',
                'category' => 9999,
                'subcategory' => 1,
                'location' => 1,
                'price' => '50',
            ])
            ->assertSessionHasErrors('category');
    }

    public function test_image_upload_is_stored_on_public_disk_with_random_name(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $ad = $this->makeAd($owner);

        $this->actingAs($owner)
            ->post(route('ads.submit.image', ['id' => $ad->ad_id]), [
                'image' => UploadedFile::fake()->image('public-photo.png'),
            ])
            ->assertSessionHasNoErrors();

        $image = Image::firstOrFail();
        $this->assertNotSame('public-photo.png', $image->im_url);
        Storage::disk('public')->assertExists($image->im_url);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $ad = $this->makeAd($owner);

        $this->actingAs($owner)
            ->post(route('ads.submit.image', ['id' => $ad->ad_id]), [
                'image' => UploadedFile::fake()->create('shell.php', 1, 'application/x-php'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertSame(0, Image::count());
    }

    public function test_delete_image_cannot_be_triggered_with_get(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)
            ->get('/post-ad/delete-image/1')
            ->assertStatus(405);
    }

    public function test_user_cannot_delete_someone_elses_image(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $ad = $this->makeAd($owner);

        $image = new Image();
        $image->im_url = 'photo.png';
        $image->ad_id = $ad->ad_id;
        $image->user_id = $owner->id;
        $image->save();

        $this->actingAs(User::factory()->create())
            ->delete(route('ads.image.delete', ['id' => $image->im_id]))
            ->assertNotFound();

        $this->assertNotNull($image->fresh());
    }

    public function test_liking_twice_creates_one_like(): void
    {
        $user = User::factory()->create();
        $ad = $this->makeAd(User::factory()->create());

        $this->actingAs($user)->post(route('likes'), ['id' => $ad->ad_id]);
        $this->actingAs($user)->post(route('likes'), ['id' => $ad->ad_id]);

        $this->assertDatabaseCount('likes', 1);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
