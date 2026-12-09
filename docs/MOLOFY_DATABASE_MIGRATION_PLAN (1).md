# MOLOFY — Laravel / PostgreSQL database migration plan

Version 1.1 | Implementation specification for Cursor | Phase 1

## 1. Cursor instructions

Inspect the existing repository, composer.json, migrations, models and test conventions first. Use the installed Laravel version and PostgreSQL. Implement migrations, Eloquent models, relationships, factories, seeders and PostgreSQL integration tests. Do not overwrite existing migrations, run migrate:fresh on non-disposable databases, or deploy to production. If tables already exist, write additive migrations and a reviewed backfill/rename plan. Do not build unrelated UI or future service modules. Run migrations and rollback tests against a disposable PostgreSQL database; report changed files and test results. Do not claim tests passed unless run.

## 2. Architecture and scope

Shared business identity: users, providers, provider_types, provider_type_assignments, provider_users, provider_addresses. One provider may have many boats and multiple future login accounts. Operator is the boat-provider role, not a separate entity. Provider membership does not authorize platform administration. Phase 1 has admin login only, crew scan link + PIN, and guest checkout without accounts. Future campsite bookings must not depend on boat booking tables. Use explicit boat_ prefixes for all boat-specific entities, including boat_bookings, boat_booking_items, boat_payments, boat_refunds and boat_departures. No generic bookings table.

The Phase 1 requirements (sections 2.3, 3, 6, 9, 11, 12, C01–C03) govern scope; original slide 35 supports seasonal/month/week/day pricing, but weekly/daily overrides and pricing admin UI are not approved Phase 1 functionality. Boat/experience master data and prices are developer-maintained. Percentage-only deposit UI is the latest requested simplification; preserve schema support for fixed-per-seat deposits from the written requirements, but keep that UI disabled unless confirmed. Keep default boat online allocation as master data even if its admin setting is omitted. Full and partial passenger cancellation are included per the latest user instruction. Allow at most one partial cancellation per booking; subsequent partial cancellation is prohibited. A final full cancellation of all remaining tickets is allowed (terminal closure, not another partial cancellation).

## 3. Conventions

- Unless stated otherwise, each table has bigint identity PK id and created_at, updated_at (timestamptz). Pivot tables use composite PKs. FK columns bigint, NOT NULL unless marked ?. All other fields NOT NULL unless marked ?. Use FK indexes; restrict deletion of referenced business/transaction records; cascade only disposable child content/pivots where safe. Deactivate master records, do not delete historical bookings.
- Money: numeric(12,2), nonnegative, currency char(3) default EUR; use integer cents when integrating Stripe, never floating point. Percent numeric(5,2) in 0..100. Counts integer >=0; quantities >0. Timestamps UTC timestamptz, operational timezone Europe/Rome. Dates are local departure dates. Use text/check constraints for statuses and PHP backed enums, not PostgreSQL native enums.
- Types below: S=varchar(255), T=text, I=integer, B=boolean, J=jsonb, D=date, TS=timestamptz, M=numeric(12,2), P=numeric(5,2), H=varchar(64) token digest, FK=bigint foreign key, UQ=unique. Defaults indicated explicitly. Add timestamp defaults through Laravel conventions. Use explicit FK target for prefixed names. For JSONB translation maps use locale keys de/en/it. Locale varchar(5), default de.

## 4. Migration order and table definitions

### Batch 01 — shared platform identity

