<?php

namespace Tests\Feature;

use App\Models\Ads;
use App\Models\Image;
use App\Models\Likes;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SellerContactAndDeleteTest extends TestCase
{
    use RefreshDatabase;

    private User $seller;

    private Ads $ad;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $this->seller = User::factory()->create(['phone' => '012-345 6789']);

        $this->ad = new Ads();
        $this->ad->ad_title = 'Desk lamp';
        $this->ad->ad_description = 'Works well';
        $this->ad->ad_price = 20;
        $this->ad->cat_id = 2;
        $this->ad->sub_id = 4;
        $this->ad->loc_id = 2;
        $this->ad->user_id = $this->seller->id;
        $this->ad->save();
    }

    public function test_guests_cannot_see_the_seller_phone_number(): void
    {
        $this->get(route('product', ['id' => $this->ad->ad_id]))
            ->assertOk()
            ->assertDontSee('012-345 6789')
            ->assertDontSee('wa.me/60123456789', false)
            ->assertSee('Log in to see phone number');

        $this->get(route('profile.index', ['id' => $this->seller->id]))
            ->assertOk()
            ->assertDontSee('012-345 6789');
    }

    public function test_signed_in_users_see_the_phone_number_with_call_and_whatsapp_links(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('product', ['id' => $this->ad->ad_id]))
            ->assertOk()
            ->assertSee('012-345 6789')
            ->assertSee('tel:+60123456789', false)
            ->assertSee('https://wa.me/60123456789', false);
    }

    public function test_phone_is_not_exposed_when_a_user_is_serialized(): void
    {
        $this->assertArrayNotHasKey('phone', $this->seller->toArray());
    }

    public function test_user_can_update_phone_in_account_settings(): void
    {
        $this->actingAs($this->seller)
            ->patch(route('account.update'), ['name' => 'New Name', 'phone' => '+60 19-876 5432'])
            ->assertRedirect(route('account.edit'));

        $this->assertSame('+60 19-876 5432', $this->seller->fresh()->phone);
        $this->assertSame('New Name', $this->seller->fresh()->name);
    }

    public function test_invalid_phone_is_rejected(): void
    {
        $this->actingAs($this->seller)
            ->patch(route('account.update'), ['name' => 'Name', 'phone' => '<script>'])
            ->assertSessionHasErrors('phone');
    }

    public function test_users_can_register_with_a_phone_number(): void
    {
        $this->post('/register', [
            'name' => 'Buyer',
            'email' => 'buyer@example.com',
            'phone' => '011-1111 2222',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->assertSame('011-1111 2222', User::where('email', 'buyer@example.com')->value('phone'));
    }

    public function test_owner_can_delete_their_ad_with_pictures_and_likes(): void
    {
        Storage::disk('public')->put('lamp.jpg', 'fake');
        $image = new Image();
        $image->im_url = 'lamp.jpg';
        $image->ad_id = $this->ad->ad_id;
        $image->user_id = $this->seller->id;
        $image->save();
        Likes::create(['ad_id' => $this->ad->ad_id, 'user_id' => User::factory()->create()->id]);

        $this->actingAs($this->seller)
            ->delete(route('ads.destroy', ['id' => $this->ad->ad_id]))
            ->assertRedirect(route('dashboard'));

        $this->assertNull(Ads::find($this->ad->ad_id));
        $this->assertSame(0, Image::where('ad_id', $this->ad->ad_id)->count());
        $this->assertSame(0, Likes::where('ad_id', $this->ad->ad_id)->count());
        Storage::disk('public')->assertMissing('lamp.jpg');
    }

    public function test_user_cannot_delete_someone_elses_ad(): void
    {
        $this->actingAs(User::factory()->create())
            ->delete(route('ads.destroy', ['id' => $this->ad->ad_id]))
            ->assertNotFound();

        $this->assertNotNull(Ads::find($this->ad->ad_id));
    }

    public function test_guest_cannot_delete_an_ad(): void
    {
        $this->delete(route('ads.destroy', ['id' => $this->ad->ad_id]))->assertRedirect(route('login'));

        $this->assertNotNull(Ads::find($this->ad->ad_id));
    }
}
