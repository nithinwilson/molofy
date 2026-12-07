# MOLOFY Release 1 — Migration Plan

**Purpose:** This is a build-ready migration spec that closes the gaps identified in `docs/db-migration-review.md` against the Release 1 proposal (Section 3, Core Release 1 Deliverables). It lists every migration needed — both **new tables** for modules that currently have no schema, and **alterations** to existing tables — organized by module, following the `app/Modules/<Name>/Database/Migrations` convention already used in the repo.

Existing migrations are **not edited in place** (they may already be applied in dev/staging); every change to an existing table is expressed as a new, additive migration, as Laravel convention requires.

Each entry gives: proposed filename, table, columns, keys/indexes, and the proposal section it satisfies. Column types assume PostgreSQL via the existing `pgsql` connection.

---

## 0. Sequencing

Build in this order — later modules depend on earlier ones (roles/permissions and the provider–user link touch almost everything downstream):

1. Core / Platform (0.1)
2. Provider & Partner Registration (0.2)
3. Boat/Booking/Payments revisions (0.3)
4. Guest Account (0.4)
5. Boat Pool (0.5)
6. Owner Cockpit (0.6)
7. Master Admin (0.7)
8. AI-Assisted Features (0.8)
9. Newsletter/Marketing (0.9)
10. Camping (0.10)
11. B2B Travel Agency & Cruise Cockpit (0.11)

---

## 1. Core / Platform Module — `app/Modules/Core/Database/Migrations`

Proposal §3.1.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 1.1 | `..._create_roles_table.php` | `roles` | `id`, `name` (string, unique), `guard_name` | Or adopt `spatie/laravel-permission` and let its migration generate `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`. **Recommended** over hand-rolling, given multi-role workspace selection (3.4) and distinct Master Admin / Owner Cockpit / Operator permission sets (3.7/3.10). |
| 1.2 | `..._create_user_workspaces_table.php` | `user_workspaces` | `id`, `user_id` FK→users, `workspace_type` enum(`guest`,`provider`,`operator`,`admin`,`b2b_partner`), `workspace_id` (nullable, polymorphic target e.g. `providers.id`), `is_default` bool | Backs "role/workspace selection where a user has more than one role" (3.1, 3.4). |
| 1.3 | `..._create_audit_logs_table.php` | `audit_logs` | `id`, `actor_id` FK→users (nullable, for system actions), `action` string, `auditable_type`/`auditable_id` (polymorphic), `changes` jsonb, `ip_address`, `user_agent`, `created_at` | Single shared log table, used by 3.1 (audit logging), 3.7 (cockpit audit history), 3.10 (impersonation logging). Index on `(auditable_type, auditable_id)` and `actor_id`. |
| 1.4 | `..._create_consent_records_table.php` | `consent_records` | `id`, `user_id` FK→users, `consent_type` string (`terms`,`privacy`,`newsletter`,`cookies`), `version`, `granted_at`, `revoked_at` nullable, `ip_address` | GDPR consent trail (3.1); also referenced by Newsletter double opt-in (3.8). |
| 1.5 | `..._create_gdpr_requests_table.php` | `gdpr_requests` | `id`, `user_id` FK→users, `type` enum(`export`,`deletion`), `status` enum(`pending`,`processing`,`completed`,`failed`), `requested_at`, `completed_at` nullable, `file_path` nullable | Tracks export/deletion workflow (3.1). |
| 1.6 | `..._add_soft_deletes_to_users_and_pii_tables.php` | alters `users`, `booking_contact_details` | add `deleted_at` | Needed for GDPR deletion to be reversible/auditable rather than a hard delete. |
| 1.7 | `..._create_domains_table.php` | `domains` | `id`, `locale` string(5), `hostname` string unique, `is_primary` bool | Backs "multi-domain authentication/session handling for localized MOLOFY domains" (3.1). |
| 1.8 | `..._create_content_translation_reviews_table.php` | `content_translation_reviews` | `id`, `translatable_type`/`translatable_id` (polymorphic), `locale`, `status` enum(`draft`,`in_review`,`published`), `reviewed_by` FK→users nullable, `reviewed_at` nullable | Supports the provider-content "translation workflow" (draft/review/publish) called out in 3.1, layered on top of the existing `spatie/laravel-translatable` JSON columns. |

