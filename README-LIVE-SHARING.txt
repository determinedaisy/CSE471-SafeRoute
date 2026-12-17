SAFEROUTE: LIVE TRIP SHARING (MODULE 3)

This package is based on the uploaded module-3 source, including the latest
AlertController pasted into chat. It contains eight existing-file replacements
and one new migration. It does not implement Check-in Timer & Auto-Alert yet.

INSTALL (PowerShell, in the SafeRoute project folder)
1. Ensure git status is clean. Use your feature branch based on updated module-3.
   If you have changed any listed files since uploading them, compare/merge
   instead of blindly overwriting. Keep a backup of your own uncommitted work.
2. Extract the ZIP into the project root, preserving app/, routes/, resources/,
   database/. Replace the existing files when prompted. Do not replace .env.
3. Set these local values in .env (edit existing values, don't duplicate):
   APP_URL=http://127.0.0.1:8000
   PUBLIC_URL=http://127.0.0.1:8000
   Keep all existing API keys. Never commit .env.
4. php artisan optimize:clear
   php artisan migrate:status
   php artisan migrate
   php artisan serve
5. Check git diff and test before committing. Never use migrate:fresh here.

REPLACEMENTS
app/Models/Trip.php
app/Support/PublicLink.php
app/Http/Controllers/API/TripController.php
app/Http/Controllers/API/SosController.php
app/Http/Controllers/API/AlertController.php
routes/web.php
resources/views/trips/index.blade.php
resources/views/sos/track.blade.php
NEW migration: 2026_12_16_230000_add_route_polyline_to_trips_table.php

LOCAL TEST (no real recipient needed)
- Start a new trip with a selected route. Leave contact boxes unchecked.
- Accept location sharing and grant browser location permission.
- Copy the secret link; verify the host is 127.0.0.1:8000 before opening.
- Open the link in an Incognito window on the same laptop.
- In the commuter window, F12 > Ctrl+Shift+P > Show Sensors > Location > custom.
- Use approximate sample values 23.8759,90.3795 and then 23.8515,90.4080.
  Allow up to about 30 seconds for upload + independent recipient polling.
  Keep both windows open. Do not send simulated coordinates to real contacts.
- Check the route and marker, refresh the commuter page, then complete the trip.
- The contact page should clear its map and show expired at the next poll.
- A direct GET to the old /api/track/<token> should return HTTP 410.
- Check the completed trip in the database: tracking_token, last_latitude,
  last_longitude, last_location_at, route_polyline should all be NULL; no rows
  for that trip in trip_locations, any trip_shares rows revoked.

TELEGRAM TEST (optional, only with consenting test contacts)
Configure a reachable HTTPS public URL for this app, a bot and linked verified
Telegram contacts using Member 2's setup. Ensure Google Maps browser key allows
that origin. Select contacts before starting the trip. The patch reuses
TelegramService::sendMessage. It skips automatic sending for localhost URLs.
Telegram acceptance is not proof a person read the message. No SMS API was added.

LIMITATIONS
- Browser timers and location permissions limit background tracking. Keep the
  Trip Planner open. This does not claim native-phone background GPS.
- Latest location overwrites the previous point; no movement history added.
- Existing 40-character bearer token is reused, hidden from ordinary model JSON,
  and cleared on completion. Anyone holding the link can view it until completion.
- Existing SOS alert records and notifications may retain emergency snapshots
  and message text; this package deletes live tracking data, not alert history.
- The previous hardcoded public tunnel fallback is removed. Verify PUBLIC_URL
  resolves to your own server; do not expose a development app indiscriminately.
- No automatic simulated journey button; use Chrome Sensors for testing.
- PHP syntax and extracted JavaScript syntax checked. Full Laravel execution,
  migration, DB behavior, map rendering, Telegram delivery and concurrency
  have not been tested in the actual project. Test those locally before merging.
- Admin trip statistics and history filtering may still need emergency-status
  handling; their latest module-3 versions were not included in this patch.
