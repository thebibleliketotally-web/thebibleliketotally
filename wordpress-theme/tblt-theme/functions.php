<?php
if (!defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('custom-logo');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('tblt-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Nunito:wght@400;600;700;800&family=Dancing+Script:wght@700&display=swap', [], null);
    wp_enqueue_style('tblt-style', get_stylesheet_uri(), ['tblt-fonts'], wp_get_theme()->get('Version'));
});

/* Use the logo as the site icon fallback */
add_action('wp_head', function () {
    if (!has_site_icon()) {
        $u = esc_url(get_template_directory_uri() . '/assets/logo.png');
        echo '<link rel="icon" type="image/png" href="' . $u . '">' . "\n";
        echo '<link rel="apple-touch-icon" href="' . $u . '">' . "\n";
    }
    echo '<meta property="og:site_name" content="The Bible, Like Totally">' . "\n";
}, 5);

/* Canonical book order (Old Testament 39, New Testament 27) — used by the header dropdown menus */
function tblt_books() {
    return array(
      'old-testament' => array(
        ['Genesis', 'genesis'],
        ['Exodus', 'exodus'],
        ['Leviticus', 'leviticus'],
        ['Numbers', 'numbers'],
        ['Deuteronomy', 'deuteronomy'],
        ['Joshua', 'joshua'],
        ['Judges', 'judges'],
        ['Ruth', 'ruth'],
        ['1 Samuel', 'i-samuel'],
        ['2 Samuel', 'ii-samuel'],
        ['1 Kings', 'i-kings'],
        ['2 Kings', 'ii-kings'],
        ['1 Chronicles', 'i-chronicles'],
        ['2 Chronicles', 'ii-chronicles'],
        ['Ezra', 'ezra'],
        ['Nehemiah', 'nehemiah'],
        ['Esther', 'esther'],
        ['Job', 'job'],
        ['Psalms', 'psalms'],
        ['Proverbs', 'proverbs'],
        ['Ecclesiastes', 'ecclesiastes'],
        ['Song of Solomon', 'song-of-solomon'],
        ['Isaiah', 'isaiah'],
        ['Jeremiah', 'jeremiah'],
        ['Lamentations', 'lamentations'],
        ['Ezekiel', 'ezekiel'],
        ['Daniel', 'daniel'],
        ['Hosea', 'hosea'],
        ['Joel', 'joel'],
        ['Amos', 'amos'],
        ['Obadiah', 'obadiah'],
        ['Jonah', 'jonah'],
        ['Micah', 'micah'],
        ['Nahum', 'nahum'],
        ['Habakkuk', 'habakkuk'],
        ['Zephaniah', 'zephaniah'],
        ['Haggai', 'haggai'],
        ['Zechariah', 'zechariah'],
        ['Malachi', 'malachi']
      ),
      'new-testament' => array(
        ['Matthew', 'matthew'],
        ['Mark', 'mark'],
        ['Luke', 'luke'],
        ['John', 'john'],
        ['Acts', 'acts'],
        ['Romans', 'romans'],
        ['1 Corinthians', 'i-corinthians'],
        ['2 Corinthians', 'ii-corinthians'],
        ['Galatians', 'galatians'],
        ['Ephesians', 'ephesians'],
        ['Philippians', 'philippians'],
        ['Colossians', 'colossians'],
        ['1 Thessalonians', 'i-thessalonians'],
        ['2 Thessalonians', 'ii-thessalonians'],
        ['1 Timothy', 'i-timothy'],
        ['2 Timothy', 'ii-timothy'],
        ['Titus', 'titus'],
        ['Philemon', 'philemon'],
        ['Hebrews', 'hebrews'],
        ['James', 'james'],
        ['1 Peter', 'i-peter'],
        ['2 Peter', 'ii-peter'],
        ['1 John', 'i-john'],
        ['2 John', 'ii-john'],
        ['3 John', 'iii-john'],
        ['Jude', 'jude'],
        ['Revelation', 'revelation']
      ),
    );
}

/* Highlight the current page in the main nav */
function tblt_active($slug) {
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    return ($path === $slug || strpos($path, $slug . '/') === 0) ? ' class="active"' : '';
}

/* Per-template SEO title/description helper */
function tblt_meta($title, $desc) {
    $GLOBALS['tblt_desc'] = $desc;
    add_filter('pre_get_document_title', function () use ($title) { return $title; }, 99);
}

/* Clean up the head a little */
remove_action('wp_head', 'wp_generator');

