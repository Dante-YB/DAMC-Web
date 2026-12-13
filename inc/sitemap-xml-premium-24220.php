<?php
/**
 * D.A.M.C Web v2.42.20 · Vista visual de sitemaps XML de WordPress.
 * Las URLs, el XML original y las respuestas HTTP las gestiona WordPress Core.
 * Estos filtros reemplazan sólo la hoja de estilo XSL mostrada en navegadores.
 * No registra rutas, no altera proveedores ni interviene en /login/ o /wp-admin/.
 */
if (!defined('ABSPATH')) exit;

function damc_24220_sitemap_stylesheet($current, $kind) {
  $files = array(
    'index' => 'sitemap-index-pro-24220.xsl',
    'urls'  => 'sitemap-urls-pro-24220.xsl',
  );
  if (!isset($files[$kind])) return $current;
  $file = trailingslashit(get_template_directory()).'assets/xsl/'.$files[$kind];
  if (!is_readable($file)) return $current;
  $xsl = file_get_contents($file);
  if (!is_string($xsl) || $xsl === '') return $current;
  // Safe XML entity escaping: names and domains may contain & or quotes.
  $flags = ENT_QUOTES | ENT_XML1;
  return strtr($xsl, array(
    '__DAMC_SITE_NAME__'   => htmlspecialchars((string)get_bloginfo('name'), $flags, 'UTF-8'),
    '__DAMC_SITE_URL__'    => htmlspecialchars((string)home_url('/'), $flags, 'UTF-8'),
    '__DAMC_SITEMAP_URL__' => htmlspecialchars((string)home_url('/wp-sitemap.xml'), $flags, 'UTF-8'),
  ));
}
function damc_24220_sitemap_index_xsl($content) {
  return damc_24220_sitemap_stylesheet($content,'index');
}
function damc_24220_sitemap_urls_xsl($content) {
  return damc_24220_sitemap_stylesheet($content,'urls');
}
add_filter('wp_sitemaps_stylesheet_index_content','damc_24220_sitemap_index_xsl',20);
add_filter('wp_sitemaps_stylesheet_content','damc_24220_sitemap_urls_xsl',20);
