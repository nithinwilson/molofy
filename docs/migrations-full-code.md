# MOLOFY Phase 1 — Boat Booking Module — Full Migration Code

**Supersedes the previous draft.** The client (Claudius Kleinfelder) confirmed a much narrower Phase 1 in the
_"Phase 1 Boat Booking Module Requirements"_ document (Nov 2026 follow-up): a booking interface for a **fixed
set of three boats** from different operators (one large boat ≤300 guests, smaller boats ≤12 guests), Stripe
**deposit-only** payment, QR e-tickets, two confirmation emails, and a basic administration. It explicitly
**replaces** the earlier, broader Phase 1 baseline (provider self-registration, multi-provider marketplace,
Owner Cockpit, guest accounts, Boat Pool, roles/permissions, B2B, Camping, AI features) — those move to later
phases (Sections 4, 5, 7, 8 and 10 of the new document).

**How this doc is organized.** For every table Phase 1 touches, you get two things:

1. **"Already in the codebase"** — the real, current migration for that table (read from the repo, verbatim), with
   a column-by-column purpose/reference table, so this doc is a complete, standalone picture of the schema — not
   just a diff you have to mentally merge with something else.
2. **New migration(s)** — only the columns/tables Phase 1 actually still needs, each with an explanation: _why_ it's
   needed, _which part of the requirements document_ calls for it, and _how it lines up_ with what already exists
   (so nothing is duplicated — several fields the earlier draft proposed, e.g. `home_port`, `included_services`,
   `special_requests`, turned out to already exist once the real migrations were checked, and are called out below
   instead of re-added).

Conventions followed (matching the existing codebase):

- Anonymous migration classes (`return new class extends Migration { ... }`)
- `$table->json(...)` for translatable/structured columns, matching the existing `spatie/laravel-translatable` usage
- `decimal(12,2)` for new money columns, `decimal(12,4)` for stored rates (existing money columns are `decimal(10,2)`/`decimal(10,3)` until the normalization migration below runs)
- Raw `DB::statement(...)` for column type changes / renames on Postgres, to avoid a `doctrine/dbal` dependency
- No `spatie/laravel-permission`, no roles/permissions tables — Phase 1 has exactly one administrator role with full access (9.1)
- No new `users`-linked guest records — Phase 1 guests book without an account (Section 5) and reopen a booking via a secure link (B11)

---

## 1. Provider Module

`app/Modules/Provider/Database/Migrations/`

### Already in the codebase — `providers`

```php
// 2026_12_01_000010_create_providers_table.php
Schema::create('providers', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->boolean('active')->default(true)->comment('If the provider is active');
    $table->timestamps();
});
```

| Column   | Purpose                                            | Doc reference                                          |
| -------- | -------------------------------------------------- | ------------------------------------------------------ |
| `name`   | Operator/company display name, translatable        | 6.1 "For each operator: company name…"                 |
| `active` | Lets staff disable an operator without deleting it | implicit — supports closing a boat/operator (3.5, 9.4) |

**Gap vs. Phase 1:** `providers` has no contact fields and no crew scan-access mechanism yet — both explicitly
required (6.1, 3.9). It also has none of the commercial/legal onboarding fields the old broader plan drafted
(`legal_name`, VAT, IBAN, Stripe Connect account…) — and Phase 1 doesn't need those, since operators are loaded by
staff, not self-registering (6.1, 7).

### New — `2026_12_04_000010_add_phase1_contact_fields_to_providers_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('providers', function (Blueprint $table) {
            $table->string('contact_person')->nullable()->after('name');
            $table->string('email')->nullable()->after('contact_person');
            $table->string('mobile_number')->nullable()->after('email');
            $table->json('accepted_payment_methods')->nullable()
                ->comment('Balance payment methods the operator accepts on board, e.g. ["cash","card"]');
        });
    }

    public function down(): void
    {
        Schema::table('providers', function (Blueprint $table) {
            $table->dropColumn(['contact_person', 'email', 'mobile_number', 'accepted_payment_methods']);
        });
    }
};
```

**Why:** 6.1 lists, for every operator, a "contact person, email and mobile number for booking notifications,
accepted payment methods for the balance". None of that exists on `providers` today — it's just a name and an
active flag.
**Doc reference:** 6.1 (operator data supplied at setup), 11.4 (operator email notifications need an address to
send to), 9.2/9.4 (admin "list operators with contact details and accepted payment methods").
**Alignment:** purely additive to the existing stub table; nothing else touches `providers` here, so no onboarding
workflow (approval, documents, `provider_user`) needs to exist yet — that's a later-phase concern (see
"Next-phase extension points").

### New — `2026_12_04_000020_create_operator_scan_access_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operator_scan_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->unique()->constrained('providers')->cascadeOnDelete();
            $table->string('scan_token')->unique();
            $table->string('pin_hash');
            $table->unsignedSmallInteger('failed_pin_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->foreignId('renewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('renewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operator_scan_access');
    }
};
```

**Why:** "Each operator receives a private scan link protected by a PIN, which the administrator can renew" (3.9),
and the scan page must be "protected against misuse, including repeated wrong PIN entries" (11.3). There is
currently no table anywhere for this — crews have no `users` account (Section 5: "crews use the PIN-protected
scan link").
**Doc reference:** 3.9 (QR e-ticket and boarding check), 9.4 ("renew an operator's scan link and PIN"), 11.3
(scan-page misuse protection).
**Alignment:** one row per operator (`provider_id` is unique) rather than per crew member, because the document
describes one shared link per operator, not individual crew logins. `failed_pin_attempts` / `locked_until`
implement the "protected against misuse" requirement directly in schema rather than leaving it purely to app logic.

---

## 2. Boat Module

`app/Modules/Boat/Database/Migrations/`

### Already in the codebase — `boats`, `boat_equipment`, `boat_images`

```php
// 2026_12_01_000020_create_boats_table.php
Schema::create('boats', function (Blueprint $table) {
    $table->id();
    $table->foreignId('provider_id')->constrained('providers');
    $table->foreignId('boat_type_id')->constrained('boat_types');

    $table->json('name');
    $table->json('description')->nullable();
    $table->json('languages_onboard');
    $table->boolean('pets_allowed')->default(false);

    $table->string('home_port')->nullable();

    $table->decimal('base_price', 10, 2)->default(0);
    $table->string('currency')->default('EUR')->comment('Currency of the base price');

    $table->integer('length')->nullable()->comment('Length of the boat in meters');
    $table->integer('width')->nullable()->comment('Width of the boat in meters');
    $table->integer('cabin')->nullable()->comment('Number of cabins on the boat');
    $table->integer('capacity')->default(0)->comment('Maximum number of passengers allowed on the boat');

    $table->boolean('skipper_included')->default(false);

    $table->boolean('status')->default(true)->comment('If the boat is active');
    $table->decimal('deposit', 10, 2)->default(0)->comment('Deposit or commission percentage for the boat');
    $table->timestamps();
});

