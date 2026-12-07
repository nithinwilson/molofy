# MOLOFY Release 1 — Database Migration Review

**Reviewed against:** `MOLOFY – Release 1 – Proposal.docx` (Scope, Deliverables, Assumptions and Indicative Development Effort)
**Reviewed code:** `database/migrations/` (framework scaffolding) and `app/Modules/{Auth,Boat,Booking,Catalog,Core,Operator,Payments,Provider,Trip}/Database/Migrations/` (domain schema)
**Stack confirmed in repo:** Laravel 13, PostgreSQL (`DB_CONNECTION=pgsql` in `.env`), `spatie/laravel-translatable` for JSON-column i18n, `laravel/fortify`. No `spatie/laravel-permission`, no Cashier/Stripe SDK, no wallet-pass package in `composer.json` yet.

## 1. Summary

The current schema is an early **"Boats core" single-vertical MVP**: a boat/trip/departure/booking/payment happy path with a seat-hold mechanism, plus framework defaults (users, sessions, cache, jobs) and a passkey table. This lines up with the memory note that Release 1 was scoped internally as *"Boats core only"* with Camping/Agriturismo/B2B/Restaurant priced separately — but the proposal's **Section 3 "Core Release 1 Deliverables"** is much broader than Boats, and almost none of that broader surface has corresponding tables yet.

Of the 14 core subsections (3.1–3.14) in the proposal, only two (3.2 "Public Marketplace" partially, and 3.3 "Guest Booking/Payments/Tickets") have meaningful schema today. The rest — provider commercial onboarding, Owner Cockpit, Master Admin, Boat Pool, Camping, B2B cockpit, AI job tracking, GDPR/audit, roles/permissions, notifications — have no migrations at all.

This is expected for a project at this stage, but it means the "indicative development effort" in Section 6 (4,100–4,500 h core, 4,500–5,000 h with pending items) is effort still substantially ahead of the current schema, not behind it. The rest of this report itemizes what exists, what's missing per proposal section, and some structural issues worth fixing before more modules are built on top of the current tables.

## 2. What exists today

| Table | Module | Notes |
|---|---|---|
| `users`, `password_reset_tokens`, `sessions` | framework | Laravel default + `locale`, two-factor columns added later |
| `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` | framework | Standard Laravel queue/cache tables |
| `passkeys` | Auth | WebAuthn credential storage, FK to `users` |
| `providers` | Provider | `id`, `name` (json), `active` only |
| `boats`, `boat_equipment`, `boat_images` | Boat | Core boat listing + equipment pivot + image gallery |
| `boat_types`, `equipment`, `locations`, `experiences`, `passenger_categories` | Catalog | Lookup/reference tables, mostly `id` + `name` (json) |
| `trips`, `departures`, `departure_inventory`, `seat_holds`, `seasons`, `trip_passenger_prices` | Trip | Trip definition, scheduled departures, inventory counters, temporary seat holds, seasonal pricing |
| `trip_operators` | Operator | Pivot of `trips` ↔ `users` (operator = a `user`, not a `provider`) |
| `boat_bookings`, `booking_passenger_categories`, `booking_contact_details`, `tickets` | Booking | Booking header, per-category pax breakdown, guest contact snapshot, QR ticket |
| `payments`, `refunds` | Payments | Simple Stripe payment/refund records keyed to `boat_bookings` |

## 3. Coverage vs. proposal Section 3 (Core Release 1 Deliverables)

