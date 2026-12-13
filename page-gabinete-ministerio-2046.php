<?php
/* Template Name: Gabinete 2046 · Ministerio */
if(!defined('ABSPATH')) exit;
$slug='';
if(is_page()){$obj=get_queried_object();if($obj instanceof WP_Post)$slug=$obj->post_name;}
if($slug==='')$slug=damc_web_gabinete_2046_ministry_request_slug();
$ministries=damc_web_gabinete_2046_ministries();
$data=$ministries[$slug]??null;
if(!$data){status_header(404);nocache_headers();include get_404_template();exit;}
$base=damc_web_gabinete_2046_url();
$urls=array('presidente'=>damc_web_gabinete_2046_url('presidente'),'vicepresidente'=>damc_web_gabinete_2046_url('vicepresidente'),'gabinete'=>damc_web_gabinete_2046_url('gabinete'),'ministerios'=>damc_web_gabinete_2046_url('ministerios'),'prioridades'=>damc_web_gabinete_2046_url('prioridades'),'agenda-2046'=>damc_web_gabinete_2046_url('agenda-2046'));
$all_keys=array_keys($ministries);$current_index=array_search($slug,$all_keys,true);$prev_slug=$current_index>0?$all_keys[$current_index-1]:'';$next_slug=($current_index!==false&&$current_index<count($all_keys)-1)?$all_keys[$current_index+1]:'';
$initial=strtoupper(substr((string)$data['short'],0,1));
/* v2.43.9: estilos de contraste, exclusivos de TODAS las fichas ministeriales. */
$contrast_css = get_template_directory() . '/assets/css/gabinete-ministerios-contraste-2439.css';
if (is_readable($contrast_css)) {
  wp_enqueue_style(
    'damc-ministerios-contraste-2439',
    get_template_directory_uri() . '/assets/css/gabinete-ministerios-contraste-2439.css',
    array('damc-web-style'),
    filemtime($contrast_css)
  );
}
?><!doctype html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#061426"><?php wp_head(); ?></head>
<body <?php body_class('cab2046-page cab2046-ministry-page cab2046-ministry-page-pro'); ?>><?php wp_body_open(); ?>
<?php damc_web_render_gabinete_2046_header_banner(); damc_web_render_gabinete_2046_header('ministerios'); damc_web_render_gabinete_2046_desktop_menu('ministerios'); ?>
<div class="cab2046-contextbar"><div class="cab2046-container"><span><i></i> Ministerio · 2046</span><span><?php echo esc_html($data['owner']); ?></span><a href="<?php echo esc_url($urls['ministerios']); ?>">Directorio ministerial</a></div></div>
<div class="cab2046-execbar" role="region" aria-label="Estado del ministerio"><div class="cab2046-container">
  <span class="cab2046-exec-status"><i aria-hidden="true"></i><b><?php echo esc_html($data['short']); ?></b><small>Cartera propuesta · 2046</small></span>
  <span><b>Responsable</b><small><?php echo esc_html($data['owner']); ?></small></span>
  <span><b>Hora de Chile</b><small data-cab2046-chile-time>--:--:--</small></span>
  <span class="cab2046-exec-version"><b>D.A.M.C</b><small>Presidential Interface · <?php echo esc_html(damc_web_theme_version()); ?></small></span>
