<?php
/*
  footer.php: bottom of every public page.
  also holds the stuff that floats over the page: the cart drawer, the toast message
  and the bottom tab bar for phones.
*/
$base = $base ?? '';
?>
  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <a class="brand" href="<?= e($base) ?>index.php">
          <?= logo_svg() ?>
          <span class="brand-name">MindSync</span>
        </a>
        <p>Short notes. Big marks.<br>SPM revision packs for Form 4 and 5, from Kuching, Sarawak.</p>
      </div>
      <nav class="footer-links" aria-label="Footer">
        <a href="<?= e($base) ?>index.php#packs">Single packs</a>
        <a href="<?= e($base) ?>index.php#plans">Plans and pricing</a>
        <a href="<?= e($base) ?>auth/register.php?role=institution">For schools</a>
        <a href="<?= e($base) ?>auth/login.php">Log in</a>
      </nav>
    </div>
    <div class="container footer-bottom">
      <small>&copy; <?= date('Y') ?> MindSync Sdn. Bhd. (registration pending). TMF3973 prototype, group G05.</small>
    </div>
  </footer>

  <!-- phones only: tab bar at the bottom so the thumb can reach everything -->
  <nav class="tab-bar" aria-label="Quick">
    <a href="<?= e($base) ?>index.php#top"><?= icon('home') ?><span>Home</span></a>
    <a href="<?= e($base) ?>index.php#packs"><?= icon('layers') ?><span>Packs</span></a>
    <button type="button" data-cart-open>
      <?= icon('bag') ?><span>Cart</span>
      <span class="cart-badge" data-cart-count hidden>0</span>
    </button>
    <a href="<?= e($base) ?><?= is_logged_in() ? 'member/index.php' : 'auth/login.php' ?>"><?= icon('user') ?><span><?= is_logged_in() ? 'Account' : 'Log in' ?></span></a>
  </nav>

  <!-- the cart drawer. hidden until you press a cart button -->
  <div class="drawer-overlay" data-cart-overlay hidden></div>
  <aside class="cart-drawer" id="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-title" hidden>
    <div class="drawer-head">
      <h2 id="cart-title">Your cart</h2>
      <button class="icon-button" type="button" data-cart-close aria-label="Close cart"><?= icon('x') ?></button>
    </div>

    <div class="drawer-body">
      <ul class="cart-list" data-cart-list></ul>

      <div class="cart-empty" data-cart-empty>
        <?= icon('bag', 'icon icon-lg') ?>
        <p>Your cart is empty.</p>
        <a class="btn btn-secondary" href="<?= e($base) ?>index.php#packs" data-cart-close>Browse packs</a>
      </div>
    </div>

    <div class="drawer-foot" data-cart-foot hidden>
      <p class="shipping-note" data-shipping-note></p>
      <div class="cart-total">
        <span>Subtotal</span>
        <strong data-cart-subtotal>RM0.00</strong>
      </div>
      <a class="btn btn-primary btn-block" href="<?= e($base) ?>public/checkout.php">
        Checkout <?= icon('arrow') ?>
      </a>
      <?php if (!is_logged_in()): ?>
        <p class="fine-print">You'll create a free account first. Your cart is saved.</p>
      <?php endif; ?>
    </div>
  </aside>

  <!-- small message that pops up after adding something. aria-live so screen readers read it out -->
  <div class="toast" data-toast role="status" aria-live="polite" hidden></div>

  <!-- anime.js does the animations (cart fly, badge bump, cards fading in) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"></script>
  <script>
    // tells the js files where the project root is, so fetch() urls work from any page
    window.MINDSYNC_BASE = <?= json_encode($base) ?>;
  </script>
  <script src="<?= e($base) ?>assets/js/cart.js"></script>
  <?php if (!empty($loadStoreJs)): ?>
    <script src="<?= e($base) ?>assets/js/store.js"></script>
  <?php endif; ?>
</body>
</html>
