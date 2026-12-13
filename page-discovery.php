<?php
/* Template Name: D.A.M.C Search & News / Buscador y novedades */
if (!defined('ABSPATH')) exit;
$damc_discovery_page=get_queried_object();
$damc_discovery_feature=$damc_discovery_page instanceof WP_Post && in_array($damc_discovery_page->post_name,array('novedades','news'),true)?'news':'search';
get_header();
if($damc_discovery_feature==='news') include get_template_directory().'/template-parts/discovery-news.php';
else{
  $damc_discovery_query=null;
  include get_template_directory().'/template-parts/discovery-search.php';
}
get_footer();
