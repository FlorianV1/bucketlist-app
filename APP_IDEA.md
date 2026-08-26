# Bucketlist App — Concept & Vision

> Working title: **"Before I Die"** (alternatives: *Someday*, *The List*, *100 Things*, *Untick*)

A beautifully designed mobile app where people collect, plan, and complete their bucket list — the things they truly want to do in life. Not another todo app: this is about **dreams, not chores**.

---

## 1. The Core Idea

Most people carry their bucket list around in their head, in a notes app, or nowhere at all. This app gives those dreams a home:

- **Capture** — add a dream in seconds (skydiving, seeing the Northern Lights, writing a book)
- **Plan** — turn a vague dream into something concrete: target date, budget, location, steps
- **Complete** — check it off and attach the memory: photos, a story, the date, who was there
- **Relive** — completed items become a personal "life museum" you can scroll through

The emotional loop is the product: *dream it → do it → remember it*.

---

## 2. Design Direction

**Warm, dreamy, calm.** Blend of three references: the confident card layout of the *Revo Wheel* design, the golden glassmorphism of *Passion Finder*, and the soft, nature-toned serenity of the *mood check-in* design (taupe / sage / lavender screens with botanical photo backdrops). It's an app about dreams — it should feel like golden hour in a garden, not like a cockpit.

