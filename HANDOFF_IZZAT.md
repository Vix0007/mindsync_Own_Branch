# Handoff: Public Storefront (for Izzat)

Hey Izzat, part 2 is basically done. This is what you need to carry on. More detail is in `PUBLIC_UI_NOTES.md`.

## Run it

1. Clone the repo into `C:\xampp\htdocs\mindsync` and check out `feature/public-ui`.
2. Start Apache in XAMPP and open http://localhost/mindsync/index.php
3. No database needed yet. It uses sample packs until `config/db.php` exists.

## What's done

- Landing page laid out like **UI-01 in our SRS** (figure 4.1.2): hero, how it works, plans, then the single pack catalogue.
- Live search + category/form filters (no page refresh), cart drawer, anime.js animations.
- Checkout as a guest goes to `auth/register.php` (Bryan's page, a 404 until his branch is merged).
- **BM / EN** switch, **dark mode**, phone menu + sticky Subscribe bar.
- Official logo from the business plan, in `assets/img/`.
- Screenshots of every view in `docs/screenshots/`.

## Where to change things

| Want to change... | Go to |
|---|---|
| Any text (EN + BM) | `public/includes/lang.php`. Add the key to **both** lists. |
| Colours | Top of `assets/css/style.css`: section 1 is light, section 1b is dark. |
| Page layout | `index.php` |
| Header / footer / cart drawer | `public/includes/header.php`, `footer.php` |
| Sample packs | `public/includes/packs_data.php` |
| Search / cart behaviour | `assets/js/store.js`, `assets/js/cart.js` |

## Still to do

- When Wan's `database/mindsync.sql` lands, check the `packs` table columns match `load_packs_from_db()` in `packs_data.php`.
- When Bryan's auth is merged, test: guest checkout → register → back to checkout, with the cart still there.
- Get a BM speaker in the group to read through the BM text.
- Test on a real phone after the first deploy.
- Open the PR from `feature/public-ui` to `main` for Wan.

## Rules we agreed on

- **No purple** anywhere in the UI.
- Only touch `index.php`, `assets/` and `public/`. Never push to `main`.
- After any change, check **both languages and both themes**.
- Log any AI use for the AI report.