1. **users**: reuse Laravel users table if present; first_name S, last_name S, email S UQ (case-insensitive), password S hashed, phone S?, is_platform_admin B default false, preferred_language varchar(5), email_verified_at TS?, is_active B default true, last_login_at TS?, remember_token S?. Preserve existing Laravel auth compatibility (existing name field if needed). Standard password_reset_tokens/sessions as appropriate.
2. **providers**: provider_code S UQ, company_name S, contact_person S, email S, phone S, whatsapp_number S?, website_url S?, preferred_language varchar(5), accepted_payment_methods J default [], status S default active (active/inactive).
3. **provider_types**: code S UQ, name J, is_active B default true.
4. **provider_type_assignments**: provider_id FK providers, provider_type_id FK provider_types; composite PK.
5. **provider_users**: provider_id FK providers, user_id FK users, role S (owner/manager/staff/crew), is_active B default true; UQ(provider_id,user_id). No operator membership seeded for Phase 1.
6. **provider_addresses**: provider_id FK providers, address_type S, address_line_1 S, address_line_2 S?, city S, postal_code S, state S?, country_code char(2), is_primary B default false. Optional business profile data.
7. **boat_provider_scan_access**: provider_id FK providers UQ, scan_token_hash H UQ, scan_token_encrypted T, pin_hash S, is_active B default true, credential_version I default 1, renewed_at TS?, renewed_by FK users?. Token is cryptographically random; encrypted recoverable copy permits resend; PIN hashed, never reversible. Rotation invalidates existing sessions and old link.

### Batch 02 — boat master data

8. **boats**: provider_id FK providers, name S, boat_type S, max_capacity I >0, online_seat_limit I (0..max_capacity), length_meters numeric(8,2)?, width_meters numeric(8,2)?, cabin_count I?, home_port S, general_departure_area S, exact_meeting_point T, meeting_latitude numeric(9,6)?, meeting_longitude numeric(9,6)?, skipper_name S, skipper_phone S, onboard_languages J, skipper_included B?, pets_allowed B?, timezone S default Europe/Rome, is_active B default true.
9. **boat_translations**: boat_id FK boats, locale varchar(5), description T, boat_type_label S, general_departure_area S, meeting_instructions T; UQ(boat_id,locale).
10. **boat_images**: boat_id FK boats, file_path S, alt_text_translations J, is_primary B default false, is_public B default false, sort_order I default 0.
11. **boat_amenities_catalog**: code S UQ, name_translations J, icon S?, is_active B default true.
12. **boat_amenities**: boat_id FK boats, amenity_id FK boat_amenities_catalog; composite PK.
13. **boat_experiences**: boat_id FK boats, internal_code S UQ, slug S UQ, booking_type S default seat_based, duration_minutes I >0, default_departure_time time?, default_return_time time?, min_tickets I default 1, max_tickets I?, is_active B default true, sort_order I default 0. No private-hire booking type.
14. **boat_experience_translations**: experience_id FK boat_experiences, locale varchar(5), title S, short_description T, description T, itinerary T?, included_services T?, what_to_bring T?, participation_requirements T?, practical_arrival_information T?, meta_title S?, meta_description T?; UQ(experience_id,locale).
15. **boat_experience_images**: experience_id FK boat_experiences, file_path S, alt_text_translations J, is_primary B default false, is_public B default false, sort_order I default 0.
    Public responses must exclude boat identity, skipper, exact meeting point and identifying photos until authorized disclosure. Strip image metadata before publication.

### Batch 03 — categories, seasons and pricing

16. **boat_experience_categories**: experience_id FK boat_experiences, code S, name_translations J, min_age I?, max_age I?, consumes_seat B default true, base_price M, is_active B default true, sort_order I default 0; UQ(experience_id,code), age limits valid.
17. **boat_experience_seasons**: experience_id FK boat_experiences, name S, start_date D, end_date D, is_active B default true; start <= end; prevent conflicting active seasons.
18. **boat_category_prices**: experience_category_id FK boat_experience_categories, season_id FK boat_experience_seasons?, period_type S (season/month/week/day), start_date D, end_date D, price M, currency char(3) default EUR; start <= end. A linked season must belong to same experience and contain pricing dates. Prevent overlapping ranges of equal priority for a category (PostgreSQL exclusion constraint with btree_gist if available; otherwise serialized validated writes). Phase 1 only season pricing; use departure's local date. Future priority day > week > month > season > base. Do not provide bookability outside operating season; require valid price coverage.

### Batch 04 — configuration and departures