Schema::create('boat_equipment', function (Blueprint $table) {
    $table->foreignId('boat_id')->constrained('boats');
    $table->foreignId('equipment_id')->constrained('equipment');
    $table->primary(['boat_id', 'equipment_id']);
});

// 2026_12_01_000021_create_boat_images_table.php
Schema::create('boat_images', function (Blueprint $table) {
    $table->id();
    $table->foreignId('boat_id')->constrained('boats');
    $table->string('path')->comment('Image path relative to the public disk');
    $table->json('caption')->nullable();
    $table->unsignedSmallInteger('sort_order')->default(0);
    $table->boolean('is_primary')->default(false)->comment('If this is the main image of the boat');

    $table->index(['boat_id', 'sort_order']);
});
```

| Column                                 | Purpose                                                                                                                                                                                               | Doc reference                    |
| -------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------- |
| `provider_id`                          | Which operator runs this boat                                                                                                                                                                         | 6.1                              |
| `boat_type_id`                         | Large vs. small boat type, and carries `boat_types.cancellation_time` (see below)                                                                                                                     | 2.1, 2.3                         |
| `name`, `description`                  | Translatable boat name/description                                                                                                                                                                    | 3.2, 6.1                         |
| `languages_onboard`                    | Onboard languages                                                                                                                                                                                     | 6.1, 3.2                         |
| `pets_allowed`                         | Participation/requirement detail                                                                                                                                                                      | 3.2                              |
| `home_port`                            | Already satisfies 6.1's "home port" field — **no new column needed here**                                                                                                                             | 6.1                              |
| `base_price`, `currency`               | Reference price ("from" price shown on the offer list)                                                                                                                                                | 3.1                              |
| `length`, `width`, `cabin`, `capacity` | Boat specs; `capacity` is the hard seat ceiling (≤300 / ≤12)                                                                                                                                          | 2.3, 3.2                         |
| `skipper_included`                     | Whether a skipper comes with the boat — **not the same as skipper name/contact**, which is still missing                                                                                              | 6.1                              |
| `status`                               | Active/inactive flag                                                                                                                                                                                  | 9.4 ("close a departure or day") |
| `deposit`                              | **Ambiguous single column** — doc comment literally says "Deposit or commission percentage", but 2.3 requires a percentage **or** a fixed amount per seat, which one decimal column can't distinguish | 2.3                              |

**Gap vs. Phase 1:** `boats` is missing the skipper's name/contact (6.1), the per-boat online-seat cap (9.5), and a
way to express a _fixed-per-seat_ deposit, not just a percentage (2.3). `home_port` and `included`/onboard-language
fields turned out to already exist, so the previous draft's additions for those were dropped.

### New — `2026_12_05_000010_add_skipper_and_online_seat_cap_to_boats_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boats', function (Blueprint $table) {
            $table->string('skipper_name')->nullable();
            $table->string('skipper_contact')->nullable();
            $table->unsignedSmallInteger('max_online_seats')->nullable()
                ->comment('Overall cap on seats bookable online for this boat (9.5); a departure is adjusted within this cap via departure_inventory.online_capacity, never above it');
        });
    }

    public function down(): void
    {
        Schema::table('boats', function (Blueprint $table) {
            $table->dropColumn(['skipper_name', 'skipper_contact', 'max_online_seats']);
        });
    }
};
```

**Why:** 6.1 requires, per boat, "skipper's name and contact" — `skipper_included` only says a skipper exists, not
who. 9.5 separately requires "Set the maximum number of seats bookable online per boat" as a boat-level cap,
distinct from the already-existing per-departure `departure_inventory.online_capacity`.
**Doc reference:** 6.1 (boat data fields), 9.5 (deposit and cancellation settings → online seat cap).
**Alignment:** `max_online_seats` is the _ceiling_; the actual per-departure value the admin adjusts day to day is
the already-existing `departure_inventory.online_capacity` (see Trip module below) — this column just bounds it.

### New — `2026_12_05_000020_split_boats_deposit_column.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 1 deposit model (2.3): the deposit is set per boat — optionally
     * overridden per offer, see the `trips` migration below — as either a
     * percentage of the booking value or a fixed amount per seat. It is
     * always Claudius Kleinfelder's own revenue; Phase 1 has no operator
     * commission split (that belongs to the optional Stripe Connect payout
     * add-on — see "Next-phase extension points"). This replaces the old
     * single, ambiguous `deposit` column with an explicit type + value pair.
     */
    public function up(): void
    {
        Schema::table('boats', function (Blueprint $table) {
            $table->enum('deposit_type', ['percentage', 'fixed_per_seat'])->default('percentage')->after('deposit');
            $table->decimal('deposit_value', 12, 4)->default(0)->after('deposit_type')
                ->comment('A rate (e.g. 0.2000 = 20%) when deposit_type=percentage, or a fixed amount per seat when deposit_type=fixed_per_seat');
        });

        DB::statement("UPDATE boats SET deposit_value = deposit, deposit_type = 'percentage'");

        Schema::table('boats', function (Blueprint $table) {
            $table->dropColumn('deposit');
        });
    }

    public function down(): void
    {
        Schema::table('boats', function (Blueprint $table) {
            $table->decimal('deposit', 10, 2)->default(0)->comment('Deposit or commission percentage for the boat');
        });

        DB::statement('UPDATE boats SET deposit = deposit_value');

        Schema::table('boats', function (Blueprint $table) {
            $table->dropColumn(['deposit_type', 'deposit_value']);
        });
    }
};
```

**Why:** "The deposit is set per boat or offer, as a percentage of the booking value or a fixed amount per seat"
(2.3). The existing single `deposit` decimal column (whose own comment admits it's "Deposit or commission
percentage") can only hold one number — it can't represent "20%" and "€15 per seat" as distinct things, and it
can't be told apart from a fixed amount at read time.
**Doc reference:** 2.3 ("Payment model in Phase 1"), 9.5 ("Set the deposit per boat or offer as a percentage of the
booking value or a fixed amount per seat").
**Alignment:** `up()` migrates existing data (`deposit` → `deposit_value`, defaulting `deposit_type` to
`percentage` so nothing silently changes meaning) rather than discarding it.

---

## 3. Trip Module (offers, departures, seasons, pricing)

`app/Modules/Trip/Database/Migrations/`

### Already in the codebase — `trips`

```php
// 2026_12_01_000030_create_trips_table.php
Schema::create('trips', function (Blueprint $table) {
    $table->id();
    $table->foreignId('boat_id')->constrained('boats');

    $table->json('title');
    $table->json('subtitle')->nullable();
    $table->json('description')->nullable();
    $table->json('itenary')->nullable();

    $table->string('trip_type');
    $table->string('duration_label');
    $table->json('languages_onboard');

    $table->foreignId('departure_location_id')->constrained('locations');
    $table->string('meeting_point');
    $table->json('meeting_point_details')->nullable();

    $table->json('included_services')->nullable();
    $table->json('not_included_services')->nullable();
    $table->json('requirements')->nullable();

    $table->timestamps();
});
```

| Column                                                            | Purpose                                                                                                             | Doc reference                                      |
| ----------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------- |
| `title`, `subtitle`, `description`                                | Offer content                                                                                                       | 3.2, 6.1                                           |
| `itenary` _(sic — existing typo, kept as-is)_                     | Already satisfies "itinerary or stops" — **no new column needed**                                                   | 3.2, 6.1                                           |
| `trip_type`                                                       | Distinguishes the one seat-based booking type Phase 1 has                                                           | 2.3, 3.5 ("no separate private-hire booking type") |
| `duration_label`                                                  | Already satisfies "duration" display — **no new column needed**                                                     | 3.2, 6.1                                           |
| `languages_onboard`                                               | Per-offer language list (duplicates the boat-level one by design — an offer can differ)                             | 6.1                                                |
| `departure_location_id`, `meeting_point`, `meeting_point_details` | Location + the **exact** meeting point with details (map link etc.)                                                 | 6.1, B12a                                          |
| `included_services`, `not_included_services`, `requirements`      | Already satisfies "included services", and "what to bring"/"participation requirements" — **no new columns needed** | 3.2, 6.1                                           |

**Gap vs. Phase 1:** critically, the document requires that _before booking and in the first confirmation_ guests
see only "the general departure area", with the exact `meeting_point` reserved for the second confirmation 24h
out (3.2, B12a) — "so that guests cannot bypass Claudius Kleinfelder before the free cancellation period ends."
The existing single `meeting_point` column can't support that distinction; it would leak the exact point early.
There's also nowhere to store "practical arrival information (for example parking)" used in the second
confirmation, and no per-offer deposit override.

### New — `2026_12_05_000030_add_phase1_fields_to_trips_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->json('general_departure_area')->nullable()->after('departure_location_id')
                ->comment('Shown pre-booking and in the first confirmation; the exact meeting_point is withheld until the second confirmation (3.2, B12a)');
            $table->json('practical_arrival_info')->nullable()
                ->comment('E.g. parking — shown only in the second confirmation (B12a)');
            $table->enum('deposit_type', ['percentage', 'fixed_per_seat'])->nullable()
                ->comment('Overrides boats.deposit_type for this offer when set (2.3)');
            $table->decimal('deposit_value', 12, 4)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn(['general_departure_area', 'practical_arrival_info', 'deposit_type', 'deposit_value']);
        });
    }
};
```

**Why:** see the gap above — this is the one place where the existing schema would actively violate a stated
requirement (leaking the exact meeting point early) if left unchanged.
**Doc reference:** 3.2 ("Before booking and in the first confirmation, show only the general departure area… The
boat name, the exact meeting point and the skipper's details are given in the second confirmation"), B12a, 2.3 and
9.5 (per-offer deposit override).
**Alignment:** `meeting_point`/`meeting_point_details` (existing) keep their current meaning — the exact point —
and are simply gated by send-timing in the app, not schema; `general_departure_area` is the new, safe-to-show-early
field.

### Already in the codebase — `departures`, `departure_inventory`, `seat_holds`, `seasons`, `trip_passenger_prices`

```php
// 2026_12_01_000031_create_departures_table.php
Schema::create('departures', function (Blueprint $table) {
    $table->id();
    $table->foreignId('trip_id')->constrained('trips');
    $table->date('departure_date');
    $table->time('departure_time');
    $table->date('arrival_date');
    $table->time('arrival_time');
    $table->string('status')->default('scheduled')->comment('scheduled, completed, cancelled');
    $table->date('canceled_date')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
});

