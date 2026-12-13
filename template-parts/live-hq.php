<?php
if (!defined('ABSPATH')) exit;

$lang = isset($damc_live_lang) && $damc_live_lang === 'en' ? 'en' : 'es';
$is_en = $lang === 'en';

$t = $is_en ? array(
  'signal_center'=>'D.A.M.C LIVE · SIGNAL CENTER',
  'title'=>'D.A.M.C Live',
  'lead'=>'Official D.A.M.C Web broadcasts, events and programming in one place.',
  'state'=>'Status','date'=>'Date','chile_time'=>'Chile time','platform'=>'Platform',
  'soon'=>'Coming soon','live'=>'Live','ended'=>'Ended','offline'=>'Off air',
  'soon_desc'=>'The next broadcast will be announced here. When the signal is ready, you will be able to watch it on this page.',
  'live_desc'=>'The official signal is active. You can watch it directly from this page.',
  'ended_desc'=>'This broadcast has ended. If the recording remains available, you can open it on the configured platform.',
  'offline_desc'=>'There is no active broadcast right now. The channel is ready for future programming.',
  'date_tba'=>'Date to be announced','time_tba'=>'To be announced','schedule_tba'=>'SCHEDULE TO BE ANNOUNCED',
  'starts_in'=>'Starts in','days'=>'Days','hours'=>'Hours','min'=>'Min','sec'=>'Sec',
  'official_channel'=>'Official channel','prepared'=>'Stream ready',
  'prepared_desc'=>'The player loads only when you open it, improving page speed and data usage.',
  'load'=>'Load broadcast','loading'=>'Loading…','open'=>'Open on','fullscreen'=>'Full screen',
  'fullscreen_exit'=>'Exit full screen','copy'=>'Copy link','copied'=>'Link copied',
  'broadcast'=>'Broadcast','standby'=>'SIGNAL STANDBY','ended_head'=>'The broadcast has ended.',
  'next_head'=>'The next signal will appear here.','home'=>'Go to English Home','contact'=>'Contact',
  'flow'=>'BROADCAST FLOW','flow_title'=>'Broadcast status','flow_note'=>'Updated automatically from the site configuration.',
  'programming'=>'Programming','programming_note'=>'Date, time and platform',
  'live_step'=>'Live','live_note'=>'Main signal active','finished'=>'Finished','finished_note'=>'End of broadcast',
  'quick'=>'Quick access','open_platform'=>'Open platform','site_status'=>'Site status','services'=>'Check services',
  'report'=>'Report a problem','playback'=>'Playback problems','chile'=>'CHILE · AMERICA/SANTIAGO',
  'tv'=>'News','tv_note'=>'Latest publications','language'=>'Español','language_note'=>'View Spanish version',
  'signal_overview'=>'Signal overview','broadcast_info'=>'Broadcast information',
  'started'=>'The broadcast should have started already',
  'iframe_title'=>'D.A.M.C Live broadcast',
) : array(
  'signal_center'=>'D.A.M.C LIVE · CENTRO DE SEÑAL',
  'title'=>'D.A.M.C En Vivo',
  'lead'=>'Transmisiones, eventos y programación oficial de D.A.M.C Web en un solo lugar.',
  'state'=>'Estado','date'=>'Fecha','chile_time'=>'Hora Chile','platform'=>'Plataforma',
  'soon'=>'Próximamente','live'=>'En Vivo','ended'=>'Finalizado','offline'=>'Sin emisión',
  'soon_desc'=>'La próxima transmisión se anunciará aquí. Cuando la señal esté lista, podrás verla desde esta misma página.',
  'live_desc'=>'La señal oficial está activa. Puedes reproducirla directamente desde esta página.',
  'ended_desc'=>'Esta transmisión ya finalizó. Si la grabación sigue disponible, podrás verla desde la plataforma configurada.',
  'offline_desc'=>'No hay una emisión activa en este momento. El canal permanece listo para una próxima programación.',
  'date_tba'=>'Fecha por anunciar','time_tba'=>'Por anunciar','schedule_tba'=>'HORARIO POR ANUNCIAR',
  'starts_in'=>'Comienza en','days'=>'Días','hours'=>'Horas','min'=>'Min','sec'=>'Seg',
  'official_channel'=>'Canal oficial','prepared'=>'Transmisión preparada',
  'prepared_desc'=>'El reproductor se carga al abrirlo para mejorar velocidad y consumo de datos.',
  'load'=>'Cargar transmisión','loading'=>'Cargando…','open'=>'Abrir en','fullscreen'=>'Pantalla completa',
  'fullscreen_exit'=>'Salir de pantalla completa','copy'=>'Copiar enlace','copied'=>'Enlace copiado',
  'broadcast'=>'Transmisión','standby'=>'SEÑAL EN ESPERA','ended_head'=>'La transmisión ha finalizado.',
  'next_head'=>'La próxima señal aparecerá aquí.','home'=>'Ir al inicio','contact'=>'Contactar',
  'flow'=>'BROADCAST FLOW','flow_title'=>'Estado de la transmisión','flow_note'=>'Actualizado automáticamente con la configuración del sitio.',
  'programming'=>'Programación','programming_note'=>'Fecha, hora y plataforma',
  'live_step'=>'En Vivo','live_note'=>'Señal principal activa','finished'=>'Finalizada','finished_note'=>'Fin de la emisión',
  'quick'=>'Accesos rápidos','open_platform'=>'Abrir plataforma','site_status'=>'Estado del sitio','services'=>'Revisar servicios',
  'report'=>'Reportar error','playback'=>'Problemas de reproducción','chile'=>'CHILE · AMERICA/SANTIAGO',
  'tv'=>'Novedades','tv_note'=>'Ver publicaciones','language'=>'English','language_note'=>'Ver versión en inglés',
  'signal_overview'=>'Resumen de señal','broadcast_info'=>'Información de transmisión',
  'started'=>'La emisión ya debería haber comenzado',
  'iframe_title'=>'Transmisión D.A.M.C En Vivo',
);