19. **boat_deposit_settings**: boat_id FK boats?, experience_id FK boat_experiences?, rule_type S default percentage (percentage/fixed_per_seat), percentage P?, fixed_amount M?, effective_from TS, effective_to TS?, updated_by FK users?. CHECK at most one target FK, exactly one value appropriate to rule_type, valid interval. Both targets null = platform default. Experience > boat > default; prevent concurrent active rules for same scope.
20. **boat_cancellation_settings**: free_cancellation_hours I default 24, effective_from TS, effective_to TS?, updated_by FK users?; no overlapping effective intervals.
21. **boat_departure_schedules**: experience_id FK boat_experiences, season_id FK boat_experience_seasons?, days_of_week J, departure_time time, return_time time, default_seat_limit I, valid_from D, valid_to D, is_active B default true. Schedule is optional template; actual departures authoritative.
22. **boat_departures**: experience_id FK boat_experiences, schedule_id FK boat_departure_schedules?, boat_id FK boats (intentional for overlap constraint; enforce same boat as experience), departure_at TS, return_at TS, physical_capacity I >0, seat_limit I >=0, status S default open (open/closed/cancelled), closure_reason T?; return_at > departure_at, seat_limit <= physical_capacity, UQ(experience_id,departure_at). Prevent overlapping noncancelled departures for same boat using exclusion constraint on tstzrange(departure_at,return_at,'[)') or transaction locking boat row. Ensure schedule and season match experience. Default allocation copied from boat/schedule; actual departure is inventory source.

### Batch 05 — booking transaction

23. **boat_bookings**: booking_reference S UQ, departure_id FK boat_departures, customer_user_id FK users? (future only), first_name S, last_name S, email S, mobile_number S, address_line_1 S?, address_line_2 S?, city S?, postal_code S?, country_code char(2)?, referral_source S?, special_requests T?, allergies T?, locale varchar(5), booking_status S default pending_payment (pending_payment/confirmed/partially_cancelled/cancelled/expired/payment_unresolved), total_amount M, deposit_rule_type S, deposit_percentage P?, deposit_fixed_amount M?, deposit_amount M, balance_amount M, currency char(3) default EUR, free_cancel_hours I, free_cancel_until TS, secure_token_hash H UQ, secure_token_encrypted T, confirmed_at TS?, cancelled_at TS?. CHECK deposit+balance=total; these three amounts are immutable original snapshots after confirmation. Derive current active value, remaining balance and refund totals from booking items and cancellation events. Contact fields required/optional subject to approved form. Encrypt sensitive notes where appropriate.
24. **boat_booking_items**: booking_id FK boat_bookings, experience_category_id FK boat_experience_categories, category_name_snapshot S, consumes_seat_snapshot B, quantity I >0, cancelled_quantity I default 0, unit_price M, line_total M, deposit_allocated M; CHECK 0 <= cancelled_quantity <= quantity; UQ(booking_id,experience_category_id), CHECK line_total=quantity*unit_price; category must belong to booked experience. No individual passenger profile. Original quantity, price, line total and allocated deposit are immutable after confirmation; active quantity = quantity - cancelled_quantity. Allocate original deposit to lines and tickets in integer cents with deterministic rounding so allocations sum to original deposit.
25. **boat_booking_holds**: booking_id FK boat_bookings, departure_id FK boat_departures, seat_count I, expires_at TS, status S (active/converted/expired/released), released_at TS?; partial unique index on booking_id WHERE status='active'; indexes on departure_id/status/expires_at. Hold matches booking departure and quantities. Default duration 15 minutes.
26. **boat_booking_consents**: booking_id FK boat_bookings, consent_type S, document_version S, accepted B, accepted_at TS; UQ(booking_id,consent_type,document_version). Required terms/privacy/cancellation acknowledgements separate from optional marketing.
27. **boat_booking_notes**: booking_id FK boat_bookings, user_id FK users, note T.

### Batch 06 — payment, cancellation and refund