// 2026_12_01_000032_create_departure_inventory_table.php
Schema::create('departure_inventory', function (Blueprint $table) {
    $table->id();
    $table->foreignId('departure_id')->constrained('departures');
    $table->integer('online_capacity')->default(0);
    $table->integer('available_capacity')->default(0);
    $table->integer('sold_count')->default(0);
    $table->integer('held_count')->default(0);
    $table->timestamps();
});

// 2026_12_01_000033_create_seat_holds_table.php
Schema::create('seat_holds', function (Blueprint $table) {
    $table->id();
    $table->foreignId('departure_id')->constrained('departures');
    $table->string('session_token');
    $table->integer('quantity');
    $table->timestamp('expires_at');
    $table->string('status')->default('pending');
    $table->timestamps();
});

// 2026_12_01_000034_create_seasons_table.php
Schema::create('seasons', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->date('start_date');
    $table->date('end_date');
    $table->unsignedSmallInteger('priority')->default(0)->comment('Highest priority wins when seasons overlap');
    $table->boolean('active')->default(true)->comment('If the season is active');
    $table->index(['start_date', 'end_date']);
});

// 2026_12_01_000035_create_trip_passenger_prices_table.php
Schema::create('trip_passenger_prices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('trip_id')->constrained('trips');
    $table->foreignId('passenger_category_id')->constrained('passenger_categories')->comment('Adult, Child, Infant');
    $table->foreignId('season_id')->constrained('seasons');
    $table->decimal('price', 10, 3)->comment('Price per passenger');
    $table->timestamps();
});
```

| Table / column                                  | Purpose                                                                                                                                                                 | Doc reference                                                 |
| ----------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------- |
| `departures.status` (plain string, not an enum) | Already takes `scheduled`/`completed`/`cancelled` — can take a new `closed` value with **no type change**, since it's a string                                          | 9.4                                                           |
| `departures.canceled_date`, `notes`             | Weather cancellation etc.                                                                                                                                               | 3.4 ("If a departure is cancelled, for example for weather…") |
| `departure_inventory.online_capacity`           | **Already is** "the maximum number of seats that can be booked online… adjusted per departure" (9.4) — no new column needed                                             | 9.4, 3.5                                                      |
| `departure_inventory.available_capacity`        | **Already is** "places available to Claudius Kleinfelder" that the admin adjusts manually, e.g. after the operator sells seats at the port (9.4) — no new column needed | 3.4, 9.4                                                      |
| `departure_inventory.sold_count`, `held_count`  | Already give the app what it needs to enforce "cannot be set below the places already sold or held" at the application layer — no new column needed                     | 9.4                                                           |
| `seat_holds.session_token`, `expires_at`        | Checkout hold mechanism (B08) — **missing a uniqueness guarantee**, see below                                                                                           | B08, C03                                                      |
| `trip_passenger_prices.price`                   | Per-category, per-season price — **missing currency** and **missing the "does this category use a seat" flag** that 3.3's B02 and C01 call for "per offer"              | B02, B03, C01                                                 |

**Gap vs. Phase 1:** (1) closing/reopening a departure with a reason and an audit trail isn't modeled yet — only a
bare status string; (2) `seat_holds.session_token` has no unique index, so "the booking engine must guarantee that
the number of places sold never exceeds the places available" (3.4) is only enforced in application code, not at
the database level — a known race-condition risk; (3) guest-category seat-usage ("infants don't use a place") is
described as "configured per offer" (C01), which maps onto `trip_passenger_prices` (the per-offer, per-category
row), not onto the global `passenger_categories` table.

### New — `2026_12_05_000040_add_closing_fields_to_departures_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departures', function (Blueprint $table) {
            $table->string('closed_reason')->nullable();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('closed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('departures', function (Blueprint $table) {
            $table->dropColumn(['closed_reason', 'closed_by', 'closed_at']);
        });
    }
};
```

**Why:** "Close or reopen a departure or day, for example for weather, with a reason" (9.4); "Closing a departure
that has bookings shows a warning and lets the administrator cancel and refund those bookings in one step" (9.4).
**Doc reference:** 9.4 (departures, availability and operators).
**Alignment:** `departures.status` is a plain string, so the app can start writing `'closed'` into it with no
schema change — this migration only adds the _why/who/when_ that accompanies a closure, consistent with "each
change is recorded with the administrator and time" (9.4).

### New — `2026_12_05_000050_add_unique_index_to_seat_holds_session_token.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seat_holds', function (Blueprint $table) {
            $table->unique('session_token');
        });
    }

    public function down(): void
    {
        Schema::table('seat_holds', function (Blueprint $table) {
            $table->dropUnique(['session_token']);
        });
    }
};
```

**Why:** "Hold the places for a limited time during payment so that simultaneous checkouts cannot sell the same
places. This is essential for the large boat, where many guests may book the same departure at once" (B08); "Test
the booking engine with simultaneous purchases for the last seats of a departure, including on the large boat"
(11.3, acceptance table "Capacity contention").
**Doc reference:** B08, 3.4, 11.3, 11.6 acceptance criteria.
**Alignment:** closes a concrete race-condition gap in the existing table rather than adding new concepts.

### New — `2026_12_05_000060_add_currency_and_seat_usage_to_trip_passenger_prices_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trip_passenger_prices', function (Blueprint $table) {
            $table->char('currency', 3)->default('EUR')->after('price');
            $table->boolean('is_place_using')->default(true)->after('currency')
                ->comment('False for a category like infants that does not occupy a seat on this offer (B02, C01)');
        });
    }

    public function down(): void
    {
        Schema::table('trip_passenger_prices', function (Blueprint $table) {
            $table->dropColumn(['currency', 'is_place_using']);
        });
    }
};
```

**Why:** every other money column in the schema is getting an explicit `currency` (see Booking/Payments modules
below) — `trip_passenger_prices.price` was the one money column left without one. Separately, "Categories that do
not use a place, such as infants, are configured per offer" (C01) — "per offer" is `trip_passenger_prices`
(trip × passenger category × season), not the global `passenger_categories` lookup table, since the same category
could use a seat on one offer and not on another.
**Doc reference:** B02 (ticket quantities), C01 (age limits and whether infants use a place).
**Alignment:** deliberately placed here rather than on `passenger_categories`, to match the document's own wording
("per offer").

---

## 4. Catalog Module

`app/Modules/Catalog/Database/Migrations/`

### Already in the codebase — `locations`, `experiences`, `boat_types`, `equipment`, `passenger_categories`

```php
// create_locations_table.php
Schema::create('locations', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->json('port_berth')->nullable();
    $table->decimal('latitude', 10, 7);
    $table->decimal('longitude', 10, 7);
});