/* 301 redirects from the old GitHub-hosted .html addresses */
add_action('template_redirect', function () {
    $path = strtolower(trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'));
    $map = [
        'index.html'           => '',
        'old-testament.html'   => 'old-testament/',
        'new-testament.html'   => 'new-testament/',
        'all-books.html'       => 'all-books/',
        'about.html'           => 'about/',
        'join.html'            => 'join/',
        'contact.html'         => 'totally-contact-us/',
        'terms.html'           => 'terms-of-use/',
        'privacy.html'         => 'privacy-policy/',
        'thebibleliketotally_homepage.html' => '',
    ];
    if (isset($map[$path])) {
        $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
        wp_safe_redirect(home_url('/' . $map[$path]) . $qs, 301);
        exit;
    }
}, 1);

/* Keep account / checkout pages out of search engines and out of the Jetpack sitemap */
function tblt_private_slugs() {
    return ['log-in-2','sign-up-2','reset-password-2','reset-password','account-2','my-profile-2','order-confirmation-2','order-failed-2','checkout'];
}
add_filter('wp_robots', function ($robots) {
    if (is_page(tblt_private_slugs())) {
        $robots['noindex'] = true;
        $robots['follow']  = true;
        unset($robots['max-image-preview']);
    }
    return $robots;
});
add_filter('jetpack_sitemap_skip_post', function ($skip, $post) {
    if ($post && $post->post_type === 'page' && in_array($post->post_name, tblt_private_slugs(), true)) {
        return true;
    }
    return $skip;
}, 10, 2);


/* ---- Free sample: Genesis chapters 1-5 ----
   Everyone can read Genesis up to the "Chapter 6" heading. Past that point the text is cut on the
   server, so non-members never receive it (a blurred placeholder is shown instead). Active members of ProfilePress plans 3, 4 or 5
   (Monthly, Annual, Lifetime) and site admins see the whole book.
   IMPORTANT: in ProfilePress, the Genesis page must NOT be covered by the members-only rule,
   or visitors will be blocked before this code runs. */
function tblt_is_member() {
    if (current_user_can('manage_options')) return true;
    if (!is_user_logged_in() || !function_exists('ppress_has_active_subscription')) return false;
    $uid = get_current_user_id();
    foreach (array(3, 4, 5) as $plan_id) {
        if (ppress_has_active_subscription($uid, $plan_id)) return true;
    }
    return false;
}

/* Blurred "keep reading" preview. The blurred text is PLACEHOLDER filler, never the real chapters,
   so nothing can be recovered with View Source or by removing the CSS blur. */
function tblt_genesis_locked_preview() {
    $filler = array(
        'Like, totally keep reading, because the story only gets bigger from here and every chapter has a moment you will want to remember.',
        'There is so much more waiting on the next page, with real people, real choices, and a God who keeps showing up in the middle of it all.',
        'Pull up a chair and stay a while, since this part of the book is packed with promises, surprises, and some seriously good lessons.',
        'Every verse in this stretch is written in the same chill, modern voice you just read, so it feels like a friend is telling you the story.',
        'Keep going and you will see how one family, one promise, and one very long journey change everything that comes after.',
        'This is where the plot thickens, and you will want to read every single line without skipping ahead to the end.',
    );
    $out  = '<div class="tblt-locked"><div class="tblt-locked-text" aria-hidden="true"><h2>Chapter 6</h2>';
    foreach ($filler as $para) { $out .= '<p>' . esc_html($para) . '</p>'; }
    $out .= '<h2>Chapter 7</h2>';
    foreach (array_slice($filler, 0, 3) as $para) { $out .= '<p>' . esc_html($para) . '</p>'; }
    $out .= '</div><div class="tblt-locked-cta"><h3>Keep reading Genesis 🌊</h3>'
          . '<p>Chapters 1–5 are free. Join to read Genesis 6–50 and all 66 Books in the same totally chill voice. Plans start at $6.60 a month.</p>'
          . '<a class="tblt-sample-btn" href="' . esc_url(home_url('/join/')) . '">See Plans &amp; Join →</a>'
          . '<p class="tblt-locked-login">Already a member? <a href="' . esc_url(home_url('/log-in-2/')) . '">Log in</a></p>'
          . '</div></div>';
    return $out;
}

add_filter('the_content', function ($content) {
    if (!is_page('genesis') || !is_main_query() || !in_the_loop() || tblt_is_member()) return $content;
    // Keep everything before the heading that starts Chapter 6, then add the blurred placeholder preview.
    if (preg_match('/<(?!\/)[^>]*>\s*(?:<(?!\/)[^>]*>\s*)*Chapter\s+6\b/i', $content, $m, PREG_OFFSET_CAPTURE)) {
        return substr($content, 0, $m[0][1]) . tblt_genesis_locked_preview();
    }
    // Fail closed: if the Chapter 6 heading can't be found, show only the placeholder preview, never the book.
    return tblt_genesis_locked_preview();
}, 9);
