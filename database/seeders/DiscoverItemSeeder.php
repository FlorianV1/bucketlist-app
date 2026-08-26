<?php

namespace Database\Seeders;

use App\Models\DiscoverItem;
use Illuminate\Database\Seeder;

class DiscoverItemSeeder extends Seeder
{
    /**
     * Seed the curated Discover feed. In production this content is
     * managed from the admin panel and served to every app.
     */
    public function run(): void
    {
        $items = [
            ['title' => 'See the Northern Lights', 'description' => 'Stand under a sky on fire in Tromsø, Iceland or Lapland.', 'category' => 'travel', 'rarity_note' => 'Top 10 most-dreamed worldwide', 'season_note' => 'Best from September to March', 'is_featured' => true],
            ['title' => 'Witness a total solar eclipse', 'description' => 'Two minutes of daylight darkness you will never forget.', 'category' => 'adventure', 'rarity_note' => 'Only 2% of people ever see totality', 'season_note' => 'Next one over Europe: August 2026', 'is_featured' => true],
            ['title' => 'Walk the Camino de Santiago', 'description' => 'A month of walking, thinking and unexpected friendships across Spain.', 'category' => 'adventure', 'rarity_note' => null, 'season_note' => 'Spring and early autumn are kindest', 'is_featured' => true],
            ['title' => 'Learn to surf', 'description' => 'Catch your first green wave — then chase them forever.', 'category' => 'skills', 'rarity_note' => null, 'season_note' => null, 'is_featured' => false],
            ['title' => 'Sleep under the stars in a desert', 'description' => 'The Sahara, Wadi Rum or Atacama: silence you can hear.', 'category' => 'travel', 'rarity_note' => null, 'season_note' => 'Avoid mid-summer heat', 'is_featured' => false],
            ['title' => 'Write a book', 'description' => 'Fifty thousand words with your name on the cover.', 'category' => 'creativity', 'rarity_note' => 'Fewer than 1% ever finish one', 'season_note' => null, 'is_featured' => false],
            ['title' => 'Run a marathon', 'description' => '42.195 km — the last five are run with your heart.', 'category' => 'health', 'rarity_note' => 'About 1% of people complete one', 'season_note' => null, 'is_featured' => false],
            ['title' => 'See cherry blossoms in Japan', 'description' => 'Hanami season in Kyoto: petals like warm snow.', 'category' => 'travel', 'rarity_note' => null, 'season_note' => 'Late March to mid-April', 'is_featured' => true],
            ['title' => 'Learn a new language fluently', 'description' => 'Dream in another tongue — and order dinner like a local.', 'category' => 'skills', 'rarity_note' => null, 'season_note' => null, 'is_featured' => false],
            ['title' => 'Swim with wild dolphins', 'description' => 'The Azores, Hawaii or Kaikoura: eye to eye with the ocean.', 'category' => 'adventure', 'rarity_note' => null, 'season_note' => null, 'is_featured' => false],
            ['title' => 'Start your own business', 'description' => 'Build the thing only you can build.', 'category' => 'career', 'rarity_note' => null, 'season_note' => null, 'is_featured' => false],
            ['title' => 'Take your parents on a trip', 'description' => 'Repay the childhood holidays — this time, you plan everything.', 'category' => 'relationships', 'rarity_note' => null, 'season_note' => null, 'is_featured' => true],
            ['title' => 'Ride a hot air balloon over Cappadocia', 'description' => 'A hundred balloons at sunrise over fairy chimneys.', 'category' => 'travel', 'rarity_note' => null, 'season_note' => 'April to October flights are most reliable', 'is_featured' => false],
            ['title' => 'Reach financial freedom', 'description' => 'Enough invested that work becomes a choice.', 'category' => 'finance', 'rarity_note' => null, 'season_note' => null, 'is_featured' => false],
            ['title' => 'Play an instrument on a stage', 'description' => 'Three chords, one spotlight, real applause.', 'category' => 'creativity', 'rarity_note' => null, 'season_note' => null, 'is_featured' => false],
            ['title' => 'Do a digital detox week', 'description' => 'Seven days offline — remember what boredom feels like.', 'category' => 'health', 'rarity_note' => null, 'season_note' => null, 'is_featured' => false],
        ];

        foreach ($items as $sort => $item) {
            DiscoverItem::query()->create([...$item, 'sort' => $sort]);
        }
    }
}
