# Public Storefront & Responsive UI (feature/public-ui)

Owners: Vickson + Izzat. Folders: `index.php`, `assets/`, `public/`.

## How to run it locally

1. Put this folder in `C:\xampp\htdocs\mindsync`.
2. Start Apache in XAMPP.
3. Open http://localhost/mindsync/index.php in Chrome.

It works **without the database**: if `config/db.php` is missing, it uses the sample packs in `public/includes/packs_data.php`.

## File map (what each file does)

| File | What it does |
|---|---|
| `index.php` | The storefront page: hero, browse packs (search, category chips, Form 4/5 switch), plans and "how it works". All text comes from `t('...')`. |
| `public/includes/bootstrap.php` | Starts the session, makes the CSRF token, loads `lang.php`, and has `e()` (escape for XSS) and `rm()` (money format). |
| `public/includes/lang.php` | English + Bahasa Melayu word lists. `t('key')` gives the text in the current language. `js_strings()` passes the JS text to the browser. |
| `public/lang.php` | The EN/BM button goes here. Saves the language in the session and goes back to the same page (only local paths, so it can't be used as an open redirect). |
| `public/includes/packs_data.php` | Gets the packs from MySQL if `config/db.php` exists, otherwise uses sample data (10 SPM subjects x Form 4/5, KSSM chapters in EN and BM). `filter_packs()` searches both languages. |
| `public/includes/header.php` / `footer.php` | Shared top bar (language switch, dark mode button, cart), footer, phone tab bar, cart drawer and toast. Other pages can reuse them with `$base = '../';`. |
| `public/includes/icons.php` | SVG icons and the logo, so we don't use emoji. |
| `public/api/packs.php` | Live search API. Returns JSON in the current language. Example: `public/api/packs.php?q=redox&category=sciences&form=5` |
| `public/api/cart.php` | Guest cart API. The cart is stored in `$_SESSION['cart']` as `[pack id => qty]`. Prices always come from the server. |
| `public/checkout.php` | The Checkout button goes here. Guests go to `auth/register.php`, logged-in users go to `checkout/index.php`, and an empty cart goes back to the shop. |
| `assets/css/style.css` | All styling. Mobile first, breakpoints at 600px and 1024px. Colours are from SRS section 4.1.1. Every colour is a variable, and `[data-theme="dark"]` swaps them for dark mode. |
| `assets/js/theme.js` | Dark mode button. Remembers the choice in `localStorage`. The first visit follows the phone/PC setting. |
| `assets/js/store.js` | Live search and filter. Uses `fetch()` with no page reload, waits 250ms after typing, highlights matches and fades cards in with anime.js. |
| `assets/js/cart.js` | Add to cart, the cart drawer, +/− quantity, badge and toast. anime.js runs the fly-to-cart dot, the badge bump and the drawer slide. |
| `docs/screenshots/` | Screenshots of every view (desktop/tablet/phone, light/dark, EN/BM, search, cart). |

## Demo talking points (rubric)

- **Responsive**: CSS grid and flexbox. Phones get 1 column and a bottom tab bar, tablets 2 columns, desktop 3–4 columns with a top nav. No sideways scrolling down to 320px.
- **Browse by category**: chips for Sciences, Mathematics, Languages, Humanities and Commerce (each with its own colour), plus a Form 4 / Form 5 switch.
- **Live search (no refresh)**: `store.js` → `fetch('public/api/packs.php?...')` → JSON → redraw the cards. An `AbortController` cancels an old search if you keep typing. Works in both languages, e.g. "integration" or "pengamiran" both find Add Maths Form 5.
- **Add to cart + anime.js**: a dot flies from the button into the cart, the badge bumps and the drawer slides in. All animation turns off if the device has "reduce motion" switched on.
- **Checkout as a guest → `auth/register.php`**: done in `public/checkout.php`. The cart stays in the session, so it's still there after registering.
- **BM / English switch**: the globe button in the header. The whole page, the search results, the cart drawer and the error messages all change. `<html lang>` changes too, for screen readers.
- **Dark mode**: the moon/sun button. Saved in the browser, and there's no white flash on load because a tiny script in `<head>` sets the theme before the CSS draws the page.
- **Security**:
  - Every echo goes through `htmlspecialchars` (`e()`), and the JS escapes HTML before using `innerHTML`, which stops XSS.
  - The search query never goes into SQL (the SELECT has no user input), which stops SQL injection.
  - The cart POST needs a CSRF token.
  - Cart prices are read on the server, so a user can't change the price in devtools.
  - The language switch only redirects back to our own site.

## Notes for the team

- **Wan (database)**: `packs_data.php` expects a `packs` table with `id, code, title, subject, category, form, type, price, topics, blurb, is_active`, and optionally `title_ms, subject_ms, topics_ms, blurb_ms` for BM. `config/db.php` should give `$conn` (mysqli). If your schema is different, tell us or change `load_packs_from_db()`. The monthly plan is pack id `99` (type `subscription`).
- **Bryan (auth)**: login should set `$_SESSION['user_id']`. After register or login, if `$_SESSION['after_login'] === 'checkout'` (or `?next=checkout`), send the user to `checkout/index.php`. The guest cart is still in `$_SESSION['cart']`. If you want your pages in BM too, include `public/includes/bootstrap.php` and use `t('...')`.
- **Amreen (checkout)**: read `$_SESSION['cart']` (`pack id => qty`) and get prices with `find_pack($id)` from `public/includes/packs_data.php`. Shipping is free when there are 2 or more single packs.
- **Izzat (polish)**: colours are all at the top of `style.css` (light in section 1, dark in 1b). New text goes into both lists in `lang.php`.

## AI usage log (for the separate AI report)

We used **Claude (Anthropic, through Claude Code)** a lot for this part, including the UI design, and we are fine saying so.

| # | What I asked | What Claude did | What I checked / changed |
|---|---|---|---|
| 1 | Build the public storefront (part 2) from our task list and SRS, using the ui-ux-pro-max design guide so it doesn't look generic, coded simply with comments. | Designed the layout (hero with a mini pack preview, category chips, pack cards, plans, how it works), picked the type scale and spacing from our SRS colours, and wrote the PHP, CSS and JS. | Tested on XAMPP at phone, tablet and desktop sizes. Checked the prices against our business plan. |
| 2 | Live search, guest cart and anime.js animations. | Wrote `store.js`, `cart.js` and the two JSON APIs, with CSRF and XSS protection. | Tried searches, filters, the empty state, the cart quantity limits and the guest checkout redirect. |
| 3 | Add a BM/English switch and make sure the BM is accurate. | Wrote `lang.php` with both word lists, translated the subjects and KSSM chapter names (e.g. Fizik, Kimia, Matematik Tambahan, Prinsip Perakaunan), and made the search work in both languages. | Read through the BM text and switched back and forth on every part of the page. |
| 4 | Add dark mode. | Turned every colour into a CSS variable, made a dark palette that keeps text contrast readable, and added `theme.js`. | Checked both themes on desktop and phone. |
| 5 | Take screenshots and polish the UI. | Took screenshots of every view and fixed what looked off (category chips getting cut off on desktop, "Tambah ke troli" wrapping onto 2 lines, a lonely plan card on tablet). | Looked through every screenshot in `docs/screenshots/`. |

I went through each file so I can explain it in the demo.
