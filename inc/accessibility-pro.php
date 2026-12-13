<?php
/** D.A.M.C Web 2.42.5 · Preferencias de accesibilidad del visitante. */
if(!defined('ABSPATH'))exit;
function damc_245_access_bootstrap(){
  ?><script id="damc-245-access-early">(function(){try{var h=document.documentElement,p=JSON.parse(localStorage.getItem('damc-245-access')||'{}');['contrast','links','focus','spacing','motion'].forEach(function(k){if(p[k]==='on'||p[k]==='off')h.setAttribute('data-damc-a11y-'+k,k==='motion'&&p[k]==='on'?'reduce':p[k]);});}catch(e){}})();</script><?php
}
add_action('wp_head','damc_245_access_bootstrap',3);
function damc_245_access_assets(){
  $path=get_template_directory().'/assets/css/accessibility-pro.css';
  $script=get_template_directory().'/assets/js/accessibility-pro.js';
  wp_enqueue_style('damc-245-a11y',get_template_directory_uri().'/assets/css/accessibility-pro.css',array(),filemtime($path));
  wp_enqueue_script('damc-245-a11y',get_template_directory_uri().'/assets/js/accessibility-pro.js',array(),filemtime($script),true);
  if(function_exists('wp_script_add_data'))wp_script_add_data('damc-245-a11y','strategy','defer');
}
add_action('wp_enqueue_scripts','damc_245_access_assets',90);
function damc_245_access_panel(){
  $en=function_exists('damc_web_is_english_section')&&damc_web_is_english_section();
  $label=$en?'Accessibility':'Accesibilidad';
  ?>
  <div class="damc-245-a11y" data-damc-a11y lang="<?php echo $en?'en':'es'; ?>">
    <button class="damc-245-a11y-open" type="button" aria-controls="damc-245-a11y-panel" aria-expanded="false" aria-label="<?php echo esc_attr($label); ?>" data-damc-a11y-toggle><span aria-hidden="true">Aa</span></button>
    <section class="damc-245-a11y-panel" id="damc-245-a11y-panel" aria-label="<?php echo esc_attr($label); ?>" hidden>
      <div class="damc-245-a11y-head"><div><small>D.A.M.C WEB</small><h2><?php echo esc_html($label); ?></h2></div><button type="button" data-damc-a11y-close aria-label="<?php echo esc_attr($en?'Close':'Cerrar'); ?>">✕</button></div>
      <p><?php echo esc_html($en?'Adjust how the website looks and moves on this browser.':'Ajusta cómo se ve y se mueve el sitio en este navegador.'); ?></p>
      <label><span><?php echo esc_html($en?'High contrast':'Contraste alto'); ?></span><input type="checkbox" data-damc-a11y-option="contrast"></label>
      <label><span><?php echo esc_html($en?'Underline links':'Subrayar enlaces'); ?></span><input type="checkbox" data-damc-a11y-option="links"></label>
      <label><span><?php echo esc_html($en?'Visible keyboard focus':'Resaltar foco del teclado'); ?></span><input type="checkbox" data-damc-a11y-option="focus"></label>
      <label><span><?php echo esc_html($en?'More line spacing':'Mayor interlineado'); ?></span><input type="checkbox" data-damc-a11y-option="spacing"></label>
      <label><span><?php echo esc_html($en?'Reduce animations':'Reducir animaciones'); ?></span><input type="checkbox" data-damc-a11y-option="motion"></label>
      <button class="damc-245-a11y-reset" type="button" data-damc-a11y-reset><?php echo esc_html($en?'Reset accessibility':'Restablecer accesibilidad'); ?></button>
      <small><?php echo esc_html($en?'Your choices are stored only on this device.':'Tus ajustes se guardan solo en este dispositivo.'); ?></small>
    </section>
  </div>
  <?php
}
add_action('wp_footer','damc_245_access_panel',50);