---

## 2. Provider Module — `app/Modules/Provider/Database/Migrations`

Proposal §3.6. Alters the existing stub `providers` table and adds registration/commercial schema.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 2.1 | `..._add_commercial_fields_to_providers_table.php` | alters `providers` | `legal_name`, `country` (char 2), `vat_number` nullable, `tax_id` nullable, `iban` nullable (encrypted cast), `bic` nullable, `stripe_account_id` nullable, `stripe_account_status` string nullable, `approval_status` enum(`pending`,`approved`,`rejected`) default `pending`, `verified_badge` bool default false, `category` enum(`boat`,`travel_agency`,`cruise`,`camping`,`agriturismo`) | `stripe_account_id` is required before Stripe Connect payouts can work at all (currently absent anywhere in schema). `verified_badge` / evidence fields are flagged provisional per proposal §8.1 ("Provider verification" open question) — add the column now, gate the badge logic behind the answer. |
| 2.2 | `..._create_provider_user_table.php` | `provider_user` | `provider_id` FK→providers, `user_id` FK→users, `role` enum(`owner`,`staff`), composite PK | Closes the gap noted in the review: nothing currently links a `user` to a `provider`. `trip_operators` should eventually read through this instead of pointing at `users` directly. |
| 2.3 | `..._create_provider_documents_table.php` | `provider_documents` | `id`, `provider_id` FK→providers, `type` enum(`license`,`insurance`,`tax_cert`,`other`), `file_path`, `status` enum(`pending`,`approved`,`rejected`), `uploaded_at` | Licence/insurance evidence for the Verified badge (open question in proposal §8.1); build the table now, wire up the rule once confirmed. |
| 2.4 | `..._create_provider_registration_drafts_table.php` | `provider_registration_drafts` | `id`, `user_id` FK→users nullable, `category`, `payload` jsonb, `last_saved_at` | Draft/auto-save protection for long registration forms (3.6). |
| 2.5 | `..._create_provider_prefill_imports_table.php` | `provider_prefill_imports` | `id`, `provider_id` FK→providers nullable, `source_url`, `raw_payload` jsonb, `status` enum(`pending_review`,`applied`,`rejected`), `reviewed_by` FK→users nullable | URL-based prefill with mandatory review (3.6, 3.11). |

---

## 3. Boat / Booking / Payments revisions

Proposal §3.3, §3.9, review items 1–3, 8–9.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 3.1 | `..._normalize_money_precision.php` | alters `boats`, `boat_bookings`, `booking_passenger_categories`, `payments`, `refunds`, `trip_passenger_prices` | change all money columns to one consistent `decimal(12,2)` | Resolves the `(10,2)` vs `(10,3)` inconsistency flagged in the review. |
| 3.2 | `..._add_currency_to_money_tables.php` | alters `boat_bookings`, `payments`, `refunds`, `trip_passenger_prices` | add `currency` char(3) default `EUR` | Currency currently only lives on `boats`; proposal is explicit about per-transaction currency for a multi-market product. |
| 3.3 | `..._add_commercial_snapshot_to_boat_bookings_table.php` | alters `boat_bookings` | `commission_rate` decimal(6,4) nullable, `commission_amount` decimal(12,2), `deposit_rate` decimal(6,4) nullable, `provider_payout_amount` decimal(12,2) | Directly implements the proposal's requirement to "store the price, commission and payment values used at booking time so later configuration changes do not alter historical records" (3.3, 3.9). Replaces the ambiguous use of `boats.deposit` as both amount and percentage. |
| 3.4 | `..._split_boats_deposit_column.php` | alters `boats` | rename `deposit` → `commission_rate` decimal(6,4); add `deposit_rate` decimal(6,4) | Removes the dual-purpose column flagged in the review. |
| 3.5 | `..._create_booking_cancellations_table.php` | `booking_cancellations` | `id`, `boat_booking_id` FK→boat_bookings, `type` enum(`cancellation`,`date_change_request`), `reason`, `requested_by` FK→users, `status` enum(`pending`,`approved`,`rejected`), `resolved_at` nullable | Covers "cancellation/refund handling and guest date-change requests" (3.3) — today only a bare `canceled_date` exists. |
| 3.6 | `..._add_wallet_fields_to_tickets_table.php` | alters `tickets` | `wallet_pass_serial` string nullable unique, `wallet_pass_type_id` string nullable, `wallet_update_tag` string nullable | Apple Wallet / Google Wallet pass support (3.3); needed for push updates to issued passes. |
| 3.7 | `..._add_unique_index_to_seat_holds_session_token.php` | alters `seat_holds` | unique index on `session_token` | Closes the race-condition risk flagged in the review. |
| 3.8 | `..._create_payment_commission_snapshots_table.php` | `payment_commission_snapshots` | `id`, `payment_id` FK→payments, `provider_id` FK→providers, `commission_amount`, `net_payout_amount`, `created_at` | Feeds the finance/reconciliation reporting in §3.9 without recomputing commission retroactively from current config. |