</div></div>
<main class="cab2046-ministry-main" id="cab2046-content">
<section class="cab2046-ministry-hero cab2046-ministry-hero-pro" data-damc-animate="panel"><div class="cab2046-container cab2046-ministry-hero-grid" data-damc-animate="panel"><div><nav class="cab2046-breadcrumb" aria-label="Ruta"><a href="<?php echo esc_url($base); ?>">Gabinete Presidencial 2046</a><span>›</span><a href="<?php echo esc_url($urls['ministerios']); ?>">Ministerios</a><span>›</span><strong><?php echo esc_html($data['short']); ?></strong></nav><span class="cab2046-ministry-eyebrow">MINISTERIO · GABINETE 2046</span><h1 data-damc-animate="heading"><?php echo esc_html($data['title']); ?></h1><p><?php echo esc_html($data['area']); ?></p><div class="cab2046-ministry-hero-actions" data-damc-animate="panel"><a class="cab2046-btn cab2046-btn-primary" href="<?php echo esc_url($urls['ministerios']); ?>">Todos los ministerios</a><a class="cab2046-btn cab2046-btn-ghost" href="<?php echo esc_url($urls['gabinete']); ?>">Ver gabinete</a></div></div><aside aria-hidden="true"><small>CARTERA</small><strong><?php echo esc_html($initial); ?></strong><span>2046</span></aside></div></section>
<section class="cab2046-ministry-content cab2046-content-pro"><div class="cab2046-container">
<div class="cab2046-ministry-summary cab2046-ministry-summary-pro"><article><span>Titular 2046</span><strong><?php echo esc_html($data['owner']); ?></strong><p><?php echo esc_html($data['owner_role']??'Integrante asignado dentro del Gabinete Presidencial 2046.'); ?></p></article><article><span>Cartera</span><strong><?php echo esc_html($data['short']); ?></strong><p>Área ministerial incorporada a la estructura del gabinete.</p></article><article><span>Período</span><strong>2046–2050</strong><p>Período propuesto: 11 de marzo de 2046 a 11 de marzo de 2050.</p></article><article><span>Estado</span><strong>Propuesta</strong><p>Cartera incorporada al directorio del Gabinete Presidencial 2046.</p></article></div>
<div class="cab2046-ministry-detail cab2046-ministry-detail-pro"><div><span class="cab2046-kicker">Información de la cartera</span><h2 data-damc-animate="heading"><?php echo esc_html($data['short']); ?></h2><p><?php echo esc_html($data['area']); ?></p><div class="cab2046-ministry-feature-list"><span><i>01</i> Coordinación dentro del Gabinete Presidencial</span><span><i>02</i> Seguimiento de prioridades del área</span><span><i>03</i> Enlace con Presidencia y Vicepresidencia</span></div></div><aside><small>RESPONSABLE · 2046</small><div class="cab2046-owner-avatar"><?php echo esc_html(strtoupper(substr((string)$data['owner'],0,1))); ?></div><strong><?php echo esc_html($data['owner']); ?></strong><span><?php echo esc_html($data['owner_role']??'Responsable asignado'); ?></span><?php if(($data['owner']??'')==='Juan'): ?><a href="<?php echo esc_url($urls['vicepresidente']); ?>">Ver Vicepresidencia →</a><?php else: ?><a href="<?php echo esc_url($urls['gabinete']); ?>">Ver Gabinete →</a><?php endif; ?></aside></div>
<?php damc_cab2046_ultra_ministry_panels($data); ?>
<div class="cab2046-ministry-pager"><?php if($prev_slug!==''): ?><a href="<?php echo esc_url(home_url('/gabinete-presidencial-2046/'.$prev_slug.'/')); ?>"><small>← ANTERIOR</small><strong><?php echo esc_html($ministries[$prev_slug]['short']); ?></strong></a><?php else: ?><span></span><?php endif; ?><?php if($next_slug!==''): ?><a class="is-next" href="<?php echo esc_url(home_url('/gabinete-presidencial-2046/'.$next_slug.'/')); ?>"><small>SIGUIENTE →</small><strong><?php echo esc_html($ministries[$next_slug]['short']); ?></strong></a><?php endif; ?></div>
</div></section></main>
<footer class="cab2046-footer cab2046-footer-pro"><div class="cab2046-container"><div class="cab2046-footer-brand"><span>46</span><div><strong>Gabinete Presidencial 2046</strong><small><?php echo esc_html($data['title']); ?></small></div></div><nav><a href="<?php echo esc_url($urls['ministerios']); ?>">Ministerios</a><a href="<?php echo esc_url($urls['gabinete']); ?>">Gabinete</a><a href="<?php echo esc_url(home_url('/')); ?>">D.A.M.C Web</a></nav></div></footer>
<script>(function(){var r=document.documentElement,h=document.querySelector('.cab2046-header');function t(){try{var f=new Intl.DateTimeFormat('es-CL',{timeZone:'America/Santiago',hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:false});document.querySelectorAll('[data-cab2046-chile-time]').forEach(function(e){e.textContent=f.format(new Date())})}catch(e){}}function s(){var m=Math.max(1,document.documentElement.scrollHeight-innerHeight),p=Math.min(1,Math.max(0,scrollY/m));r.style.setProperty('--cab2046-scroll',p);if(h)h.classList.toggle('is-scrolled',scrollY>16)}var a=[].slice.call(document.querySelectorAll('.cab2046-ministry-main > section'));if('IntersectionObserver'in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){a.forEach(function(e){e.classList.add('cab2046-reveal')});var o=new IntersectionObserver(function(x){x.forEach(function(e){if(e.isIntersecting){e.target.classList.add('is-visible');o.unobserve(e.target)}})},{threshold:.06});a.forEach(function(e){o.observe(e)})}else{a.forEach(function(e){e.classList.add('is-visible')})}t();setInterval(t,1000);s();addEventListener('scroll',s,{passive:true});addEventListener('resize',s)})();</script>

<script>
(function(){
  var menu=document.getElementById('cab2046-megamenu');
  var openBtn=document.querySelector('[data-cab2046-menu-open]');
  if(!menu||!openBtn)return;
  var closeBtn=menu.querySelector('[data-cab2046-menu-close]');
  var lastFocus=null;
  function openMenu(){
    lastFocus=document.activeElement;
    menu.hidden=false;
    menu.setAttribute('aria-hidden','false');
    document.body.classList.add('cab2046-megamenu-open');
    openBtn.setAttribute('aria-expanded','true');
    requestAnimationFrame(function(){menu.classList.add('is-open');});
    setTimeout(function(){if(closeBtn)closeBtn.focus();},80);
  }
  function closeMenu(){
    menu.classList.remove('is-open');
    document.body.classList.remove('cab2046-megamenu-open');
    openBtn.setAttribute('aria-expanded','false');
    setTimeout(function(){menu.hidden=true;menu.setAttribute('aria-hidden','true');if(lastFocus)lastFocus.focus();},220);
  }
  openBtn.addEventListener('click',openMenu);
  if(closeBtn)closeBtn.addEventListener('click',closeMenu);
  menu.addEventListener('click',function(e){if(e.target===menu)closeMenu();});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!menu.hidden)closeMenu();});
})();
</script>
<?php wp_footer(); ?></body></html>
