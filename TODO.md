# mai-post-previews TODO

- [ ] **Release 0.4.0.** `develop` has carried `0.4.0-beta.1` since July 2025 and is well ahead of the last release, 0.3.1 (12/5/24): better error handling, an updated embed/embed, the block on ACF block version 3 for WordPress 6.9, newer updater and build tooling, and a PHP 8.1 floor. Test it on a site first, then merge to `master`, tag and release.
- [ ] **Reinstall on site-a and site-b** (real names in `docs-local/site-key.md`). Both run 0.1.0, which shipped with its updater commented out, so they never update themselves and their old embed/embed prints a `${var}` deprecation warning on PHP 8.2+. Delete and reinstall from `master.zip` with `--activate` (as checked 2026-10-02).
- [ ] **Update or delete on site-c.** Inactive, on 0.2.2.
