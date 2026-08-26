<!DOCTYPE html>
@php
    $theme = $user->theme->value === 'dynamic' ? 'golden' : $user->theme->value;
    $firstName = str($user->name)->before(' ');
    $initials = str($user->name)->explode(' ')->filter()->take(2)->map(fn ($word) => str($word)->substr(0, 1)->upper())->implode('');
    $circumference = 2 * pi() * 52;
    $dashOffset = $circumference * (1 - $stats['progress_percent'] / 100);
    $completedItems = $items->where('status', \App\Enums\ItemStatus::Completed);
    $plannedItems = $items->where('status', \App\Enums\ItemStatus::Planned);
    $dreamingItems = $items->where('status', \App\Enums\ItemStatus::Dreaming);
@endphp
<html lang="en" data-theme="{{ $theme }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>{{ $firstName }}’s bucket list · Bucketlist</title>
        <meta name="description" content="{{ $stats['completed'] }} of {{ $stats['total'] }} dreams lived. Follow {{ $firstName }}’s journey on Bucketlist.">
        <meta property="og:title" content="{{ $firstName }}’s bucket list">
        <meta property="og:description" content="{{ $stats['completed'] }} of {{ $stats['total'] }} dreams lived ✨">
        <meta property="og:type" content="profile">
        @vite('resources/css/app.css')
    </head>
    <body class="antialiased">
        {{-- Ambient backdrop --}}
        <div class="grain fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
            <div class="absolute inset-0" style="background: linear-gradient(160deg, var(--bg-a) 0%, var(--bg-b) 55%, var(--bg-c) 100%)"></div>
            <div class="absolute -top-[12%] -left-[18%] h-[55vh] w-[70vw] rounded-full opacity-60 blur-3xl" style="background: radial-gradient(circle, var(--blob-a) 0%, transparent 68%)"></div>
            <div class="absolute top-[28%] -right-[22%] h-[50vh] w-[65vw] rounded-full opacity-55 blur-3xl" style="background: radial-gradient(circle, var(--blob-b) 0%, transparent 68%)"></div>
            <div class="absolute -bottom-[15%] left-[8%] h-[45vh] w-[60vw] rounded-full opacity-50 blur-3xl" style="background: radial-gradient(circle, var(--blob-c) 0%, transparent 68%)"></div>
        </div>

        <main class="mx-auto w-full max-w-md px-5 pt-10 pb-16">
            {{-- Profile header --}}
            <header class="glass rounded-[2rem] p-7 text-center">
                @if ($user->avatar_path)
                    <img src="{{ asset('storage/'.$user->avatar_path) }}" alt="{{ $user->name }}" class="mx-auto h-20 w-20 rounded-full border object-cover" style="border-color: var(--glass-border)">
                @else
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full text-2xl font-semibold text-on-accent" style="background: linear-gradient(135deg, var(--accent), var(--accent-soft))">{{ $initials }}</span>
                @endif

                <h1 class="font-display mt-4 text-3xl font-semibold text-ink">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-ink-faint">&#64;{{ $user->username }}</p>
                @if ($user->bio)
                    <p class="mx-auto mt-3 max-w-xs text-sm leading-relaxed text-ink-soft">{{ $user->bio }}</p>
                @endif

                <div class="mt-6 flex items-center justify-center gap-7">
                    <div class="relative inline-flex h-[120px] w-[120px] items-center justify-center">
                        <svg width="120" height="120" class="-rotate-90">
                            <defs>
                                <linearGradient id="ring" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color: var(--accent)" />
                                    <stop offset="100%" style="stop-color: var(--accent-soft)" />
                                </linearGradient>
                            </defs>
                            <circle cx="60" cy="60" r="52" fill="none" stroke="var(--line)" stroke-width="10" />
                            <circle cx="60" cy="60" r="52" fill="none" stroke="url(#ring)" stroke-width="10" stroke-linecap="round"
                                stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $dashOffset }}" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <p class="font-display text-2xl font-semibold text-ink">{{ $stats['progress_percent'] }}%</p>
                            <p class="text-[10px] font-medium text-ink-faint">lived</p>
                        </div>
                    </div>
                    <div class="text-left text-sm text-ink-soft">
                        <p><strong class="font-display text-xl text-ink">{{ $stats['completed'] }}</strong> lived</p>
                        <p class="mt-1.5"><strong class="font-display text-xl text-ink">{{ $stats['total'] }}</strong> dreams</p>
                    </div>
                </div>
            </header>

            {{-- Lived --}}
            @if ($completedItems->isNotEmpty())
                <section class="mt-8">
                    <h2 class="font-display mb-3 px-1 text-xl font-semibold text-ink italic">Lived ✨</h2>
                    <div class="space-y-3">
                        @foreach ($completedItems as $item)
                            <article class="glass overflow-hidden rounded-3xl">
                                @if ($item->cover_image)
                                    <img src="{{ asset('storage/'.$item->cover_image) }}" alt="{{ $item->title }}" class="h-40 w-full object-cover">
                                @endif
                                <div class="p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-display text-lg leading-snug font-semibold text-ink">{{ $item->title }}</p>
                                            <p class="mt-1 text-xs text-ink-faint">
                                                {{ $item->category->emoji() }} {{ $item->category->label() }}
                                                @if ($item->memory) · {{ $item->memory->completed_on->format('j M Y') }} @endif
                                                @if ($item->location) · {{ $item->location }} @endif
                                            </p>
                                        </div>
                                        <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold text-on-accent" style="background: linear-gradient(135deg, var(--accent), var(--accent-soft))">✓ Done</span>
                                    </div>
                                    @if ($item->memory?->story)
                                        <p class="mt-3 text-sm leading-relaxed text-ink-soft">“{{ $item->memory->story }}”</p>
                                    @endif
                                    @if ($item->memory && count($item->memory->photos ?? []))
                                        <div class="mt-4 grid grid-cols-3 gap-2">
                                            @foreach ($item->memory->photos as $photo)
                                                <img src="{{ asset('storage/'.$photo) }}" alt="" class="aspect-square w-full rounded-2xl object-cover">
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Planned --}}
            @if ($plannedItems->isNotEmpty())
                <section class="mt-8">
                    <h2 class="font-display mb-3 px-1 text-xl font-semibold text-ink italic">Coming up</h2>
                    <div class="space-y-2.5">
                        @foreach ($plannedItems as $item)
                            @php
                                $gradient = $item->category->gradient();
                                $daysUntil = $item->target_date?->isFuture() ? (int) round(now()->startOfDay()->diffInDays($item->target_date->startOfDay())) : null;
                            @endphp
                            <div class="glass flex items-center gap-3.5 rounded-3xl p-3.5">
                                <span class="relative flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl text-xl" style="background-image: linear-gradient(135deg, {{ $gradient['from'] }} 0%, {{ $gradient['to'] }} 100%)">
                                    {{ $item->category->emoji() }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-ink">{{ $item->title }}</p>
                                    @if ($item->location)
                                        <p class="truncate text-xs text-ink-faint">{{ $item->location }}</p>
                                    @endif
                                </div>
                                @if ($daysUntil !== null)
                                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-bold text-accent" style="background: color-mix(in srgb, var(--accent) 12%, transparent)">{{ $daysUntil }}d to go</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Dreaming --}}
            @if ($dreamingItems->isNotEmpty())
                <section class="mt-8">
                    <h2 class="font-display mb-3 px-1 text-xl font-semibold text-ink italic">Still dreaming</h2>
                    <div class="space-y-2.5">
                        @foreach ($dreamingItems as $item)
                            <div class="glass flex items-center gap-3 rounded-3xl px-4 py-3.5">
                                <span class="text-lg">{{ $item->category->emoji() }}</span>
                                <p class="min-w-0 flex-1 truncate text-sm font-semibold text-ink">{{ $item->title }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($items->isEmpty())
                <div class="glass mt-8 rounded-3xl p-8 text-center">
                    <p class="font-display text-lg font-semibold text-ink">Nothing shared yet</p>
                    <p class="mt-1 text-sm text-ink-soft">{{ $firstName }} is keeping the dreams private for now.</p>
                </div>
            @endif

            {{-- Footer CTA --}}
            <footer class="mt-12 text-center">
                <p class="text-sm text-ink-soft">What would be on <em class="font-display italic">your</em> list?</p>
                <a href="{{ route('register') }}" class="btn-accent mt-3">Start your own — it’s free</a>
                <p class="mt-6 text-xs text-ink-faint">
                    Made with <a href="{{ route('home') }}" class="font-semibold text-accent">Bucketlist</a>
                </p>
            </footer>
        </main>
    </body>
</html>