---

## 4. Guest Account Module — `app/Modules/Auth/Database/Migrations` (extends existing Auth module)

Proposal §3.4.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 4.1 | `..._create_guest_profiles_table.php` | `guest_profiles` | `id`, `user_id` FK→users unique, `saved_first_name`, `saved_last_name`, `saved_phone`, `saved_address` jsonb | "Saved contact details" (3.4), reusable to prefill `booking_contact_details` instead of re-entering per booking. |
| 4.2 | `..._create_vehicle_profiles_table.php` | `vehicle_profiles` | `id`, `user_id` FK→users, `type`, `length_cm`, `width_cm`, `height_cm`, `plate_number` nullable | "Vehicle profile for Camping compatibility checks" (3.4); shared by Camping module (3.12/4.1). |
| 4.3 | `..._create_user_devices_table.php` | `user_devices` | `id`, `user_id` FK→users, `device_name`, `last_seen_at`, `last_ip`, `revoked_at` nullable | Device management distinct from the WebAuthn `passkeys` table itself — lets a user see/revoke sessions by device. |
| 4.4 | `..._create_notification_preferences_table.php` | `notification_preferences` | `id`, `user_id` FK→users, `channel` enum(`email`,`sms`,`push`), `category` string, `enabled` bool default true | "Notification preferences" (3.4). |
| 4.5 | `..._create_sensitive_action_confirmations_table.php` | `sensitive_action_confirmations` | `id`, `user_id` FK→users, `action`, `confirmed_via` enum(`passkey`,`magic_link`,`otp`), `confirmed_at` | "Stronger confirmation for sensitive actions" (3.4). |

---

## 5. Boat Pool Module — new `app/Modules/Pool/Database/Migrations`

