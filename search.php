<?php
if (!defined('ABSPATH')) exit;
get_header();
global $wp_query;
$damc_discovery_query=$wp_query;
include get_template_directory().'/template-parts/discovery-search.php';
get_footer();
