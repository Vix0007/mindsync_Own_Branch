<?php
/*
  MindSync - public storefront (landing page)
  owner: Vickson + Izzat (feature/public-ui)

  what a guest can do here:
    - see what mindsync is (hero + plans)
    - browse single packs by category, with live search/filter (store.js + public/api/packs.php)
    - add packs or the monthly plan to the cart (cart.js + public/api/cart.php)
    - press checkout -> public/checkout.php sends guests to auth/register.php
*/

$base = '';
$pageTitle = 'MindSync | Short notes. Big marks.';
$loadStoreJs = true; // footer.php loads store.js only on pages that have the catalogue

require_once __DIR__ . '/public/includes/packs_data.php';
require_once __DIR__ . '/public/includes/header.php';

$monthly = find_pack(MONTHLY_PLAN_ID);
?>

<main id="main">

  <!-- ============ HERO ============ -->
  <section class="hero" id="top">
    <div class="container hero-inner">
      <div class="hero-copy">
        <p class="eyebrow">SPM Form 4 &amp; 5 &middot; KSSM syllabus</p>
        <h1>Short notes.<br><span class="text-blue">Big marks.</span></h1>
        <p class="lead">
          A pocket-sized printed revision pack every month, plus the same notes on your phone.
          Written and checked by teachers and top SPM scorers.
        </p>

        <div class="hero-actions">
          <button class="btn btn-primary btn-lg" type="button" data-add-to-cart="<?= (int) $monthly['id'] ?>">
            Subscribe &middot; RM<?= e(number_format($monthly['price'])) ?>/month
          </button>
          <a class="btn btn-secondary btn-lg" href="#packs">Try a single pack &middot; RM14.90</a>
        </div>

        <p class="promo-badge">First month only RM19 for our first 100 subscribers</p>

        <ul class="hero-points">
          <li><?= icon('truck') ?> 2&ndash;3 working days in Sarawak</li>
          <li><?= icon('pause') ?> Pause or cancel before billing</li>
          <li><?= icon('refresh') ?> Free replacement if damaged</li>
        </ul>
      </div>

      <!-- the picture on the right is just html/css: a mini version of one page from a pack -->
      <div class="hero-visual" aria-hidden="true">
        <div class="pack-preview">
          <div class="pack-preview-head">
            <span class="pack-code">PHY</span>
            <div>
              <strong>Physics &middot; Form 5</strong>
              <small>Chapter 2 &middot; Pressure</small>
            </div>
          </div>
          <div class="note-block note-key">
            <span class="note-label">Key concept</span>
            Pressure is force acting per unit area.
          </div>
          <div class="note-block note-formula">
            <span class="note-label">Formula</span>
            <span class="formula">P = F / A</span>
          </div>
          <div class="note-block note-mistake">
            <span class="note-label">Common mistake</span>
            Forgetting to change cm&sup2; to m&sup2; first.
          </div>
          <div class="note-block note-check">
            <span class="note-label">Quick check</span>
            Why are knife blades thin?
          </div>
        </div>

        <div class="phone-chip">
          <?= icon('phone') ?>
          <span>Same notes in the app</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ============ CATALOGUE (browse + live search) ============ -->
  <section class="section" id="packs" aria-labelledby="packs-title">
    <div class="container">
      <div class="section-head">
        <h2 id="packs-title">Browse single packs</h2>
        <p>One subject, one form, RM14.90. Free shipping when you get 2 or more.</p>
      </div>

      <!-- the form still works without js (it just reloads), but store.js stops the reload and searches live -->
      <form class="filters" data-filters action="index.php#packs" method="get" role="search">
        <div class="search-field">
          <label class="sr-only" for="pack-search">Search packs</label>
          <?= icon('search') ?>
          <input id="pack-search" name="q" type="search" placeholder="Search subject or chapter"
                 autocomplete="off" maxlength="60" data-search>
        </div>

        <div class="chip-row" role="group" aria-label="Category">
          <button class="chip" type="button" data-category="all" aria-pressed="true">All</button>
          <?php foreach (PACK_CATEGORIES as $key => $label): ?>
            <button class="chip chip-<?= e($key) ?>" type="button" data-category="<?= e($key) ?>" aria-pressed="false"><?= e($label) ?></button>
          <?php endforeach; ?>
        </div>

        <div class="segmented" role="group" aria-label="Form">
          <button type="button" data-form="0" aria-pressed="true">All forms</button>
          <button type="button" data-form="4" aria-pressed="false">Form 4</button>
          <button type="button" data-form="5" aria-pressed="false">Form 5</button>
        </div>
      </form>

      <p class="result-count" data-result-count aria-live="polite"></p>

      <!-- store.js fills this grid with cards -->
      <div class="pack-grid" data-pack-grid></div>

      <div class="empty-state" data-empty hidden>
        <?= icon('search', 'icon icon-lg') ?>
        <p>No packs match that search.</p>
        <button class="btn btn-secondary" type="button" data-clear-filters>Clear filters</button>
      </div>

      <noscript>
        <p class="empty-state">Turn on JavaScript to search and add packs to your cart.</p>
      </noscript>
    </div>
  </section>

  <!-- ============ PLANS ============ -->
  <section class="section section-tint" id="plans" aria-labelledby="plans-title">
    <div class="container">
      <div class="section-head">
        <h2 id="plans-title">Pick how you want to revise</h2>
        <p>Every plan uses the same teacher-checked notes.</p>
      </div>

      <div class="plan-grid">
        <article class="plan-card plan-featured">
          <p class="plan-tag">Most popular</p>
          <h3>Monthly</h3>
          <p class="plan-price"><strong>RM<?= e(number_format($monthly['price'])) ?></strong> / month</p>
          <p class="plan-note">First month RM19 for the first 100 subscribers</p>
          <ul class="tick-list">
            <li><?= icon('check') ?> A new printed pocket pack every month</li>
            <li><?= icon('check') ?> All subjects in the web app</li>
            <li><?= icon('check') ?> Delivery included</li>
            <li><?= icon('check') ?> Pause or cancel before the next billing date</li>
          </ul>
          <button class="btn btn-primary btn-block" type="button" data-add-to-cart="<?= (int) $monthly['id'] ?>">Subscribe</button>
        </article>

        <article class="plan-card">
          <h3>Single pack</h3>
          <p class="plan-price"><strong>RM14.90</strong> / pack</p>
          <p class="plan-note">No subscription needed</p>
          <ul class="tick-list">
            <li><?= icon('check') ?> One subject, one form</li>
            <li><?= icon('check') ?> Free shipping for 2 or more packs</li>
            <li><?= icon('check') ?> Good for trying MindSync first</li>
          </ul>
          <a class="btn btn-secondary btn-block" href="#packs">Browse packs</a>
        </article>

        <article class="plan-card">
          <h3>Schools &amp; tuition centres</h3>
          <p class="plan-price"><strong>RM22</strong> / student / month</p>
          <p class="plan-note">For groups of 30 or more</p>
          <ul class="tick-list">
            <li><?= icon('check') ?> Printed packs and app accounts for everyone</li>
            <li><?= icon('check') ?> One delivery to your school</li>
            <li><?= icon('check') ?> Pay by bank transfer against invoice</li>
          </ul>
          <a class="btn btn-secondary btn-block" href="auth/register.php?role=institution">Register your school</a>
        </article>
      </div>
    </div>
  </section>

  <!-- ============ HOW IT WORKS ============ -->
  <section class="section" id="how" aria-labelledby="how-title">
    <div class="container">
      <div class="section-head">
        <h2 id="how-title">How it works</h2>
      </div>
      <ol class="steps">
        <li>
          <span class="step-icon"><?= icon('layers') ?></span>
          <h3>Pick your subjects</h3>
          <p>Subscribe for everything, or grab single packs for the subjects you need most.</p>
        </li>
        <li>
          <span class="step-icon"><?= icon('truck') ?></span>
          <h3>Get your pocket pack</h3>
          <p>Packs go out in the first week of each month. 2&ndash;3 working days in Sarawak, 3&ndash;5 elsewhere.</p>
        </li>
        <li>
          <span class="step-icon"><?= icon('phone') ?></span>
          <h3>Revise anywhere</h3>
          <p>On the bus, in the hostel or at home. Open the same notes on your phone right after you pay.</p>
        </li>
      </ol>
    </div>
  </section>

</main>

<?php require_once __DIR__ . '/public/includes/footer.php'; ?>