$url = trim((string)get_theme_mod('damc_live_url',''));
$status = (string)get_theme_mod('damc_live_status','soon');
if (!in_array($status,array('soon','live','ended','offline'),true)) $status='soon';
$title = trim((string)get_theme_mod('damc_live_title',$is_en ? 'D.A.M.C Live' : 'D.A.M.C En Vivo'));
$live_date = trim((string)get_theme_mod('damc_live_date',''));
$live_day_setting = trim((string)get_theme_mod('damc_live_day',''));
$live_month_setting = trim((string)get_theme_mod('damc_live_month',''));
$live_year_setting = trim((string)get_theme_mod('damc_live_year',''));
$schedule = trim((string)get_theme_mod('damc_live_schedule',''));
$platform = trim((string)get_theme_mod('damc_live_platform','YouTube'));
if ($title === '') $title = $is_en ? 'D.A.M.C Live' : 'D.A.M.C En Vivo';
if ($platform === '') $platform = $is_en ? 'External platform' : 'Plataforma externa';

$labels = array('soon'=>$t['soon'],'live'=>$t['live'],'ended'=>$t['ended'],'offline'=>$t['offline']);
$descriptions = array('soon'=>$t['soon_desc'],'live'=>$t['live_desc'],'ended'=>$t['ended_desc'],'offline'=>$t['offline_desc']);
$status_label = $labels[$status];
$status_text = $descriptions[$status];