28. **boat_payments**: booking_id FK boat_bookings, payment_provider S default stripe, payment_type S default deposit, external_payment_id S?, external_charge_id S?, idempotency_key S UQ, amount M, currency char(3), status S (pending/processing/succeeded/failed/cancelled), failure_reason T?, paid_at TS?; UQ(payment_provider,external_payment_id). Preserve all payment attempts. Do not store card details.
29. **payment_webhook_events** (shared integration infrastructure): payment_provider S, external_event_id S, event_type S, processing_status S (received/processing/processed/failed), received_at TS, processed_at TS?, failure_reason T?; UQ(payment_provider,external_event_id). Associate payment via validated reference in handler; verify Stripe signatures. Do not persist raw sensitive payload unnecessarily.
30. **boat_booking_cancellations**: booking_id FK boat_bookings, cancellation_type S (partial/full), departure_id FK boat_departures, cancelled_by FK users, cancellation_source S (guest/provider/weather/no_show/other), reason T required nonblank, within_free_period B, cancelled_amount M, cancelled_deposit M, cancelled_balance M, refundable_amount M, idempotency_key S UQ, seats_released_at TS; UQ(booking_id,cancellation_type). CHECK cancelled_amount=cancelled_deposit+cancelled_balance and refundable_amount<=cancelled_deposit. Only one partial event and one terminal full event per booking; full is terminal. Cancellation is committed independently of refund success.
31. **boat_booking_cancellation_items**: cancellation_id FK boat_booking_cancellations, booking_item_id FK boat_booking_items, cancelled_quantity I >0, released_seats I, cancelled_amount M, cancelled_deposit M, cancelled_balance M; UQ(cancellation_id,booking_item_id). Validate item belongs to cancellation booking; amounts sum to event totals; release seats only for seat-consuming categories. Full event includes all remaining quantities. Lock booking and items when updating quantities.
32. **boat_refunds**: payment_id FK boat_payments, cancellation_id FK boat_booking_cancellations?, external_refund_id S?, idempotency_key S UQ, amount M >0, reason T, status S (pending/succeeded/failed/cancelled), initiated_by FK users, refunded_at TS?; UQ(external_refund_id). Validate cancellation booking equals payment booking; cumulative pending+succeeded refunds cannot exceed payment amount or the linked event's approved refundable_amount. Reserve refund amount transactionally before external call. Refund retries do not create new cancellation events.

### Batch 07 — moves, tickets and boarding

33. **boat_booking_moves**: booking_id FK boat_bookings, old_departure_id FK boat_departures, new_departure_id FK boat_departures, seat_count I, reason T, moved_by FK users; CHECK old != new.
34. **boat_booking_tickets**: booking_id FK boat_bookings UQ, qr_token_hash H UQ, qr_token_encrypted T, ticket_version I default 1, pdf_storage_path S?, issued_at TS, revoked_at TS?.
35. **boat_booking_check_ins**: booking_id FK boat_bookings, departure_id FK boat_departures, provider_id FK providers, checked_in_by_user_id FK users? (future), scan_method S (qr/manual), guest_count I, seat_count I, checked_in_at TS, undone_at TS?, undone_by FK users?, undo_reason T?; unique partial index booking_id WHERE undone_at IS NULL. All referenced entities must match current booking/provider at check-in.

### Batch 08 — shared audit, notification templates and legal

36. **audit_logs**: user_id FK users?, provider_id FK providers?, actor_type S (admin/provider/system/guest), entity_type S, entity_id bigint, action S, old_values J?, new_values J?, reason T?; index(entity_type,entity_id,created_at). Use stable morph aliases such as boat_booking. Never log passwords, PINs, raw tokens, card data, allergies or unnecessary PII. Append-only.
37. **email_templates**: template_code S, locale varchar(5), subject S, body T, version I, is_active B default true; UQ(template_code,locale,version); one active version per code/locale. Prefix boat template codes with boat_.
38. **boat_email_notifications**: booking_id FK boat_bookings?, provider_id FK providers?, recipient_type S, recipient_email S, template_id FK email_templates, locale varchar(5), deduplication_key S UQ, scheduled_at TS, sent_at TS?, status S (queued/sending/sent/failed/cancelled), attempt_count I default 0, external_message_id S?, failure_reason T?; index(status,scheduled_at). Transactional outbox; retry with durable idempotency, mark uncertain delivery for reconciliation.
39. **legal_documents**: document_type S, locale varchar(5), version S, title S, content T, published_at TS?, is_active B default false; UQ(document_type,locale,version). Shared legal content if hosted locally; otherwise use approved links and capture consent version.

