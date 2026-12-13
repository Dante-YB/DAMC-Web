<?php
/** D.A.M.C Web 2.42.2 — opciones visuales guardadas en el navegador. */
if(!defined('ABSPATH'))exit;
function damc_web_pro_visual_bootstrap(){
  ?>
  <script id="damc-personalization-bootstrap">(function(){try{var r=document.documentElement,opts=[['damc-text-scale','damc-text-scale',['normal','large'],'data-damc-text-scale'],['damc-density','damc-density',['normal','compact'],'data-damc-density'],['damc-motion','damc-motion',['system','reduce'],'data-damc-motion']];opts.forEach(function(o){var v=localStorage.getItem(o[0]);if(o[2].indexOf(v)!==-1)r.setAttribute(o[3],v);});}catch(e){}})();</script>
  <?php
}
add_action('wp_head','damc_web_pro_visual_bootstrap',2);

function damc_web_pro_visual_assets(){
  $dir=get_template_directory();$uri=get_template_directory_uri();
  wp_enqueue_style('damc-visual-pro',$uri.'/assets/css/personalization-pro.css',array('damc-web-reading-preferences'),filemtime($dir.'/assets/css/personalization-pro.css'));
  wp_enqueue_script('damc-visual-pro',$uri.'/assets/js/personalization-pro.js',array('damc-web-preferences'),filemtime($dir.'/assets/js/personalization-pro.js'),true);
  if(function_exists('wp_script_add_data'))wp_script_add_data('damc-visual-pro','strategy','defer');
}
add_action('wp_enqueue_scripts','damc_web_pro_visual_assets',45);

function damc_web_pro_render_visual_controls(){
  $en=function_exists('damc_web_is_english_section')&&damc_web_is_english_section();
  ?>
  <div class="damc-visual-pro-controls">
    <h3><?php echo $en?'Display preferences':'Preferencias de visualización'; ?></h3>
    <label><span><?php echo $en?'Text size':'Tamaño de texto'; ?></span><select data-damc-visual-choice="text-scale"><option value="normal"><?php echo $en?'Standard':'Normal'; ?></option><option value="large"><?php echo $en?'Large (+12%)':'Grande (+12 %)'; ?></option></select></label>
    <label><span><?php echo $en?'Spacing':'Espaciado'; ?></span><select data-damc-visual-choice="density"><option value="normal"><?php echo $en?'Comfortable':'Cómodo'; ?></option><option value="compact"><?php echo $en?'Compact':'Compacto'; ?></option></select></label>
    <label><span><?php echo $en?'Animations':'Animaciones'; ?></span><select data-damc-visual-choice="motion"><option value="system"><?php echo $en?'Follow device':'Según dispositivo'; ?></option><option value="reduce"><?php echo $en?'Reduce movement':'Reducir movimiento'; ?></option></select></label>
    <button class="damc-visual-pro-reset" type="button" data-damc-visual-reset><?php echo $en?'Reset display preferences':'Restablecer visualización'; ?></button>
    <p><?php echo $en?'Saved on this browser, not in your account.':'Se guarda en este navegador, no en tu cuenta.'; ?></p>
  </div>
  <?php
}
