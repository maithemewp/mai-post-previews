# mai-post-previews TODO

- [ ] **Reinstall on site-a and site-b** (real names in `docs-local/site-key.md`). Both run 0.1.0, which shipped with its updater commented out, so they never update themselves and their old embed/embed prints a `${var}` deprecation warning on PHP 8.2+. Delete and reinstall from `master.zip` with `--activate` (as checked 2026-10-02).
- [ ] **Update or delete on site-c.** Inactive, on 0.2.2.
- [ ] **Only fetch URLs the site rendered.** The `maipostpreviews/v1/urls` endpoint is open to anyone (it has to be, for logged-out visitors), so anyone can make the server fetch up to 50 public URLs per request and cache a transient for each. Cached URLs are skipped since 0.4.0. Fix: have `Mai_Post_Preview` set a short-lived marker when it prints a loading placeholder, and drop any URL without one. Pre-existing since 0.1.
- [ ] **Stop adding a slash to URLs with a query string.** `maipp_sanitize_url()` runs `trailingslashit()`, so `?s=a&b=c` is fetched as `?s=a&b=c/`.
- [ ] **Send the URL list as JSON.** The script joins URLs with commas and the endpoint splits on them, so a URL containing a comma breaks.