Proposal §3.5. Currently zero schema; this is named Release 1 scope, not a "pending clarification" item, so it's sequenced ahead of Camping/B2B.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 5.1 | `..._create_pool_requests_table.php` | `pool_requests` | `id`, `user_id` FK→users, `original_booking_id` FK→boat_bookings nullable (set when a provider moves an existing booking into the Pool), `preferred_dates` jsonb, `group_size` int, `budget` decimal(10,2) nullable, `start_area_location_id` FK→locations nullable, `language_preference` string nullable, `max_guests` int default 12, `status` enum(`open`,`matched`,`expired`,`cancelled`), `created_at` | Covers guest-submitted requests and provider-initiated transfers (overbooking/illness/weather) in one table, distinguished by whether `original_booking_id` is set. |
| 5.2 | `..._create_pool_matches_table.php` | `pool_matches` | `id`, `pool_request_id` FK→pool_requests, `boat_id` FK→boats, `provider_id` FK→providers, `locked_at` nullable, `locked_by` FK→users nullable, `status` enum(`offered`,`accepted`,`declined`,`expired`) | Anonymized provider view + locking so two providers can't claim the same request simultaneously — enforce via a unique partial index on `(pool_request_id)` where `status = 'accepted'`. |
| 5.3 | `..._create_pool_credit_ledger_table.php` | `pool_credit_ledger` | `id`, `provider_id` FK→providers, `pool_request_id` FK→pool_requests, `amount` decimal(10,2) (±EUR 5/guest), `type` enum(`credit`,`debit`), `created_at` | Internal EUR 5 per-person provider credit/debit handling (3.5). Exact allocation/offset rules are still open per proposal §8.1 — schema is deliberately generic (signed amount + type) so the rule can be finalized without a migration. |
| 5.4 | `..._create_pool_notifications_table.php` | `pool_notifications` | `id`, `pool_request_id` FK→pool_requests, `provider_id` FK→providers nullable, `user_id` FK→users nullable, `type`, `sent_at` | Pool-specific notification log, separate from `notification_preferences` (which is a settings table, not a log). |

---

## 6. Owner Cockpit Module — new `app/Modules/Cockpit/Database/Migrations`

Proposal §3.7.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 6.1 | `..._create_harbor_board_entries_table.php` | `harbor_board_entries` | `id`, `boat_id` FK→boats, `date`, `crew_user_id` FK→users nullable, `quota` int nullable, `notes` text nullable | Central provider availability tool (3.7, and an open question in §8.1 about whether a second calendar is needed). |
| 6.2 | `..._create_message_templates_table.php` | `message_templates` | `id`, `provider_id` FK→providers, `name`, `channel` enum(`email`,`chat`,`sms`), `body` jsonb (per-locale), `is_automated` bool | Automated/manual guest-message templates (3.7). |
| 6.3 | `..._create_booking_messages_table.php` | `booking_messages` | `id`, `boat_booking_id` FK→boat_bookings, `sender_id` FK→users, `body` text, `sent_at` | Guest↔provider chat thread per booking (3.7). |
| 6.4 | `..._create_review_syncs_table.php` | `review_syncs` | `id`, `provider_id` FK→providers, `source` enum(`molofy`,`google`), `external_review_id` nullable, `rating`, `body` text nullable, `synced_at` nullable | MOLOFY reviews + provider-triggered Google review sync "where access allows it" (3.7); also fills the reviews gap noted against §3.2 experience pages. |
| 6.5 | `..._create_ics_feed_subscriptions_table.php` | `ics_feed_subscriptions` | `id`, `boat_id` FK→boats, `token` unique, `last_generated_at` nullable | One-way ICS feed/subscription (3.7). Proposal explicitly excludes two-way Google Calendar write-back — no table needed for that. |
| 6.6 | `..._create_occupancy_boost_windows_table.php` | `occupancy_boost_windows` | `id`, `boat_id` FK→boats, `starts_at`, `ends_at`, `boost_type` | Last-minute/boost management (3.7); also referenced from Master Admin (3.10). |

---

## 7. Master Admin Module — new `app/Modules/Admin/Database/Migrations`

Proposal §3.10.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 7.1 | `..._create_impersonation_sessions_table.php` | `impersonation_sessions` | `id`, `admin_user_id` FK→users, `target_user_id` FK→users, `started_at`, `ended_at` nullable, `reason` nullable | Secure support impersonation with logging (3.10); pairs with `audit_logs` (1.3) for the action trail. |
| 7.2 | `..._create_moderation_flags_table.php` | `moderation_flags` | `id`, `moderatable_type`/`moderatable_id` (polymorphic), `flagged_by` FK→users nullable, `reason`, `status` enum(`open`,`resolved`,`dismissed`) | Content/review moderation (3.10). |
| 7.3 | `..._create_price_import_aliases_table.php` | `price_import_aliases` | `id`, `provider_id` FK→providers, `external_label`, `mapped_passenger_category_id` FK→passenger_categories nullable, `mapped_boat_type_id` FK→boat_types nullable | Price-import alias dictionary (3.10), used to normalize provider-supplied terms during AI price import (3.11). |
| 7.4 | `..._create_support_inbox_messages_table.php` | `support_inbox_messages` | `id`, `from_user_id` FK→users nullable, `subject`, `body` text, `status` enum(`open`,`in_progress`,`closed`), `assigned_to` FK→users nullable | Support inbox (3.10). |