## 5. ER diagram (core)

```mermaid
erDiagram
 USERS ||--o{ PROVIDER_USERS : joins
 PROVIDERS ||--o{ PROVIDER_USERS : memberships
 PROVIDERS ||--o{ BOATS : operates
 BOATS ||--o{ BOAT_EXPERIENCES : offers
 BOAT_EXPERIENCES ||--o{ BOAT_DEPARTURES : schedules
 BOAT_EXPERIENCES ||--o{ BOAT_EXPERIENCE_CATEGORIES : defines
 BOAT_EXPERIENCE_CATEGORIES ||--o{ BOAT_CATEGORY_PRICES : prices
 BOAT_DEPARTURES ||--o{ BOAT_BOOKINGS : receives
 BOAT_BOOKINGS ||--|{ BOAT_BOOKING_ITEMS : contains
 BOAT_BOOKINGS ||--o{ BOAT_BOOKING_CANCELLATIONS : records
 BOAT_BOOKING_CANCELLATIONS ||--|{ BOAT_BOOKING_CANCELLATION_ITEMS : contains
 BOAT_BOOKING_ITEMS ||--o{ BOAT_BOOKING_CANCELLATION_ITEMS : reduces
 BOAT_BOOKING_CANCELLATIONS o|--o{ BOAT_REFUNDS : authorizes
 BOAT_BOOKINGS ||--o{ BOAT_BOOKING_HOLDS : reserves
 BOAT_BOOKINGS ||--o{ BOAT_PAYMENTS : attempts
 BOAT_PAYMENTS ||--o{ BOAT_REFUNDS : returns
 BOAT_BOOKINGS ||--o| BOAT_BOOKING_TICKETS : issues
 BOAT_BOOKINGS ||--o{ BOAT_BOOKING_CHECK_INS : records
```

## 6. Eloquent implementation

Use singular PascalCase models, e.g. Provider, ProviderUser, Boat, BoatExperience, BoatDeparture, BoatBooking, BoatBookingItem, BoatPayment. Explicit table names for nonstandard plurals and pivot tables. Define belongsTo/hasMany/hasOne for every FK above; Provider belongsToMany User via provider_users (role/is_active pivot); Provider belongsToMany ProviderType; Boat belongsToMany BoatAmenityCatalog via boat_amenities. BoatBooking belongsTo BoatDeparture and optional User; hasMany items/payments/holds/moves/checkIns/notes/consents/notifications; hasOne ticket; hasMany cancellations; cancellation hasMany cancellationItems and refunds; cancellation item belongsTo bookingItem. Refund belongsTo payment and optional cancellation. Cast timestamps, booleans, JSON and decimals; avoid float casts. Guard security fields; use explicit API resources with private-field allowlists.

## 7. Transactional services and invariants

Implement/test these domain operations independently of HTTP UI.

