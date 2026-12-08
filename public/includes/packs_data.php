<?php
/*
  packs_data.php: where the storefront gets its list of packs from.

  how it works:
    - if config/db.php exists (wan's file, copied from db.example.php) we read the `packs` table
    - if not (or the query fails) we fall back to the sample list below,
      so the storefront still works before the database is ready

  columns i expect in the `packs` table (wan, tell me if yours are named differently):
    id, code, title, subject, category, form, type, price, topics, blurb, is_active

  the sql below has NO user input inside it, so theres nothing to inject.
  the search/filter happens in php afterwards (see filter_packs()).
*/

// the categories we show as filter chips. key = what we store, value = what we show
const PACK_CATEGORIES = [
    'sciences'    => 'Sciences',
    'mathematics' => 'Mathematics',
    'languages'   => 'Languages',
    'humanities'  => 'Humanities',
    'commerce'    => 'Commerce',
];

// the monthly plan is a product too, so it can go into the cart like a pack
const MONTHLY_PLAN_ID = 99;

function get_all_packs()
{
    // only load once per request, after that reuse it
    static $packs = null;
    if ($packs !== null) {
        return $packs;
    }

    $packs = load_packs_from_db();
    if ($packs === null) {
        $packs = sample_packs();
    }
    return $packs;
}

function load_packs_from_db()
{
    $configFile = __DIR__ . '/../../config/db.php';
    if (!file_exists($configFile)) {
        return null;
    }

    try {
        // mysqli throws exceptions instead of warnings, easier to catch
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        require_once $configFile; // expected to give us $conn (a mysqli connection)
        // if some other file already loaded db.php, $conn lives in the global scope instead
        if (!isset($conn) && isset($GLOBALS['conn'])) {
            $conn = $GLOBALS['conn'];
        }
        if (!isset($conn)) {
            return null;
        }

        $sql = "SELECT id, code, title, subject, category, form, type, price, topics, blurb
                FROM packs WHERE is_active = 1 ORDER BY form, subject";
        $result = mysqli_query($conn, $sql);

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $row['id']    = (int) $row['id'];
            $row['form']  = (int) $row['form'];
            $row['price'] = (float) $row['price'];
            $rows[] = $row;
        }
        return $rows ?: null; // empty table -> use sample data instead
    } catch (Throwable $err) {
        // table not there yet or wrong columns, dont crash the shop, just use sample data
        return null;
    }
}

// find one pack by id, returns null if it doesnt exist
function find_pack($id)
{
    foreach (get_all_packs() as $pack) {
        if ($pack['id'] === (int) $id) {
            return $pack;
        }
    }
    return null;
}

/*
  filter_packs: used by the live search api.
  $q        = what the user typed (searches title, subject and topics)
  $category = one of PACK_CATEGORIES keys or 'all'
  $form     = 4, 5 or 0 for both
  only single packs are listed in the catalogue, the monthly plan has its own card.
*/
function filter_packs($q, $category, $form)
{
    $q = trim(mb_strtolower($q));
    $results = [];

    foreach (get_all_packs() as $pack) {
        if ($pack['type'] !== 'single') {
            continue;
        }
        if ($category !== 'all' && $pack['category'] !== $category) {
            continue;
        }
        if ($form !== 0 && $pack['form'] !== $form) {
            continue;
        }
        if ($q !== '') {
            $haystack = mb_strtolower($pack['title'] . ' ' . $pack['subject'] . ' ' . $pack['topics']);
            if (mb_strpos($haystack, $q) === false) {
                continue;
            }
        }
        $results[] = $pack;
    }
    return $results;
}

/*
  sample data, follows the business plan: single packs are RM14.90 each,
  monthly plan is RM29 (delivery included). topics are the KSSM chapter names
  so searching "redox" or "integration" actually finds something.
*/
function sample_packs()
{
    $subjects = [
        // [code, subject, category, form 4 topics, form 5 topics]
        ['BM',  'Bahasa Melayu', 'languages',
            'karangan, rumusan, tatabahasa, komsas prosa, komsas puisi',
            'karangan, rumusan, tatabahasa, komsas novel, ulasan'],
        ['ENG', 'English', 'languages',
            'directed writing, continuous writing, reading comprehension, grammar, literature',
            'directed writing, continuous writing, summary, grammar, literature'],
        ['SEJ', 'Sejarah', 'humanities',
            'warisan negara bangsa, kebangkitan nasionalisme, pendudukan jepun, persekutuan tanah melayu 1948, darurat, kemerdekaan',
            'kedaulatan negara, perlembagaan persekutuan, raja berperlembagaan, pembentukan malaysia, dasar luar malaysia'],
        ['MAT', 'Mathematics', 'mathematics',
            'quadratic functions, number bases, logical reasoning, sets, graph theory, linear inequalities, probability, financial management',
            'variation, matrices, insurance, taxation, transformations, trigonometric graphs, mathematical modeling'],
        ['AMT', 'Additional Mathematics', 'mathematics',
            'functions, quadratic functions, systems of equations, indices surds logarithms, progressions, linear law, coordinate geometry, vectors',
            'circular measure, differentiation, integration, permutation and combination, probability distribution, trigonometric functions, linear programming, kinematics'],
        ['PHY', 'Physics', 'sciences',
            'measurement, force and motion, gravitation, heat, waves, light and optics',
            'force and motion II, pressure, electricity, electromagnetism, electronics, nuclear physics, quantum physics'],
        ['CHE', 'Chemistry', 'sciences',
            'matter and atomic structure, mole concept, periodic table, chemical bond, acid base and salt, rate of reaction, manufactured substances',
            'redox equilibrium, carbon compound, thermochemistry, polymer, consumer and industrial chemistry'],
        ['BIO', 'Biology', 'sciences',
            'cell biology, movement across plasma membrane, enzymes, cell division, cellular respiration, nutrition, transport, immunity, homeostasis',
            'plant tissues, nutrition in plants, transport in plants, biodiversity, ecosystem, inheritance, variation, genetic technology'],
        ['ACC', 'Principles of Accounting', 'commerce',
            'accounting equation, source documents, double entry, ledger, trial balance, financial statements',
            'partnership accounts, company accounts, cash flow, control accounts, analysis of financial statements'],
        ['EKO', 'Economics', 'commerce',
            'basic economics, demand, supply, market, production, costs and revenue',
            'national income, money and banking, government finance, international trade'],
    ];

    $packs = [];
    $id = 1;
    foreach ($subjects as $s) {
        foreach ([4, 5] as $form) {
            $packs[] = [
                'id'       => $id++,
                'code'     => $s[0],
                'title'    => $s[1] . ' Form ' . $form,
                'subject'  => $s[1],
                'category' => $s[2],
                'form'     => $form,
                'type'     => 'single',
                'price'    => 14.90,
                'topics'   => $form === 4 ? $s[3] : $s[4],
                'blurb'    => 'Key concepts, formulas, common mistakes and quick checks for every chapter.',
            ];
        }
    }

    // the monthly subscription, all subjects + a fresh printed pack every month
    $packs[] = [
        'id'       => MONTHLY_PLAN_ID,
        'code'     => 'SUB',
        'title'    => 'Monthly Subscription',
        'subject'  => 'All subjects',
        'category' => 'plan',
        'form'     => 0,
        'type'     => 'subscription',
        'price'    => 29.00,
        'topics'   => '',
        'blurb'    => 'A printed pocket pack every month plus full web app access. Delivery included.',
    ];

    return $packs;
}
