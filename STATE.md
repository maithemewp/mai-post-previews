# State
Updated: 2026-12-08 by Claude (Opus 5.5)

## Now

0.4.0 is released from `master` (tag only, no GitHub Release). It ships the July 2025 error-handling work, the fleet "current and consistent" pass (embed/embed 4.8.1, updater 6.0, PHPStan level 5 with a baseline, fleet `.distignore` and `.gitattributes`) and fixes found in the pre-release smoke test:

- The endpoint's required `urls` arg broke every uncached preview (400). Removed. The script sends a raw comma-joined body, so REST args never see it.
- Network errors no longer throw (embed `ignored_errors`), blocked URLs are checked against embed's URL policy before the one parallel batch, cached URLs aren't refetched, and each preview gets its own URL instead of a `static $i` counter. Never fall back to fetching URLs one at a time: the endpoint is public, so that hands anyone a way to tie up PHP workers.
- URLs use `esc_url_raw()` for keys and fetching, `esc_url()` on output, so `&` URLs load.

## Next

- Endpoint hardening and two URL quirks in `TODO.md`.
- Site follow-ups in `TODO.md`.

## Blocked / waiting on

Nothing.

## Verify

- `zsh ~/Plugins/.agents/audit.sh mai-post-previews` prints only the plugin name.
- PHPStan: run in a throwaway copy (`composer install`, then `vendor/bin/phpstan analyse`). Must print `[OK] No errors`.
- `php <deployable-guard v1>/bin/deployable-guard check --root=.` prints OK.
- No test suite. Smoke test: swap a Herd site's copy for a symlink to this repo, publish a page with a dead link and a good link in Mai Post Preview blocks, load it headless, and check both fill in with no script errors. Then delete the page, the `maipp_*` transients and put the copy back. Call the endpoint with `Content-Type: text/plain`, as the browser does. A form-encoded curl gets a misleading 400.

## Gotchas

- Keep `nyholm/psr7` even though nothing references it: embed/embed needs a PSR-7 implementation.
- embed/embed 4.5+ blocks private and loopback URLs (`BlockedRequestException`, thrown before any network traffic) and verifies TLS by default. A preview of a `.test` site shows the not-available fallback.
- `docs-local/` is ignored by the global gitignore and holds real site names. It is not in the fleet `.distignore`.
- `.distignore` and `.gitattributes` are copies of the fleet source in mai-accordion. Keep them byte-identical.
- A dev `composer install` writes dev packages into `vendor/composer/installed.json`. Run `composer install --no-dev && composer dump-autoload --no-dev` before committing vendor.
- `assets/js/*.min.js` is minified by hand: `npx terser assets/js/mai-post-previews.js -c -m -o assets/js/mai-post-previews.min.js`.
