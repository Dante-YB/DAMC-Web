<?php
/** D.A.M.C Web v2.45.0 — página institucional «¿Qué es D.A.M.C?» bilingüe.
 *  Crea automáticamente /que-es-damc/ y /english/about/ (cuando exista la raíz /english/),
 *  encola su CSS solo en esas páginas y expone los textos base en el Personalizador.
 *  Patrón de creación de páginas: sala de prensa v2.42.0. */
if (!defined('ABSPATH')) exit;

/** Textos base de la página. Par: ES / EN. Editables en el Personalizador. */
function damc_2450_defaults(){
  return array(
    'kicker'    => array('D.A.M.C WEB · IDENTIDAD DEL PROYECTO', 'D.A.M.C WEB · PROJECT IDENTITY'),
    'intro'     => array(
      'La identidad detrás de este sitio: qué es D.A.M.C, para qué existe y qué puedes encontrar aquí.',
      'The identity behind this site: what D.A.M.C is, why it exists and what you can find here.'),
    'identidad' => array(
      'D.A.M.C es un proyecto independiente de identidad y comunicación digital. D.A.M.C Web es su espacio oficial: una plataforma propia donde el proyecto se presenta, se comunica y se relaciona con su comunidad, sin depender de terceros para contar quién es.',
      'D.A.M.C is an independent identity and digital communication project. D.A.M.C Web is its official space: a platform of its own where the project presents itself, communicates and relates to its community, without relying on third parties to tell its story.'),
    'mission'   => array(
      'Existe para reunir la presencia digital de D.A.M.C en un solo lugar: contenido, comunidad, prensa y proyectos, con una identidad visual propia y un estándar de calidad que mejora versión a versión.',
      'It exists to bring the digital presence of D.A.M.C together in one place: content, community, press and projects, with a visual identity of its own and a quality standard that improves version by version.'),
    'gabinete'  => array(
      'La sección insignia del sitio: un proyecto futuro presentado con identidad institucional propia, la ilustración de La Moneda y una cuenta regresiva hacia el 11 de marzo de 2046, 12:00 (hora de Chile continental).',
      'The flagship section of the site: a future project presented with its own institutional identity, the La Moneda illustration and a countdown to March 11, 2046, 12:00 (continental Chile time).'),
    'note'      => array(
      'La cuenta regresiva se presenta como el horizonte de un proyecto futuro; no constituye una afirmación de investidura ni un nombramiento confirmado.',
      'The countdown is presented as the horizon of a future project; it is not a claim of investiture or a confirmed appointment.'),
    'cta'       => array('¿Conversamos?', 'Shall we talk?'),
  );
}

/** Devuelve un texto de la página en el idioma actual de la sección. */
function damc_2450_txt($key, $english){
  $defaults = damc_2450_defaults();
  $pair = isset($defaults[$key]) ? $defaults[$key] : array('', '');
  $mod  = 'damc_about_'.$key.'_'.($english ? 'en' : 'es');
  $default = $english ? $pair[1] : $pair[0];
  $value = get_theme_mod($mod, $default);
  return ($value === '') ? $default : $value;
}

/** Creación automática de las páginas ES/EN (una sola vez, con marca de estado). */
function damc_2450_ensure_pages(){
  if (!current_user_can('manage_options')) return;
  $state = (string) get_option('damc_about_pages_2450', '');
  if ($state === '2.45.0') return;

  $template_ready = false;

  // Página en español (no depende de la raíz /english/).
  if (!get_page_by_path('que-es-damc', OBJECT, 'page')) {
    $id = wp_insert_post(array(
      'post_type'   => 'page',
      'post_status' => 'publish',
      'post_title'  => '¿Qué es D.A.M.C?',
      'post_name'   => 'que-es-damc',
      'post_parent' => 0,
      'post_content'=> '',
    ), true);
    if (!is_wp_error($id) && $id) {
      update_post_meta((int)$id, '_wp_page_template', 'page-que-es-damc.php');
      $template_ready = true;
    }
  }

  // Pareja inglesa: requiere la página raíz /english/ (igual que la sala de prensa).
  $root = get_page_by_path('english', OBJECT, 'page');
  if ($root) {
    if (!get_page_by_path('english/about', OBJECT, 'page')) {
      $id = wp_insert_post(array(
        'post_type'   => 'page',
        'post_status' => 'publish',
        'post_title'  => 'What is D.A.M.C?',
        'post_name'   => 'about',
        'post_parent' => (int) $root->ID,
        'post_content'=> '',
      ), true);
      if (!is_wp_error($id) && $id) {
        update_post_meta((int)$id, '_wp_page_template', 'page-que-es-damc.php');
        $template_ready = true;
      }
    }
    update_option('damc_about_pages_2450', '2.45.0', false);
  } elseif ($template_ready || $state === '') {
    // ES listo; la pareja EN se creará automáticamente cuando exista la raíz /english/.
    update_option('damc_about_pages_2450', 'es-solo', false);
  }
}
add_action('admin_init', 'damc_2450_ensure_pages', 30);
add_action('after_switch_theme', 'damc_2450_ensure_pages', 50);

