<?php
if(!defined('ABSPATH')) exit;
get_header();
$damc_246_lang='en';
$damc_246_cfg=damc_246_home_config();
foreach($damc_246_cfg['order'] as $damc_246_key){
  if(empty($damc_246_cfg['enabled'][$damc_246_key]))continue;
  $damc_246_file=get_template_directory().'/template-parts/home-'.$damc_246_lang.'-'.$damc_246_key.'.php';
  if(is_readable($damc_246_file))include $damc_246_file;
}
get_footer();
