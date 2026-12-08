<?php
/*
  lang.php: english / bahasa melayu text for the storefront.

  how it works:
    - the chosen language is saved in $_SESSION['lang'] ('en' or 'ms'), english by default
    - the BM / EN button in the header goes to public/lang.php which changes it
    - in the pages we never type text directly, we call t('key') and it picks the right one
    - js gets its own small list through js_strings() (see footer.php)

  to add a new sentence: add the same key in BOTH 'en' and 'ms' below.
*/

const SUPPORTED_LANGS = ['en', 'ms'];

function current_lang()
{
    $lang = $_SESSION['lang'] ?? 'en';
    return in_array($lang, SUPPORTED_LANGS, true) ? $lang : 'en';
}

// t('nav_packs') -> "Packs" or "Pek". extra values replace %s / %d, eg t('form_n', 4)
function t($key, ...$values)
{
    $strings = lang_strings();
    $lang = current_lang();
    $text = $strings[$lang][$key] ?? $strings['en'][$key] ?? $key;
    return $values ? vsprintf($text, $values) : $text;
}

// the bits the javascript needs (cart messages, search results text, etc)
function js_strings()
{
    $keys = [
        'added', 'showing_one', 'showing_n', 'load_failed', 'add_to_cart', 'add_aria',
        'each', 'per_month', 'remove', 'one_less', 'one_more', 'ship_plan', 'ship_free',
        'ship_more', 'cart_label_one', 'cart_label_n', 'generic_error', 'form_n',
        'theme_to_dark', 'theme_to_light',
    ];
    $out = [];
    foreach ($keys as $key) {
        $out[$key] = t($key);
    }
    return $out;
}

