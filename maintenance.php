<?php
/**
 * D.A.M.C Web v2.46.7 — pantalla pública de interrupción del servicio.
 * La función damc_web_maintenance_mode() envía HTTP 503 antes de incluir esta plantilla.
 */
if (!defined('ABSPATH')) {
    exit;
}

$damc_maintenance_en = function_exists('damc_web_is_english_section') && damc_web_is_english_section();
$damc_maintenance_text = static function ($es, $en) use ($damc_maintenance_en) {
    return $damc_maintenance_en ? $en : $es;
};

$title = $damc_maintenance_text('Fuera De Servicio', 'Out of Service');
$message = $damc_maintenance_text(
    'D.A.M.C Web no está disponible temporalmente debido a una interrupción del servicio. Estamos trabajando para restablecerlo.',
    'D.A.M.C Web is temporarily unavailable due to a service interruption. We are working to restore it.'
);

$end_raw = trim((string) get_option('damc_maintenance_end', ''));
$end_ts = 0;
$end_label = '';
if ($end_raw !== '' && preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $end_raw)) {
    $tz = wp_timezone();
    $dt = DateTime::createFromFormat('Y-m-d\\TH:i', $end_raw, $tz);
    if ($dt instanceof DateTime) {
        $end_ts = $dt->getTimestamp();
        $end_label = wp_date($damc_maintenance_en ? 'Y-m-d · H:i' : 'd/m/Y · H:i', $end_ts, $tz);
    }
}