// create_experiences_table.php
Schema::create('experiences', function (Blueprint $table) {
    $table->id();
    $table->json('name');
});

// create_boat_types_table.php
Schema::create('boat_types', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->integer('cancellation_time')->default(24)->comment('Cancellation time before the departure time in hours');
    $table->boolean('active')->default(true)->comment('If the type is active');
});

// create_equipment_table.php
Schema::create('equipment', function (Blueprint $table) {
    $table->id();
    $table->json('name');
});

// create_passenger_categories_table.php
Schema::create('passenger_categories', function (Blueprint $table) {
    $table->id();
    $table->json('name');
    $table->unsignedTinyInteger('from_age')->default(0);
    $table->unsignedTinyInteger('to_age')->nullable(); // null = no upper age limit
});
```

| Table / column                           | Purpose                                                                                                                                                                                                 | Doc reference |
| ---------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------- |
| `boat_types.cancellation_time`           | **Already is** the free-cancellation-period mechanism — "free cancellation is possible until 24 hours before departure… Only the Claudius Kleinfelder administration can change this period" (2.3, 9.5) | 2.3, 9.5      |
| `passenger_categories.from_age`/`to_age` | Guest category age bands (adult/child/infant)                                                                                                                                                           | C01, B02      |
| `locations`, `experiences`, `equipment`  | Not called out for any Phase 1 change                                                                                                                                                                   | —             |

**No new migrations in this module.** `boat_types.cancellation_time` already gives the admin exactly the single,
admin-changeable value 9.5 describes; Phase 1 doesn't need a separate global setting for it. (It's a per-_boat
type_, not a single platform-wide number — reasonable, since the document's "only the administration can change
it" is about _who_ can change it, not that there must be exactly one value system-wide.) The snapshot of this value
at booking time is added to `boat_bookings` below, so a later change to `boat_types.cancellation_time` never alters
an existing booking's rule.

---

## 5. Booking Module

`app/Modules/Booking/Database/Migrations/`

### Already in the codebase — `boat_bookings`, `booking_passenger_categories`, `booking_contact_details`, `tickets`

```php
// 2026_12_01_000040_create_bookings_table.php
Schema::create('boat_bookings', function (Blueprint $table) {
    $table->id();
    $table->string('booking_number')->unique();
    $table->foreignId('boat_id')->constrained('boats');
    $table->foreignId('departure_id')->constrained('departures');
    $table->foreignId('season_id')->nullable()->constrained('seasons')->comment('Season applied to the trip price');
    $table->enum('status', ['pending', 'confirmed', 'onboarded', 'cancelled', 'refunded'])->default('pending');
    $table->decimal('total_amount', 10, 3)->comment('Total amount to pay');
    $table->decimal('online_deposit', 10, 3)->comment('Online deposit');
    $table->decimal('balance_to_pay', 10, 3)->comment('Balance to pay on board');
    $table->date('canceled_date')->nullable();
    $table->text('notes')->nullable();
    $table->foreignId('operator_id')->nullable()->constrained('users');
    $table->timestamp('checked_in_at')->nullable();
    $table->timestamps();
});

