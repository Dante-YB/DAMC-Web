<?php
/**
 * D.A.M.C Web v2.42.25 — control opcional de clic derecho en el sitio público.
 * No modifica las páginas /login/, /wp-admin/ ni el menú del navegador fuera del sitio.
 */
if (!defined('ABSPATH')) exit;

function damc_24225_sanitize_context_menu($value) {
    return ((string) $value === '1') ? '1' : '0';
}

function damc_24225_register_context_menu_setting() {
    register_setting('damc_24225_context_menu_settings', 'damc_24225_disable_public_contextmenu', array(
        'type' => 'string',
        'default' => '0',
        'sanitize_callback' => 'damc_24225_sanitize_context_menu',
    ));
}
add_action('admin_init', 'damc_24225_register_context_menu_setting');

function damc_24225_context_menu_page() {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('No tienes permisos para cambiar esta opción.', 'damc-web'));
    }
    $enabled = get_option('damc_24225_disable_public_contextmenu', '0') === '1';
    ?>
    <div class="wrap" style="max-width:840px">
        <h1>D.A.M.C Web · Menú de clic derecho</h1>
        <p>Configura si deseas ocultar el menú contextual nativo al hacer <strong>clic derecho con el mouse</strong> en páginas públicas del sitio.</p>
        <?php if (isset($_GET['settings-updated']) && sanitize_text_field(wp_unslash($_GET['settings-updated'])) === 'true'): ?>
            <div class="notice notice-success is-dismissible"><p>Configuración guardada. Si tienes caché, espera su actualización o vacíala.</p></div>
        <?php endif; ?>
        <form method="post" action="options.php">
            <?php settings_fields('damc_24225_context_menu_settings'); ?>
            <table class="form-table" role="presentation">
                <tbody>
                <tr>
                    <th scope="row">Menú contextual público</th>
                    <td>
                        <input type="hidden" name="damc_24225_disable_public_contextmenu" value="0" />
                        <label for="damc_24225_disable_public_contextmenu">
                            <input type="checkbox" id="damc_24225_disable_public_contextmenu" name="damc_24225_disable_public_contextmenu" value="1" <?php checked($enabled); ?> />
                            <strong>Bloquear el clic derecho en el sitio público</strong>
                        </label>
                        <p class="description">Desactivado por defecto. No afecta /login/ ni /wp-admin/. Tampoco interfiere con formularios, campos de texto o clic derecho iniciado en dispositivos táctiles.</p>
                    </td>
                </tr>
                </tbody>
            </table>
            <?php submit_button('Guardar configuración'); ?>
        </form>
        <div class="notice notice-info inline" style="margin-top:20px">
            <p><strong>Importante:</strong> esto solo oculta el menú contextual del navegador dentro de las páginas públicas del sitio. No impide que los visitantes vean el código fuente, utilicen herramientas de desarrollador o guarden contenido por otros medios. Puede dificultar algunas acciones habituales, por lo que conviene activarlo solo si realmente lo necesitas.</p>
        </div>
        <p><strong>Estado actual:</strong> <?php echo $enabled ? '<span style="color:#087f3f;font-weight:600">Activado</span>' : '<span style="font-weight:600">Desactivado</span>'; ?></p>
    </div>
    <?php
}

function damc_24225_context_menu_admin_menu() {
    // En el panel D.A.M.C Web existente; NO sustituye la navegación de WordPress.
    add_submenu_page(
        'damc-web-settings',
        'Clic derecho · D.A.M.C Web',
        'Clic derecho',
        'manage_options',
        'damc-contextmenu-24225',
        'damc_24225_context_menu_page'
    );
}
add_action('admin_menu', 'damc_24225_context_menu_admin_menu', 35);

function damc_24225_enqueue_public_context_menu_script() {
    if (is_admin() || get_option('damc_24225_disable_public_contextmenu', '0') !== '1') {
        return;
    }

    // No intervenir en páginas de acceso, recuperación facial ni solicitudes especiales.
    if (is_page(array('login', 'validacion-facial'))) {
        return;
    }

    $path = isset($_SERVER['REQUEST_URI'])
        ? (string) wp_parse_url(esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])), PHP_URL_PATH)
        : '';
    if (preg_match('~/(?:wp-admin|wp-login\.php|login|validacion-facial)(?:/|$)~i', $path)) {
        return;
    }

    $relative = '/assets/js/contextmenu-public-24225.js';
    $absolute = get_template_directory() . $relative;
    wp_enqueue_script(
        'damc-24225-contextmenu-public',
        get_template_directory_uri() . $relative,
        array(),
        is_file($absolute) ? (string) filemtime($absolute) : damc_web_theme_version(),
        true
    );
}
add_action('wp_enqueue_scripts', 'damc_24225_enqueue_public_context_menu_script', 90);

// Limpia cachés de páginas al cambiar el ajuste (incluye LiteSpeed, cuando existe).
function damc_24225_context_menu_purge_cache() {
    if (function_exists('damc_web_purge_status_caches')) {
        damc_web_purge_status_caches();
    } else {
        do_action('litespeed_purge_all');
    }
}
add_action('update_option_damc_24225_disable_public_contextmenu', 'damc_24225_context_menu_purge_cache', 10, 0);
add_action('add_option_damc_24225_disable_public_contextmenu', 'damc_24225_context_menu_purge_cache', 10, 0);
