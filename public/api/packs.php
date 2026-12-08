<?php
/*
  api/packs.php: the live search endpoint.
  the storefront js calls this with fetch() every time you type or click a filter,
  and we send back json, so the page never has to fully reload.

  example: public/api/packs.php?q=redox&category=sciences&form=5
*/

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/packs_data.php';

header('Content-Type: application/json; charset=utf-8');

// read the filters, with safe defaults if theyre missing or weird
$q = isset($_GET['q']) ? (string) $_GET['q'] : '';
$q = mb_substr($q, 0, 60); // nobody needs a 500 character search

$category = isset($_GET['category']) ? (string) $_GET['category'] : 'all';
if ($category !== 'all' && !array_key_exists($category, PACK_CATEGORIES)) {
    $category = 'all'; // unknown category -> just show everything
}

$form = isset($_GET['form']) ? (int) $_GET['form'] : 0;
if ($form !== 4 && $form !== 5) {
    $form = 0; // 0 means both forms
}

$packs = filter_packs($q, $category, $form);

// only send what the page needs to draw a card
$out = [];
foreach ($packs as $pack) {
    $out[] = [
        'id'            => $pack['id'],
        'code'          => $pack['code'],
        'title'         => $pack['title'],
        'subject'       => $pack['subject'],
        'category'      => $pack['category'],
        'categoryLabel' => PACK_CATEGORIES[$pack['category']] ?? '',
        'form'          => $pack['form'],
        'price'         => $pack['price'],
        'topics'        => $pack['topics'],
        'blurb'         => $pack['blurb'],
    ];
}

// json_encode escapes things like < and > by default when we add these flags, extra safety
echo json_encode(
    ['count' => count($out), 'packs' => $out],
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
