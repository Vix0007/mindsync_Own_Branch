<?php
/*
  packs_data.php: where the storefront gets its list of packs from.

  how it works:
    - if config/db.php exists (wan's file, copied from db.example.php) we read the `packs` table
    - if not (or the query fails) we fall back to the sample list below,
      so the storefront still works before the database is ready

  columns i expect in the `packs` table (wan, tell me if yours are named differently):
    id, code, title, subject, category, form, type, price, topics, blurb, is_active
  optional bahasa melayu columns (if theyre missing we just show the english ones):
    title_ms, subject_ms, topics_ms, blurb_ms

  the sql below has NO user input inside it, so theres nothing to inject.
  the search/filter happens in php afterwards (see filter_packs()).
*/

// the categories we show as filter chips. the label comes from lang.php so it can be BM or english
const PACK_CATEGORIES = ['sciences', 'mathematics', 'languages', 'humanities', 'commerce'];

function category_label($key)
{
    return in_array($key, PACK_CATEGORIES, true) ? t('cat_' . $key) : '';
}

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

        // SELECT * so the optional _ms columns come along if wan added them
        $result = mysqli_query($conn, "SELECT * FROM packs WHERE is_active = 1 ORDER BY form, subject");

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

/*
  pack_text: gives the right language version of a field.
  pack_text($pack, 'title') -> $pack['title_ms'] when the site is in BM (if it exists), else $pack['title']
*/
function pack_text($pack, $field)
{
    if (current_lang() === 'ms' && !empty($pack[$field . '_ms'])) {
        return $pack[$field . '_ms'];
    }
    return $pack[$field] ?? '';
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
  $q        = what the user typed (searches title, subject and topics, in BOTH languages,
              so "fizik" and "physics" both find the physics packs)
  $category = one of PACK_CATEGORIES or 'all'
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
            $haystack = mb_strtolower(implode(' ', [
                $pack['title'], $pack['title_ms'] ?? '',
                $pack['subject'], $pack['subject_ms'] ?? '',
                $pack['topics'], $pack['topics_ms'] ?? '',
            ]));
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
  (english for the dual language programme, bahasa melayu for the BM version)
  so searching "redox" or "pengamiran" actually finds something.
*/
function sample_packs()
{
    $subjects = [
        // [code, subject (en), subject (ms), category,
        //  form 4 topics (en), form 5 topics (en), form 4 topics (ms), form 5 topics (ms)]
        ['BM', 'Bahasa Melayu', 'Bahasa Melayu', 'languages',
            'karangan, rumusan, tatabahasa, komsas prosa, komsas puisi',
            'karangan, rumusan, tatabahasa, komsas novel, ulasan',
            'karangan, rumusan, tatabahasa, komsas prosa, komsas puisi',
            'karangan, rumusan, tatabahasa, komsas novel, ulasan'],
        ['ENG', 'English', 'Bahasa Inggeris', 'languages',
            'directed writing, continuous writing, reading comprehension, grammar, literature',
            'directed writing, continuous writing, summary, grammar, literature',
            'directed writing, continuous writing, reading comprehension, grammar, literature',
            'directed writing, continuous writing, summary, grammar, literature'],
        ['SEJ', 'Sejarah', 'Sejarah', 'humanities',
            'warisan negara bangsa, kebangkitan nasionalisme, pendudukan jepun, persekutuan tanah melayu 1948, darurat, kemerdekaan',
            'kedaulatan negara, perlembagaan persekutuan, raja berperlembagaan, pembentukan malaysia, dasar luar malaysia',
            'warisan negara bangsa, kebangkitan nasionalisme, pendudukan jepun, persekutuan tanah melayu 1948, darurat, kemerdekaan',
            'kedaulatan negara, perlembagaan persekutuan, raja berperlembagaan, pembentukan malaysia, dasar luar malaysia'],
        ['MAT', 'Mathematics', 'Matematik', 'mathematics',
            'quadratic functions, number bases, logical reasoning, sets, graph theory, linear inequalities, probability, financial management',
            'variation, matrices, insurance, taxation, transformations, trigonometric graphs, mathematical modeling',
            'fungsi dan persamaan kuadratik, asas nombor, penaakulan logik, operasi set, rangkaian dalam teori graf, ketaksamaan linear, kebarangkalian, pengurusan kewangan',
            'ubahan, matriks, insurans, percukaian, transformasi, graf fungsi trigonometri, pemodelan matematik'],
        ['AMT', 'Additional Mathematics', 'Matematik Tambahan', 'mathematics',
            'functions, quadratic functions, systems of equations, indices surds logarithms, progressions, linear law, coordinate geometry, vectors',
            'circular measure, differentiation, integration, permutation and combination, probability distribution, trigonometric functions, linear programming, kinematics',
            'fungsi, fungsi kuadratik, sistem persamaan, indeks surd dan logaritma, janjang, hukum linear, geometri koordinat, vektor',
            'sukatan membulat, pembezaan, pengamiran, pilih atur dan gabungan, taburan kebarangkalian, fungsi trigonometri, pengaturcaraan linear, kinematik gerakan linear'],
        ['PHY', 'Physics', 'Fizik', 'sciences',
            'measurement, force and motion, gravitation, heat, waves, light and optics',
            'force and motion II, pressure, electricity, electromagnetism, electronics, nuclear physics, quantum physics',
            'pengukuran, daya dan gerakan, kegravitian, haba, gelombang, cahaya dan optik',
            'daya dan gerakan II, tekanan, elektrik, keelektromagnetan, elektronik, fizik nuklear, fizik kuantum'],
        ['CHE', 'Chemistry', 'Kimia', 'sciences',
            'matter and atomic structure, mole concept, periodic table, chemical bond, acid base and salt, rate of reaction, manufactured substances',
            'redox equilibrium, carbon compound, thermochemistry, polymer, consumer and industrial chemistry',
            'jirim dan struktur atom, konsep mol, jadual berkala unsur, ikatan kimia, asid bes dan garam, kadar tindak balas, bahan buatan dalam industri',
            'keseimbangan redoks, sebatian karbon, termokimia, polimer, kimia konsumer dan industri'],
        ['BIO', 'Biology', 'Biologi', 'sciences',
            'cell biology, movement across plasma membrane, enzymes, cell division, cellular respiration, nutrition, transport, immunity, homeostasis',
            'plant tissues, nutrition in plants, transport in plants, biodiversity, ecosystem, inheritance, variation, genetic technology',
            'biologi sel, pergerakan bahan merentasi membran plasma, enzim, pembahagian sel, respirasi sel, nutrisi, pengangkutan, keimunan, homeostasis',
            'tisu tumbuhan, nutrisi dalam tumbuhan, pengangkutan dalam tumbuhan, biodiversiti, ekosistem, pewarisan, variasi, teknologi genetik'],
        ['ACC', 'Principles of Accounting', 'Prinsip Perakaunan', 'commerce',
            'accounting equation, source documents, double entry, ledger, trial balance, financial statements',
            'partnership, limited company, clubs and societies, incomplete records, analysis of financial statements',
            'persamaan perakaunan, dokumen sumber, catatan bergu, lejar, imbangan duga, penyata kewangan',
            'perkongsian, syarikat berhad, kelab dan persatuan, rekod tidak lengkap, analisis penyata kewangan'],
        ['EKO', 'Economics', 'Ekonomi', 'commerce',
            'basic economics, demand, supply, market, production, costs and revenue',
            'national income, money and banking, government finance, international trade',
            'asas ekonomi, permintaan, penawaran, pasaran, pengeluaran, kos dan hasil',
            'pendapatan negara, wang dan bank, kewangan kerajaan, perdagangan antarabangsa'],
    ];

    $packs = [];
    $id = 1;
    foreach ($subjects as $s) {
        foreach ([4, 5] as $form) {
            $packs[] = [
                'id'         => $id++,
                'code'       => $s[0],
                'title'      => $s[1] . ' Form ' . $form,
                'title_ms'   => $s[2] . ' Tingkatan ' . $form,
                'subject'    => $s[1],
                'subject_ms' => $s[2],
                'category'   => $s[3],
                'form'       => $form,
                'type'       => 'single',
                'price'      => 14.90,
                'topics'     => $form === 4 ? $s[4] : $s[5],
                'topics_ms'  => $form === 4 ? $s[6] : $s[7],
                'blurb'      => 'Key concepts, formulas, common mistakes and quick checks for every chapter.',
                'blurb_ms'   => 'Konsep utama, formula, kesilapan lazim dan semakan pantas untuk setiap bab.',
            ];
        }
    }

    // the monthly subscription, all subjects + a fresh printed pack every month
    $packs[] = [
        'id'         => MONTHLY_PLAN_ID,
        'code'       => 'SUB',
        'title'      => 'Monthly Subscription',
        'title_ms'   => 'Langganan Bulanan',
        'subject'    => 'All subjects',
        'subject_ms' => 'Semua subjek',
        'category'   => 'plan',
        'form'       => 0,
        'type'       => 'subscription',
        'price'      => 29.00,
        'topics'     => '',
        'topics_ms'  => '',
        'blurb'      => 'A printed pocket pack every month plus full web app access. Delivery included.',
        'blurb_ms'   => 'Pek poket bercetak setiap bulan serta akses penuh aplikasi web. Termasuk penghantaran.',
    ];

    return $packs;
}
