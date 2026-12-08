# State
Updated: 2026-12-08 by Claude (Opus 5.5)

## Now

`develop` is at header version `0.4.0-beta.1`, well ahead of the last release (0.3.1). It carries the fleet "current and consistent" pass: embed/embed 4.8.1 and nyholm/psr7 1.8.3, `config.platform.php` pinned to `Requires PHP` 8.1, a prod-only `vendor/composer/installed.json`, PHPStan at level 5 with a day-one baseline (23 errors), the fleet exclusion list in `.distignore` and `.gitattributes`, and `mai-sites.json` gitignored.

## Next

- Release 0.4.0 (see `TODO.md`), when Mike decides. Non-paid: tag only, no GitHub Release.
- Site follow-ups in `TODO.md`.

## Blocked / waiting on

- The 0.4.0 release is Mike's call.

## Verify

- `zsh ~/Plugins/.agents/audit.sh mai-post-previews` prints only the plugin name.
- `zsh ~/Plugins/.agents/stan-baseline.sh mai-post-previews check` reports no errors.
- `php <deployable-guard v1>/bin/deployable-guard check --root=.` prints OK.
- No test suite. To check embed/embed by hand, load `vendor/autoload.php` and `classes/class-data.php` in a throwaway script with `ABSPATH` and the two `maipp_*_transient` functions stubbed, then call `( new Mai_Post_Preview_Data( 'https://wordpress.org/news/' ) )->get_data()`.

## Gotchas

- Keep `nyholm/psr7` even though nothing references it: embed/embed needs a PSR-7 implementation.
- embed/embed 4.5+ blocks private and loopback URLs (`BlockedRequestException`) and verifies TLS by default. A preview of a `.test` site or a self-signed URL shows the not-available fallback, because `maipp_get_data()` turns the exception into a `WP_Error`.
- `Mai_Post_Preview_Data::data_from_info()` keeps a `static $i` across calls, and `get_url()` indexes a string when given one URL, so `url` can come back as `h` and `host` empty. Pre-existing, seen with embed 4.4 too.
- `docs-local/` is ignored by the global gitignore and holds real site names. It is not in the fleet `.distignore`.
- `.distignore` and `.gitattributes` are copies of the fleet source in mai-accordion. Keep them byte-identical.
- A dev `composer install` writes dev packages into `vendor/composer/installed.json`. Run `composer install --no-dev && composer dump-autoload --no-dev` before committing vendor.