$months_es = array(1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre');
$months_en = array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December');
$month_names = $is_en ? $months_en : $months_es;

$date_display = $t['date_tba'];
$date_day = $live_day_setting !== '' ? (string)absint($live_day_setting) : '';
$date_month_number = $live_month_setting !== '' ? absint($live_month_setting) : 0;
$date_month_full = $date_month_number && isset($month_names[$date_month_number]) ? $month_names[$date_month_number] : '';
$date_year = $live_year_setting !== '' ? (string)absint($live_year_setting) : '';
$date_is_complete = false;

if ($date_day !== '' && $date_month_number >= 1 && $date_year !== '' && checkdate($date_month_number,(int)$date_day,(int)$date_year)) {
  $date_display = $is_en
    ? $date_month_full.' '.(int)$date_day.', '.$date_year
    : (int)$date_day.' de '.$date_month_full.' de '.$date_year;
  $date_is_complete = true;
} elseif ($live_date !== '') {
  $date_object = DateTimeImmutable::createFromFormat('!Y-m-d',$live_date,wp_timezone());
  $date_errors = DateTimeImmutable::getLastErrors();
  if ($date_object instanceof DateTimeImmutable && ($date_errors === false || ($date_errors['warning_count'] === 0 && $date_errors['error_count'] === 0))) {
    $timestamp = $date_object->getTimestamp();
    $date_day = wp_date('j',$timestamp,wp_timezone());
    $date_month_number = (int)wp_date('n',$timestamp,wp_timezone());
    $date_year = wp_date('Y',$timestamp,wp_timezone());
    $date_display = $is_en
      ? ($month_names[$date_month_number] ?? wp_date('F',$timestamp,wp_timezone())).' '.$date_day.', '.$date_year
      : $date_day.' de '.($month_names[$date_month_number] ?? wp_date('F',$timestamp,wp_timezone())).' de '.$date_year;
    $date_is_complete = true;
  }
}

$site_now = current_datetime();
$now_ts = $site_now->getTimestamp();
$now_month = (int)wp_date('n',$now_ts,wp_timezone());
$editorial_date = $is_en
  ? ($month_names[$now_month] ?? wp_date('F',$now_ts,wp_timezone())).' '.wp_date('j',$now_ts,wp_timezone()).', '.wp_date('Y',$now_ts,wp_timezone())
  : wp_date('j',$now_ts,wp_timezone()).' de '.($month_names[$now_month] ?? wp_date('F',$now_ts,wp_timezone())).' de '.wp_date('Y',$now_ts,wp_timezone());

$countdown_iso = '';
$countdown_label = '';
if ($date_is_complete && preg_match('/^\s*([01]?\d|2[0-3]):([0-5]\d)(?:\s|$)/u',$schedule,$time_match)) {
  $hour=(int)$time_match[1]; $minute=(int)$time_match[2];
  $countdown_dt=DateTimeImmutable::createFromFormat('!Y-n-j H:i',$date_year.'-'.$date_month_number.'-'.$date_day.' '.sprintf('%02d:%02d',$hour,$minute),wp_timezone());
  if ($countdown_dt instanceof DateTimeImmutable) {
    $countdown_iso=$countdown_dt->format(DATE_ATOM);
    $countdown_label=$date_display.' · '.sprintf('%02d:%02d',$hour,$minute);
  }
}

$embed=$url; $is_youtube=false;
if ($url && preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/live/)([A-Za-z0-9_-]{6,})~',$url,$m)) {
  $is_youtube=true;
  $embed='https://www.youtube-nocookie.com/embed/'.$m[1].'?rel=0&modestbranding=1';
}
$has_live_player = $url !== '';
$signal_word = $status === 'live' ? 'ON AIR' : ($status === 'soon' ? 'STANDBY' : ($status === 'ended' ? 'ENDED' : 'OFFLINE'));
$current_step = $status === 'live' ? 2 : ($status === 'ended' ? 3 : 1);

