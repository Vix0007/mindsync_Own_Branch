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
| `index.php` | The storefront page: hero, browse packs (search, category chips, Form 4/5 switch), plans and "how it works". |
| `public/includes/bootstrap.php` | Starts the session, makes the CSRF token, and has `e()` (escape for XSS) and `rm()` (money format). |
| `public/includes/packs_data.php` | Gets the packs from MySQL if `config/db.php` exists, otherwise uses sample data. `filter_packs()` does the search. |
| `public/includes/header.php` / `footer.php` | Shared top bar, footer, phone tab bar, cart drawer and toast. Other pages can reuse them with `$base = '../';`. |
| `public/includes/icons.php` | SVG icons and the logo, so we don't use emoji. |
| `public/api/packs.php` | Live search API. Returns JSON. Example: `public/api/packs.php?q=redox&category=sciences&form=5` |
| `public/api/cart.php` | Guest cart API. The cart is stored in `$_SESSION['cart']` as `[pack id => qty]`. Prices always come from the server. |
| `public/checkout.php` | The Checkout button goes here. Guests go to `auth/register.php`, logged-in users go to `checkout/index.php`, and an empty cart goes back to the shop. |
| `assets/css/style.css` | All styling. Mobile first, with breakpoints at 600px and 1024px. Colours are from SRS section 4.1.1. |
| `assets/js/store.js` | Live search and filter. Uses `fetch()` with no page reload, waits 250ms after typing, highlights matches and fades cards in with anime.js. |
| `assets/js/cart.js` | Add to cart, the cart drawer, +/− quantity, badge and toast. anime.js runs the fly-to-cart dot, the badge bump and the drawer slide. |

## Demo talking points (rubric)

- **Responsive**: CSS grid and flexbox. Phones get 1 column and a bottom tab bar, tablets 2 columns, desktop 3–4 columns with a top nav. There is no sideways scrolling down to 320px.
- **Browse by category**: chips for Sciences, Mathematics, Languages, Humanities and Commerce, plus a Form 4 / Form 5 switch.
- **Live search (no refresh)**: `store.js` → `fetch('public/api/packs.php?...')` → JSON → redraw the cards. An `AbortController` cancels an old search if you keep typing.
- **Add to cart + anime.js**: a dot flies from the button into the cart, the badge bumps and the drawer slides in. All animation turns off if the device has "reduce motion" switched on.
- **Checkout as a guest → `auth/register.php`**: done in `public/checkout.php`. The cart stays in the session, so it's still there after registering.
- **Security**:
  - Every echo goes through `htmlspecialchars` (`e()`), and the JS escapes HTML before using `innerHTML`, which stops XSS.
  - The search query never goes into SQL (the SELECT has no user input), which stops SQL injection.
  - The cart POST needs a CSRF token.
  - Cart prices are read on the server, so a user can't change the price in devtools.

## Notes for the team

- **Wan (database)**: `packs_data.php` expects a `packs` table with `id, code, title, subject, category, form, type, price, topics, blurb, is_active`, and `config/db.php` giving `$conn` (mysqli). If your schema is different, tell us or change `load_packs_from_db()`. The monthly plan is pack id `99` (type `subscription`).
- **Bryan (auth)**: login should set `$_SESSION['user_id']`. After register or login, if `$_SESSION['after_login'] === 'checkout'` (or `?next=checkout`), send the user to `checkout/index.php`. The guest cart is still in `$_SESSION['cart']`.
- **Amreen (checkout)**: read `$_SESSION['cart']` (`pack id => qty`) and get prices with `find_pack($id)` from `public/includes/packs_data.php`. Shipping is free when there are 2 or more single packs.

## AI usage log (for the separate AI report)

- Tool: Claude (Claude Code).
- Prompt: I gave it our task list, the SRS (UI colours and screens) and the ui-ux-pro-max design guide. I asked it to build the public storefront in PHP, CSS and vanilla JS, with live search, a cart and anime.js, coded simply with comments.
- Output: all files listed above.
- How I used it: I tested it on XAMPP (desktop and phone sizes), checked the prices against the business plan and went through each file so I can explain it in the demo.
