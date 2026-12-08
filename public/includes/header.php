<?php
/*
  header.php: top of every public page (head tags, top bar, nav).

  before including this, a page can set:
    $base      = path back to the project root, eg '' for index.php, '../' for a page inside a folder
    $pageTitle = text for the browser tab
*/

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/icons.php';

$base = $base ?? '';
$pageTitle = $pageTitle ?? 'MindSync | Short notes. Big marks.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Pocket-sized SPM revision packs for Form 4 and 5, printed and on your phone. KSSM notes checked by teachers and top scorers.">
  <!-- the cart api checks this token on every add/remove -->
  <meta name="csrf-token" content="<?= e($_SESSION['csrf_token']) ?>">
  <meta name="theme-color" content="#2D6FE3">
  <title><?= e($pageTitle) ?></title>

  <!-- fonts: Rubik for headings (a bit rounder and friendlier), Inter for reading -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Rubik:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e($base) ?>assets/css/style.css">
  <link rel="icon" href="<?= e($base) ?>assets/img/logo.svg" type="image/svg+xml">
</head>
<body>
  <!-- keyboard users can jump straight past the menu -->
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="<?= e($base) ?>index.php" aria-label="MindSync home">
        <?= logo_svg() ?>
        <span class="brand-name">MindSync</span>
      </a>

      <nav class="main-nav" aria-label="Main">
        <a href="<?= e($base) ?>index.php#packs">Packs</a>
        <a href="<?= e($base) ?>index.php#plans">Plans</a>
        <a href="<?= e($base) ?>index.php#how">How it works</a>
      </nav>

      <div class="header-actions">
        <?php if (is_logged_in()): ?>
          <a class="btn btn-ghost hide-mobile" href="<?= e($base) ?>member/index.php">My account</a>
        <?php else: ?>
          <a class="btn btn-ghost hide-mobile" href="<?= e($base) ?>auth/login.php">Log in</a>
          <a class="btn btn-secondary hide-mobile" href="<?= e($base) ?>auth/register.php">Sign up</a>
        <?php endif; ?>

        <!-- cart button, the number badge gets updated by cart.js -->
        <button class="cart-button" type="button" data-cart-open aria-label="Open cart, 0 items">
          <?= icon('bag') ?>
          <span class="cart-badge" data-cart-count hidden>0</span>
        </button>
      </div>
    </div>
  </header>
