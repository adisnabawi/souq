<?php

namespace Tests\Feature;

use App\Models\Ads;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PagesRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed([DatabaseSeeder::class, DemoSeeder::class]);
    }

    public function test_public_pages_render(): void
    {
        $ad = Ads::firstOrFail();

        $this->get('/')->assertOk()->assertSee('Fresh listings')->assertDontSee('eshop.iium.edu.my');
        $this->get('/list?category=3')->assertOk();
        $this->get(route('howto'))->assertOk()->assertSee('How to use Souq');
        $this->get(route('product', ['id' => $ad->ad_id]))->assertOk()->assertSee($ad->ad_title);
        $this->get(route('profile.index', ['id' => $ad->user_id]))->assertOk();
    }

    public function test_signed_in_pages_render(): void
    {
        $user = User::where('email', 'demo@souq.test')->firstOrFail();
        $ad = Ads::where('user_id', $user->id)->latest()->firstOrFail();

        $this->actingAs($user);
        $this->get(route('dashboard'))->assertOk()->assertSee($ad->ad_title);
        $this->get(route('like.list'))->assertOk();
        $this->get(route('ads'))->assertOk();
        $this->get(route('ads.edit', ['id' => $ad->ad_id]))->assertOk();
        $this->get(route('ads.image', ['id' => $ad->ad_id]))->assertOk();
        $this->get(route('product', ['id' => $ad->ad_id]))->assertOk()->assertSee('Edit this ad');
    }

    public function test_demo_seeder_can_run_twice(): void
    {
        $count = Ads::count();

        $this->seed(DemoSeeder::class);

        $this->assertSame($count, Ads::count());
        $this->assertSame(30, $count);
    }
}