- Inventory: remaining = seat_limit - active seat-consuming quantities of confirmed or partially_cancelled bookings - unexpired active hold seats. Lock departure row before every inventory mutation. Handle expiry consistently and never double-count converted holds. Count guests separately from consumed seats. Exclusive purchase consumes all available physical places and must not imply exclusivity when operator allocation is lower than physical capacity; clarify client allocation rules. Reject independent overlapping boat departures.
- Checkout: validate date/season/open status and local cutoff (23:59 day before departure), category quantities, pricing, acceptance and contact data; create pending booking + items + hold atomically. A retry uses same logical checkout/idempotency identity. Recheck amount and inventory on server.
- Payment: Stripe calls outside DB transactions; use durable idempotency keys. Process verified webhook transactionally under booking/departure locks; only confirm if inventory can safely be secured. Late payment without available seats becomes payment_unresolved; notify admin, permit justified refund or approved rebooking. Duplicate webhooks must not duplicate confirmation/tickets/email. Do not mark paid from browser redirect alone. Derive payment/refund statuses independently of booking status.
- Cancellation: require admin justification and lock departure, booking and booking items in consistent order. Allow one partial cancellation only, selecting quantities per category (at least one ticket cancelled and at least one remains); reject a second partial cancellation even if the refund failed. Duplicate requests return original event via idempotency key. An optional subsequent full cancellation cancels all remaining tickets and is terminal; reject any cancellation after full cancellation. Require undo of active check-in first. Calculate cancellation eligibility from snapshot deadline. Allocate cancelled ticket prices and original deposit shares deterministically in cents; refund at most the cancelled deposit share, full share in free period, zero after deadline unless justified exception; operator/weather exceptions follow approved policy. Active total = original total minus cancelled ticket value; active deposit allocation = original deposit minus cancelled deposit allocation; balance due on board = original balance minus cancelled balance allocation (forfeited deposit stays with MOLOFY and must not offset remaining tickets). Refund totals tracked independently. Persist event and items, increase cancelled_quantity, release seats once, set partially_cancelled or cancelled status, audit, queue refund and notifications within transaction. Partial: retain QR token and regenerate PDF with remaining counts and revised balance, notify guest/provider/team, keep second confirmation scheduled using active quantities. Full: revoke ticket and cancel pending confirmation. Closing departure blocks sales; bulk cancel/refund explicit separate action per remaining booking. No-show normally forfeits deposit; justified exceptions logged.
- Example: 3 adults at EUR 130 and 4 children at EUR 110, 20% deposit: original total 830, deposit 166, balance 664. Cancel 1 adult + 2 children: cancelled value 350, deposit share 70, balance share 280, three seats released. Remaining 2 adults + 2 children: active total 480, active deposit allocation 96, balance 384. Refund 70 within free period, otherwise zero absent justified exception; balance stays 384 in either case. Second partial cancellation rejected. Final full cancellation may cancel all remaining tickets with at most their EUR 96 deposit share refunded.

- Move: same experience, same price for remaining quantities, sufficient capacity, not cancelled or actively checked in. Lock old/new departures in ID order, transfer booking atomically; preserve original money snapshots, recalculate deadline using stored policy hours (confirm client rule for past deadline), preserve QR credential, bump PDF version, reschedule second confirmation, log move, notify guest/provider. Different price => cancellation and new booking.
- Boarding: PIN-authorized provider session scoped to own boats, selected current departure/date; manual reference fallback. QR opaque token separate from guest secure link. Confirm all remaining active tickets atomically; active check-in unique. Undo sets undone_at/by/reason and audit; does not change capacity or payments. Do not permit check-in for cancelled/invalid bookings.
- Settings: versions apply to new bookings only; lock scope when changing rule; preserve booking snapshots. Admin can adjust departure allocation only within physical capacity and not below sold+held. Group day closure operates on existing departure rows, not a new booking type.
- Email: first confirmation immediately after success, second 24h before departure (or immediately after first for late booking), private details only in second; use booking locale. Partial/full cancellation/move/operator notifications and unresolved payment alert. Deduplication keys include event identity; intentional manual resend gets new event identity with actor audit. Never send cancelled booking's scheduled confirmation.
- Credential storage: generate cryptographically secure random tokens, store digest for lookup and encrypted token for reissue/resend; use separate purpose tokens. PIN hashed using Laravel Hash, rate-limit attempts, revoke sessions on rotation. Avoid secrets in logs and URLs of analytics. Guest contact correction updates only selected booking; if email changes, rotate guest access token and securely resend after admin confirmation; QR unaffected unless revoked.
- Report: derive deposit overview (gross booking value, deposits, refunds, operator balances) from records, group by provider and period, distinguish cancelled/refunded/unresolved. No new reporting table.

