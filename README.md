# LifeBook Publishing — live pages

This branch holds pages that go live on **lifebookspublishing.com** automatically.

- `living-in-agreement/` → https://lifebookspublishing.com/living-in-agreement/
- `lifebooks-sync/manifest.json` → the list of page files and their fingerprints
- `lifebooks-sync/sync.php` → the copy of the update job that runs on the SiteGround server

## How an update goes live

1. Change a file in `living-in-agreement/`.
2. Run `python3 lifebooks-sync/build_manifest.py`.
3. Commit and push to `lifebooks-live`.

A cron job on SiteGround runs `sync.php` every 5 minutes. It downloads changed files from this
branch, checks each fingerprint, puts them in place and clears SiteGround's cache. No passwords or
keys are involved, and nothing on the server is ever deleted.

Not handled automatically, by design: `.php` files and `.htaccess` (these still need a SiteGround
sign-in), and the review log and backup signups kept on the server.

To pause updates, create a file named `PAUSE` next to `sync.php` on the server.