$contact_email = get_theme_mod('damc_contact_email', get_option('admin_email'));
$is_preview = isset($_GET['damc_maintenance_preview']) && current_user_can('manage_options');
$retry_label = $damc_maintenance_text('Volver a intentar', 'Try again');
$service_label = $damc_maintenance_text('Servicio interrumpido', 'Service interrupted');
$recovery_label = $damc_maintenance_text('Recuperación en proceso', 'Recovery in progress');
$language_url = $damc_maintenance_en ? home_url('/') : (function_exists('damc_web_en_url') ? damc_web_en_url() : home_url('/english/'));
$language_label = $damc_maintenance_en ? 'ES' : 'EN';
?>
<!doctype html>
<html <?php echo $damc_maintenance_en ? 'lang="en"' : 'lang="es"'; ?> data-theme="dark">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow, noarchive">
<meta name="theme-color" content="#080d18">
<meta name="damc-service-status" content="interrupted">
<title><?php echo esc_html($title); ?> · D.A.M.C Web</title>
<?php if (function_exists('damc_web_experience_bootstrap')) { damc_web_experience_bootstrap(); } ?>
<style>
:root{color-scheme:dark;--bg:#080d18;--surface:#101a2a;--surface-2:#142238;--line:rgba(171,192,224,.14);--text:#f4f7fc;--muted:#a7b4c8;--muted-2:#74849d;--red:#ff6878;--red-soft:rgba(255,104,120,.10);--blue:#8db5ff;--green:#68d7a6;--shadow:0 28px 90px rgba(0,0,0,.34)}
*{box-sizing:border-box}html{min-height:100%;background:var(--bg);scroll-behavior:smooth}body{margin:0;min-height:100vh;min-height:100dvh;color:var(--text);font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;line-height:1.6;background:radial-gradient(ellipse at 13% 8%,rgba(56,105,190,.19),transparent 34%),radial-gradient(ellipse at 94% 78%,rgba(190,54,77,.11),transparent 30%),linear-gradient(145deg,#0b1423 0%,#080d18 60%,#090f1b 100%);overflow-x:hidden}
body:before{position:fixed;inset:0;z-index:0;pointer-events:none;content:"";opacity:.15;background-image:linear-gradient(rgba(145,174,220,.08) 1px,transparent 1px),linear-gradient(90deg,rgba(145,174,220,.08) 1px,transparent 1px);background-size:54px 54px;mask-image:linear-gradient(to bottom,#000,transparent 85%)}
a{color:inherit}.damc-wrap{position:relative;z-index:1;width:min(1160px,calc(100% - 48px));min-height:100vh;min-height:100dvh;margin:0 auto;display:flex;flex-direction:column}
.damc-header{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:25px 0;border-bottom:1px solid rgba(255,255,255,.075)}.damc-brand{display:flex;align-items:center;gap:13px;text-decoration:none;min-width:0}.damc-logo{width:46px;height:46px;display:grid;place-items:center;flex:0 0 auto;border:1px solid rgba(146,184,255,.3);border-radius:15px;background:linear-gradient(145deg,#3978e4,#183765);box-shadow:0 12px 32px rgba(34,91,190,.24);font-size:1.35rem;font-weight:950;letter-spacing:-.08em}.damc-brand-copy strong{display:block;font-size:1rem;letter-spacing:.015em}.damc-brand-copy small{display:block;margin-top:1px;color:#8394ae;font-size:.66rem;font-weight:850;letter-spacing:.15em;text-transform:uppercase}.damc-header-tools{display:flex;align-items:center;gap:12px}.damc-language{padding:7px 11px;border:1px solid var(--line);border-radius:10px;color:#b8c7dd;text-decoration:none;font-size:.72rem;font-weight:900;letter-spacing:.08em;transition:background .2s,border-color .2s}.damc-language:hover{background:rgba(255,255,255,.06);border-color:rgba(160,190,235,.35)}.damc-live{display:inline-flex;align-items:center;gap:9px;padding:9px 13px;border:1px solid rgba(255,104,120,.25);border-radius:999px;background:var(--red-soft);color:#ffadb5;font-size:.7rem;font-weight:900;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap}.damc-live-dot{width:8px;height:8px;border-radius:50%;background:var(--red);box-shadow:0 0 0 5px rgba(255,104,120,.12)}
.damc-main{flex:1;display:grid;grid-template-columns:minmax(0,1.12fr) minmax(330px,.88fr);align-items:center;gap:clamp(36px,6vw,82px);padding:clamp(48px,7vw,86px) 0}.damc-copy{max-width:690px}.damc-eyebrow{display:inline-flex;align-items:center;gap:10px;color:#ff9ca6;font-size:.72rem;font-weight:950;letter-spacing:.19em;text-transform:uppercase}.damc-eyebrow:before{width:27px;height:2px;border-radius:3px;background:var(--red);content:""}.damc-title{max-width:760px;margin:20px 0 25px;font-size:clamp(3.4rem,7.6vw,7rem);line-height:.91;letter-spacing:-.075em;font-weight:850;text-wrap:balance}.damc-title span{display:block;color:#ff8290}.damc-description{max-width:620px;margin:0;color:var(--muted);font-size:clamp(1.03rem,1.55vw,1.22rem);line-height:1.85}.damc-description strong{color:#eaf0fa;font-weight:750}.damc-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:32px}.damc-button{min-height:52px;padding:0 19px;display:inline-flex;align-items:center;justify-content:center;gap:10px;border:1px solid rgba(163,185,220,.2);border-radius:14px;background:rgba(22,36,57,.9);color:#f5f8ff;text-decoration:none;font:inherit;font-size:.88rem;font-weight:850;cursor:pointer;transition:transform .2s,border-color .2s,background .2s,box-shadow .2s}.damc-button:hover{transform:translateY(-2px);border-color:rgba(157,190,245,.55);background:#1a2b45}.damc-button-primary{border-color:rgba(124,166,255,.65);background:linear-gradient(135deg,#3c7ce8,#2859b7);box-shadow:0 13px 32px rgba(37,91,190,.25)}.damc-button-primary:hover{background:linear-gradient(135deg,#4b8afa,#3168ca);box-shadow:0 16px 38px rgba(37,91,190,.34)}.damc-button svg{width:17px;height:17px}.damc-button:focus-visible,.damc-language:focus-visible{outline:3px solid #a7c5ff;outline-offset:4px}.damc-assurance{display:flex;align-items:flex-start;gap:11px;max-width:570px;margin:25px 0 0;color:#8191a9;font-size:.8rem;line-height:1.65}.damc-assurance svg{width:18px;height:18px;flex:0 0 auto;margin-top:2px;color:#82a9e9}
.damc-card{position:relative;overflow:hidden;padding:25px;border:1px solid rgba(155,181,220,.17);border-radius:27px;background:linear-gradient(155deg,rgba(20,34,55,.96),rgba(12,21,35,.98));box-shadow:var(--shadow),inset 0 1px 0 rgba(255,255,255,.035)}.damc-card:before{position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#f06b7a,#a85e82,#5888d2);content:""}.damc-card-head{display:flex;align-items:center;justify-content:space-between;gap:14px;padding-bottom:18px;border-bottom:1px solid rgba(255,255,255,.075)}.damc-card-label{display:block;color:#8495ae;font-size:.65rem;font-weight:950;letter-spacing:.16em;text-transform:uppercase}.damc-card-head strong{display:block;margin-top:4px;font-size:.98rem}.damc-code{padding:6px 9px;border:1px solid rgba(255,104,120,.22);border-radius:9px;background:rgba(255,104,120,.08);color:#ff9ba5;font-size:.73rem;font-weight:950;letter-spacing:.06em}.damc-visual{height:194px;position:relative;display:grid;place-items:center;isolation:isolate}.damc-orbit{position:absolute;width:150px;height:150px;border:1px solid rgba(255,122,137,.2);border-radius:50%;box-shadow:0 0 0 20px rgba(255,122,137,.025),0 0 0 42px rgba(255,122,137,.016)}.damc-orbit:after{position:absolute;top:13px;left:22px;width:7px;height:7px;border-radius:50%;background:#ff8794;box-shadow:0 0 15px rgba(255,104,120,.8);content:""}.damc-emblem{width:102px;height:102px;display:grid;place-items:center;border:1px solid rgba(255,145,156,.32);border-radius:31px;background:linear-gradient(145deg,#603544,#302333);box-shadow:0 18px 48px rgba(0,0,0,.32),inset 0 1px 0 rgba(255,255,255,.08);color:#ff9ca6}.damc-emblem svg{width:48px;height:48px}.damc-metrics{padding:17px;border:1px solid rgba(255,255,255,.075);border-radius:17px;background:rgba(255,255,255,.025)}.damc-metric{display:flex;align-items:center;justify-content:space-between;gap:15px}.damc-metric+.damc-metric{margin-top:14px;padding-top:14px;border-top:1px solid rgba(255,255,255,.07)}.damc-metric span{color:#91a0b5;font-size:.79rem}.damc-metric strong{color:#ff9ca6;font-size:.79rem;font-weight:900;text-align:right}.damc-recovery{display:flex;align-items:center;gap:11px;margin-top:14px;padding:14px 15px;border:1px solid rgba(104,215,166,.19);border-radius:14px;background:rgba(104,215,166,.055);color:#a0e8c5;font-size:.8rem;font-weight:850}.damc-recovery-dot{width:8px;height:8px;flex:0 0 auto;border-radius:50%;background:var(--green);box-shadow:0 0 0 5px rgba(104,215,166,.1)}.damc-estimate{margin:13px 2px 0;color:#7f8fa6;font-size:.72rem;line-height:1.6}.damc-preview{margin:0 0 20px;padding:12px 15px;border:1px solid rgba(141,181,255,.22);border-radius:12px;background:rgba(65,111,190,.1);color:#c2d5f5;font-size:.8rem}.damc-preview a{margin-left:6px;color:#fff}.damc-footer{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:19px 0 24px;border-top:1px solid rgba(255,255,255,.075);color:#75859c;font-size:.72rem}.damc-footer strong{color:#b7c4d8}.damc-footer-right{display:flex;gap:9px;align-items:center}.damc-footer-sep{color:#3e4d63}
@media(max-width:850px){.damc-main{grid-template-columns:1fr;gap:32px;padding:48px 0}.damc-copy{max-width:740px}.damc-card{width:100%;max-width:660px}.damc-title{font-size:clamp(3.5rem,11vw,6rem)}}
@media(max-width:560px){.damc-wrap{width:calc(100% - 30px)}.damc-header{padding:17px 0}.damc-logo{width:39px;height:39px;border-radius:12px}.damc-brand{gap:9px}.damc-brand-copy strong{font-size:.9rem}.damc-brand-copy small{font-size:.57rem}.damc-header-tools{gap:7px}.damc-live{max-width:145px;padding:8px 9px;font-size:.59rem;white-space:normal;line-height:1.3}.damc-language{padding:7px 8px}.damc-main{padding:39px 0;gap:27px}.damc-title{font-size:clamp(3rem,14vw,4.7rem);margin:17px 0 20px}.damc-description{font-size:1rem;line-height:1.75}.damc-actions{display:grid;grid-template-columns:1fr}.damc-button{width:100%}.damc-card{padding:19px;border-radius:21px}.damc-visual{height:165px}.damc-footer{display:grid;gap:6px}.damc-footer-right{flex-wrap:wrap}}
@media(prefers-reduced-motion:no-preference){.damc-live-dot{animation:damc-pulse 1.9s ease-out infinite}.damc-orbit{animation:damc-orbit 22s linear infinite}@keyframes damc-pulse{0%{box-shadow:0 0 0 0 rgba(255,104,120,.34)}70%{box-shadow:0 0 0 9px rgba(255,104,120,0)}100%{box-shadow:0 0 0 0 rgba(255,104,120,0)}}@keyframes damc-orbit{to{transform:rotate(360deg)}}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;animation:none!important;transition:none!important}}
</style>
</head>
<body class="damc-outage-page">
<div class="damc-wrap">
  <header class="damc-header">
    <a class="damc-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="D.A.M.C Web">
      <span class="damc-logo" aria-hidden="true">D</span>
      <span class="damc-brand-copy"><strong>D.A.M.C Web</strong><small><?php echo esc_html($damc_maintenance_text('Centro de disponibilidad','Service availability center')); ?></small></span>
    </a>
    <div class="damc-header-tools">
      <a class="damc-language" href="<?php echo esc_url($language_url); ?>" lang="<?php echo $damc_maintenance_en ? 'es' : 'en'; ?>" aria-label="<?php echo esc_attr($damc_maintenance_en ? 'Ver en español' : 'View in English'); ?>"><?php echo esc_html($language_label); ?></a>
      <span class="damc-live"><i class="damc-live-dot" aria-hidden="true"></i><?php echo esc_html($service_label); ?></span>
    </div>
  </header>

  <main class="damc-main">
    <section class="damc-copy" aria-labelledby="damc-outage-title">
      <span class="damc-eyebrow"><?php echo esc_html($damc_maintenance_text('Aviso importante del servicio','Important service notice')); ?></span>
      <h1 class="damc-title" id="damc-outage-title"><?php echo esc_html($damc_maintenance_text('Fuera De','Out of')); ?><span><?php echo esc_html($damc_maintenance_text('Servicio','Service')); ?></span></h1>
      <p class="damc-description"><?php echo esc_html($message); ?></p>
      <div class="damc-actions">
        <button class="damc-button damc-button-primary" type="button" onclick="window.location.reload()" aria-label="<?php echo esc_attr($retry_label); ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9A7 7 0 0 1 18 6l2 6M4 12l2 6a7 7 0 0 0 12.4-3"/></svg>
          <?php echo esc_html($retry_label); ?>
        </button>
        <?php if (is_email($contact_email)) : ?>
          <a class="damc-button" href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($damc_maintenance_text('Contactar soporte','Contact support')); ?></a>
        <?php endif; ?>
      </div>
      <p class="damc-assurance"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4.5 6v5.2c0 4.7 3.2 8 7.5 9.8 4.3-1.8 7.5-5.1 7.5-9.8V6L12 3Z"/><path d="m9 12 2 2 4-4"/></svg><?php echo esc_html($damc_maintenance_text('Estamos trabajando para restablecer el servicio. No necesitas realizar ninguna acción; vuelve a intentarlo en unos minutos.','Our team is working to restore the service. No action is needed; please try again in a few minutes.')); ?></p>
    </section>

    <aside class="damc-card" aria-label="<?php echo esc_attr($damc_maintenance_text('Panel de estado del sistema','System status panel')); ?>">
      <div class="damc-card-head">
        <div><span class="damc-card-label"><?php echo esc_html($damc_maintenance_text('Diagnóstico del sistema','System diagnostics')); ?></span><strong><?php echo esc_html($damc_maintenance_text('Estado del sistema','System status')); ?></strong></div>
        <span class="damc-code">HTTP 503</span>
      </div>
      <div class="damc-visual" aria-hidden="true"><span class="damc-orbit"></span><span class="damc-emblem"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M24 5 44 41H4L24 5Z"/><path d="M24 17v11"/><circle cx="24" cy="34" r="1.5" fill="currentColor" stroke="none"/></svg></span></div>
      <div class="damc-metrics">
        <div class="damc-metric"><span><?php echo esc_html($damc_maintenance_text('Servicio principal','Primary service')); ?></span><strong><?php echo esc_html($damc_maintenance_text('Interrumpido','Interrupted')); ?></strong></div>
        <div class="damc-metric"><span><?php echo esc_html($damc_maintenance_text('Respuesta del servidor','Server response')); ?></span><strong>503 · Service Unavailable</strong></div>
        <div class="damc-metric"><span><?php echo esc_html($damc_maintenance_text('Disponibilidad','Availability')); ?></span><strong><?php echo esc_html($damc_maintenance_text('Temporalmente no disponible','Temporarily unavailable')); ?></strong></div>
      </div>
      <div class="damc-recovery"><i class="damc-recovery-dot" aria-hidden="true"></i><?php echo esc_html($recovery_label); ?></div>
      <?php if ($end_ts > time()) : ?>
        <p class="damc-estimate"><?php echo esc_html($damc_maintenance_text('Restablecimiento estimado','Estimated restoration')); ?>: <?php echo esc_html($end_label); ?> · <?php echo esc_html(wp_timezone_string()); ?></p>
      <?php else : ?>
        <p class="damc-estimate"><?php echo esc_html($damc_maintenance_text('Aún no hay una hora confirmada para el restablecimiento.','A restoration time has not yet been confirmed.')); ?></p>
      <?php endif; ?>
    </aside>
  </main>

  <?php if ($is_preview) : ?>
    <div class="damc-preview"><?php echo esc_html($damc_maintenance_text('Vista previa de administrador: esta es la pantalla que recibirán los visitantes.','Administrator preview: this is the screen visitors will receive.')); ?> <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($damc_maintenance_text('Salir de vista previa','Exit preview')); ?></a></div>
  <?php endif; ?>

  <footer class="damc-footer">
    <span><strong>D.A.M.C Web</strong> · <?php echo esc_html($damc_maintenance_text('Aviso de servicio','Service notice')); ?></span>
    <span class="damc-footer-right"><?php echo esc_html($damc_maintenance_text('Estamos trabajando para volver pronto','We are working to be back soon')); ?><i class="damc-footer-sep" aria-hidden="true">·</i>HTTP 503</span>
  </footer>
</div>
</body>
</html>
