<?php
/**
 * D.A.M.C Web 2.42.18 — Programación de cambio de nombre en la parte pública.
 * La fecha se configura en Apariencia → Personalizar → Cambio de nombre.
 * Sin fecha configurada, no cambia nada. Los archivos y flujos del login y
 * administración siguen intactos.
 */
if (!defined('ABSPATH')) exit;

/** Valida una fecha exacta de calendario, sin aceptar valores relativos. */
function damc_rebrand_sanitize_date($date) {
  $date = trim((string)$date);
  if ($date === '') return '';
  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return '';
  $parts = explode('-', $date);
  if (!checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) return '';
  $year = (int)$parts[0];
  return ($year >= 2026 && $year <= 2100) ? $date : '';
}

function damc_rebrand_register_customizer($wp_customize) {
  $wp_customize->add_section('damc_rebrand_section',array(
    'title'       => 'Cambio de nombre · D.A.M.C',
    'description' => 'Programa el cambio público de D.A.M.C Web a D.A.M.C. Se aplica a partir de las 00:00 del día elegido (hora de Chile). No cambia las URLs ni el nombre interno del tema y no modifica el login ni /wp-admin/. Deja la fecha vacía para desactivar la programación.',
    'priority'    => 30,
  ));
  $wp_customize->add_setting('damc_rebrand_date',array(
    'default'           => '2026-11-02',
    'type'              => 'theme_mod',
    'sanitize_callback' => 'damc_rebrand_sanitize_date',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control('damc_rebrand_date',array(
    'label'       => 'Fecha del cambio de nombre',
    'description' => 'Formato año-mes-día. El cambio se activa desde las 00:00 de Chile. Elige el día que quieras.',
    'section'     => 'damc_rebrand_section',
    'type'        => 'date',
    'input_attrs' => array('min'=>'2026-01-01','max'=>'2100-12-31'),
  ));
  $wp_customize->add_setting('damc_rebrand_show_notice',array(
    'default'           => true,
    'type'              => 'theme_mod',
    'sanitize_callback' => function($value) { return (bool)$value; },
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control('damc_rebrand_show_notice',array(
    'label'   => 'Mostrar aviso y cuenta regresiva antes del cambio',
    'section' => 'damc_rebrand_section',
    'type'    => 'checkbox',
  ));
}
add_action('customize_register','damc_rebrand_register_customizer');

function damc_rebrand_local_midnight() {
  $date = damc_rebrand_sanitize_date(get_theme_mod('damc_rebrand_date','2026-11-02'));
  if ($date === '') return 0;
  $zone = new DateTimeZone('America/Santiago');
  $start = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $zone);
  return $start instanceof DateTimeImmutable ? $start->getTimestamp() : 0;
}

/** Solo identidad visual pública: excluye login, validación facial, admin y APIs. */
function damc_rebrand_is_public_view() {
  if (is_admin() || (function_exists('wp_doing_ajax') && wp_doing_ajax())) return false;
  if (defined('REST_REQUEST') && REST_REQUEST) return false;
  if (defined('DOING_CRON') && DOING_CRON) return false;
  if (defined('WP_CLI') && WP_CLI) return false;
  if (function_exists('is_feed') && is_feed()) return false;
  if (function_exists('is_page') && is_page(array('login','validacion-facial'))) return false;
  return true;
}
function damc_rebrand_is_active() {
  if (!damc_rebrand_is_public_view()) return false;
  $start = damc_rebrand_local_midnight();
  return $start > 0 && time() >= $start;
}
function damc_rebrand_is_upcoming() {
  if (!damc_rebrand_is_public_view()) return false;
  $start = damc_rebrand_local_midnight();
  return $start > 0 && time() < $start;
}

/** Marca pública en títulos generados con bloginfo/get_bloginfo(). */
function damc_rebrand_site_title($value) {
  return damc_rebrand_is_active() ? 'D.A.M.C' : $value;
}
add_filter('option_blogname','damc_rebrand_site_title',99);
/** Logo/título del menú principal, incluso cuando existe una personalización previa. */
add_filter('theme_mod_damc_pro_brand_title','damc_rebrand_site_title',99);

/**
 * Cambia únicamente texto visible, sin reescribir URLs, atributos, HTML de
 * formularios, scripts, estilos, JSON-LD ni bloques pre/code/textarea.
 */
function damc_rebrand_replace_visible_brand($html) {
  if (!is_string($html) || strpos($html,'D.A.M.C Web') === false) return $html;
  $chunks = preg_split('~(<(?:script|style|noscript|textarea|pre|code|template)\b[^>]*>.*?</(?:script|style|noscript|textarea|pre|code|template)\s*>|<!--.*?-->|<[^>]*>)~is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
  if (!is_array($chunks)) return $html;
  foreach ($chunks as &$part) {
    if ($part !== '' && $part[0] !== '<') {
      $part = str_replace('D.A.M.C Web','D.A.M.C',$part);
    }
  }
  unset($part);
  return implode('', $chunks);
}
function damc_rebrand_frontend_buffer() {
  if (!damc_rebrand_is_active()) return;
  if (function_exists('is_404') && is_404()) {
    // Los 404 HTML públicos también muestran la marca actualizada.
  }
  if (headers_sent()) return;
  ob_start('damc_rebrand_replace_visible_brand');
}
add_action('template_redirect','damc_rebrand_frontend_buffer',1);

/** Aviso público antes de la fecha: no se muestra en login o /wp-admin/. */
function damc_rebrand_public_banner() {
  if (!damc_rebrand_is_upcoming() || !get_theme_mod('damc_rebrand_show_notice',true)) return;
  $stamp = damc_rebrand_local_midnight();
  $zone = new DateTimeZone('America/Santiago');
  $date_iso = (new DateTimeImmutable('@'.$stamp))->setTimezone($zone)->format('c');
  $english = function_exists('damc_web_is_english_section') && damc_web_is_english_section();
  $date_text = wp_date('j \d\e F \d\e Y',$stamp,$zone);
  $tagline = $english ? 'A new name is coming' : 'Próximamente, un nuevo nombre';
  $from = $english ? 'D.A.M.C Web becomes D.A.M.C' : 'D.A.M.C Web se convertirá en D.A.M.C';
  $prefix = $english ? 'Scheduled for' : 'Cambio programado para el';
  ?>
  <aside class="damc-rebrand-banner" data-damc-rebrand-target="<?php echo esc_attr($date_iso); ?>" role="status" aria-label="<?php echo esc_attr($tagline); ?>">
    <div class="damc-rebrand-sparks" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
    <div class="damc-rebrand-cinema" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
    <div class="damc-rebrand-inner">
      <span class="damc-rebrand-graphic" aria-hidden="true"><span class="damc-rebrand-graphic-ring"></span><span class="damc-rebrand-graphic-letter">D</span></span>
      <div class="damc-rebrand-copy">
        <span class="damc-rebrand-overline"><?php echo esc_html($tagline); ?></span>
        <strong><?php echo esc_html($from); ?></strong>
        <span class="damc-rebrand-date"><?php echo esc_html($prefix.' '.$date_text); ?> · <?php echo esc_html($english ? '00:00 Chile time' : '00:00, hora de Chile'); ?></span>
      </div>
      <div class="damc-rebrand-timer damc-rebrand-timer-orbit" role="timer" aria-live="off" aria-label="<?php echo esc_attr($english ? 'Time remaining' : 'Tiempo restante'); ?>">
        <span class="damc-orbit-glare" aria-hidden="true"></span>
        <div class="damc-orbit-header" aria-hidden="true">
          <span class="damc-orbit-live"><i></i><?php echo esc_html($english ? 'LIVE • NEW IDENTITY' : 'EN VIVO • NUEVA IDENTIDAD'); ?></span>
          <span class="damc-orbit-state" data-rebrand-phase><?php echo esc_html($english ? 'COMING SOON' : 'PRÓXIMAMENTE'); ?></span>
        </div>
        <div class="damc-orbit-stage" aria-hidden="true">
          <div class="damc-orbit-core" data-rebrand-unit="days" style="--damc-ring:0deg">
            <span class="damc-orbit-runner"></span>
            <div class="damc-orbit-core-content">
              <b data-rebrand-days>—</b>
              <small><?php echo esc_html($english ? 'DAYS LEFT' : 'DÍAS RESTANTES'); ?></small>
            </div>
          </div>
          <div class="damc-orbit-slots">
            <div class="damc-orbit-slot" data-rebrand-unit="hours" style="--damc-ring:0deg">
              <span class="damc-orbit-mini-label"><?php echo esc_html($english ? 'HOURS' : 'HORAS'); ?></span>
              <b data-rebrand-hours>--</b>
              <span class="damc-orbit-mini-track"></span>
            </div>
            <div class="damc-orbit-slot" data-rebrand-unit="minutes" style="--damc-ring:0deg">
              <span class="damc-orbit-mini-label"><?php echo esc_html($english ? 'MINUTES' : 'MINUTOS'); ?></span>
              <b data-rebrand-minutes>--</b>
              <span class="damc-orbit-mini-track"></span>
            </div>
            <div class="damc-orbit-slot damc-orbit-slot-seconds" data-rebrand-unit="seconds" style="--damc-ring:0deg">
              <span class="damc-orbit-mini-label"><?php echo esc_html($english ? 'SECONDS' : 'SEGUNDOS'); ?></span>
              <b data-rebrand-seconds>--</b>
              <span class="damc-orbit-mini-track"></span>
            </div>
          </div>
        </div>
        <div class="damc-orbit-bottom" aria-hidden="true">
          <span class="damc-orbit-bottom-label"><?php echo esc_html($english ? 'NEXT DAY MILESTONE' : 'PRÓXIMO CAMBIO DE DÍA'); ?></span>
          <span class="damc-orbit-percentage" data-rebrand-percent>0%</span>
        </div>
        <div class="damc-rebrand-progress damc-orbit-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="<?php echo esc_attr($english ? 'Progress to next countdown day' : 'Progreso hasta el siguiente día de la cuenta regresiva'); ?>">
          <span data-rebrand-progress></span>
        </div>
      </div>
    </div>
  </aside>
  <?php
}
add_action('wp_body_open','damc_rebrand_public_banner',11);

function damc_rebrand_enqueue_public_assets() {
  if (!damc_rebrand_is_upcoming() || !get_theme_mod('damc_rebrand_show_notice',true)) return;
  $base = get_template_directory();
  $uri = get_template_directory_uri();
  wp_enqueue_style('damc-rebrand-notice',$uri.'/assets/css/rebranding-programado-24213.css',array(),filemtime($base.'/assets/css/rebranding-programado-24213.css'));
  wp_enqueue_script('damc-rebrand-notice',$uri.'/assets/js/rebranding-programado-24213.js',array(),filemtime($base.'/assets/js/rebranding-programado-24213.js'),true);
}
add_action('wp_enqueue_scripts','damc_rebrand_enqueue_public_assets',65);
