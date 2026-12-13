<?php
if (!defined('ABSPATH')) exit;
$current=damc_web_status_key();
$statuses=damc_web_statuses();
$updated=get_option('damc_site_status_updated','');
$status_history=get_option('damc_site_status_history',array());
$status_detail=trim((string)get_option('damc_status_detail',''));
if(!is_array($status_history))$status_history=array();
$server_domain=wp_parse_url(home_url('/'),PHP_URL_HOST);
$server_https=is_ssl();
$server_php=PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;
$server_protocol=isset($_SERVER['SERVER_PROTOCOL'])?sanitize_text_field(wp_unslash($_SERVER['SERVER_PROTOCOL'])):'HTTP';
$server_raw=isset($_SERVER['SERVER_SOFTWARE'])?strtolower((string)$_SERVER['SERVER_SOFTWARE']):'';
$server_family='Servidor web';
if(strpos($server_raw,'litespeed')!==false)$server_family='LiteSpeed';
elseif(strpos($server_raw,'nginx')!==false)$server_family='nginx';
elseif(strpos($server_raw,'apache')!==false)$server_family='Apache';
elseif(strpos($server_raw,'iis')!==false)$server_family='Microsoft IIS';
$health_url=rest_url('damc/v1/server-health');
$server_memory=damc_web_server_memory_info();
$server_runtime=damc_web_server_runtime_info();
$service_site=damc_web_service_public_status('site',$current,$status_detail);
$service_server=damc_web_service_public_status('server',$current,$status_detail);
$service_contact=damc_web_service_public_status('contact',$current,$status_detail);
$service_reports=damc_web_service_public_status('reports',$current,$status_detail);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#07111f">
<script>(function(){try{var t=localStorage.getItem('damc-theme');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t)}else if(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches){document.documentElement.setAttribute('data-theme','dark')}}catch(e){}})();</script>
<?php wp_head(); ?>
</head>
<body <?php body_class('damc-status-standalone'); ?>>
<?php wp_body_open(); ?>
<header class="status-alone-header">
  <div class="container status-alone-header-inner">
    <div class="status-alone-brand" aria-label="D.A.M.C Status">
      <span class="status-alone-mark">D</span>
      <span><strong>D.A.M.C Status</strong><small>Estado del servicio</small></span>
    </div>
    <div class="status-alone-live status-<?php echo esc_attr(damc_web_status_class()); ?>" data-damc-status-shell="status">
      <span class="status-dot" aria-hidden="true"></span>
      <strong data-damc-status-label><?php echo esc_html(damc_web_status_label()); ?></strong>
    </div>
  </div>
</header>

