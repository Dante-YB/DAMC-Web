<?php
if (!defined('ABSPATH')) exit;

$captcha_error=false;
$posted_rid='';
if ($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['damc_lookup'])) {
  $posted_rid=isset($_POST['id'])?strtoupper(trim(sanitize_text_field(wp_unslash($_POST['id'])))):'';
  $nonce_ok=isset($_POST['damc_lookup_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['damc_lookup_nonce'])),'damc_report_lookup');
  $honeypot_empty=empty($_POST['company']);
  if ($posted_rid!=='' && $nonce_ok && $honeypot_empty && damc_web_verify_captcha('report_lookup')) {
    $view_token=damc_web_report_view_token($posted_rid);
    wp_safe_redirect(add_query_arg(array('id'=>$posted_rid,'view'=>$view_token),damc_web_page_url('estado-reporte')));
    exit;
  }
  $captcha_error=true;
}

get_header();
$rid=$posted_rid!==''?$posted_rid:(isset($_GET['id'])?strtoupper(trim(sanitize_text_field(wp_unslash($_GET['id'])))):'' );
$view_token=isset($_GET['view'])?sanitize_text_field(wp_unslash($_GET['view'])):'';
$can_lookup=$rid!=='' && (current_user_can('manage_options') || damc_web_verify_report_view_token($rid,$view_token));
$report=$can_lookup?damc_web_find_report($rid):null;
$captcha_required=$rid!=='' && !$can_lookup;
?>
<section class="page-hero report-lookup-hero" data-damc-animate="panel">
  <div class="container report-lookup-hero-inner" data-damc-animate="panel">
    <div>
      <span class="eyebrow">Centro de seguimiento</span>
      <h1 data-damc-animate="heading"><?php the_title(); ?></h1>
      <p>Consulta el avance de tu reporte con el ID único que recibiste al enviarlo.</p>
    </div>
    <div class="report-lookup-hero-icon" aria-hidden="true" data-damc-animate="panel">
      <svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v13a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 18.5v-13Z"/><path d="M8 8h8M8 12h5M8 16h7"/></svg>
    </div>
  </div>
</section>

<section class="content-shell report-lookup-shell">
  <div class="container">
    <div class="report-lookup-search report-lookup-search-v2 card" data-damc-animate="panel">
      <div class="report-lookup-flow" aria-label="Pasos para consultar un reporte">
        <div class="report-lookup-flow-step is-active">
          <span>1</span>
          <div><strong>Ingresa tu ID</strong><small>Usa el código único del reporte.</small></div>
        </div>
        <i aria-hidden="true"></i>
        <div class="report-lookup-flow-step">
          <span>2</span>
          <div><strong>Verificación</strong><small>Confirma que eres una persona.</small></div>
        </div>
        <i aria-hidden="true"></i>
        <div class="report-lookup-flow-step">
          <span>3</span>
          <div><strong>Consulta</strong><small>Revisa estado, progreso e historial.</small></div>
        </div>
      </div>

      <div class="report-lookup-main-v2">
        <div class="report-lookup-search-copy report-lookup-search-copy-v2" data-damc-animate="panel">
          <span class="report-mini-label">Buscar reporte</span>
          <h2 data-damc-animate="heading">Consulta tu reporte</h2>
          <p>Introduce el ID que recibiste cuando enviaste el reporte. La consulta es privada y no muestra información sensible.</p>
          <div class="report-id-example">
            <span>Ejemplo de ID</span>
            <code>DAMC-20260907-XXXXXXXX</code>
          </div>
          <div class="report-lookup-trust">
            <span><i aria-hidden="true">✓</i>Consulta protegida</span>
            <span><i aria-hidden="true">✓</i>Google reCAPTCHA</span>
            <span><i aria-hidden="true">✓</i>Sin correo ni IP pública</span>
          </div>
        </div>

        <div class="report-lookup-form-shell">
          <?php if($captcha_error): ?><div class="notice error damc-captcha-error">Verificación CAPTCHA incorrecta o vencida. Complétala para consultar el reporte.</div><?php elseif($captcha_required): ?><div class="notice damc-captcha-error">Por seguridad, completa el CAPTCHA para consultar este ID.</div><?php endif; ?>
          <form class="lookup-form report-lookup-form report-lookup-form-v2" method="post" action="<?php echo esc_url(damc_web_page_url('estado-reporte')); ?>">
            <input type="hidden" name="damc_lookup" value="1">
            <?php wp_nonce_field('damc_report_lookup','damc_lookup_nonce'); ?>
            <div class="hp-field" aria-hidden="true"><label>Company<input name="company" tabindex="-1" autocomplete="off"></label></div>

            <div class="report-lookup-field-group">
              <div class="report-lookup-label-row">
                <label for="report-id">ID del reporte</label>
                <span>Obligatorio</span>
              </div>
              <div class="report-id-field report-id-field-v2">
                <span class="report-id-prefix" aria-hidden="true">#</span>
                <input id="report-id" name="id" value="<?php echo esc_attr($rid); ?>" placeholder="DAMC-20260907-XXXXXXXX" required autocomplete="off" autocapitalize="characters" spellcheck="false">
              </div>
            </div>

            <div class="report-lookup-verify-wrap">
              <div class="report-lookup-label-row">
                <span class="report-lookup-field-label">Verificación de seguridad</span>
                <span><?php echo damc_web_recaptcha_is_enabled() ? 'Google reCAPTCHA' : 'Protección anti-bot'; ?></span>
              </div>
              <?php damc_web_captcha_field('report_lookup'); ?>
            </div>

            <button class="btn btn-primary report-lookup-submit" type="submit">
              <span>Consultar estado</span>
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
          </form>
        </div>
      </div>

      <div class="report-privacy-hint report-privacy-hint-v2">
        <span class="report-privacy-icon" aria-hidden="true">🔒</span>
        <div><strong>Tu consulta es privada</strong><span>Mantén tu ID en privado. La vista pública no muestra correo, IP ni datos técnicos del dispositivo.</span></div>
      </div>
    </div>

    <?php if ($can_lookup && $rid && !$report): ?>
      <div class="report-not-found card spaced" role="status" data-damc-animate="panel">
        <div class="report-not-found-icon" aria-hidden="true">?</div>
        <div>
          <span class="report-mini-label">Sin resultados</span>
          <h2 data-damc-animate="heading">No encontramos ese reporte</h2>
          <p>Comprueba que el ID esté completo y sin espacios. Si lo copiaste desde otro lugar, vuelve a pegarlo y prueba nuevamente.</p>
        </div>
        <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>">Crear un reporte</a>
      </div>
    <?php endif; ?>

    <?php if ($report):
      $status = get_post_meta($report->ID, '_damc_status', true) ?: 'nuevo';
      $labels = damc_web_report_statuses();
      $progress = damc_web_report_progress($status);
      $history = get_post_meta($report->ID, '_damc_history', true);
      if (!is_array($history)) $history = array();
      $status_label = $labels[$status] ?? 'Nuevo';
      $created = get_the_date('d/m/Y · H:i', $report);
      $updated = get_the_modified_date('d/m/Y · H:i', $report);
      $next_label = $status === 'nuevo' ? 'Revisión del reporte' : ($status === 'revisando' ? 'Resolución' : 'Completado');
      $next_text = $status === 'nuevo'
        ? 'El reporte fue recibido y está pendiente de revisión.'
        : ($status === 'revisando'
          ? 'El reporte está siendo revisado. El próximo cambio esperado es su resolución.'
          : 'El reporte fue marcado como resuelto.');
    ?>
      <div class="report-public-dashboard spaced">
        <section class="report-status-card card report-status-<?php echo esc_attr($status); ?>" data-report-status="<?php echo esc_attr($status); ?>" data-report-progress="<?php echo esc_attr($progress); ?>">
          <div class="report-status-topline">
            <div>
              <span class="report-mini-label">Reporte encontrado</span>
              <div class="report-public-id"><?php echo esc_html($rid); ?></div>
            </div>
            <span class="report-public-badge report-badge-<?php echo esc_attr($status); ?>"><span class="report-badge-dot" aria-hidden="true"></span><?php echo esc_html($status_label); ?></span>
          </div>

          <div class="report-progress-head">
            <div>
              <span>Progreso general</span>
              <strong class="report-progress-value" data-target="<?php echo esc_attr($progress); ?>"><?php echo esc_html($progress); ?>%</strong>
            </div>
            <p><?php echo esc_html($next_text); ?></p>
          </div>
          <div class="progress-track report-progress-track" role="progressbar" aria-label="Progreso del reporte" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr($progress); ?>">
            <span class="report-progress-fill" data-target-width="<?php echo esc_attr($progress); ?>%" style="width:<?php echo esc_attr($progress); ?>%"></span>
          </div>
          <div class="report-steps report-steps-pro" aria-label="Etapas del reporte">
            <div class="report-step-item done <?php echo $status === 'nuevo' ? 'current' : ''; ?>"><span>1</span><strong>Nuevo</strong></div>
            <div class="report-step-item <?php echo in_array($status, array('revisando','resuelto'), true) ? 'done' : ''; ?> <?php echo $status === 'revisando' ? 'current' : ''; ?>"><span>2</span><strong>Revisando</strong></div>
            <div class="report-step-item <?php echo $status === 'resuelto' ? 'done current' : ''; ?>"><span>3</span><strong>Resuelto</strong></div>
          </div>
        </section>

        <div class="report-public-summary-grid">
          <div class="report-summary-item card" data-damc-animate="panel"><span>Estado actual</span><strong><?php echo esc_html($status_label); ?></strong><small>Situación del reporte</small></div>
          <div class="report-summary-item card" data-damc-animate="panel"><span>Creado</span><strong><?php echo esc_html($created); ?></strong><small>Fecha de recepción</small></div>
          <div class="report-summary-item card" data-damc-animate="panel"><span>Actualizado</span><strong><?php echo esc_html($updated); ?></strong><small>Último cambio registrado</small></div>
          <div class="report-summary-item card" data-damc-animate="panel"><span>Siguiente paso</span><strong><?php echo esc_html($next_label); ?></strong><small>Etapa esperada</small></div>
        </div>

        <section class="report-history-card card" data-damc-animate="panel">
          <div class="report-section-heading">
            <div><span class="report-mini-label">Actividad</span><h2 data-damc-animate="heading">Historial del reporte</h2></div>
            <span class="report-event-count"><?php echo esc_html(count($history)); ?> <?php echo count($history) === 1 ? 'evento' : 'eventos'; ?></span>
          </div>
          <?php if ($history): ?>
            <div class="timeline report-timeline-pro">
              <?php foreach (array_reverse($history) as $index => $event):
                $event_status = isset($event['status']) ? (string) $event['status'] : 'nuevo';
                $event_note = isset($event['note']) ? (string) $event['note'] : '';
                $event_time = isset($event['time']) ? (string) $event['time'] : '';
              ?>
                <div class="timeline-item <?php echo $index === 0 ? 'is-latest' : ''; ?>">
                  <span aria-hidden="true"></span>
                  <div class="timeline-content">
                    <div class="timeline-title-row">
                      <strong><?php echo esc_html($labels[$event_status] ?? ucfirst($event_status)); ?></strong>
                      <?php if ($index === 0): ?><em>Último cambio</em><?php endif; ?>
                    </div>
                    <?php if ($event_note !== ''): ?><p><?php echo esc_html($event_note); ?></p><?php endif; ?>
                    <?php if ($event_time !== ''): ?><small><?php echo esc_html(mysql2date('d/m/Y · H:i', $event_time)); ?></small><?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="report-empty-history">Todavía no hay movimientos adicionales registrados.</div>
          <?php endif; ?>
        </section>

        <section class="report-help-strip card" data-damc-animate="panel">
          <div><span class="report-mini-label">¿Necesitas ayuda?</span><h3>¿El estado no coincide con lo que esperabas?</h3><p>Puedes contactarnos e indicar el ID del reporte para que podamos identificarlo.</p></div>
          <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">Ir a Contacto</a>
        </section>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