| § | Deliverable | Status | Gap |
|---|---|---|---|
| 3.1 | Platform Foundation & Shared Services | **Missing** | No roles/permissions tables (no `spatie/laravel-permission` or equivalent), no audit log, no consent/GDPR export-deletion tables, no multi-domain/locale-routing table. `locale` on `users` and JSON name/description columns cover translation storage, but there's no "translation workflow" (draft/review/publish) table for provider-maintained content. |
| 3.2 | Public Marketplace & Content | **Partial** | Boats/trips/locations/experiences/boat_types exist. No CMS-page table (About/FAQ/Contact/Imprint/Terms), no SEO metadata table (hreflang, canonical, sitemap control), no "nearby tips" table (provider/MOLOFY-managed accommodation/restaurant/bar tips), no reviews table anywhere in the schema. `experiences` has only `id` + `name` — none of the gallery/availability/pricing/inclusions fields the proposal describes for experience pages. |
| 3.3 | Guest Booking, Payments & Tickets | **Partial — strongest area** | Booking/payment/ticket flow is modeled. Missing: no snapshot of **commission** at booking time (only `total_amount`/`online_deposit`/`balance_to_pay` — proposal 3.3/3.9 explicitly requires storing price **and commission** so later config changes don't alter historical records); no cancellation/refund-*reason* or date-change-request table (only a bare `canceled_date` + `status` enum); no Apple/Google Wallet pass fields on `tickets` (just `qr_data`/`pdf_path`); no Stripe Connect account reference on `providers`/`boats` for split payouts. |
| 3.4 | Passwordless Guest Account | **Partial** | `passkeys` + magic-link-capable `users`/Fortify exist. No guest "saved contact details" or "vehicle profile" table (needed for Camping compatibility checks in 4.1/3.12), no device-management table beyond `passkeys` itself, no multi-role "workspace selection" table (nothing links a `user` to more than one role/provider/operator context), no notification-preferences table. |
| 3.5 | Boat Pool | **Missing** | No tables at all for Pool requests, matching, anonymized provider view, locking, or the EUR 5 credit/debit ledger. This is a named, detailed Release-1 feature in the proposal with no schema footprint yet. |
| 3.6 | Provider and Partner Registration | **Minimal** | `providers` has only `name` (json) + `active`. None of: commercial/tax data, country-specific fields, seller-reporting data, URL-prefill staging data, category-specific registration (Travel Agency/Cruise/Camping/Agriturismo), draft/auto-save state for long forms. There's also no `provider_user` pivot — unclear how a `user` is associated with a `provider` today (the only operator linkage, `trip_operators`, points `users` directly, bypassing `providers` entirely). |
| 3.7 | Owner Cockpit | **Missing** | No KPI/revenue/occupancy aggregation tables, no pricing-engine/AI-price-import tables, no Harbor Board, crew-assignment, or quota tables, no message-template table, no review-sync table, no security/devices/audit-history tables for the cockpit. |
| 3.8 | Newsletter and Marketing | **Missing** | No subscription/opt-in/consent-audit tables. |
| 3.9 | Finance, Reporting and Commercial | **Missing** | No reconciliation/commission-reporting tables beyond the raw `payments`/`refunds` rows; no "booking-level commercial snapshot" table (see 3.3 gap above — this is the same requirement). |
| 3.10 | MOLOFY Master Admin | **Missing** | No admin-impersonation/logging table, no content-moderation table, no price-import alias dictionary. |
| 3.11 | Core AI-Assisted Features | **Missing** | No job-tracking table for price import / occupancy extraction / listing prefill / feedback classification (proposal explicitly calls for "shared AI job handling, validation, retries" — this needs its own table(s), e.g. `ai_jobs` with type/status/payload/result/reviewed_at). |
| 3.12 | Camping | **Missing** | No pitch/inventory/vehicle-profile/campsite-plan tables. |
| 3.13 | B2B Travel Agency & Cruise Cockpit | **Missing** | No partner/offer/settlement tables. |
| 3.14 | Hardening and Release Prep | N/A for migrations | — |

## 4. Coverage vs. proposal Section 4 (Features Pending Clarification)

None of 4.1 (Agriturismo), 4.2 (Booking.com), 4.3 (Restaurant Reservation), or 4.4 (FAQ/AI Chat) have any schema yet — consistent with these being explicitly unscoped/provisional in the proposal itself, so this is expected rather than a gap to flag urgently.

## 5. Structural / quality observations on the existing migrations

These are worth addressing while the schema is still small, before more modules build on top of it:

1. **Inconsistent decimal precision for money.** `boats.base_price`, `boats.deposit` use `decimal(10,2)`, while `boat_bookings.total_amount/online_deposit/balance_to_pay`, `booking_passenger_categories.booking_amount/refund_amount`, `payments.amount`, `refunds.amount`, and `trip_passenger_prices.price` all use `decimal(10,3)`. Pick one precision for currency amounts (2 is standard for EUR; 3 is unusual unless a sub-cent unit is intentional) and apply it uniformly.
2. **No currency column outside `boats`.** `base_price`/`currency` live on `boats`, but `boat_bookings`, `payments`, and `trip_passenger_prices` store amounts with no currency column of their own. For a 5-language, multi-market marketplace this should be captured per transaction, not inferred transitively through the boat.
3. **No commercial snapshot at booking time.** The proposal is explicit (3.3, 3.9) that price, commission, and payment values used at booking time must be stored so later configuration changes don't alter historical records. Today `boat_bookings` stores `total_amount`/`online_deposit`/`balance_to_pay` but no commission/fee amount or rate, and `boats.deposit` is ambiguously commented as "Deposit or commission percentage" in one column — these should be split into explicit `commission_rate`, `commission_amount`, `deposit_rate`, `deposit_amount` style fields, snapshotted onto the booking.
4. **No soft deletes / GDPR deletion support.** The proposal requires GDPR export/deletion workflows (3.1). None of the domain tables use `softDeletes()` or an equivalent deletion/anonymization mechanism, including on `users`, `booking_contact_details` (which holds PII directly).
5. **`providers` table is effectively a stub.** It has no link to `users` (no `provider_user` pivot), no commercial/tax fields, and no approval-state tracking, despite `boats.provider_id` already depending on it and the proposal describing a fairly detailed registration flow (3.6).
6. **`trip_operators` links `users` directly, bypassing `providers`.** This creates two different, inconsistent ways an "operator" relates to the domain (`providers` for boats, raw `users` for trip assignment), which will need reconciling once role/permission modeling is introduced.
7. **No roles/permissions tables.** Given the proposal's emphasis on multi-role workspace selection, Boat Pool anonymized views, and distinct Master Admin / Owner Cockpit / Operator permission sets, there's no `spatie/laravel-permission` (or hand-rolled roles/permissions schema) yet — this is foundational and will touch most other tables once added (commonly via polymorphic model-has-roles tables).
8. **`tickets.qr_data`/`pdf_path` have no wallet-pass fields.** Apple Wallet / Google Wallet pass support (3.3) typically needs a serial number, pass-type identifier, and update tag/token for push updates — none present.
9. **`seat_holds.session_token` has no unique index**, despite being the mechanism preventing double-booking during checkout; a race condition could allow two holds to reference the same session if not enforced at the DB level.
10. **No audit logging table anywhere** (3.1, 3.7, 3.10 all call for audit history/logging in different contexts) — worth introducing one shared, polymorphic `audit_logs` table early rather than per-module ad hoc logging.
11. **JSON-column translatable fields look consistent** (`name`, `description`, `title` etc. stored as `json` via `spatie/laravel-translatable`), which is a sound fit for the proposal's 5-language requirement — no issue here, just confirming this part is on the right track.

## 6. Suggested next steps

1. Before building further Boat/Trip schema, add: `provider_user` pivot, roles/permissions tables, and a shared `audit_logs` table — these are cross-cutting and will be painful to retrofit later.
2. Resolve the money-precision inconsistency and add currency + commission-snapshot columns to `boat_bookings`/`payments` before more booking logic is built on top.
3. Treat Boat Pool (3.5) as needing its own migration set soon — it's core Release 1 scope per the proposal, not a "pending clarification" item, and currently has zero schema.
4. Plan a dedicated `ai_jobs` (or similar) table before implementing any of the Section 3.11 AI-assisted features, since all four of them share the "job handling, validation, retries" requirement.
5. Decide whether Camping (3.12) and the B2B cockpit (3.13) get their own modules now or after Boats core stabilizes — right now there is no partial schema for either, so this is a clean-slate decision rather than a migration gap to patch.

---
*This report reflects the migration files in the repository as of this review; it does not reflect any in-progress model/controller code, pending branches, or verbal scope decisions not yet captured in the proposal document.*
