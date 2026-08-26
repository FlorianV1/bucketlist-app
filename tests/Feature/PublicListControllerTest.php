<?php

namespace Tests\Feature;

use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicListControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_renders_shared_items_only(): void
    {
        $user = User::factory()->create(['username' => 'wanderer', 'name' => 'Wanda Wanderer']);
        BucketItem::factory()->for($user)->publiclyVisible()->create(['title' => 'Walk the Camino']);
        BucketItem::factory()->for($user)->create(['title' => 'Secret plan']);

        $this->get('/@wanderer')
            ->assertOk()
            ->assertSee('Wanda Wanderer')
            ->assertSee('Walk the Camino')
            ->assertDontSee('Secret plan');
    }

    public function test_page_of_a_private_user_returns_404(): void
    {
        User::factory()->create(['username' => 'ghost', 'is_public' => false]);

        $this->get('/@ghost')->assertNotFound();
    }

    public function test_unknown_username_returns_404(): void
    {
        $this->get('/@nobody-here')->assertNotFound();
    }

    public function test_page_is_available_without_authentication(): void
    {
        User::factory()->create(['username' => 'open-book']);

        $this->get('/@open-book')->assertOk();
    }
}