<main class="status-alone-main">
  <section class="status-alone-hero" data-damc-animate="panel">
    <div class="container">
      <span class="eyebrow">Status</span>
      <h1 data-damc-animate="heading">Estado de D.A.M.C Web</h1>
      <p>Consulta el estado general del sitio, el servidor y los servicios principales sin menús ni distracciones.</p>
    </div>
  </section>

  <section class="status-alone-content">
    <div class="container status-alone-stack">
      <div class="status-board status-board-<?php echo esc_attr(damc_web_status_class()); ?>" data-damc-status-shell="board">
        <div>
          <span class="eyebrow">Estado actual</span>
          <h2 data-damc-status-label data-damc-animate="heading"><?php echo esc_html(damc_web_status_label()); ?></h2>
          <p><?php echo $updated?'Último cambio: '.esc_html(mysql2date('d/m/Y H:i',$updated)):'Estado inicial del sitio'; ?></p><?php if($status_detail!=='' && $current!=='operational'): ?><p class="status-detail-note"><strong>Parte afectada:</strong> <?php echo esc_html($status_detail); ?></p><?php endif; ?>
        </div>
        <div class="status-orb" aria-hidden="true"><span></span></div>
      </div>

      <div class="service-grid">
        <div class="card service-row" data-damc-animate="panel"><span>Sitio web</span><strong class="status-<?php echo esc_attr($service_site['class']); ?>"><?php echo esc_html($service_site['label']); ?></strong></div>
        <div class="card service-row" data-damc-animate="panel"><span>Servidor web</span><strong class="status-<?php echo esc_attr($service_server['class']); ?>" data-server-health-inline><?php echo esc_html($service_server['label']); ?></strong></div>
        <div class="card service-row" data-damc-animate="panel"><span>Contacto</span><strong class="status-<?php echo esc_attr($service_contact['class']); ?>"><?php echo esc_html($service_contact['label']); ?></strong></div>
        <div class="card service-row" data-damc-animate="panel"><span>Reportes</span><strong class="status-<?php echo esc_attr($service_reports['class']); ?>"><?php echo esc_html($service_reports['label']); ?></strong></div>
      </div>

      <section class="server-status-pro" data-server-health data-health-url="<?php echo esc_url($health_url); ?>" aria-labelledby="status-server-title">
        <div class="server-status-head">
          <div>
            <span class="eyebrow">Infraestructura</span>
            <h2 id="status-server-title" data-damc-animate="heading">Servidor del sitio web</h2>
            <p>Comprobación directa del servidor que responde a D.A.M.C Web.</p>
          </div>
          <div class="server-live-badge is-online" data-server-badge><i aria-hidden="true"></i><span data-server-state>En línea</span></div>
        </div>
        <div class="server-metrics-grid">
          <article><span>Dominio</span><strong><?php echo esc_html($server_domain?:'D.A.M.C Web'); ?></strong><small>Servidor actual</small></article>
          <article><span>Conexión segura</span><strong><?php echo $server_https?'HTTPS':'HTTP'; ?></strong><small><?php echo $server_https?'Cifrada':'Sin cifrado HTTPS'; ?></small></article>
          <article><span>Servidor</span><strong><?php echo esc_html($server_family); ?></strong><small><?php echo esc_html($server_protocol); ?></small></article>
          <article><span>País / ciudad del servidor</span><strong data-server-country>Detectando…</strong><small data-server-country-note>Ubicación estimada del hosting</small></article>
          <article><span>ASN / proveedor de red</span><strong data-server-asn>Detectando…</strong><small data-server-provider>Proveedor estimado del hosting</small></article>
          <article><span>PHP</span><strong><?php echo esc_html($server_php); ?></strong><small>Motor del sitio</small></article>
          <article><span>RAM</span><strong data-server-ram><?php echo esc_html($server_memory['label']); ?></strong><small data-server-ram-note><?php echo esc_html($server_memory['note']); ?></small></article>
          <article><span>Hora del servidor</span><strong data-server-time><?php echo esc_html($server_runtime['server_time']); ?></strong><small data-server-time-note><?php echo esc_html($server_runtime['server_date'].' · '.$server_runtime['timezone']); ?></small></article>
          <article><span>Tiempo máx. PHP</span><strong data-server-php-max><?php echo esc_html($server_runtime['php_max_execution']); ?></strong><small>max_execution_time</small></article>
          <article><span>Respuesta</span><strong data-server-latency>Comprobando…</strong><small>Latencia de esta conexión</small></article>
          <article><span>Última comprobación</span><strong data-server-checked>Ahora</strong><small>Hora de Chile</small></article>
        </div>
        <div class="server-health-foot">
          <span class="server-health-dot" aria-hidden="true"></span>
          <p data-server-message>El servidor está respondiendo correctamente.</p>
          <button type="button" class="server-health-refresh" data-server-refresh>Comprobar ahora</button>
        </div>
      </section>

      <div class="status-alone-columns">
        <section class="prose">
          <h2 data-damc-animate="heading">Significado de los estados</h2>
          <div class="status-legend">
            <?php foreach($statuses as $key=>$data): ?>
              <div class="status-legend-row <?php echo $key===$current?'is-current':''; ?>">
                <span class="status-dot status-<?php echo esc_attr($data[1]); ?>"></span>
                <div><strong><?php echo esc_html($data[0]); ?></strong><p><?php echo esc_html($key==='operational'?'Los servicios funcionan normalmente.':($key==='minor'?'Existe una incidencia de bajo impacto.':($key==='degraded'?'Algunas funciones pueden responder lentamente o de forma limitada.':($key==='partial'?'Una parte del sitio o servicio no está disponible.':($key==='down'?'El servicio principal no está disponible.':'Se están realizando trabajos programados o mejoras.'))))); ?></p></div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="prose">
          <h2 data-damc-animate="heading">Historial reciente</h2>
          <?php if($status_history): ?>
            <div class="history-list">
              <?php foreach(array_reverse(array_slice($status_history,-8)) as $item): $st=$item['status']??'operational'; ?>
                <div><strong><?php echo esc_html($statuses[$st][0]??$st); ?></strong><span><?php echo esc_html(mysql2date('d/m/Y H:i',$item['time'])); ?></span></div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="status-alone-empty">Todavía no hay cambios registrados en el estado del sitio.</p>
          <?php endif; ?>
        </section>
      </div>
    </div>
  </section>
</main>

<footer class="status-alone-footer">
  <div class="container"><strong>D.A.M.C Status</strong><span>Actualización automática del estado y servidor.</span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