// 2026_12_01_000041_create_booking_passenger_categories_table.php
Schema::create('booking_passenger_categories', function (Blueprint $table) {
    $table->id();
    $table->foreignId('booking_id')->constrained('boat_bookings');
    $table->foreignId('passenger_category_id')->constrained('passenger_categories')->comment('Adult, Child, Infant');
    $table->integer('booked_count')->default(0);
    $table->integer('cancelled_count')->default(0);
    $table->decimal('booking_amount', 10, 3);
    $table->decimal('refund_amount', 10, 3)->nullable();
    $table->timestamps();
});

// 2026_12_01_000042_create_booking_contact_details_table.php
Schema::create('booking_contact_details', function (Blueprint $table) {
    $table->id();
    $table->foreignId('booking_id')->constrained('boat_bookings');
    $table->string('first_name');
    $table->string('last_name');
    $table->string('email');
    $table->string('telephone');
    $table->string('referral_source')->nullable();
    $table->string('street_house_number');
    $table->string('postal_code_city');
    $table->string('country');
    $table->text('special_requests')->nullable();
    $table->boolean('newsletter_consent')->default(false);
    $table->timestamps();
});

// 2026_12_01_000043_create_tickets_table.php
Schema::create('tickets', function (Blueprint $table) {
    $table->id();
    $table->foreignId('boat_booking_id')->constrained('boat_bookings');
    $table->string('secure_token_hash');
    $table->text('qr_data');
    $table->string('pdf_path');
    $table->timestamps();
});
```

| Column                                                                     | Purpose                                                                                                                                            | Doc reference |
| -------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | ------------- |
| `boat_bookings.booking_number`                                             | Already gives the unique booking reference (B10's `MLF-YYYY-nnnnn` format is just an app-level generation rule for this column — no schema change) | B10, B11      |
| `boat_bookings.status` enum                                                | Already includes `cancelled`/`refunded`/`onboarded` — covers most of the booking lifecycle                                                         | B09, B10, 3.9 |
| `boat_bookings.total_amount`/`online_deposit`/`balance_to_pay`             | The three figures shown throughout (B03, B06) — present, but need currency (below)                                                                 | B03, B06, B12 |
| `boat_bookings.operator_id` → `users`                                      | Pre-existing, unrelated staff-assignment hook — **not used for crew check-in**, since crews have no `users` account in Phase 1                     | —             |
| `boat_bookings.checked_in_at`                                              | **Already is** the "whole booking marked as boarded" timestamp (3.9) — no new column needed                                                        | 3.9           |
| `booking_contact_details.referral_source`, `special_requests`              | **Already satisfy** "referral source and special requests or allergies" (3.6) — no new columns needed                                              | 3.6           |
| `booking_contact_details.newsletter_consent`                               | **Already satisfies** "optional marketing consent" separate from booking acknowledgements (3.6) — no new column needed, just reused                | 3.6           |
| `booking_contact_details.street_house_number`/`postal_code_city`/`country` | **Already satisfy** the "address" field (3.6) — no new JSON `address` column needed                                                                | 3.6           |
| `tickets.secure_token_hash`, `qr_data`, `pdf_path`                         | Already is exactly the QR + PDF e-ticket Phase 1 needs, one per booking — no new columns needed                                                    | 3.9, B12      |

**Gap vs. Phase 1:** (1) no currency anywhere on `boat_bookings`/`booking_passenger_categories`; (2) no snapshot of
the deposit rule or cancellation window that applied at booking time, so a later settings change could silently
alter history (2.3, 9.5); (3) no secure-access token for the guest's "reopen the booking" link (B11), since there's
no guest account to key access off; (4) no booking language or confirmation-email send-tracking (B12/B12a/B13);
(5) `tickets`/`boat_bookings.checked_in_at` records _that_ boarding happened but not _which operator's scan link_
did it, nor a way to undo a mistaken check-in (3.9); (6) no formal cancellation/refund-decision record with a
mandatory justification (9.3); (7) no GDPR-friendly soft delete on the PII-holding `booking_contact_details`
(11.3, 11.5).

### New — `2026_12_06_000010_normalize_money_precision.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Normalize every money column to decimal(12,2). Uses raw SQL
     * (rather than Blueprint::change()) to avoid a doctrine/dbal dependency.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE boats ALTER COLUMN base_price TYPE decimal(12,2)');
        DB::statement('ALTER TABLE boat_bookings ALTER COLUMN total_amount TYPE decimal(12,2)');
        DB::statement('ALTER TABLE boat_bookings ALTER COLUMN online_deposit TYPE decimal(12,2)');
        DB::statement('ALTER TABLE boat_bookings ALTER COLUMN balance_to_pay TYPE decimal(12,2)');
        DB::statement('ALTER TABLE booking_passenger_categories ALTER COLUMN booking_amount TYPE decimal(12,2)');
        DB::statement('ALTER TABLE booking_passenger_categories ALTER COLUMN refund_amount TYPE decimal(12,2)');
        DB::statement('ALTER TABLE payments ALTER COLUMN amount TYPE decimal(12,2)');
        DB::statement('ALTER TABLE refunds ALTER COLUMN amount TYPE decimal(12,2)');
        DB::statement('ALTER TABLE trip_passenger_prices ALTER COLUMN price TYPE decimal(12,2)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE boats ALTER COLUMN base_price TYPE decimal(10,2)');
        DB::statement('ALTER TABLE boat_bookings ALTER COLUMN total_amount TYPE decimal(10,3)');
        DB::statement('ALTER TABLE boat_bookings ALTER COLUMN online_deposit TYPE decimal(10,3)');
        DB::statement('ALTER TABLE boat_bookings ALTER COLUMN balance_to_pay TYPE decimal(10,3)');
        DB::statement('ALTER TABLE booking_passenger_categories ALTER COLUMN booking_amount TYPE decimal(10,3)');
        DB::statement('ALTER TABLE booking_passenger_categories ALTER COLUMN refund_amount TYPE decimal(10,3)');
        DB::statement('ALTER TABLE payments ALTER COLUMN amount TYPE decimal(10,3)');
        DB::statement('ALTER TABLE refunds ALTER COLUMN amount TYPE decimal(10,3)');
        DB::statement('ALTER TABLE trip_passenger_prices ALTER COLUMN price TYPE decimal(10,3)');
    }
};
```

**Why:** the codebase currently mixes `decimal(10,2)` (`boats.base_price`) with `decimal(10,3)` everywhere else
(`boat_bookings`, `booking_passenger_categories`, `payments`, `refunds`, `trip_passenger_prices`). The document
requires "the same calculation of total, deposit and balance on the trip page, in checkout, in the Stripe payment,
in both confirmations, on the scan page and in the administration" (B03) — a precision mismatch between tables
risks rounding differences between those surfaces.
**Doc reference:** B03 (price consistency).
**Alignment:** one consistent `decimal(12,2)` (standard for EUR cents) across every money column; `(12,…)` rather
than `(10,…)` also gives headroom for the large boat's up-to-300-guest group totals.

### New — `2026_12_06_000020_add_currency_to_boat_bookings_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boat_bookings', function (Blueprint $table) {
            $table->char('currency', 3)->default('EUR')->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('boat_bookings', function (Blueprint $table) {
            $table->dropColumn('currency');
        });
    }
};
```

**Why:** `boats.currency` exists, but nothing captures the currency actually charged on a specific booking —
needed once more than one currency is possible across operators/markets, and simply good practice for a Stripe
amount record.
**Doc reference:** B03, B07 (Stripe deposit payment), 9.6 (deposit overview "per operator and for a selected
period" needs unambiguous currency per row).

### New — `2026_12_06_000030_add_phase1_commercial_snapshot_and_access_fields_to_boat_bookings_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boat_bookings', function (Blueprint $table) {
            $table->enum('deposit_type_snapshot', ['percentage', 'fixed_per_seat'])->nullable()->after('balance_to_pay');
            $table->decimal('deposit_value_snapshot', 12, 4)->nullable()->after('deposit_type_snapshot');
            $table->unsignedSmallInteger('free_cancellation_hours_snapshot')->nullable()->after('deposit_value_snapshot');
            $table->string('locale', 5)->default('de');
            $table->string('secure_access_token', 64)->unique()->nullable();
            $table->timestamp('first_confirmation_sent_at')->nullable();
            $table->timestamp('second_confirmation_sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('boat_bookings', function (Blueprint $table) {
            $table->dropColumn([
                'deposit_type_snapshot',
                'deposit_value_snapshot',
                'free_cancellation_hours_snapshot',
                'locale',
                'secure_access_token',
                'first_confirmation_sent_at',
                'second_confirmation_sent_at',
            ]);
        });
    }
};
```

**Why, column by column:**

- `deposit_type_snapshot` / `deposit_value_snapshot` — "The booking stores the total, deposit and balance at the
  time of booking so that later setting changes do not alter it" (2.3). Without these, a later change to
  `boats.deposit_type`/`deposit_value` or `trips.deposit_type`/`deposit_value` would be indistinguishable from the
  rule that actually applied when the guest paid.
- `free_cancellation_hours_snapshot` — "each booking stores the rule that applied when it was made" (9.5), for the
  same reason, sourced from `boat_types.cancellation_time` at booking time.
- `locale` — "Preserve the chosen language through booking, payment return and confirmations, and send guest
  emails and the PDF ticket in the booking language" (11.1); nothing currently records which language a booking
  was made in.
- `secure_access_token` — "give the guest a secure link to reopen the booking and the e-ticket. A public or
  guessable booking reference alone must not give access to personal data" (B11). `booking_number` is sequential
  and guessable, so it cannot double as this token.
- `first_confirmation_sent_at` / `second_confirmation_sent_at` — "repeated Stripe notifications or page reloads
  must not duplicate the booking or any email" (B13), and the second confirmation must be sent "once, 24 hours
  before departure… and not for cancelled bookings" (11.6 acceptance table). Both need an idempotency marker.
  **Doc reference:** 2.3, 9.5, 11.1, B11, B12, B12a, B13.

### New — `2026_12_06_000040_add_boarding_check_detail_to_boat_bookings_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boat_bookings', function (Blueprint $table) {
            $table->foreignId('checked_in_by_provider_id')->nullable()->after('checked_in_at')
                ->constrained('providers')->nullOnDelete()
                ->comment('The operator whose PIN-protected scan link was used (3.9) — crews have no user account');
            $table->timestamp('checked_in_undone_at')->nullable();
            $table->foreignId('checked_in_undone_by')->nullable()->constrained('users')->nullOnDelete()
                ->comment('Administrator who undid a mistaken check-in (3.9)');
        });
    }

    public function down(): void
    {
        Schema::table('boat_bookings', function (Blueprint $table) {
            $table->dropColumn(['checked_in_by_provider_id', 'checked_in_undone_at', 'checked_in_undone_by']);
        });
    }
};
```

**Why:** `checked_in_at` already marks _that_ a booking boarded, satisfying "Confirming the check-in marks the
whole booking as boarded with the time, so that the same ticket cannot be used twice" (3.9). It doesn't record
_which operator's_ scan link did it (needed once more than one operator can, in principle, scan — and for the scan
result/history shown in 9.2), nor does the document's "The administrator can undo a check-in made by mistake"
(3.9) have anywhere to go.
**Doc reference:** 3.9 (QR e-ticket and boarding check).
**Alignment:** deliberately placed on `boat_bookings` (not `tickets`), matching the existing `checked_in_at`
column's location — one check-in per booking, since "one booking has one reference and one QR e-ticket covering
all of its tickets" (3.4).

### New — `2026_12_06_000050_create_booking_cancellations_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->constrained('boat_bookings')->cascadeOnDelete();
            $table->enum('type', ['cancellation', 'date_change_request']);
            $table->text('reason');
            $table->foreignId('requested_by')->constrained('users');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('refund_decision', ['full', 'partial', 'none'])->nullable();
            $table->decimal('refund_amount', 12, 2)->nullable();
            $table->foreignId('new_departure_id')->nullable()->constrained('departures')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_cancellations');
    }
};
```

**Why:** `boat_bookings.status` already _can_ end up `cancelled`/`refunded`, and `canceled_date`/`notes` exist —
but nothing captures the mandatory justification, who requested it, or the specific refund decision (full/partial/
none) the document requires: "Cancellations are never automatic; they are processed by the Claudius Kleinfelder
administrator and must be justified" (2.3); "Cancel a booking with a mandatory justification. The administrator
sees whether the free cancellation period still applies and refunds the deposit in full, in part or not at all"
(9.3). A date-change also needs a target departure recorded (9.3: "Move a booking to another date or departure of
the same offer").
**Doc reference:** 2.3, 3.7 (cancellation and booking changes), 9.3 (cancellations, refunds and changes).
**Alignment:** this is additive context _around_ the existing `status`/`canceled_date` fields, not a replacement
for them — the app still flips `boat_bookings.status`, this table records the "why" and "by whom".

### New — `2026_12_06_000060_add_phase1_fields_to_booking_contact_details_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_contact_details', function (Blueprint $table) {
            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamp('privacy_accepted_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('booking_contact_details', function (Blueprint $table) {
            $table->dropColumn(['terms_accepted_at', 'privacy_accepted_at']);
            $table->dropSoftDeletes();
        });
    }
};
```

**Why:** "obtain the required terms and privacy acknowledgements before payment" (B06) needs a recorded timestamp
distinct from `newsletter_consent` (which already covers the _optional_ marketing consent, per 3.6: "Required
booking acknowledgements are separate from optional marketing consent"). Soft deletes support "the agreed handling
of data export and deletion requests" (11.3) without a hard, unrecoverable delete of PII.
**Doc reference:** B06 (price review / consents before payment), 3.6, 11.3, 11.5.
**Alignment:** intentionally minimal — `referral_source`, `special_requests`, `newsletter_consent`, and the full
address already exist on this table and are **not** duplicated here.

---

## 6. Payments Module

`app/Modules/Payments/Database/Migrations/`

### Already in the codebase — `payments`, `refunds`

```php
// 2026_12_01_000040_create_payments_table.php
Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('boat_booking_id')->constrained('boat_bookings');
    $table->decimal('amount', 10, 3)->comment('Amount paid');
    $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
    $table->string('stripe_payment_id')->nullable()->comment('Stripe payment ID');
    $table->timestamps();
});