## 8. Indexes and integrity checklist

Index all FK columns and common filters: boat_bookings(departure_id,booking_status), lower(email), created_at, booking_reference; boat_departures(experience_id,departure_at), boat_id/time; boat_booking_holds(departure_id,status,expires_at); prices(category_id,start_date,end_date) using actual column experience_category_id; payments(booking_id,status); refunds(payment_id,status); check_ins(departure_id,undone_at); notifications(status,scheduled_at). Unique digests, references and external IDs as specified. Use CHECK constraints for status domains, money, nonnegative counts and time ordering. Enforce cross-table invariants with composite foreign keys where practical or transactional domain services and PostgreSQL triggers where needed. Avoid generic polymorphic FK for financial records. Add down() in reverse dependency order and remove only migration-owned indexes/constraints; never drop shared extension on rollback.

## 9. Seed and test plan

- Seed provider type boat_operator; future types optional but disabled. Seed one platform admin using environment-provided credentials only; no hardcoded production password. Create DE/EN/IT templates and default 24-hour rule. Seed approved boat/provider/experience/pricing data via repeatable imports keyed by stable codes. Demo 300/12 seat boats separate from production data; do not invent live prices or personal data.
- Tests: migrate and rollback on disposable PostgreSQL; FK integrity; duplicate provider membership; provider access isolation; future user can belong to multiple providers; disabled operator login. Price selection by local date, infant non-seat counts, seasonal coverage, snapshot immutability. Two simultaneous buyers for final seat (independent connections), expired hold, late Stripe success, duplicate Stripe event, payment retry, no overselling. Full cancellation/partial passenger cancellation (3 adults + 4 children to 2 adults + 2 children), second partial rejected, final full cancellation after partial, duplicate partial requests, over-quantity rejection, concurrent cancellation vs check-in/move, refundable and forfeited deposit examples, non-seat infant cancellation, updated QR/PDF and email, partial monetary refund/no refund, duplicate refund, allocation lower than sold+held rejection, move same price and reject different price or no capacity, preserve QR. QR wrong provider/date/cancelled/already scanned; undo and rescan; concurrent double scan. First/second confirmation idempotency, cancel/move scheduling, guest details edit, secret rotation, audit redaction. Verify public API excludes restricted boat identity. Test DST and cutoff Europe/Rome. Use mock Stripe/email services, no live charges.

## 10. Definition of done / Cursor output

1. Produce ordered Laravel migrations, models, factories, seeders and model relationship tests.
2. Add domain services for critical transactions and corresponding tests or clearly identify unfinished service work. Do not silently skip unresolved constraints.
3. Generate updated ERD and schema summary; list migrations and execution order.
4. Run tests on PostgreSQL, report results and exact commands. Review migration status before applying to any persistent database; obtain approval before destructive changes.
5. Report decisions requiring confirmation: percentage-only vs fixed deposits; seasonal pricing admin/overrides; exclusive allocation semantics; final guest form fields; cancellation deadline after rebooking; whether legal pages hosted locally.
6. Do not implement campsite/accommodation booking now. Future modules may add campsite_bookings, campsite_booking_items, campsite_payments etc. referencing shared providers/users without changing boat tables.

Sources: Claudius-Kleinfelder Phase 1 Boat Booking Module Requirements EN (sections cited above); original Screenshots_Molofy_Stand_160826.pptx (boat fields slides 18,28–29, experience fields 31–32, seasonal prices slide 35); MOLOFY workflow discussions and provider-centric naming decision. Partial passenger cancellation is explicitly requested in this revision; one partial event only, plus a terminal full cancellation of remaining tickets if needed. This is a proposed implementation specification, not a claim that every optional field or future feature is contracted.
