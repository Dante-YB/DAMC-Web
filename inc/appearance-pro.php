<?php
/** D.A.M.C Web 2.42.4 — apariencia global desde el Personalizador de WordPress. */
if(!defined('ABSPATH'))exit;
function damc_pro_appearance_support(){
  add_theme_support('custom-logo',array('width'=>220,'height'=>80,'flex-width'=>true,'flex-height'=>true));
}
add_action('after_setup_theme','damc_pro_appearance_support',15);
function damc_pro_appearance_sanitize_palette($value){
  return in_array($value,array('blue','violet','emerald','red','gold'),true)?$value:'blue';
}
function damc_pro_appearance_sanitize_corners($value){
  return in_array($value,array('rounded','soft','square'),true)?$value:'rounded';
}
function damc_pro_appearance_sanitize_mark($value){
  $v=trim(sanitize_text_field((string)$value));
  return substr($v,0,2)?:'D';
}
function damc_pro_appearance_customizer($customizer){
  $customizer->add_section('damc_pro_appearance',array('title'=>'D.A.M.C Web · Apariencia Pro','description'=>'Colores, bordes e identidad del sitio. El logotipo se cambia en Identidad del sitio.','priority'=>29));
  $customizer->add_setting('damc_pro_brand_title',array('default'=>'D.A.M.C Web','sanitize_callback'=>'sanitize_text_field','transport'=>'refresh'));
  $customizer->add_control('damc_pro_brand_title',array('label'=>'Nombre en el encabezado y pie','type'=>'text','section'=>'damc_pro_appearance'));
  $customizer->add_setting('damc_pro_brand_mark',array('default'=>'D','sanitize_callback'=>'damc_pro_appearance_sanitize_mark','transport'=>'refresh'));
  $customizer->add_control('damc_pro_brand_mark',array('label'=>'Inicial (solo si no hay logo)','type'=>'text','section'=>'damc_pro_appearance'));
  $customizer->add_setting('damc_pro_palette',array('default'=>'blue','sanitize_callback'=>'damc_pro_appearance_sanitize_palette','transport'=>'refresh'));
  $customizer->add_control('damc_pro_palette',array('label'=>'Color principal del sitio','type'=>'select','section'=>'damc_pro_appearance','choices'=>array('blue'=>'Azul D.A.M.C','violet'=>'Morado','emerald'=>'Verde','red'=>'Rojo','gold'=>'Dorado')));
  $customizer->add_setting('damc_pro_corners',array('default'=>'rounded','sanitize_callback'=>'damc_pro_appearance_sanitize_corners','transport'=>'refresh'));
  $customizer->add_control('damc_pro_corners',array('label'=>'Estilo de bordes','type'=>'select','section'=>'damc_pro_appearance','choices'=>array('rounded'=>'Redondeado','soft'=>'Moderado','square'=>'Recto')));
  $customizer->add_setting('damc_pro_footer_tagline',array('default'=>'Sitio digital para contenido, proyectos, directos, soporte y contacto.','sanitize_callback'=>'sanitize_text_field','transport'=>'refresh'));
  $customizer->add_control('damc_pro_footer_tagline',array('label'=>'Descripción del pie de página','type'=>'textarea','section'=>'damc_pro_appearance'));
}
add_action('customize_register','damc_pro_appearance_customizer',35);

function damc_pro_appearance_css(){
  $name=damc_pro_appearance_sanitize_palette(get_theme_mod('damc_pro_palette','blue'));
  $corner=damc_pro_appearance_sanitize_corners(get_theme_mod('damc_pro_corners','rounded'));
  $palette=array(
    'blue'=>array('#1d5fd3','#75a7ff','#0f3f98','#b4ceff'),
    'violet'=>array('#6638c9','#b6a0ff','#48299c','#e0d4ff'),
    'emerald'=>array('#047857','#62e7b4','#036348','#adf7d9'),
    'red'=>array('#b92c45','#ff8a9b','#941f36','#ffc2cb'),
    'gold'=>array('#8e6306','#f0c76c','#744c00','#fbe2a3'),
  );
  $colors=$palette[$name];
  $corners=array('rounded'=>array('22px','14px'),'soft'=>array('12px','9px'),'square'=>array('4px','3px'));
  $radius=$corners[$corner];
  $style=':root{--accent:'.$colors[0].';--accent-2:'.$colors[2].';--radius:'.$radius[0].';--radius-sm:'.$radius[1].';--damc-radius-lg:'.$radius[0].';--damc-radius-md:'.$radius[1].'}';
  $style.='html[data-theme="dark"]{--accent:'.$colors[1].';--accent-2:'.$colors[3].'}';
  $style.='.damc-global-pro .card,.damc-global-pro .btn,.damc-global-pro .form-card{border-radius:var(--radius)}';
  $style.='.damc-pro-logo-img{width:100%;height:100%;max-width:100%;max-height:100%;object-fit:contain;display:block}';
  wp_add_inline_style('damc-web-presentation',$style);
}
add_action('wp_enqueue_scripts','damc_pro_appearance_css',80);

function damc_pro_brand_icon($fallback='D'){
  $id=absint(get_theme_mod('custom_logo',0));
  if($id){$img=wp_get_attachment_image($id,'thumbnail',false,array('class'=>'damc-pro-logo-img','alt'=>'','loading'=>'eager'));if($img)return $img;}
  return esc_html(damc_pro_appearance_sanitize_mark(get_theme_mod('damc_pro_brand_mark',$fallback)));
}

function damc_pro_appearance_page(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  $link=add_query_arg('autofocus[section]','damc_pro_appearance',admin_url('customize.php'));
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>DISEÑO · D.A.M.C WEB</span><h1>Panel de apariencia Pro</h1><p>Personaliza la identidad visual sin editar código, con vista previa en el Personalizador.</p></div>
  <div class="damc-suite-grid"><section class="damc-suite-panel"><h2>Identidad visual</h2><p>Nombre D.A.M.C, inicial o logotipo oficial y descripción del footer.</p><p><a class="button button-primary" href="<?php echo esc_url($link); ?>">Abrir Apariencia Pro</a> <a class="button" href="<?php echo esc_url(admin_url('customize.php?autofocus[control]=custom_logo')); ?>">Cambiar logotipo</a></p></section>
  <section class="damc-suite-panel"><h2>Estilo general</h2><p>Elige entre cinco paletas y tres estilos de bordes. Se aplican en las vistas públicas de escritorio y móvil, tanto en español como en inglés.</p><dl class="damc-suite-stats"><div><dt>Paleta</dt><dd><?php echo esc_html(ucfirst(damc_pro_appearance_sanitize_palette(get_theme_mod('damc_pro_palette','blue')))); ?></dd></div><div><dt>Bordes</dt><dd><?php echo esc_html(ucfirst(damc_pro_appearance_sanitize_corners(get_theme_mod('damc_pro_corners','rounded')))); ?></dd></div></dl></section></div>
  <div class="damc-suite-panel damc-suite-note"><p><strong>Preferencias individuales:</strong> el Centro de cuenta sigue conservando los ajustes de tamaño de texto, espaciado y animación guardados en cada navegador. Este panel cambia la apariencia general para todos los visitantes.</p></div></div>
  <?php
}