---

## 8. AI-Assisted Features — new `app/Modules/Ai/Database/Migrations`

Proposal §3.11. A single generic job table covers all four features, since the proposal describes them as sharing one job-handling/validation/retry mechanism.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 8.1 | `..._create_ai_jobs_table.php` | `ai_jobs` | `id`, `type` enum(`price_import`,`occupancy_extraction`,`listing_prefill`,`feedback_classification`,`campsite_map_digitisation`), `subject_type`/`subject_id` (polymorphic — boat, provider, campsite, etc.), `input_payload` jsonb, `status` enum(`queued`,`processing`,`needs_review`,`approved`,`rejected`,`failed`), `result_payload` jsonb nullable, `reviewed_by` FK→users nullable, `reviewed_at` nullable, `retry_count` int default 0, `error` text nullable | Every AI feature in the proposal (price import, occupancy extraction, listing prefill, feedback classification, campsite-map digitisation) requires provider/operator review before data is applied — modeling one job table with a `needs_review` gate state enforces that consistently instead of per-feature ad hoc logic. |
| 8.2 | `..._create_feedback_classifications_table.php` | `feedback_classifications` | `id`, `ai_job_id` FK→ai_jobs, `category`, `severity` enum(`low`,`medium`,`high`), `voice_transcript` text nullable | Feedback/support classification detail (3.11); `voice_transcript` reserved for "voice transcription can be added if approved." |

---

## 9. Newsletter / Marketing — new `app/Modules/Marketing/Database/Migrations`

Proposal §3.8.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 9.1 | `..._create_newsletter_subscriptions_table.php` | `newsletter_subscriptions` | `id`, `email` unique, `user_id` FK→users nullable, `status` enum(`pending_confirmation`,`subscribed`,`unsubscribed`), `confirmed_at` nullable, `unsubscribed_at` nullable, `preferences` jsonb | Double opt-in state machine + preferences (3.8); consent trail itself lives in the shared `consent_records` table (1.4). |

---

## 10. Camping Module — new `app/Modules/Camping/Database/Migrations`

