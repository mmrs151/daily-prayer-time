<?php /* Template Name: Digital Screen Prayer Time */
defined('ABSPATH') || exit;

nocache_headers();
the_post();
$content = DSTemplateLoader::screenContent();
$assets = plugins_url('Assets/', dirname(__DIR__) . '/daily-prayer-time.php');
$version = DPT_PLUGIN_VERSION;
$styles = new UpdateStyles();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html(get_the_title()); ?></title>
    <link rel="stylesheet" href="<?php echo esc_url($assets . 'css/bootstrap.min.css?ver=' . $version); ?>">
    <link rel="stylesheet" href="<?php echo esc_url($assets . 'css/styles.css?ver=' . filemtime(dirname(__DIR__) . '/Assets/css/styles.css')); ?>">
    <link rel="stylesheet" href="<?php echo esc_url($assets . 'css/vergestyles.css?ver=' . $version); ?>">
</head>
<body class="google-font">
<div class="entry-content"><?php echo $content; ?></div>
<?php // Preserve CSS combinators and quoted font names while preventing an HTML end tag inside raw CSS. ?>
<style id="dpt-screen-options"><?php echo str_ireplace('</style', '<\/style', $styles->getCss() . "\n" . get_option('ds-additional-css', '')); ?></style>
<script src="<?php echo esc_url(includes_url('js/jquery/jquery.min.js')); ?>"></script>
<script>var timetable_params = <?php echo wp_json_encode(AssetsLoader::scriptParams(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;</script>
<?php
foreach (array('bootstrap.bundle.min.js', 'jquery.blockUI-2.70.js', 'jquery.marquee.min.js', 'NoSleep.min.js', 'iconify.min.js', 'dpt.js') as $script) {
    $revision = $script === 'dpt.js' ? filemtime(dirname(__DIR__) . '/Assets/js/dpt.js') : $version;
    echo '<script src="' . esc_url($assets . 'js/' . $script . '?ver=' . $revision) . '"></script>' . "\n";
}
?>
</body>
</html>
