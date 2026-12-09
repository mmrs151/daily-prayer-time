<?php
// Run on the disposable site, once per active theme. Builder checks run when installed.
if (!defined('WP_CLI') || !WP_CLI || get_option('blogname') !== 'DPT Tests') {
    throw new RuntimeException('This fixture requires the disposable DPT test site.');
}

function dpt_screen_assert($condition, $message) {
    if (!$condition) {
        throw new RuntimeException(wp_get_theme()->get('Name') . ' / ' . $message);
    }
}

function dpt_screen_page($content, $standalone = true) {
    $id = wp_insert_post(array(
        'post_type' => 'page', 'post_status' => 'publish',
        'post_title' => 'DPT isolation fixture', 'post_content' => $content,
    ), true);
    dpt_screen_assert(!is_wp_error($id), 'Could not create test page');
    if ($standalone) {
        update_post_meta($id, '_wp_page_template', DSTemplateLoader::TEMPLATE);
    }
    return $id;
}

function dpt_screen_visit($id) {
    global $wp_query, $wp_the_query;
    $wp_query = new WP_Query(array('page_id' => $id));
    $wp_the_query = $wp_query;
    $template = apply_filters('template_include', 'host-template');
    dpt_screen_assert(realpath($template) === realpath(__DIR__ . '/../Views/DSTemplate.php'), 'Incorrect screen template');
    ob_start();
    include $template;
    $html = ob_get_clean();
    foreach (array('DPT-HOST-RULE', 'DPT-HOST-WRAPPER', 'DPT-HOST-WIDGET') as $marker) {
        dpt_screen_assert(!str_contains($html, $marker), "Host output reached display: $marker");
    }
    dpt_screen_assert(str_contains($html, '.clock > li') && str_contains($html, 'admin-ajax.php'), 'Lost screen CSS or AJAX configuration');
    dpt_screen_assert(substr_count($html, 'js/dpt.js?') === 1, 'Incorrect runtime script count');
    return $html;
}

delete_option('template-chbox');
delete_option('dsTemplate');
update_option('ds-additional-css', '.clock > li { letter-spacing: 1px }');
add_action('wp_head', static function () { echo '<style>/*DPT-HOST-RULE*/ul li {font-size:9px!important}</style>'; });
add_action('wp_footer', static function () { echo '<div>DPT-HOST-WIDGET</div>'; });
add_filter('the_content', static function ($html) { return '<section class="DPT-HOST-WRAPPER">' . $html . '</section>'; }, 999);

$block = '<!-- wp:group --><div class="wp-block-group" style="font:9px serif!important">'
    . '<!-- wp:shortcode -->[digital_screen view="vertical"]<!-- /wp:shortcode --></div><!-- /wp:group -->';
$screen = dpt_screen_page($block);
$html = dpt_screen_visit($screen);
dpt_screen_assert(substr_count($html, 'id="hours"') === 1 && str_contains($html, 'vertical-time'), 'Lost portrait clock');
dpt_screen_assert(!str_contains($html, 'font:9px') && str_contains($html, 'Fajr'), 'Lost timetable or retained block CSS');

$embed = do_shortcode('[dpt_embed page="' . $screen . '" height="450"]');
dpt_screen_assert(str_contains($embed, 'src="' . esc_url(get_permalink($screen)) . '"') && str_contains($embed, 'height:450px'), 'Incorrect embed target or height');
$ordinary = dpt_screen_page('[dailytable_vertical]', false);
dpt_screen_assert(do_shortcode('[dpt_embed page="' . $ordinary . '"]') === '', 'Embedded an ordinary page');
dpt_screen_assert(do_shortcode('[dpt_embed page="invalid"]') === '', 'Invalid ID fell back to current page');

$locked = dpt_screen_page('[digital_screen]');
wp_update_post(array('ID' => $locked, 'post_password' => 'local-only'));
$html = dpt_screen_visit($locked);
dpt_screen_assert(str_contains($html, 'post_password') && !str_contains($html, 'id="hours"'), 'Password-protected content escaped');

if (defined('ELEMENTOR_VERSION')) {
    $id = dpt_screen_page('');
    $element = array('id' => '5c1072a', 'elType' => 'widget', 'widgetType' => 'shortcode',
        'settings' => array('shortcode' => '[digital_screen view="vertical"]'), 'elements' => array());
    $section = array('id' => '6a5097c', 'elType' => 'container',
        'settings' => array('background_background' => 'classic', 'background_color' => '#ff00ff'), 'elements' => array($element));
    update_post_meta($id, '_elementor_edit_mode', 'builder');
    update_post_meta($id, '_elementor_template_type', 'wp-page');
    update_post_meta($id, '_elementor_data', wp_slash(wp_json_encode(array($section))));
    $html = dpt_screen_visit($id);
    dpt_screen_assert(str_contains($html, 'vertical-time') && !str_contains($html, 'elementor-widget'), 'Elementor shortcode widget failed');
}

if (class_exists('SiteOrigin_Panels')) {
    $id = dpt_screen_page('');
    update_post_meta($id, 'panels_data', array(
        'widgets' => array(array('title' => 'DPT-HOST-WIDGET', 'text' => '[digital_screen view="vertical"]',
            'panels_info' => array('class' => 'WP_Widget_Text', 'grid' => 0, 'cell' => 0, 'id' => 0))),
        'grids' => array(array('cells' => 1, 'style' => array('background' => '#ff00ff'))),
        'grid_cells' => array(array('grid' => 0, 'weight' => 1)),
    ));
    $html = dpt_screen_visit($id);
    dpt_screen_assert(str_contains($html, 'vertical-time') && !str_contains($html, 'panel-grid'), 'SiteOrigin widget failed');
}
echo 'PASS: screen isolation on ' . wp_get_theme()->get('Name') . "\n";
