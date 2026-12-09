<?php
class DSTemplateLoader
{
    const TEMPLATE = '../Views/DSTemplate.php';

    public static function register()
    {
        add_filter('theme_page_templates', array(__CLASS__, 'addTemplate'));
        add_filter('template_include', array(__CLASS__, 'selectTemplate'), PHP_INT_MAX);
        add_shortcode('dpt_embed', array(__CLASS__, 'embed'));
    }

    public static function addTemplate($templates)
    {
        $templates[self::TEMPLATE] = 'Digital Screen Prayer Time';
        return $templates;
    }

    public static function selectTemplate($template)
    {
        if (is_page() && get_page_template_slug(get_queried_object_id()) === self::TEMPLATE) {
            return dirname(__DIR__) . '/Views/DSTemplate.php';
        }
        return $template;
    }

    public static function embed($attributes)
    {
        $attributes = shortcode_atts(array('page' => 0, 'height' => 600), $attributes);
        $pageId = filter_var($attributes['page'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        if (!$pageId) {
            return '';
        }
        $page = get_post($pageId);
        if (!$page || $page->post_type !== 'page' || $page->post_status !== 'publish'
            || get_page_template_slug($page) !== self::TEMPLATE) {
            return '';
        }
        return sprintf(
            '<iframe class="dpt-embed" src="%1$s" title="%2$s" height="%3$d" style="width:100%%;height:%3$dpx;border:0"></iframe>',
            esc_url(get_permalink($page)), esc_attr(get_the_title($page)), max(1, absint($attributes['height']))
        );
    }

    public static function screenContent()
    {
        if (post_password_required()) {
            return get_the_password_form();
        }

        $content = get_the_content();
        $postId = get_the_ID();
        // Read what the author configured, even when a builder has cached its rendered HTML.
        if (class_exists('\\Elementor\\Plugin') && get_post_meta($postId, '_elementor_edit_mode', true) === 'builder') {
            $content = \Elementor\Plugin::$instance->db->get_plain_text($postId) ?: $content;
        } elseif (class_exists('SiteOrigin_Panels') && ($panels = get_post_meta($postId, 'panels_data', true))) {
            $widgetText = array();
            $widgets = $panels['widgets'] ?? array();
            array_walk_recursive($widgets, static function ($value, $key) use (&$widgetText) {
                if (is_string($value) && in_array($key, array('text', 'content', 'shortcode'), true)) {
                    $widgetText[] = $value;
                }
            });
            if ($widgetText) {
                $content = implode("\n", $widgetText);
            }
        } elseif (has_blocks($content)) {
            $content = do_blocks($content);
        }

        // Only the plugin's own shortcode output belongs in the standalone document.
        $pattern = get_shortcode_regex(Shortcodes::displayTags());
        preg_match_all('/' . $pattern . '/', wp_strip_all_tags($content), $matches, PREG_SET_ORDER);
        global $shortcode_tags;
        $html = '';
        foreach ($matches as $match) {
            if ($match[1] === '[' && $match[6] === ']') {
                continue;
            }
            $tag = $match[2];
            if (isset($shortcode_tags[$tag])) {
                $html .= call_user_func($shortcode_tags[$tag], shortcode_parse_atts($match[3]), null, $tag);
            }
        }
        return $html;
    }
}

add_action('plugins_loaded', array('DSTemplateLoader', 'register'));