/** ¿Estamos en alguna de las páginas «¿Qué es D.A.M.C?»? */
function damc_2450_is_about_page($page = null){
  $page = $page ?: get_queried_object();
  if (!$page instanceof WP_Post || $page->post_type !== 'page') return false;
  if (get_post_meta($page->ID, '_wp_page_template', true) === 'page-que-es-damc.php') return true;
  return in_array(get_page_uri($page), array('que-es-damc', 'english/about'), true);
}

/** CSS de la página, solo cuando se visita (patrón filemtime del tema). */
add_action('wp_enqueue_scripts', function () {
  if (!damc_2450_is_about_page()) return;
  $file = get_template_directory().'/assets/css/que-es-damc-2450.css';
  if (!is_file($file)) return;
  wp_enqueue_style(
    'damc-que-es-damc-2450',
    get_template_directory_uri().'/assets/css/que-es-damc-2450.css',
    array('damc-web-style'),
    filemtime($file)
  );
}, 60);

/** Textos editables: Apariencia → Personalizar → «¿Qué es D.A.M.C? · Textos». */
function damc_2450_customize($wp_customize){
  $wp_customize->add_section('damc_about_2450', array(
    'title'       => '¿Qué es D.A.M.C? · Textos',
    'priority'    => 34,
    'description' => 'Textos base de la página «¿Qué es D.A.M.C?» y su versión inglesa. Si dejas un campo vacío se usa el texto base del tema.',
  ));
  $fields = array(
    'kicker_es'    => array('Etiqueta superior · ES', 'text'),
    'intro_es'     => array('Introducción del hero · ES', 'textarea'),
    'identidad_es' => array('Párrafo de identidad · ES', 'textarea'),
    'mission_es'   => array('Párrafo de propósito · ES', 'textarea'),
    'gabinete_es'  => array('Párrafo del Gabinete 2046 · ES', 'textarea'),
    'note_es'      => array('Nota aclaratoria · ES', 'textarea'),
    'cta_es'       => array('Título del cierre · ES', 'text'),
    'kicker_en'    => array('Top label · EN', 'text'),
    'intro_en'     => array('Hero intro · EN', 'textarea'),
    'identidad_en' => array('Identity paragraph · EN', 'textarea'),
    'mission_en'   => array('Purpose paragraph · EN', 'textarea'),
    'gabinete_en'  => array('Cabinet 2046 paragraph · EN', 'textarea'),
    'note_en'      => array('Disclaimer note · EN', 'textarea'),
    'cta_en'       => array('Closing title · EN', 'text'),
  );
  $defaults = damc_2450_defaults();
  // 'cta_en' → clave 'cta' índice EN (1); 'cta_es' → clave 'cta' índice ES (0).
  $pair_of  = function($field) use ($defaults) {
    if (substr($field, -3) === '_en') {
      $key = substr($field, 0, -3);
      return isset($defaults[$key]) ? $defaults[$key][1] : '';
    }
    if (substr($field, -3) === '_es') {
      $key = substr($field, 0, -3);
      return isset($defaults[$key]) ? $defaults[$key][0] : '';
    }
    return '';
  };
  foreach ($fields as $field => $meta) {
    $sanitize = ($meta[1] === 'textarea') ? 'sanitize_textarea_field' : 'sanitize_text_field';
    $wp_customize->add_setting('damc_about_'.$field, array('default' => $pair_of($field), 'sanitize_callback' => $sanitize));
    $wp_customize->add_control('damc_about_'.$field, array('label' => $meta[0], 'section' => 'damc_about_2450', 'type' => $meta[1]));
  }
}
add_action('customize_register', 'damc_2450_customize', 20);