$home_url = $is_en ? damc_web_en_url() : home_url('/');
$contact_url = $is_en ? damc_web_en_url('contact') : damc_web_page_url('contacto');
$status_url = $is_en ? damc_web_en_url('status') : damc_web_page_url('estado-del-sitio');
$support_url = $is_en ? damc_web_en_url('support') : damc_web_page_url('reportar-error');
$tv_url = $is_en ? damc_web_en_url('news') : damc_web_page_url('novedades');
$language_url = $is_en ? damc_web_page_url('en-vivo') : damc_web_en_url('live');
?>
<section class="live-hq live-hq-<?php echo esc_attr($status); ?> live-hq-<?php echo esc_attr($lang); ?>" data-live-locale="<?php echo esc_attr($is_en ? 'en-GB' : 'es-CL'); ?>">
  <header class="live-hq-hero" data-damc-animate="panel">
    <div class="live-hq-grid" aria-hidden="true"></div>
    <span class="live-hq-orb live-hq-orb-one" aria-hidden="true"></span>
    <span class="live-hq-orb live-hq-orb-two" aria-hidden="true"></span>
    <div class="container live-hq-hero-inner" data-damc-animate="panel">
      <div class="live-hq-hero-topline" data-damc-animate="panel">
        <div class="live-hq-eyebrow"><span class="live-hq-signal-dot live-hq-signal-dot-<?php echo esc_attr($status); ?>"></span><?php echo esc_html($t['signal_center']); ?></div>
        <div class="live-hq-top-actions">
          <a href="<?php echo esc_url($tv_url); ?>"><?php echo esc_html($t['tv']); ?></a>
          <a href="<?php echo esc_url($language_url); ?>"><?php echo esc_html($t['language']); ?></a>
        </div>
      </div>
      <h1 data-damc-animate="heading"><?php echo esc_html($t['title']); ?></h1>
      <p class="live-hq-lead"><?php echo esc_html($t['lead']); ?></p>
      <div class="live-hq-meta" aria-label="<?php echo esc_attr($t['broadcast_info']); ?>">
        <span><small><?php echo esc_html($t['state']); ?></small><strong><?php echo esc_html($signal_word); ?></strong></span>
        <span><small><?php echo esc_html($t['date']); ?></small><strong><?php echo esc_html($date_is_complete ? $date_display : $editorial_date); ?></strong></span>
        <span><small><?php echo esc_html($t['chile_time']); ?></small><strong data-live-chile-clock>--:--:--</strong></span>
        <span><small><?php echo esc_html($t['platform']); ?></small><strong><?php echo esc_html($platform); ?></strong></span>
      </div>

      <?php if ($countdown_iso !== '' && $status === 'soon') : ?>
      <div class="live-hq-countdown" data-live-countdown="<?php echo esc_attr($countdown_iso); ?>" data-live-started-label="<?php echo esc_attr($t['started']); ?>" aria-label="<?php echo esc_attr($t['starts_in'].' '.$countdown_label); ?>">
        <div class="live-hq-countdown-head">
          <div><span class="live-hq-pulse"></span><strong><?php echo esc_html($t['starts_in']); ?></strong></div>
          <small><?php echo esc_html($countdown_label); ?></small>
        </div>
        <div class="live-hq-countdown-grid" aria-live="polite">
          <div><strong data-live-days>--</strong><span><?php echo esc_html($t['days']); ?></span></div>
          <div><strong data-live-hours>--</strong><span><?php echo esc_html($t['hours']); ?></span></div>
          <div><strong data-live-minutes>--</strong><span><?php echo esc_html($t['min']); ?></span></div>
          <div><strong data-live-seconds>--</strong><span><?php echo esc_html($t['sec']); ?></span></div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </header>

  <div class="live-hq-ticker" aria-label="<?php echo esc_attr($t['signal_overview']); ?>">
    <div class="container live-hq-ticker-track">
      <span><i class="live-hq-ticker-dot live-hq-ticker-dot-<?php echo esc_attr($status); ?>"></i><?php echo esc_html($signal_word); ?></span>
      <span>D.A.M.C LIVE</span>
      <span><?php echo esc_html(strtoupper($status_label)); ?></span>
      <span><?php echo esc_html(strtoupper($platform)); ?></span>
      <span><?php echo esc_html(strtoupper($schedule !== '' ? $schedule : $t['schedule_tba'])); ?></span>
    </div>
  </div>

  <main class="live-hq-main">
    <div class="container live-hq-layout<?php echo $has_live_player ? ' has-player' : ' no-player'; ?>">
      <section class="live-hq-primary">
        <?php if ($has_live_player) : ?>
        <div class="live-hq-player" id="damc-live-player">
          <div class="live-hq-player-bar">
            <div class="live-hq-channel">
              <span class="live-hq-channel-mark">D</span>
              <div><small><?php echo esc_html($t['official_channel']); ?></small><strong><?php echo esc_html($title); ?></strong></div>
            </div>
            <div class="live-hq-player-status">
              <span class="live-hq-onair live-hq-onair-<?php echo esc_attr($status); ?>"><i></i><?php echo esc_html($signal_word); ?></span>
              <span class="live-hq-quality">HD</span>
            </div>
          </div>

          <div class="live-hq-player-frame">
            <span class="live-hq-corner corner-a"></span><span class="live-hq-corner corner-b"></span><span class="live-hq-corner corner-c"></span><span class="live-hq-corner corner-d"></span>
            <?php if ($is_youtube) : ?>
            <div class="live-lite-player" data-live-lite-player data-live-src="<?php echo esc_url($embed); ?>" data-live-iframe-title="<?php echo esc_attr($t['iframe_title']); ?>">
              <div class="live-lite-player-inner">
                <span class="live-lite-player-mark" aria-hidden="true">▶</span>
                <strong><?php echo esc_html($t['prepared']); ?></strong>
                <p><?php echo esc_html($t['prepared_desc']); ?></p>
                <button class="btn btn-primary" type="button" data-live-load-player data-live-loading-label="<?php echo esc_attr($t['loading']); ?>"><?php echo esc_html($t['load']); ?></button>
              </div>
            </div>
            <?php else : ?>
              <iframe src="<?php echo esc_url($embed); ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="<?php echo esc_attr($t['iframe_title']); ?>"></iframe>
            <?php endif; ?>
            <span class="live-hq-watermark">D.A.M.C</span>
          </div>

          <div class="live-hq-player-footer">
            <div>
              <small><?php echo esc_html($t['broadcast']); ?></small>
              <strong><?php echo esc_html($title); ?></strong>
              <p><?php echo esc_html($status_text); ?></p>
            </div>
            <div class="live-hq-player-actions">
              <?php if ($url) : ?><a class="btn btn-primary" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($t['open'].' '.$platform); ?></a><?php endif; ?>
              <button class="btn btn-secondary" type="button" data-live-fullscreen data-live-enter-label="<?php echo esc_attr($t['fullscreen']); ?>" data-live-exit-label="<?php echo esc_attr($t['fullscreen_exit']); ?>" aria-controls="damc-live-player"><?php echo esc_html($t['fullscreen']); ?></button>
              <button class="btn btn-secondary" type="button" data-live-copy-link data-copy-success="<?php echo esc_attr($t['copied']); ?>"><?php echo esc_html($t['copy']); ?></button>
            </div>
          </div>
        </div>
        <?php else : ?>
        <div class="live-hq-standby">
          <div class="live-hq-standby-copy" data-damc-animate="panel">
            <span class="live-hq-section-kicker"><?php echo esc_html($t['standby']); ?></span>
            <h2 data-damc-animate="heading"><?php echo esc_html($status === 'ended' ? $t['ended_head'] : $t['next_head']); ?></h2>
            <p><?php echo esc_html($status_text); ?></p>
            <div class="live-hq-standby-actions">
              <a class="btn btn-primary" href="<?php echo esc_url($home_url); ?>"><?php echo esc_html($t['home']); ?></a>
              <a class="btn btn-secondary" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html($t['contact']); ?></a>
            </div>
          </div>
          <div class="live-hq-damc-art" aria-hidden="true"><span>D.A.M.C</span></div>
        </div>
        <?php endif; ?>

        <section class="live-hq-flow" aria-label="<?php echo esc_attr($t['flow_title']); ?>">
          <div class="live-hq-flow-head">
            <div><span class="live-hq-section-kicker"><?php echo esc_html($t['flow']); ?></span><h2 data-damc-animate="heading"><?php echo esc_html($t['flow_title']); ?></h2></div>
            <small><?php echo esc_html($t['flow_note']); ?></small>
          </div>
          <div class="live-hq-flow-grid">
            <article class="<?php echo $current_step === 1 ? 'is-current' : ($current_step > 1 ? 'is-done' : ''); ?>"><span>01</span><div><strong><?php echo esc_html($t['programming']); ?></strong><small><?php echo esc_html($t['programming_note']); ?></small></div></article>
            <article class="<?php echo $current_step === 2 ? 'is-current' : ($current_step > 2 ? 'is-done' : ''); ?>"><span>02</span><div><strong><?php echo esc_html($t['live_step']); ?></strong><small><?php echo esc_html($t['live_note']); ?></small></div></article>
            <article class="<?php echo $current_step === 3 ? 'is-current' : ''; ?>"><span>03</span><div><strong><?php echo esc_html($t['finished']); ?></strong><small><?php echo esc_html($t['finished_note']); ?></small></div></article>
          </div>
        </section>
      </section>

      <aside class="live-hq-sidebar">
        <section class="live-hq-card live-hq-card-status" data-damc-animate="panel">
          <div class="live-hq-card-head" data-damc-animate="panel"><span><?php echo esc_html($t['signal_overview']); ?></span><i class="live-hq-card-dot live-hq-card-dot-<?php echo esc_attr($status); ?>"></i></div>
          <strong class="live-hq-status-big"><?php echo esc_html($signal_word); ?></strong>
          <p><?php echo esc_html($status_text); ?></p>
          <div class="live-hq-readout">
            <div><span><?php echo esc_html($t['state']); ?></span><strong><?php echo esc_html($status_label); ?></strong></div>
            <div><span><?php echo esc_html($t['date']); ?></span><strong><?php echo esc_html($date_is_complete ? $date_display : $t['time_tba']); ?></strong></div>
            <div><span><?php echo esc_html($is_en ? 'Time' : 'Hora'); ?></span><strong><?php echo esc_html($schedule !== '' ? $schedule : $t['time_tba']); ?></strong></div>
            <div><span><?php echo esc_html($t['platform']); ?></span><strong><?php echo esc_html($platform); ?></strong></div>
          </div>
        </section>

        <section class="live-hq-card" data-damc-animate="panel">
          <div class="live-hq-card-head" data-damc-animate="panel"><span><?php echo esc_html($t['quick']); ?></span><i>↗</i></div>
          <div class="live-hq-quick-actions">
            <?php if ($url) : ?><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><span>▶</span><div><strong><?php echo esc_html($t['open_platform']); ?></strong><small><?php echo esc_html($platform); ?></small></div></a><?php endif; ?>
            <a href="<?php echo esc_url($tv_url); ?>"><span>↗</span><div><strong><?php echo esc_html($t['tv']); ?></strong><small><?php echo esc_html($t['tv_note']); ?></small></div></a>
            <a href="<?php echo esc_url($status_url); ?>"><span>◉</span><div><strong><?php echo esc_html($t['site_status']); ?></strong><small><?php echo esc_html($t['services']); ?></small></div></a>
            <a href="<?php echo esc_url($support_url); ?>"><span>!</span><div><strong><?php echo esc_html($t['report']); ?></strong><small><?php echo esc_html($t['playback']); ?></small></div></a>
            <a href="<?php echo esc_url($language_url); ?>"><span><?php echo esc_html($is_en ? 'ES' : 'EN'); ?></span><div><strong><?php echo esc_html($t['language']); ?></strong><small><?php echo esc_html($t['language_note']); ?></small></div></a>
          </div>
        </section>

        <section class="live-hq-card live-hq-card-clock" data-damc-animate="panel">
          <span class="live-hq-section-kicker"><?php echo esc_html($t['chile']); ?></span>
          <strong data-live-chile-clock>--:--:--</strong>
          <small><?php echo esc_html($editorial_date); ?></small>
        </section>
      </aside>
    </div>
  </main>
</section>