function lang_strings()
{
    return [
        'en' => [
            // head + header
            'meta_description' => 'Pocket-sized SPM revision packs for Form 4 and 5, printed and on your phone. KSSM notes checked by teachers and top scorers.',
            'page_title'      => 'MindSync | Short notes. Big marks.',
            'skip'            => 'Skip to content',
            'home_aria'       => 'MindSync home',
            'nav_main'        => 'Main',
            'nav_packs'       => 'Packs',
            'nav_plans'       => 'Plans',
            'nav_how'         => 'How it works',
            'login'           => 'Log in',
            'signup'          => 'Sign up',
            'my_account'      => 'My account',
            'lang_switch'     => 'BM',
            'lang_switch_aria' => 'Tukar ke Bahasa Melayu',
            'theme_to_dark'   => 'Switch to dark mode',
            'theme_to_light'  => 'Switch to light mode',

            // hero
            'eyebrow'         => 'SPM Form 4 & 5 · KSSM syllabus',
            'hero_title_1'    => 'Short notes.',
            'hero_title_2'    => 'Big marks.',
            'hero_lead'       => 'A pocket-sized printed revision pack every month, plus the same notes on your phone. Written and checked by teachers and top SPM scorers.',
            'hero_subscribe'  => 'Subscribe · RM29/month',
            'hero_single'     => 'Try a single pack · RM14.90',
            'promo'           => 'First month only RM19 for our first 100 subscribers',
            'point_delivery'  => '2–3 working days in Sarawak',
            'point_pause'     => 'Pause or cancel before billing',
            'point_replace'   => 'Free replacement if damaged',
            'preview_subject' => 'Physics · Form 5',
            'preview_chapter' => 'Chapter 2 · Pressure',
            'block_key'       => 'Key concept',
            'block_formula'   => 'Formula',
            'block_mistake'   => 'Common mistake',
            'block_check'     => 'Quick check',
            'preview_key'     => 'Pressure is force acting per unit area.',
            'preview_mistake' => 'Forgetting to change cm² to m² first.',
            'preview_check'   => 'Why are knife blades thin?',
            'preview_app'     => 'Same notes in the app',

            // catalogue
            'packs_title'     => 'Browse single packs',
            'packs_sub'       => 'One subject, one form, RM14.90. Free shipping when you get 2 or more.',
            'search_label'    => 'Search packs',
            'search_ph'       => 'Search subject or chapter',
            'category'        => 'Category',
            'all'             => 'All',
            'cat_sciences'    => 'Sciences',
            'cat_mathematics' => 'Mathematics',
            'cat_languages'   => 'Languages',
            'cat_humanities'  => 'Humanities',
            'cat_commerce'    => 'Commerce',
            'form'            => 'Form',
            'all_forms'       => 'All forms',
            'form_n'          => 'Form %d',
            'empty'           => 'No packs match that search.',
            'clear_filters'   => 'Clear filters',
            'noscript'        => 'Turn on JavaScript to search and add packs to your cart.',

            // plans
            'plans_title'     => 'Pick how you want to revise',
            'plans_sub'       => 'Every plan uses the same teacher-checked notes.',
            'most_popular'    => 'Most popular',
            'plan_monthly'    => 'Monthly',
            'per_month'       => '/ month',
            'plan_monthly_note' => 'First month RM19 for the first 100 subscribers',
            'monthly_tick_1'  => 'A new printed pocket pack every month',
            'monthly_tick_2'  => 'All subjects in the web app',
            'monthly_tick_3'  => 'Delivery included',
            'monthly_tick_4'  => 'Pause or cancel before the next billing date',
            'subscribe'       => 'Subscribe',
            'plan_single'     => 'Single pack',
            'per_pack'        => '/ pack',
            'plan_single_note' => 'No subscription needed',
            'single_tick_1'   => 'One subject, one form',
            'single_tick_2'   => 'Free shipping for 2 or more packs',
            'single_tick_3'   => 'Good for trying MindSync first',
            'browse_packs'    => 'Browse packs',
            'plan_school'     => 'Schools & tuition centres',
            'per_student'     => '/ student / month',
            'plan_school_note' => 'For groups of 30 or more',
            'school_tick_1'   => 'Printed packs and app accounts for everyone',
            'school_tick_2'   => 'One delivery to your school',
            'school_tick_3'   => 'Pay by bank transfer against invoice',
            'register_school' => 'Register your school',

            // how it works
            'how_title'       => 'How it works',
            'step1_title'     => 'Pick your subjects',
            'step1_text'      => 'Subscribe for everything, or grab single packs for the subjects you need most.',
            'step2_title'     => 'Get your pocket pack',
            'step2_text'      => 'Packs go out in the first week of each month. 2–3 working days in Sarawak, 3–5 elsewhere.',
            'step3_title'     => 'Revise anywhere',
            'step3_text'      => 'On the bus, in the hostel or at home. Open the same notes on your phone right after you pay.',

            // footer + tab bar
            'footer_tagline'  => 'Short notes. Big marks.',
            'footer_about'    => 'SPM revision packs for Form 4 and 5, from Kuching, Sarawak.',
            'footer_nav'      => 'Footer',
            'link_single'     => 'Single packs',
            'link_plans'      => 'Plans and pricing',
            'link_schools'    => 'For schools',
            'footer_copy'     => 'MindSync Sdn. Bhd. (registration pending). TMF3973 prototype, group G05.',
            'tab_nav'         => 'Quick',
            'tab_home'        => 'Home',
            'tab_packs'       => 'Packs',
            'tab_cart'        => 'Cart',
            'tab_account'     => 'Account',

            // cart drawer
            'cart_title'      => 'Your cart',
            'cart_close'      => 'Close cart',
            'cart_empty'      => 'Your cart is empty.',
            'subtotal'        => 'Subtotal',
            'checkout'        => 'Checkout',
            'cart_fine'       => "You'll create a free account first. Your cart is saved.",
            'cart_label_one'  => 'Open cart, 1 item',
            'cart_label_n'    => 'Open cart, %d items',

            // messages used by js
            'added'           => 'Added %s',
            'showing_one'     => 'Showing 1 pack',
            'showing_n'       => 'Showing %d packs',
            'load_failed'     => 'Could not load packs. Check your connection and try again.',
            'add_to_cart'     => 'Add to cart',
            'add_aria'        => 'Add %s to cart',
            'each'            => 'each',
            'remove'          => 'Remove',
            'one_less'        => 'One less %s',
            'one_more'        => 'One more %s',
            'ship_plan'       => 'Delivery is included with the monthly plan.',
            'ship_free'       => 'You get free shipping on your packs.',
            'ship_more'       => 'Add 1 more pack for free shipping. Shipping is worked out at checkout.',
            'generic_error'   => 'Something went wrong. Please try again.',

            // api errors
            'err_session'     => 'Your session expired. Refresh the page and try again.',
            'err_no_pack'     => 'That pack does not exist.',
            'err_bad_request' => 'Bad request.',
        ],

        'ms' => [
            'meta_description' => 'Pek ulang kaji SPM bersaiz poket untuk Tingkatan 4 dan 5, bercetak dan dalam telefon anda. Nota KSSM disemak oleh guru dan pelajar cemerlang SPM.',
            'page_title'      => 'MindSync | Nota ringkas. Markah tinggi.',
            'skip'            => 'Langkau ke kandungan',
            'home_aria'       => 'Laman utama MindSync',
            'nav_main'        => 'Utama',
            'nav_packs'       => 'Pek',
            'nav_plans'       => 'Pelan',
            'nav_how'         => 'Cara ia berfungsi',
            'login'           => 'Log masuk',
            'signup'          => 'Daftar',
            'my_account'      => 'Akaun saya',
            'lang_switch'     => 'EN',
            'lang_switch_aria' => 'Switch to English',
            'theme_to_dark'   => 'Tukar ke mod gelap',
            'theme_to_light'  => 'Tukar ke mod cerah',

            'eyebrow'         => 'SPM Tingkatan 4 & 5 · Sukatan KSSM',
            'hero_title_1'    => 'Nota ringkas.',
            'hero_title_2'    => 'Markah tinggi.',
            'hero_lead'       => 'Pek ulang kaji bercetak bersaiz poket setiap bulan, serta nota yang sama dalam telefon anda. Ditulis dan disemak oleh guru dan pelajar cemerlang SPM.',
            'hero_subscribe'  => 'Langgan · RM29/bulan',
            'hero_single'     => 'Cuba satu pek · RM14.90',
            'promo'           => 'Bulan pertama hanya RM19 untuk 100 pelanggan pertama kami',
            'point_delivery'  => '2–3 hari bekerja di Sarawak',
            'point_pause'     => 'Tangguh atau batal sebelum tarikh bil',
            'point_replace'   => 'Ganti percuma jika rosak',
            'preview_subject' => 'Fizik · Tingkatan 5',
            'preview_chapter' => 'Bab 2 · Tekanan',
            'block_key'       => 'Konsep utama',
            'block_formula'   => 'Formula',
            'block_mistake'   => 'Kesilapan lazim',
            'block_check'     => 'Semakan pantas',
            'preview_key'     => 'Tekanan ialah daya yang bertindak per unit luas.',
            'preview_mistake' => 'Terlupa menukar cm² kepada m² dahulu.',
            'preview_check'   => 'Mengapakah mata pisau nipis?',
            'preview_app'     => 'Nota yang sama dalam aplikasi',

            'packs_title'     => 'Pilih pek tunggal',
            'packs_sub'       => 'Satu subjek, satu tingkatan, RM14.90. Penghantaran percuma untuk 2 pek atau lebih.',
            'search_label'    => 'Cari pek',
            'search_ph'       => 'Cari subjek atau bab',
            'category'        => 'Kategori',
            'all'             => 'Semua',
            'cat_sciences'    => 'Sains',
            'cat_mathematics' => 'Matematik',
            'cat_languages'   => 'Bahasa',
            'cat_humanities'  => 'Kemanusiaan',
            'cat_commerce'    => 'Perdagangan',
            'form'            => 'Tingkatan',
            'all_forms'       => 'Semua tingkatan',
            'form_n'          => 'Tingkatan %d',
            'empty'           => 'Tiada pek yang sepadan dengan carian itu.',
            'clear_filters'   => 'Kosongkan penapis',
            'noscript'        => 'Hidupkan JavaScript untuk mencari dan menambah pek ke troli anda.',

            'plans_title'     => 'Pilih cara anda mahu mengulang kaji',
            'plans_sub'       => 'Setiap pelan menggunakan nota yang sama yang disemak oleh guru.',
            'most_popular'    => 'Paling popular',
            'plan_monthly'    => 'Bulanan',
            'per_month'       => '/ bulan',
            'plan_monthly_note' => 'Bulan pertama RM19 untuk 100 pelanggan pertama',
            'monthly_tick_1'  => 'Pek poket bercetak baharu setiap bulan',
            'monthly_tick_2'  => 'Semua subjek dalam aplikasi web',
            'monthly_tick_3'  => 'Termasuk penghantaran',
            'monthly_tick_4'  => 'Tangguh atau batal sebelum tarikh bil seterusnya',
            'subscribe'       => 'Langgan',
            'plan_single'     => 'Pek tunggal',
            'per_pack'        => '/ pek',
            'plan_single_note' => 'Tidak perlu melanggan',
            'single_tick_1'   => 'Satu subjek, satu tingkatan',
            'single_tick_2'   => 'Penghantaran percuma untuk 2 pek atau lebih',
            'single_tick_3'   => 'Sesuai untuk mencuba MindSync dahulu',
            'browse_packs'    => 'Lihat pek',
            'plan_school'     => 'Sekolah & pusat tuisyen',
            'per_student'     => '/ pelajar / bulan',
            'plan_school_note' => 'Untuk kumpulan 30 orang pelajar atau lebih',
            'school_tick_1'   => 'Pek bercetak dan akaun aplikasi untuk semua pelajar',
            'school_tick_2'   => 'Satu penghantaran ke sekolah anda',
            'school_tick_3'   => 'Bayar melalui pindahan bank berdasarkan invois',
            'register_school' => 'Daftarkan sekolah anda',

            'how_title'       => 'Cara ia berfungsi',
            'step1_title'     => 'Pilih subjek anda',
            'step1_text'      => 'Langgan untuk semua subjek, atau beli pek tunggal untuk subjek yang paling anda perlukan.',
            'step2_title'     => 'Terima pek poket anda',
            'step2_text'      => 'Pek dihantar pada minggu pertama setiap bulan. 2–3 hari bekerja di Sarawak, 3–5 hari bekerja di tempat lain.',
            'step3_title'     => 'Ulang kaji di mana-mana',
            'step3_text'      => 'Di dalam bas, di asrama atau di rumah. Buka nota yang sama dalam telefon anda sebaik sahaja anda membuat bayaran.',

            'footer_tagline'  => 'Nota ringkas. Markah tinggi.',
            'footer_about'    => 'Pek ulang kaji SPM untuk Tingkatan 4 dan 5, dari Kuching, Sarawak.',
            'footer_nav'      => 'Pautan bawah',
            'link_single'     => 'Pek tunggal',
            'link_plans'      => 'Pelan dan harga',
            'link_schools'    => 'Untuk sekolah',
            'footer_copy'     => 'MindSync Sdn. Bhd. (pendaftaran dalam proses). Prototaip TMF3973, kumpulan G05.',
            'tab_nav'         => 'Pantas',
            'tab_home'        => 'Utama',
            'tab_packs'       => 'Pek',
            'tab_cart'        => 'Troli',
            'tab_account'     => 'Akaun',

            'cart_title'      => 'Troli anda',
            'cart_close'      => 'Tutup troli',
            'cart_empty'      => 'Troli anda kosong.',
            'subtotal'        => 'Jumlah kecil',
            'checkout'        => 'Teruskan ke pembayaran',
            'cart_fine'       => 'Anda perlu mendaftar akaun percuma dahulu. Troli anda akan disimpan.',
            'cart_label_one'  => 'Buka troli, 1 item',
            'cart_label_n'    => 'Buka troli, %d item',

            'added'           => '%s telah ditambah',
            'showing_one'     => 'Menunjukkan 1 pek',
            'showing_n'       => 'Menunjukkan %d pek',
            'load_failed'     => 'Pek tidak dapat dimuatkan. Semak sambungan internet anda dan cuba lagi.',
            'add_to_cart'     => 'Tambah ke troli',
            'add_aria'        => 'Tambah %s ke troli',
            'each'            => 'setiap satu',
            'remove'          => 'Buang',
            'one_less'        => 'Kurangkan satu %s',
            'one_more'        => 'Tambah satu lagi %s',
            'ship_plan'       => 'Penghantaran sudah termasuk dalam pelan bulanan.',
            'ship_free'       => 'Anda mendapat penghantaran percuma untuk pek anda.',
            'ship_more'       => 'Tambah 1 lagi pek untuk penghantaran percuma. Kos penghantaran dikira semasa pembayaran.',
            'generic_error'   => 'Berlaku ralat. Sila cuba lagi.',

            'err_session'     => 'Sesi anda telah tamat. Muat semula halaman dan cuba lagi.',
            'err_no_pack'     => 'Pek itu tidak wujud.',
            'err_bad_request' => 'Permintaan tidak sah.',
        ],
    ];
}