// 2026_12_01_000041_create_refunds_table.php
Schema::create('refunds', function (Blueprint $table) {
    $table->id();
    $table->foreignId('payment_id')->constrained('payments');
    $table->decimal('amount', 10, 3)->comment('Amount refunded');
    $table->string('reason')->comment('Reason for refund');
    $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
    $table->string('stripe_refund_id')->nullable()->comment('Stripe refund ID');
    $table->timestamps();
});
```

| Column                       | Purpose                                                                                                                                                                            | Doc reference |
| ---------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------- |
| `payments.stripe_payment_id` | Already links to the Stripe side for reconciliation                                                                                                                                | B07, 9.6      |
| `payments.status`            | pending/completed/failed — covers B09's "pending, successful or failed result"                                                                                                     | B09           |
| `refunds.reason`             | Already a free-text reason — pairs with the new `booking_cancellations.refund_decision` above (that's the structured full/partial/none decision; this is Stripe's own refund note) | 9.3           |

**Gap vs. Phase 1:** no currency on either table (same issue as `boat_bookings`), and nowhere to record a payment
that succeeded but couldn't safely be turned into a confirmed booking (B14).

### New — `2026_12_06_000070_add_currency_to_payments_and_refunds_tables.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->char('currency', 3)->default('EUR')->after('amount');
        });

        Schema::table('refunds', function (Blueprint $table) {
            $table->char('currency', 3)->default('EUR')->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('currency');
        });

        Schema::table('refunds', function (Blueprint $table) {
            $table->dropColumn('currency');
        });
    }
};
```

**Why/Doc reference:** same as the `boat_bookings` currency column above — B03, B07, 9.6 (deposit overview "export
to CSV" needs an explicit currency per row rather than assuming EUR forever).

### New — `2026_12_06_000080_create_payment_issues_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boat_booking_id')->nullable()->constrained('boat_bookings')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('stripe_payment_intent_id')->nullable();
            $table->enum('type', ['capacity_conflict', 'late_webhook', 'duplicate_payment', 'other'])->default('other');
            $table->enum('status', ['open', 'resolved'])->default('open');
            $table->enum('resolution', ['refunded', 'rebooked', 'other'])->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_issues');
    }
};
```

**Why:** "if a payment succeeds but the places cannot safely be confirmed, prevent overselling, show the case in
the administration, inform the Claudius Kleinfelder team by email and resolve it through refund or rebooking
rather than leaving a misleading success message" (B14); "Show unresolved payment cases clearly so that they can be
resolved" (9.2). Nothing in the existing schema distinguishes this state from an ordinary failed/pending payment.
**Doc reference:** B14, 9.2, 11.6 acceptance table ("Payment outcomes").
**Alignment:** `boat_booking_id`/`payment_id` are both nullable because the whole point of this table is to catch
the case where a Stripe payment exists but a booking row might not yet (or shouldn't) exist.

---

## 7. New Core / Admin Module

`app/Modules/Core/Database/Migrations/` (new module — nothing currently exists here)

### New — `2026_12_07_000010_create_platform_settings_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Administration-wide settings with no natural home on an existing
     * table: the checkout seat-hold duration (default 15 min, B08/C03)
     * and the booking cutoff (23:59 local port time, B01a/C03). The
     * free-cancellation period is deliberately NOT duplicated here — it
     * already lives on boat_types.cancellation_time (see Catalog module).
     */
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('platform_settings')->insert([
            ['key' => 'seat_hold_minutes', 'value' => json_encode(15), 'updated_at' => now()],
            ['key' => 'booking_cutoff_time', 'value' => json_encode('23:59'), 'updated_at' => now()],
            ['key' => 'booking_cutoff_timezone', 'value' => json_encode('Europe/Rome'), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
    }
};
```

**Why:** "places are held for 15 minutes during payment" and "the booking cutoff and all trip times use the local
time of the departure port (Italian time, Europe/Rome, for the boats in this phase)" are both listed as
**assumption defaults that Claudius Kleinfelder can request changed** (C03) — so they need to be configuration,
not hard-coded constants, even though nothing elsewhere models them.
**Doc reference:** B01a (booking cutoff), B08 (seat hold), C03 (implementation defaults).
**Alignment:** kept intentionally small — only the two values with no existing column — rather than becoming a
catch-all settings table. `key` as the primary key (not an auto-increment id) keeps lookups simple
(`platform_settings::find('seat_hold_minutes')`-style).

### New — `2026_12_07_000020_create_admin_action_logs_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lean action log covering the whole Phase 1 administration surface:
     * booking/cancellation/refund actions (9.2, 9.3), availability and
     * departure changes (9.4), and settings changes (9.5) — each must be
     * "recorded with the administrator and time". subject_type/subject_id
     * are kept as plain strings rather than Eloquent's integer-only
     * morphs, since one log also needs to reference platform_settings,
     * whose primary key is a string.
     */
    public function up(): void
    {
        Schema::create('admin_action_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users');
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->string('subject_id')->nullable();
            $table->json('changes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['subject_type', 'subject_id']);
            $table->index('admin_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_action_logs');
    }
};
```

**Why:** every one of these is a distinct, explicit requirement: "Each change is recorded with the administrator
and time" (9.4, availability adjustments), "Record each settings change with the administrator and time" (9.5),
"Record administrator actions on bookings, refunds, availability, departures and settings with user and time"
(11.3). There is currently no logging table anywhere in the schema.
**Doc reference:** 9.4, 9.5, 11.3.
**Alignment:** one shared table rather than a bespoke log per action type, since the requirement is the same shape
in every section it appears (admin + action + subject + time). This is a deliberately lean version of the fuller
polymorphic `audit_logs` design the broader marketplace plan drafted — see "Next-phase extension points".

### New — `2026_12_07_000030_create_gdpr_requests_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * GDPR export/deletion requests (11.3). Keyed by the requester's
     * email rather than a user_id, since guests have no accounts in
     * Phase 1 (Section 5) — a request can optionally be tied to the
     * booking it concerns.
     */
    public function up(): void
    {
        Schema::create('gdpr_requests', function (Blueprint $table) {
            $table->id();
            $table->string('requester_email');
            $table->foreignId('boat_booking_id')->nullable()->constrained('boat_bookings')->nullOnDelete();
            $table->enum('type', ['export', 'deletion']);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->string('file_path')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gdpr_requests');
    }
};
```

**Why:** "Provide core consent handling and the agreed handling of data export and deletion requests" (11.3).
**Doc reference:** 11.3, 11.5.
**Alignment:** pairs with the `booking_contact_details` soft-delete added above — a deletion request can mark that
record deleted and log the request here.

---

## Applying these

1. Create the new module folder first: `app/Modules/Core/Database/Migrations/`.
2. Confirm each module (including the new `Core` one) registers its `Database/Migrations` path via
   `loadMigrationsFrom()` in its service provider, same as the existing modules.
3. Drop each file above into its listed path, in the order given: Provider → Boat → Trip → Catalog (no files) →
   Booking → Payments → Core/Admin — later ones depend on columns/tables the earlier ones add.
4. Run `php artisan migrate`.
5. Run `vendor/bin/pint --dirty --format agent` afterward per the project's formatting convention.
6. Seed/load the three boats, their offers, operators and departures per Section 6 of the requirements document —
   this is data loading, not a migration.

---

## Next-phase extension points

The requirements document is explicit that "the data model is designed so that provider registration, the Owner
Cockpit, Stripe Connect payouts and the other marketplace functions can be added in later phases without
rebuilding the booking foundation" (Purpose and scope baseline). Nothing below needs to be built now; it's kept
here as a map from each deferred feature to where its full table design already exists, so a later phase can pick
it up instead of re-deriving it:

| Deferred feature                                                                                                                        | Where it's already designed                                                                                                                                               | What Phase 1 already prepared for it                                                                                                                                                        |
| --------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Provider self-registration, commercial onboarding, `provider_user` pivot, documents, approval workflow                                  | `docs/migration-plan-phase1.md` §2 (`providers` commercial fields, `provider_documents`, `provider_registration_drafts`, `provider_prefill_imports`)                      | `providers` already has `contact_person`/`email`/`mobile_number`; the later migration only needs to _add_ columns, not restructure the table                                                |
| Stripe Connect split payouts (full payment model, Section 10 optional add-on)                                                           | `docs/migration-plan-phase1.md` §3 (`payment_commission_snapshots`) plus `providers.stripe_account_id`/`stripe_account_status`                                            | `payments`/`refunds`/`boat_bookings` already carry `currency`; `boat_bookings` already snapshots the deposit rule, so a payout snapshot table can sit alongside it without altering history |
| Apple/Google Wallet passes (Section 10 optional add-on)                                                                                 | `docs/migration-plan-phase1.md` §3 (`add_wallet_fields_to_tickets_table`)                                                                                                 | `tickets` already exists with `secure_token_hash`/`qr_data`/`pdf_path`; wallet columns are a pure addition                                                                                  |
| Guest accounts, passkeys, saved contact details, vehicle profiles, device management, notification preferences (Section 5, later phase) | `docs/migration-plan-phase1.md` §4 (`guest_profiles`, `vehicle_profiles`, `user_devices`, `notification_preferences`, `sensitive_action_confirmations`)                   | `booking_contact_details` already holds the structured address/consent fields a `guest_profiles` prefill would read from                                                                    |
| Boat Pool (Section 4, Stage 2)                                                                                                          | `docs/migration-plan-phase1.md` §5 (`pool_requests`, `pool_matches`, `pool_credit_ledger`, `pool_notifications`)                                                          | `pool_requests.original_booking_id` can point straight at the existing `boat_bookings`                                                                                                      |
| Owner Cockpit (Section 8, later phase)                                                                                                  | `docs/migration-plan-phase1.md` §6 (`harbor_board_entries`, `message_templates`, `booking_messages`, `review_syncs`, `ics_feed_subscriptions`, `occupancy_boost_windows`) | All reference `boats`/`providers`/`boat_bookings` as already shaped                                                                                                                         |
| Full Master Admin, impersonation, moderation, price-import aliases, support inbox (Section 10, later phase)                             | `docs/migration-plan-phase1.md` §7                                                                                                                                        | `admin_action_logs` here can be widened into the fuller polymorphic `audit_logs` design in that plan rather than replaced                                                                   |
| Roles/permissions, multi-role workspace selection (needed once Owner Cockpit/B2B/Provider logins exist)                                 | `docs/migration-plan-phase1.md` §1 (`roles`, `permissions`, `permission_role`, `role_user`, `user_workspaces`)                                                            | Phase 1 deliberately keeps `users` to CK administrators only, so this can be introduced later without migrating existing booking data                                                       |
| AI-assisted features (price import, occupancy extraction, etc.)                                                                         | `docs/migration-plan-phase1.md` §8 (`ai_jobs`, `feedback_classifications`)                                                                                                | n/a — excluded outright in Phase 1 (Section 12)                                                                                                                                             |
| Newsletter/marketing                                                                                                                    | `docs/migration-plan-phase1.md` §9 (`newsletter_subscriptions`)                                                                                                           | `booking_contact_details.newsletter_consent` already captures the opt-in at booking time for later subscription sync                                                                        |
| Camping                                                                                                                                 | `docs/migration-plan-phase1.md` §10                                                                                                                                       | `payments`/`refunds` would still need the polymorphic `payable_type`/`payable_id` change from that plan's §10.6 when this is built, since Phase 1 keeps the direct `boat_booking_id` FK     |
| B2B Travel Agency & Cruise Cockpit (separate Add-on document, not part of this Phase 1)                                                 | `docs/migration-plan-phase1.md` §11                                                                                                                                       | n/a                                                                                                                                                                                         |