Proposal §3.12 (core) — §4.1 (Agriturismo) deliberately excluded here since it's still pending clarification, not Release-1 core.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 10.1 | `..._create_campsites_table.php` | `campsites` | `id`, `provider_id` FK→providers, `name` jsonb, `location_id` FK→locations, `status` bool default true | |
| 10.2 | `..._create_pitch_types_table.php` | `pitch_types` | `id`, `campsite_id` FK→campsites, `name` jsonb, `max_vehicle_length_cm` nullable, `has_power` bool, `has_water` bool | |
| 10.3 | `..._create_pitches_table.php` | `pitches` | `id`, `campsite_id` FK→campsites, `pitch_type_id` FK→pitch_types, `code` string, `map_position` jsonb (x/y or geojson) | Individual mapped pitch, feeding the digitised campsite plan. |
| 10.4 | `..._create_pitch_availability_table.php` | `pitch_availability` | `id`, `pitch_id` FK→pitches, `date`, `status` enum(`available`,`held`,`booked`,`blocked`) | Live pitch availability + temporary hold, mirroring the `seat_holds` pattern used for boats (90-second configurable default per the proposal's working assumption). |
| 10.5 | `..._create_camping_bookings_table.php` | `camping_bookings` | `id`, `booking_number` unique, `pitch_id` FK→pitches, `vehicle_profile_id` FK→vehicle_profiles nullable, `check_in_date`, `check_out_date`, `status` enum(`pending`,`confirmed`,`cancelled`), `total_amount`, `currency`, `deposit_amount` | Mirrors `boat_bookings` structure for consistency; Stripe deposit flow reuses the existing `payments` table via a polymorphic `payable` relation (see 10.6). |
| 10.6 | `..._make_payments_polymorphic.php` | alters `payments` | add `payable_type`, `payable_id`; migrate existing `boat_booking_id` data into the polymorphic pair; drop `boat_booking_id` FK (keep column temporarily for backfill, drop in a follow-up migration) | Lets `payments`/`refunds` serve both `boat_bookings` and `camping_bookings` (and later `b2b_bookings`) without duplicating payment schema per module. |
| 10.7 | `..._create_campsite_plan_versions_table.php` | `campsite_plan_versions` | `id`, `campsite_id` FK→campsites, `version`, `source_ai_job_id` FK→ai_jobs nullable, `status` enum(`draft`,`published`), `published_at` nullable | AI-assisted pitch suggestions with operator review, versioning, publishing (3.12). |

---

## 11. B2B Travel Agency & Cruise Cockpit — new `app/Modules/B2B/Database/Migrations`

Proposal §3.13.

| # | Migration | Table | Key columns | Notes |
|---|---|---|---|---|
| 11.1 | `..._create_b2b_partners_table.php` | `b2b_partners` | `id`, `provider_id` FK→providers nullable (if a partner is also a MOLOFY provider), `legal_name`, `net_price_tier`, `sepa_mandate_reference` nullable, `settlement_model` enum(`sepa_direct_debit`,`net_settlement`) default `sepa_direct_debit` | `settlement_model` left generic since the final B2B settlement model is an open question (proposal §8.1); current estimate assumes SEPA. |
| 11.2 | `..._create_b2b_offers_table.php` | `b2b_offers` | `id`, `b2b_partner_id` FK→b2b_partners, `status` enum(`draft`,`sent`,`accepted`,`expired`), `net_total`, `margin_total`, `end_customer_total`, `currency`, `pdf_path` nullable, `expires_at` nullable | Bespoke offer with draft/sent/accepted/expired states and localized PDF output (3.13). |
| 11.3 | `..._create_b2b_offer_items_table.php` | `b2b_offer_items` | `id`, `b2b_offer_id` FK→b2b_offers, `trip_id` FK→trips nullable, `departure_id` FK→departures nullable, `net_price`, `margin`, `end_customer_price` | One or more separate experiences per offer (3.13). |
| 11.4 | `..._create_b2b_bookings_table.php` | `b2b_bookings` | `id`, `booking_number` unique, `b2b_offer_id` FK→b2b_offers nullable, `b2b_partner_id` FK→b2b_partners, `status` enum(`pending`,`confirmed`,`cancelled`), `self_service_cancellable` bool default true | B2B booking management + eligible self-service cancellation (3.13); payments route through the polymorphic `payments` table (10.6). |
| 11.5 | `..._create_b2b_statements_table.php` | `b2b_statements` | `id`, `b2b_partner_id` FK→b2b_partners, `period_start`, `period_end`, `total_due`, `status` enum(`draft`,`issued`,`settled`), `issued_at` nullable | Monthly settlement statements (3.13). |

---

## 12. Out of scope for this doc

Per proposal §4, Agriturismo booking/operator workspace, Booking.com/accommodation results, Restaurant Reservation, and the FAQ/AI Chat Assistant are explicitly pending clarification, not confirmed Release 1 core — no migrations are proposed for these here. Once scoped, Agriturismo and Restaurant can mostly reuse the Camping module's pitch/availability/booking pattern (swap "pitch" for "room"/"table"), and the FAQ assistant can reuse the `ai_jobs` table (8.1) with a new `type` value plus a small `faq_sources` table for the approved RAG content set.

---

*This plan translates proposal Section 3 into concrete schema; it does not re-derive effort estimates. Cross-check table/column names against any existing model or factory code before implementing, since this was authored from the proposal text and the current migrations only.*
