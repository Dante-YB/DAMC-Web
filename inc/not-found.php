<?php
/** Assets and metadata used only for missing pages. */
if (!defined('ABSPATH')) exit;
function damc_web_not_found_assets(){
  if(!is_404()) return;
  $base=get_template_directory();
  $uri=get_template_directory_uri();
  wp_enqueue_style('damc-web-not-found',$uri.'/assets/css/not-found.css',array('damc-web-presentation'),filemtime($base.'/assets/css/not-found.css'));
  wp_enqueue_script('damc-web-not-found',$uri.'/assets/js/not-found.js',array('damc-web-motion'),filemtime($base.'/assets/js/not-found.js'),true);
}
add_action('wp_enqueue_scripts','damc_web_not_found_assets',30);
function damc_web_not_found_title($title){
  if(!is_404() || $title!=='') return $title;
  $label=damc_web_is_english_section()?'Page not found':'Página no encontrada';
  return wp_strip_all_tags($label.' · '.(get_bloginfo('name')?:'D.A.M.C Web'));
}
add_filter('pre_get_document_title','damc_web_not_found_title',20);
function damc_web_not_found_description(){
  return damc_web_is_english_section()?'This page could not be found. Search D.A.M.C Web or explore its main sections.':'No encontramos esta página. Busca en D.A.M.C Web o explora sus secciones principales.';
}
function damc_web_not_found_robots($robots){
  if(is_404()){$robots['noindex']=true;unset($robots['index']);}
  return $robots;
}
add_filter('wp_robots','damc_web_not_found_robots',20);