**Signature idea — ambient palettes:** the whole UI is frosted glass floating over soft full-screen nature photography, and the ambient color shifts with context (like the mood app's beige → sage → lavender screens):

- **Warm champagne / taupe** (`#C9B39A`) — home, capturing new dreams
- **Sage green** (`#8A9B7E`) — planning & progress screens
- **Soft lavender** (`#A9A4C4`) — insights, memories, reflection
- **Golden amber** (`#F5A623`) — celebration moments & completions

**User-selectable themes:** in onboarding (and later in settings) people pick the theme that feels like *them*. Every theme keeps the same glassy structure — only the ambient palette and backdrop photography change:

| Theme | Mood | Palette base |
|---|---|---|
| **Golden Hour** (default) | warm, optimistic | champagne, taupe, amber |
| **Meadow** | calm, grounded | sage, moss, olive botanicals |
| **Lavender Dusk** | soft, reflective | lavender, mauve, dusty rose |
| **Midnight Ember** | cozy dark mode | deep warm brown, ember orange |
| **Dynamic** | adaptive | shifts per screen context (the ambient-palette behavior above) |

Themes are pure design tokens (CSS variables per theme), so adding seasonal or premium themes later is trivial.

| Element | Direction |
|---|---|
| Theme | Soft full-bleed nature/photo backdrops (dried grasses, olive branches, lavender) with heavy frosted-glass layers on top |
| Base tones | Muted, warm, desaturated — champagne, taupe, sage, lavender; never pure white or cold black |
| Accent | Warm orange → amber gradient (`#F4590D` → `#F5A623`) reserved for CTAs, progress, and celebrations so it really glows against the calm base |
| Glassmorphism | Translucent blurred cards with subtle white borders — the defining texture of the whole app |
| Typography | Large, friendly headings ("What do you dream of?") in warm off-white or deep warm brown depending on backdrop; Inter / SF Pro |
| Cards | Very rounded (24–28px radius), glassy, gentle shadows; insight-row style lists like the "Your insights" screen |
| Imagery | Each bucket item's photo becomes the blurred ambient backdrop of its own detail screen |
| Organic shapes | Floating bubble/circle motifs for category & interest picking; outlined smiley-style icons for mood/rating touches |
| Data viz | Circular progress rings in the orange–amber gradient, glassy stat tiles and "+28% closer to your dream"-style insight rows |
| Navigation | Floating pill-style bottom tab bar in frosted glass, active tab in warm orange |
| Motion | Slow ambient gradient/photo movement; a warm, glowing celebration animation when completing an item |
| Dark mode (later) | Warm dark — deep brown/amber and moss tones, never cold black |

**Key screens:**
1. **Home** — hero card of your "next up" dream (big photo), progress ring, quick stats
2. **My List** — filterable grid/list of all items (dreaming / planned / done)
3. **Add** (center button) — quick capture with photo, category, optional target date
4. **Discover** — inspiration feed of curated & community bucket list ideas
5. **Profile / Memories** — the "life museum": timeline of everything completed

---

## 3. Tech Stack

- **Laravel 12** — backbone, running locally via Herd
- **NativePHP (mobile)** — ship as a real iOS + Android app from the Laravel codebase
- **Inertia.js + Vue 3** — SPA-feel frontend without building an API; smooth page transitions that fit the native app experience
- **Tailwind CSS** — utility-first styling, easy to keep the design system consistent
- **SQLite on-device** — offline-first; your list works on a plane or a mountaintop
- Native APIs via NativePHP: **camera** (memory photos), **push notifications** (nudges), **geolocation** (location-tagged items), **haptics** (completion celebration), **share sheet**
- **Central sync server** — separate Laravel app with a REST API + **Filament admin panel** (see §Architecture)

---

## 3b. Architecture: App ⇄ Central Server

Two Laravel applications:

```
┌─────────────────────┐         HTTPS / JSON          ┌──────────────────────────┐
│  Mobile app          │  ──────────────────────────▶ │  Central server           │
│  (NativePHP)         │   POST /api/v1/sync           │  (Laravel + Filament)     │
│  SQLite on device    │  ◀──────────────────────────  │  MySQL/Postgres           │
│  works fully offline │         sync response         │  Admin panel for you      │
└─────────────────────┘                               └──────────────────────────┘
```

**Sync endpoint (central server):**
- `POST /api/v1/sync` — the app pushes all local changes (items, states, memories, photos) in one batch; offline-first with a queue: changes are stored locally and pushed whenever there's a connection
- `POST /api/v1/devices/register` — first launch registers the device and receives an API token (Laravel Sanctum)
- Payload per record includes a client-generated UUID + `updated_at` so the server can upsert without duplicates
- Photos upload separately (`POST /api/v1/media`) and are referenced by UUID

**Social & public pages (central server):**
- `GET /@{username}` — public bucket list webpage (server-rendered, shareable, themed)
- `GET /api/v1/users/{username}` — a user's public profile + list, for viewing inside the app
- `POST /api/v1/follow/{username}` / `DELETE ...` — follow & unfollow
- `GET /api/v1/feed` — recent completions from people you follow
- Per-item visibility (`public` / `private`) is enforced server-side everywhere

**Admin panel (Filament) on the central server — where you manage the data:**
- Dashboard: total users/devices, items created, completions per week, most popular dreams
- Browse/search/edit all synced items, users, and memories
- **Curated content management**: this is also where you author the *Discover* feed — add inspiration items, seasonal suggestions, and featured dreams that get pushed down to all apps (`GET /api/v1/discover`)
- Export data (CSV), soft-delete moderation for shared content later

**Privacy note:** since all data syncs to the central server, the app must say so clearly (privacy policy + consent on first launch). Later, a "local-only mode" toggle can be offered as a premium/privacy option.

---

## 4. MVP Scope (v1)

1. Create / edit / delete bucket list items (title, description, photo, category)
2. Three states: **Dreaming → Planned → Completed**
3. Categories: Travel, Adventure, Skills, Career, Relationships, Health, Creativity, Finance
4. Completion flow: date + photos + short story ("How was it?")
5. Home dashboard with progress ring and stats
6. Dark premium UI as described above
7. Fully offline, data stored on device

---

## 5. Feature Proposals (beyond MVP)

### Planning & Motivation
- **Milestones / sub-steps** — break "Run a marathon" into "Run 5k → 10k → half → full", each with its own progress
- **Target dates & countdowns** — "Northern Lights: 142 days to go" on the home screen
- **Budget tracker per item** — estimated cost + saved-so-far bar ("€1,240 / €2,000 saved for Japan")
- **Smart nudges** — gentle push notifications: "You haven't planned anything for *Learn to surf* yet. Pick a week?"
- **Yearly themes** — "2027: the year of adventure" — pin 3–5 items as this year's focus

### Memories (the emotional payoff)
- **Memory pages** — each completed item becomes a rich page: photo gallery, story, date, location, who was with you
- **Year in review** — auto-generated recap: "In 2026 you completed 7 dreams" with a shareable visual
- **Before/after** — show the item as you dreamed it vs. the photo of you actually doing it
- **Time capsule** — write a note to your future self when adding a dream; it's revealed when you complete it

### Social & Sharing
- **Public bucket list page** — one tap publishes your list as a beautiful webpage on the central server (`bucketlist.app/@florian`): your name, avatar, progress ring, and all your items — completed ones with photos and stories, planned ones with countdowns. Rendered in your chosen theme, mobile-friendly, and shareable as a link in any bio or chat. You control visibility per item (public / private), and unpublishing is one tap.
- **Follow friends** — follow people inside the app and open their bucket lists right there: browse their dreams, see what they've completed (with memories), and get a gentle feed moment when a friend completes something ("Emma just saw the Northern Lights ✨"). Cheer them on with a reaction, and one-tap "add to my list" when a friend's dream inspires you.
- **Shared lists** — a couples/family/friends bucket list you complete together ("Things we'll do before 30")
- **Buddy on an item** — tag a friend on "Road trip through Italy"; you both see its status
- **Share cards** — gorgeous branded image cards for Instagram/WhatsApp when you complete something
- **Inspiration feed** — browse popular bucket list items, one-tap "add to my list"

### Gamification
- **Life progress ring** — the signature stat: one big ring showing overall completion
- **Streaks & badges** — "First dream completed", "5 countries", "3 completed in one year"
- **Rarity indicator** — "Only 2% of people have done this" on items like *see a total solar eclipse*
- **Levels of boldness** — items rated comfy / bold / once-in-a-lifetime; completing bold ones earns more

### Smart features
- **AI dream coach** — describe a vague wish ("I want more adventure") and get concrete suggested items; AI can also break an item into a realistic step-by-step plan
- **Seasonal suggestions** — "Cherry blossom season in Japan starts in 6 weeks — plan now?"
- **Location awareness** — traveling? "3 items on your list are near Barcelona right now"
- **Import from anywhere** — paste a TikTok/YouTube/article link and extract a bucket list item from it

### Practical
- **Map view** — world map with pins: orange = planned, filled = completed; watch your world fill up
- **Widgets** — home screen widget showing your progress ring + next-up dream
- **Export / backup** — PDF "book of my life" export; cloud sync as premium feature
- **Privacy first** — everything private by default; sharing is always opt-in

---

## 6. Monetization (later)

- **Free**: up to ~25 items, core features
- **Premium (one-time or yearly)**: unlimited items, cloud sync, AI coach, year-in-review, PDF book export, widgets
- Philosophy: never paywall the emotional core (completing + memories) — paywall power features

---

## 7. Suggested Build Order

1. Laravel + NativePHP setup, design system (colors, typography, components)
2. MVP items CRUD + states + categories (offline, SQLite)
3. Home dashboard + progress ring + completion celebration
4. Memory pages (photos + story)
5. Countdowns, milestones, budget tracker
6. Map view + share cards
7. Social (shared lists) + AI coach + premium

---

*One-line pitch: **"The place where your dreams stop being 'someday'."***
