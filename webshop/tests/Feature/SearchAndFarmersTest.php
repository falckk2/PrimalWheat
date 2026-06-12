<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Listing;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchAndFarmersTest extends TestCase
{
    use RefreshDatabase;

    // ----- Search -----

    public function test_shop_search_filters_by_name_and_description(): void
    {
        Product::factory()->create(['name_sv' => 'Ölandsvete mjöl', 'name_en' => 'Oland wheat flour']);
        Product::factory()->create(['name_sv' => 'Flingvals', 'name_en' => 'Grain flaker']);

        // Search matches the English name; the page renders the Swedish one (sv locale).
        $this->get(route('shop.index', ['q' => 'flaker']))
            ->assertOk()
            ->assertSee('Flingvals')
            ->assertDontSee('Ölandsvete mjöl');
    }

    public function test_shop_search_with_no_hits_shows_empty_state(): void
    {
        Product::factory()->create();

        $this->get(route('shop.index', ['q' => 'xyzzy-finns-inte']))
            ->assertOk()
            ->assertSee(__('No products found.'));
    }

    public function test_marketplace_search_filters_by_title_and_grain_type(): void
    {
        Listing::factory()->create(['title' => 'Fint parti dinkel', 'grain_type' => 'spelt']);
        Listing::factory()->create(['title' => 'Emmer från Skåne', 'grain_type' => 'emmer']);

        $this->get(route('marketplace.index', ['q' => 'dinkel']))
            ->assertOk()
            ->assertSee('Fint parti dinkel')
            ->assertDontSee('Emmer från Skåne');

        $this->get(route('marketplace.index', ['q' => 'emmer']))
            ->assertSee('Emmer från Skåne');
    }

    // ----- Farmer profiles -----

    public function test_farmer_directory_lists_only_approved_farmers(): void
    {
        User::factory()->create(['role' => Role::Farmer, 'farm_name' => 'Godkända Gården', 'farmer_approved_at' => now()]);
        User::factory()->create(['role' => Role::Farmer, 'farm_name' => 'Väntande Gården', 'farmer_approved_at' => null]);

        $this->get(route('farmers.index'))
            ->assertOk()
            ->assertSee('Godkända Gården')
            ->assertDontSee('Väntande Gården');
    }

    public function test_farmer_profile_shows_description_and_active_listings(): void
    {
        $listing = Listing::factory()->create(['title' => 'Ölandsvete 100 kg']);
        $farmer = $listing->seller;
        $farmer->update(['farm_name' => 'Solbacka', 'farm_description' => 'Ekologisk odling sedan 1995.']);
        Listing::factory()->create([
            'seller_id' => $farmer->id,
            'title' => 'Gammalt sålt parti',
            'status' => \App\Enums\ListingStatus::Sold,
        ]);

        $this->get(route('farmers.show', $farmer))
            ->assertOk()
            ->assertSee('Solbacka')
            ->assertSee('Ekologisk odling sedan 1995.')
            ->assertSee('Ölandsvete 100 kg')
            ->assertDontSee('Gammalt sålt parti');
    }

    public function test_non_farmers_and_unapproved_farmers_have_no_public_profile(): void
    {
        $consumer = User::factory()->create(['role' => Role::Consumer]);
        $unapproved = User::factory()->create(['role' => Role::Farmer, 'farmer_approved_at' => null]);

        $this->get(route('farmers.show', $consumer))->assertNotFound();
        $this->get(route('farmers.show', $unapproved))->assertNotFound();
    }
}
