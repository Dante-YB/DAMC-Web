<?php
/** D.A.M.C Web v2.43.25 — retirar únicamente las páginas del canal, de forma recuperable. */
if (!defined('ABSPATH')) exit;

function damc_24325_retire_tv_pages() {
    if (!current_user_can('manage_options')) return;
    if (get_option('damc_tv_pages_retired_24325') === 'yes') return;
    foreach (array('damc-tv', 'english/damc-tv') as $slug) {
        $page = get_page_by_path($slug, OBJECT, 'page');
        if (!$page instanceof WP_Post || $page->post_status === 'trash') continue;
        // Evita el borrado definitivo en instalaciones con la papelera deshabilitada.
        if (defined('EMPTY_TRASH_DAYS') && (int)EMPTY_TRASH_DAYS === 0) {
            wp_update_post(array('ID' => $page->ID, 'post_status' => 'draft'));
        } else {
            wp_trash_post($page->ID);
        }
    }
    update_option('damc_tv_pages_retired_24325', 'yes', false);
    flush_rewrite_rules(false);
}
add_action('admin_init', 'damc_24325_retire_tv_pages', 100);

// Impide que la URL antigua muestre una página aunque siga publicada por caché o por una actualización pendiente.
function damc_24325_tv_is_retired_url($url) {
    $path = (string)wp_parse_url((string)$url, PHP_URL_PATH);
    $path = trim(rawurldecode($path), '/');
    foreach (array('damc-tv', 'english/damc-tv') as $suffix) {
        if ($path === $suffix || substr($path, -strlen('/'.$suffix)) === '/'.$suffix) return true;
    }
    return false;
}
add_action('template_redirect', function () {
    if (is_admin() || !damc_24325_tv_is_retired_url($_SERVER['REQUEST_URI'] ?? '')) return;
    global $wp_query;
    if ($wp_query instanceof WP_Query) $wp_query->set_404();
    status_header(404);
    nocache_headers();
}, 0);
add_filter('redirect_canonical', function ($redirect) {
    return damc_24325_tv_is_retired_url($_SERVER['REQUEST_URI'] ?? '') ? false : $redirect;
}, 9);

add_filter('wp_nav_menu_objects', function ($items) {
    return array_values(array_filter($items, function ($item) {
        if (!is_object($item)) return true;
        if (isset($item->url) && damc_24325_tv_is_retired_url($item->url)) return false;
        return empty($item->object_id) || !in_array(get_post_field('post_name', (int)$item->object_id), array('damc-tv'), true);
    }));
}, 10);
