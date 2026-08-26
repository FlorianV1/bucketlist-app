<?php

namespace Database\Seeders;

use App\Enums\ItemStatus;
use App\Enums\Visibility;
use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with a demo world:
     * an admin user, a few friends with public lists, and curated Discover content.
     */
    public function run(): void
    {
        $florian = User::factory()->admin()->create([
            'name' => 'Florian',
            'username' => 'florian',
            'email' => 'florian.geense@gmail.com',
            'bio' => 'Collecting sunrises, stamps and stories.',
            'theme' => 'golden',
        ]);

        $this->seedFlorianItems($florian);

        $friends = collect([
            ['name' => 'Emma de Vries', 'username' => 'emma', 'theme' => 'lavender', 'bio' => 'Slow traveler. Fast laugher.'],
            ['name' => 'Noah Bakker', 'username' => 'noah', 'theme' => 'meadow', 'bio' => 'Trail runner with a camera.'],
            ['name' => 'Mila Jansen', 'username' => 'mila', 'theme' => 'ember', 'bio' => 'Turning someday into Saturday.'],
        ])->map(fn (array $attributes) => User::factory()->create([
            ...$attributes,
            'email' => $attributes['username'].'@example.com',
        ]));

        $friends->each(function (User $friend) use ($florian): void {
            $florian->following()->attach($friend);
            $friend->following()->attach($florian);
            $this->seedFriendItems($friend);
        });

        $this->call(DiscoverItemSeeder::class);
    }

    protected function seedFlorianItems(User $florian): void
    {
        $create = fn (array $attributes): BucketItem => $florian->bucketItems()->create([
            'visibility' => Visibility::Public,
            ...$attributes,
        ]);

        $create([
            'title' => 'See the Northern Lights in Tromsø',
            'description' => 'Rent a cabin above the fjord, wait for a clear night, and watch the sky dance.',
            'category' => 'travel',
            'status' => ItemStatus::Planned,
            'location' => 'Tromsø, Norway',
            'target_date' => now()->addMonths(6)->toDateString(),
            'budget_target' => 2000,
            'budget_saved' => 1240,
            'note_to_self' => 'You promised yourself this on your 25th birthday. Bring the good camera.',
        ])->milestones()->createMany([
            ['title' => 'Pick the week (aurora forecast)', 'is_done' => true, 'sort' => 0],
            ['title' => 'Book flights to Tromsø', 'is_done' => true, 'sort' => 1],
            ['title' => 'Reserve the fjord cabin', 'is_done' => false, 'sort' => 2],
            ['title' => 'Learn night photography basics', 'is_done' => false, 'sort' => 3],
        ]);

        $create([
            'title' => 'Run the Rotterdam Marathon',
            'description' => 'The home-country marathon. Finish under 4:30 and cry a little at the Coolsingel.',
            'category' => 'health',
            'status' => ItemStatus::Planned,
            'location' => 'Rotterdam, Netherlands',
            'target_date' => now()->addMonths(8)->toDateString(),
        ])->milestones()->createMany([
            ['title' => 'Run 10k without stopping', 'is_done' => true, 'sort' => 0],
            ['title' => 'Half marathon in training', 'is_done' => false, 'sort' => 1],
            ['title' => 'Register for the race', 'is_done' => false, 'sort' => 2],
        ]);

        $create([
            'title' => 'Write and publish a short story',
            'description' => 'One honest story, properly finished, sent into the world.',
            'category' => 'creativity',
            'status' => ItemStatus::Dreaming,
            'note_to_self' => 'Stop editing chapter one. Finish the draft first.',
        ]);

        $create([
            'title' => 'Learn to make fresh pasta from a nonna',
            'description' => 'A kitchen in Bologna, flour everywhere, no recipe written down.',
            'category' => 'skills',
            'status' => ItemStatus::Dreaming,
            'location' => 'Bologna, Italy',
        ]);

        $create([
            'title' => 'Take mom to Paris',
            'description' => 'She has a postcard of the Eiffel Tower from 1989. Time she got her own photo.',
            'category' => 'relationships',
            'status' => ItemStatus::Planned,
            'location' => 'Paris, France',
            'target_date' => now()->addMonths(3)->toDateString(),
            'budget_target' => 900,
            'budget_saved' => 610,
        ]);

        $create([
            'title' => 'Sleep in a desert camp in Wadi Rum',
            'description' => 'Mars on Earth. Tea by the fire, a blanket of stars.',
            'category' => 'travel',
            'status' => ItemStatus::Dreaming,
            'location' => 'Wadi Rum, Jordan',
        ]);

        $create([
            'title' => 'Ride a hot air balloon over Cappadocia',
            'description' => 'Drifted over the fairy chimneys at sunrise with a hundred other balloons.',
            'category' => 'travel',
            'status' => ItemStatus::Completed,
            'location' => 'Göreme, Türkiye',
            'completed_at' => now()->subMonths(4),
            'note_to_self' => 'If you are reading this, you finally stopped postponing. Proud of you.',
        ])->memory()->create([
            'story' => 'We got up at 3:45 and it was worth every lost minute of sleep. The burner roared, the basket lifted, and suddenly the whole valley was below us in pink light. I cried behind my sunglasses and pretended it was the wind.',
            'completed_on' => now()->subMonths(4)->toDateString(),
            'photos' => [],
        ]);

        $create([
            'title' => 'Do a 7-day digital detox',
            'description' => 'One week, zero screens, one notebook.',
            'category' => 'health',
            'status' => ItemStatus::Completed,
            'completed_at' => now()->subMonths(10),
        ])->memory()->create([
            'story' => 'Day two was the hardest — my thumb kept reaching for a phone that was in a drawer. By day five I had read two books and started sleeping like a teenager again.',
            'completed_on' => now()->subMonths(10)->toDateString(),
            'photos' => [],
        ]);

        $create([
            'title' => 'Build a savings runway of six months',
            'description' => 'Freedom fund. Boring name, magic feeling.',
            'category' => 'finance',
            'status' => ItemStatus::Planned,
            'budget_target' => 12000,
            'budget_saved' => 7300,
            'visibility' => Visibility::Private,
        ]);

        $create([
            'title' => 'Give a talk at a conference',
            'description' => 'Twenty minutes, one room, something worth saying.',
            'category' => 'career',
            'status' => ItemStatus::Dreaming,
        ]);
    }

    protected function seedFriendItems(User $friend): void
    {
        $itemsByUsername = [
            'emma' => [
                ['title' => 'See cherry blossoms in Kyoto', 'category' => 'travel', 'status' => ItemStatus::Completed, 'completed_at' => now()->subDays(12), 'location' => 'Kyoto, Japan', 'story' => 'Petals in my coffee, petals in my hair. The Philosopher\'s Path at 7am was the quietest happiness I know.'],
                ['title' => 'Learn ceramics', 'category' => 'creativity', 'status' => ItemStatus::Planned, 'target_date' => now()->addMonths(2)->toDateString()],
                ['title' => 'Hike to Trolltunga', 'category' => 'adventure', 'status' => ItemStatus::Dreaming, 'location' => 'Norway'],
            ],
            'noah' => [
                ['title' => 'Run an ultra trail in the Alps', 'category' => 'health', 'status' => ItemStatus::Completed, 'completed_at' => now()->subDays(5), 'location' => 'Chamonix, France', 'story' => '54 kilometers, 3,100 meters up. I swore at kilometer 40 and cried at the finish. Signing up for the 80k.'],
                ['title' => 'Photograph the Milky Way properly', 'category' => 'skills', 'status' => ItemStatus::Planned, 'target_date' => now()->addMonths(1)->toDateString()],
                ['title' => 'Cycle from Amsterdam to Barcelona', 'category' => 'adventure', 'status' => ItemStatus::Dreaming],
            ],
            'mila' => [
                ['title' => 'Open a tiny weekend café', 'category' => 'career', 'status' => ItemStatus::Dreaming],
                ['title' => 'Swim in bioluminescent water', 'category' => 'adventure', 'status' => ItemStatus::Completed, 'completed_at' => now()->subDays(20), 'location' => 'Vieques, Puerto Rico', 'story' => 'Every stroke left a trail of blue sparks. I laughed so hard I swallowed glowing water.'],
                ['title' => 'Read 52 books in a year', 'category' => 'skills', 'status' => ItemStatus::Planned, 'target_date' => now()->endOfYear()->toDateString()],
            ],
        ];

        foreach ($itemsByUsername[$friend->username] ?? [] as $attributes) {
            $story = $attributes['story'] ?? null;
            unset($attributes['story']);

            $item = $friend->bucketItems()->create([
                'visibility' => Visibility::Public,
                ...$attributes,
            ]);

            if ($story !== null && $item->isCompleted()) {
                $item->memory()->create([
                    'story' => $story,
                    'completed_on' => $item->completed_at->toDateString(),
                    'photos' => [],
                ]);
            }
        }
    }
}
