<?php $is_russian_page = false; $is_english_page = function_exists('damc_web_is_english_section') && damc_web_is_english_section(); $ui=function($es,$en) use ($is_english_page){return $is_english_page?$en:$es;}; $damc_compact_menu = !is_admin() && !is_page('login') && !is_page('vhod') && !is_page_template('page-login.php') && !is_page('avanza-contigo') && !$is_russian_page; ?>
<!doctype html>
<html <?php if($is_english_page){echo 'lang="en"';}elseif($is_russian_page){echo 'lang="ru"';}else{language_attributes();} ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#07111f">
<script>(function(){try{var t=localStorage.getItem('damc-theme');if(t==='dark'||t==='light'){document.documentElement.setAttribute('data-theme',t)}else{document.documentElement.setAttribute('data-theme','dark')}}catch(e){}})();</script>
<?php wp_head(); ?>
</head>
<body id="damc-page-top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if (is_page('login') || is_page('vhod') || is_page_template('page-login.php')) : ?>
<a class="damc-skip-link" href="#damc-main-content"><?php echo esc_html($ui('Saltar al contenido','Skip to content')); ?></a>
<?php endif; ?>
<?php if (!is_page('login') && !is_page('vhod') && !is_page_template('page-login.php')) : ?>
<?php
  $damc_public_domain = (string) wp_parse_url(home_url('/'), PHP_URL_HOST);
  if ($damc_public_domain === '') $damc_public_domain = (string) wp_parse_url(site_url('/'), PHP_URL_HOST);
  $damc_is_https = is_ssl();
  $damc_public_url = home_url('/');
?>
<details class="damc-trust damc-us-identity" id="damc-identidad" aria-label="<?php echo esc_attr($ui('Información sobre D.A.M.C.','About D.A.M.C.')); ?>">
  <summary class="damc-us-summary">
    <span class="container damc-us-summary-inner">
      <span class="damc-us-symbol" aria-hidden="true">D</span>
      <span class="damc-us-title"><?php echo esc_html($ui('Un sitio web de D.A.M.C.','A D.A.M.C. website')); ?></span>
      <span class="damc-us-help"><?php echo esc_html($ui('Así puedes comprobarlo','Here’s how to check')); ?>
        <svg viewBox="0 0 16 16" focusable="false" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg>
      </span>
    </span>
  </summary>
  <div class="damc-us-panel damc-trust-content">
    <div class="container damc-us-grid damc-trust-content-in">
      <section class="damc-us-item" aria-labelledby="damc-identity-domain-heading">
        <div class="damc-us-icon damc-us-domain-icon" aria-hidden="true">D</div>
        <div class="damc-us-body">
          <h2 id="damc-identity-domain-heading"><?php echo esc_html($ui('Comprueba la dirección del sitio','Check the website address')); ?></h2>
          <p><?php echo esc_html($ui('Este sitio está configurado con la siguiente dirección. Compárala con la que aparece en tu navegador.','This website is configured with the address below. Compare it with your browser address bar.')); ?></p>
          <div class="damc-us-domain-line">
            <code><?php echo esc_html($damc_public_domain !== '' ? $damc_public_domain : $damc_public_url); ?></code>
            <button class="damc-trust-copy damc-us-copy" type="button" data-damc-trust-copy="<?php echo esc_attr($damc_public_url); ?>" data-damc-trust-default="<?php echo esc_attr($ui('Copiar','Copy')); ?>" data-damc-trust-done="<?php echo esc_attr($ui('Copiado','Copied')); ?>" data-damc-trust-error="<?php echo esc_attr($ui('Copia la URL desde tu navegador','Copy the URL from your browser')); ?>" aria-label="<?php echo esc_attr($ui('Copiar dirección del sitio','Copy website address')); ?>"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></svg><span><?php echo esc_html($ui('Copiar','Copy')); ?></span></button>
          </div>
        </div>
      </section>
      <section class="damc-us-item" aria-labelledby="damc-identity-https-heading">
        <div class="damc-us-icon damc-us-https-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M7 10V7a5 5 0 0 1 10 0v3"/><rect x="5" y="10" width="14" height="11" rx="2"/></svg></div>
        <div class="damc-us-body">
          <h2 id="damc-identity-https-heading"><?php echo esc_html($ui('Comprueba la conexión HTTPS','Check the HTTPS connection')); ?></h2>
          <p><?php echo esc_html($ui('https:// indica que la conexión con el sitio está cifrada. No confirma por sí solo quién administra la página.','https:// means the connection to the site is encrypted. It does not, by itself, confirm who runs the website.')); ?></p>
          <span class="damc-us-status <?php echo $damc_is_https ? 'damc-us-status-good' : 'damc-us-status-check'; ?>"><span class="damc-us-status-dot" aria-hidden="true"></span><?php echo esc_html($damc_is_https ? $ui('Conexión HTTPS detectada','HTTPS connection detected') : $ui('Comprueba el HTTPS en tu navegador','Check HTTPS in your browser')); ?></span>
        </div>
      </section>
      <span class="damc-trust-feedback screen-reader-text" aria-live="polite" role="status"></span>
    </div>
  </div>
</details>
<?php else : ?>
<details class="official-site-banner">
  <summary class="official-site-summary">
    <span class="container official-site-summary-inner">
      <span class="official-mini-mark" aria-hidden="true">D</span>
      <span class="official-site-title"><?php echo $is_russian_page ? 'Официальный сайт D.A.M.C.' : $ui('Un sitio web oficial de D.A.M.C.','An official D.A.M.C website'); ?></span>
      <span class="official-site-help"><?php echo $is_russian_page ? 'Как это проверить' : $ui('Así es como lo sabes','Here’s how you know'); ?></span>
      <span class="official-site-chevron" aria-hidden="true"></span>
    </span>
  </summary>
  <div class="official-site-panel">
    <div class="container official-site-grid">
      <section class="official-site-item">
        <span class="official-site-icon official-domain-icon" aria-hidden="true">D</span>
        <div>
          <h2><?php echo $is_russian_page ? 'Официальные сайты D.A.M.C. используют разрешённые домены' : $ui('Los sitios web oficiales de D.A.M.C. usan dominios autorizados','Official D.A.M.C websites use authorized domains'); ?></h2>
          <p><?php echo $is_russian_page ? 'Проверьте, что вы посещаете домен, опубликованный D.A.M.C. Эта страница относится к D.A.M.C Web.' : $ui('Comprueba que estás visitando un dominio publicado por D.A.M.C. Este sitio representa a D.A.M.C.','Check that you are visiting a domain published by D.A.M.C. This website represents D.A.M.C.'); ?></p>
        </div>
      </section>
      <section class="official-site-item">
        <span class="official-site-icon official-lock-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" focusable="false"><path d="M7 10V7a5 5 0 0 1 10 0v3"></path><rect x="5" y="10" width="14" height="11" rx="2"></rect></svg>
        </span>
        <div>
          <h2><?php echo $is_russian_page ? 'Безопасные сайты D.A.M.C. используют HTTPS' : $ui('Los sitios web seguros de D.A.M.C. usan HTTPS','Secure D.A.M.C websites use HTTPS'); ?></h2>
          <p><?php if ($is_russian_page) : ?>Значок замка или <strong>https://</strong> означает, что соединение зашифровано. Передавайте личные данные только сайту, которому доверяете.<?php elseif ($is_english_page) : ?>A browser lock or <strong>https://</strong> means the connection is encrypted. Share sensitive information only when you trust the website.<?php else : ?>Un candado en el navegador o <strong>https://</strong> indica que la conexión está cifrada. Comparte información sensible solo cuando confíes en el sitio.<?php endif; ?></p>
        </div>
      </section>
    </div>
  </div>
</details>
<?php endif; ?>

<div class="site-topbar">
  <div class="container topbar-inner">
    <span class="topbar-spacer" aria-hidden="true"></span>
    <a class="site-status status-<?php echo esc_attr(damc_web_status_class()); ?>" data-damc-status-shell="status" href="<?php echo esc_url($is_russian_page ? damc_web_ru_url('status') : ($is_english_page ? damc_web_en_url('status') : damc_web_page_url('estado-del-sitio'))); ?>"><span class="status-dot" aria-hidden="true"></span><span><?php echo $is_russian_page ? 'Статус сайта' : $ui('Estado del sitio','Site status'); ?></span><strong data-damc-status-label><?php echo $is_russian_page ? 'Онлайн' : esc_html(damc_web_status_label()); ?></strong></a>
  </div>
</div>
<?php if (time() < strtotime('2026-09-16T19:00:00Z')) : ?>
<section class="damc-global-countdown" data-damc-countdown="2026-09-16T19:00:00Z" data-damc-timezone="America/Santiago" aria-label="Cuenta regresiva al 16 de septiembre de 2026 según la hora de Chile">
  <div class="container damc-global-countdown-inner">
    <div class="damc-countdown-copy">
      <span class="damc-countdown-kicker" data-damc-countdown-kicker><?php echo $is_russian_page ? 'Обратный отсчёт' : 'Cuenta regresiva'; ?></span>
      <strong><?php echo $is_russian_page ? '16 сентября 2026 · 16:00' : '16 de septiembre de 2026 · 16:00'; ?></strong>
      <small class="damc-chile-clock"><?php echo $is_russian_page ? 'Время Чили:' : 'Hora de Chile:'; ?> <b data-damc-chile-time>--:--:--</b></small>
    </div>
    <div class="damc-countdown-grid" role="timer" aria-live="polite">
      <div class="damc-countdown-card damc-countdown-days"><strong data-damc-cd-days>00</strong><span data-damc-cd-days-label><?php echo $is_russian_page ? 'Дни' : 'Días'; ?></span></div>
      <div class="damc-countdown-card damc-countdown-hours"><strong data-damc-cd-hours>00</strong><span><?php echo $is_russian_page ? 'Часы' : 'Horas'; ?></span></div>
      <div class="damc-countdown-card damc-countdown-minutes"><strong data-damc-cd-minutes>00</strong><span><?php echo $is_russian_page ? 'Мин' : 'Min'; ?></span></div>
      <div class="damc-countdown-card damc-countdown-seconds"><strong data-damc-cd-seconds>00</strong><span><?php echo $is_russian_page ? 'Сек' : 'Seg'; ?></span></div>
    </div>
    <div class="damc-countdown-finished" hidden><?php echo $is_russian_page ? '16 сентября наступило!' : '¡Llegó el 16 de septiembre! 🇨🇱'; ?></div>
  </div>
</section>
<?php endif; ?>
<?php $is_avanza_page = is_page('avanza-contigo'); ?>
<header class="site-header damc-header-pro<?php echo $is_avanza_page ? ' avanza-site-header' : ''; ?>">
  <div class="container header-inner">
    <?php if ($is_avanza_page) : ?>
      <a class="brand avanza-brand" href="<?php echo esc_url(damc_web_page_url('avanza-contigo')); ?>#inicio"><span class="brand-mark avanza-brand-mark">A</span><span class="avanza-brand-copy"><span class="brand-text">Avanza contigo</span><small>Experiencia D.A.M.C</small></span></a>
    <?php elseif ($is_english_page) : ?>
      <a class="brand english-brand" href="<?php echo esc_url(damc_web_en_url()); ?>"><span class="brand-mark">EN</span><span class="brand-text">D.A.M.C English</span></a>
    <?php else : ?>
      <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="brand-mark"><?php echo function_exists('damc_pro_brand_icon')?damc_pro_brand_icon('D'):'D'; ?></span><span class="brand-text"><?php echo esc_html(get_theme_mod('damc_pro_brand_title','D.A.M.C Web')); ?></span></a>
    <?php endif; ?>
    <button class="menu-toggle damc-menu-toggle-pro" type="button" aria-expanded="false" aria-controls="primary-nav desktop-mega-menu" aria-label="<?php echo $is_russian_page ? 'Открыть меню' : ($ui('Abrir menú ','Open menu ').($is_avanza_page ? 'de Avanza contigo' : $ui('principal','main'))); ?>">
      <span class="damc-menu-toggle-copy"><span class="menu-toggle-label"><?php echo $is_russian_page ? 'Меню' : $ui('Menú','Menu'); ?></span><small><?php echo $is_russian_page ? 'Разделы' : $ui('Secciones','Sections'); ?></small></span>
      <span class="menu-toggle-bars" aria-hidden="true"><i></i><i></i></span>
    </button>
    <nav class="primary-nav<?php echo $damc_compact_menu ? ' damc-menu-compact-active' : ''; ?><?php echo $is_avanza_page ? ' avanza-primary-nav' : ($is_english_page ? ' english-primary-nav' : ''); ?>" id="primary-nav" aria-label="<?php echo $is_english_page ? 'English navigation' : ($is_avanza_page ? 'Menú Avanza contigo' : 'Menú principal'); ?>" aria-hidden="true">
      <div class="mobile-nav-head">
        <div>
          <strong><?php echo $is_english_page ? 'English Menu' : ($is_avanza_page ? 'Avanza contigo' : 'Menú principal'); ?></strong>
          <span><?php echo $is_english_page ? 'Explore D.A.M.C Web in English' : ($is_avanza_page ? 'Explora las secciones del proyecto' : 'Acceso rápido a las páginas del sitio'); ?></span>
        </div>
        <div class="mobile-nav-head-actions">
          <?php if (!$is_avanza_page) : ?>
            <a class="mobile-lang-switch" href="<?php echo esc_url(damc_web_language_switch_url()); ?>" lang="<?php echo $is_english_page ? 'es' : 'en'; ?>" hreflang="<?php echo $is_english_page ? 'es' : 'en'; ?>" aria-label="<?php echo $is_english_page ? $ui('Abrir sitio en español','Open the Spanish site') : 'Open English page'; ?>"><?php echo $is_english_page ? 'ES' : 'EN'; ?></a>
          <?php endif; ?>
          <button class="mobile-nav-close" type="button" aria-label="<?php echo $is_russian_page ? 'Закрыть меню' : $ui('Cerrar menú','Close menu'); ?>">✕</button>
        </div>
      </div>

      <form class="damc-nav-search" role="search"<?php if ($damc_compact_menu) echo ' data-damc-menu-search="1"'; ?> method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <?php if($is_english_page): ?><input type="hidden" name="damc_lang" value="en"><?php endif; ?>
        <label class="screen-reader-text" for="damc-mobile-search"><?php echo $is_english_page ? 'Search the site' : 'Buscar en el sitio'; ?></label>
        <input id="damc-mobile-search" type="search" name="s" placeholder="<?php echo esc_attr($is_english_page ? 'What are you looking for?' : '¿Qué estás buscando?'); ?>">
        <button type="submit" aria-label="<?php echo esc_attr($is_english_page ? 'Search' : 'Buscar'); ?>">↗</button>
      </form>
      <?php if ($damc_compact_menu && function_exists('damc_247_menu_config')) : $damc_menu_settings = damc_247_menu_config(); if (!empty($damc_menu_settings['enabled']) && !empty($damc_menu_settings['items'])) : ?>
        <details class="damc-compact-details damc-compact-quick">
          <summary><span class="damc-compact-summary-icon" aria-hidden="true">↗</span><span><?php echo esc_html($ui('Accesos rápidos','Quick links')); ?></span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
          <?php damc_247_render_smart_menu($is_english_page,true); ?>
        </details>
      <?php endif; elseif (!$damc_compact_menu && !$is_avanza_page && !$is_russian_page) : damc_247_render_smart_menu($is_english_page,true); endif; ?>
      <?php if ($is_avanza_page) : ?>
        <?php if (has_nav_menu('avanza')) : ?>
          <?php wp_nav_menu(array('theme_location'=>'avanza','container'=>false,'menu_class'=>'primary-menu avanza-menu','fallback_cb'=>false,'depth'=>1)); ?>
        <?php else : ?>
          <ul class="primary-menu avanza-menu">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#acerca">Acerca</a></li>
            <li><a href="#objetivos">Objetivos</a></li>
            <li><a href="#novedades">Novedades</a></li>
            <li class="avanza-menu-cta"><a href="#contacto">Contacto</a></li>
          </ul>
        <?php endif; ?>
      <?php elseif ($is_russian_page) : ?>
        <ul class="primary-menu russian-menu">
          <li class="<?php echo is_page('ruso')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_ru_url()); ?>">Главная</a></li>
          <li class="<?php echo is_page('profil')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_ru_url('profil')); ?>">О сайте</a></li>
          <li class="<?php echo is_page('karta-sayta')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_ru_url('karta-sayta')); ?>">Разделы</a></li>
          <li class="<?php echo is_page('status')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_ru_url('status')); ?>">Статус</a></li>
          <li class="<?php echo is_page('kontakty')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_ru_url('kontakty')); ?>">Контакты</a></li>
          <li class="nav-account <?php echo is_page('akkaunt')||is_page('vhod')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_ru_url('akkaunt')); ?>">Аккаунт</a></li>
        </ul>
        <div class="mobile-nav-actions" aria-label="Быстрые действия">
          <a class="mobile-nav-action" href="<?php echo esc_url(home_url('/')); ?>">Испанская версия</a>
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_ru_url('faq')); ?>">Помощь</a>
        </div>
      <?php elseif ($is_english_page) : ?>
        <?php if (has_nav_menu('english')) : ?>
          <?php wp_nav_menu(array(
            'theme_location'=>'english',
            'container'=>false,
            'menu_class'=>'primary-menu english-menu',
            'fallback_cb'=>false,
            'depth'=>1
          )); ?>
        <?php else : ?>
          <?php if ($damc_compact_menu) : ?>
            <ul class="primary-menu english-menu damc-compact-mobile-main">
              <li class="<?php echo is_page('english')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_en_url()); ?>">Home</a></li>
              <li class="nav-live"><a href="<?php echo esc_url(damc_web_en_url('live')); ?>">Live</a></li>
              <li><a href="<?php echo esc_url(damc_web_en_url('profile')); ?>">About</a></li>
              <li class="nav-account"><a href="<?php echo esc_url(damc_web_en_url('account')); ?>">Account</a></li>
            </ul>
            <details class="damc-compact-details damc-compact-mobile-more">
              <summary><span class="damc-compact-summary-icon" aria-hidden="true">☷</span><span>Explore more</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
              <div class="damc-compact-more-links">
                <a href="<?php echo esc_url(damc_web_en_url('team')); ?>">Team</a>
                <a href="<?php echo esc_url(damc_web_en_url('contact')); ?>">Contact</a>
                <a href="<?php echo esc_url(damc_web_en_url('faq')); ?>">FAQ</a>
                <a href="<?php echo esc_url(damc_web_en_url('support')); ?>">Support</a>
              </div>
            </details>
          <?php else : ?>
          <ul class="primary-menu english-menu">
            <li class="<?php echo is_page('english')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_en_url()); ?>">Home</a></li>
            <li><a href="<?php echo esc_url(damc_web_en_url('profile')); ?>">About</a></li>
            <li><a href="<?php echo esc_url(damc_web_en_url('team')); ?>">Team</a></li>
            <li class="nav-live"><a href="<?php echo esc_url(damc_web_en_url('live')); ?>"><span class="nav-live-dot" aria-hidden="true"></span>Live</a></li>
            <li><a href="<?php echo esc_url(damc_web_en_url('contact')); ?>">Contact</a></li>
            <li><a href="<?php echo esc_url(damc_web_en_url('faq')); ?>">FAQ</a></li>
            <li><a href="<?php echo esc_url(damc_web_en_url('support')); ?>">Support</a></li>
            <li class="nav-account"><a href="<?php echo esc_url(damc_web_en_url('account')); ?>">Account</a></li>
          </ul>
          <?php endif; ?>
        <?php endif; ?>
        <?php if ($damc_compact_menu) : ?><details class="damc-compact-details damc-compact-mobile-tools"><summary><span class="damc-compact-summary-icon" aria-hidden="true">⚙</span><span>Tools and support</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary><?php endif; ?>
        <div class="mobile-nav-actions english-mobile-actions" aria-label="English quick actions">
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_discovery_url('search',true)); ?>">Search</a>
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_discovery_url('news',true)); ?>">News</a>
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_press_url(true)); ?>">Press room</a>
          <a class="mobile-nav-action" href="#damc-color-preferences" data-damc-accent-open aria-controls="damc-color-preferences" hidden>Colors</a>
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_en_url('status')); ?>">Site status</a>
          <a class="mobile-nav-action english-back-spanish" href="<?php echo esc_url(damc_web_language_switch_url()); ?>">ES · Español</a>
        </div>
        <?php if ($damc_compact_menu) : ?></details><?php endif; ?>
      <?php else : ?>
        <?php if ($damc_compact_menu) : ?>
          <ul class="primary-menu damc-compact-mobile-main">
            <li class="<?php echo is_front_page()?'current-menu-item':''; ?>"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
            <li class="nav-live <?php echo is_page('en-vivo')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>"><span class="nav-live-dot" aria-hidden="true"></span>En Vivo</a></li>
            <li class="<?php echo is_page('perfil')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('perfil')); ?>">Perfil</a></li>
            <li class="nav-account <?php echo is_page('centro-de-cuenta')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>">Mi cuenta</a></li>
          </ul>
          <details class="damc-compact-details damc-compact-mobile-more">
            <summary><span class="damc-compact-summary-icon" aria-hidden="true">☷</span><span>Explorar más</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
            <div class="damc-compact-more-links">
              <a href="<?php echo esc_url(damc_web_page_url('equipo')); ?>">Equipo</a>
              <a href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">Contacto</a>
              <a href="<?php echo esc_url(damc_web_page_url('preguntas-frecuentes')); ?>">Preguntas frecuentes</a>
              <a href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>">Reportar error</a>
            </div>
          </details>
        <?php else : ?>
        <ul class="primary-menu">
          <li class="<?php echo is_front_page()?'current-menu-item':''; ?>"><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
          <li class="<?php echo is_page('perfil')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('perfil')); ?>">Perfil</a></li>
          <li class="<?php echo is_page('equipo')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('equipo')); ?>">Equipo</a></li>
          <li class="nav-live <?php echo is_page('en-vivo')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>"><span class="nav-live-dot" aria-hidden="true"></span>En Vivo</a></li>
          <li class="<?php echo is_page('contacto')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">Contacto</a></li>
          <li class="<?php echo is_page('preguntas-frecuentes')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('preguntas-frecuentes')); ?>">FAQ</a></li>
          <li class="<?php echo is_page('reportar-error')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>">Reportar error</a></li>
          <li class="nav-account <?php echo is_page('centro-de-cuenta')?'current-menu-item':''; ?>"><a href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>">Cuenta</a></li>
        </ul>
        <?php endif; ?>
        <?php if ($damc_compact_menu) : ?><details class="damc-compact-details damc-compact-mobile-tools"><summary><span class="damc-compact-summary-icon" aria-hidden="true">⚙</span><span>Herramientas y ayuda</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary><?php endif; ?>
        <div class="mobile-nav-actions" aria-label="Accesos rápidos del menú">
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_discovery_url('search',false)); ?>">Buscar</a>
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_discovery_url('news',false)); ?>">Novedades</a>
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_press_url(false)); ?>">Sala de prensa</a>
          <a class="mobile-nav-action" href="#damc-color-preferences" data-damc-accent-open aria-controls="damc-color-preferences" hidden>Colores</a>
          <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_page_url('estado-del-sitio')); ?>">Estado del sitio</a>
          <?php if (is_user_logged_in() && current_user_can('manage_options')) : ?>
            <a class="mobile-nav-action" href="<?php echo esc_url(admin_url()); ?>">Panel</a>
          <?php elseif (!is_user_logged_in() && !is_page('login')) : ?>
            <a class="mobile-nav-action" href="<?php echo esc_url(damc_web_page_url('login')); ?>">Iniciar sesión</a>
          <?php else : ?>
            <a class="mobile-nav-action" href="<?php echo esc_url(home_url('/')); ?>">Inicio</a>
          <?php endif; ?>
        </div>
        <?php if ($damc_compact_menu) : ?></details><?php endif; ?>
      <?php endif; ?>
    </nav>
    <div class="header-actions">
      <?php if (!$is_avanza_page) : ?>
        <a class="desktop-lang-switch english-lang-switch" href="<?php echo esc_url(damc_web_language_switch_url()); ?>" lang="<?php echo $is_english_page ? 'es' : 'en'; ?>" hreflang="<?php echo $is_english_page ? 'es' : 'en'; ?>" aria-label="<?php echo $is_english_page ? $ui('Abrir sitio en español','Open the Spanish site') : 'Open English page'; ?>" title="<?php echo $is_english_page ? 'Español' : 'English'; ?>"><?php echo $is_english_page ? 'ES' : 'EN'; ?></a>
      <?php endif; ?>
      <?php if ($is_avanza_page) : ?><a class="avanza-back-site" href="<?php echo esc_url(home_url('/')); ?>" title="Volver a D.A.M.C Web">D.A.M.C</a><?php endif; ?>
      <?php if (is_user_logged_in() && current_user_can('manage_options')) : ?>
        <a class="admin-panel-shortcut" href="<?php echo esc_url(admin_url()); ?>" aria-label="<?php echo esc_attr($ui('Abrir panel de administración','Open administration panel')); ?>" title="<?php echo esc_attr($ui('Abrir /wp-admin','Open /wp-admin')); ?>"><?php echo esc_html($ui('Panel','Dashboard')); ?></a>
      <?php elseif (!is_user_logged_in() && !is_page('login')) : ?>
        <a class="admin-panel-shortcut login-panel-shortcut" href="<?php echo esc_url($is_english_page ? damc_web_en_url('login') : damc_web_page_url('login')); ?>" aria-label="<?php echo esc_attr($ui('Iniciar sesión','Sign in')); ?>" title="<?php echo esc_attr($ui('Iniciar sesión','Sign in')); ?>"><?php echo esc_html($ui('Iniciar sesión','Sign in')); ?></a>
      <?php endif; ?>
      <button class="icon-btn theme-toggle" type="button" aria-label="<?php echo esc_attr($ui('Cambiar entre modo claro y oscuro','Switch between light and dark mode')); ?>" title="<?php echo esc_attr($ui('Claro / oscuro','Light / dark')); ?>">◐</button>
    </div>
  </div>
</header>


<div class="desktop-mega-menu<?php echo $damc_compact_menu ? ' damc-menu-compact-active' : ''; ?>" id="desktop-mega-menu" aria-hidden="true" hidden>
  <div class="desktop-mega-shell">
    <div class="desktop-mega-top">
      <a class="desktop-mega-brand" href="<?php echo esc_url($is_english_page ? damc_web_en_url() : home_url('/')); ?>" aria-label="<?php echo $is_english_page ? 'D.A.M.C English' : 'D.A.M.C Web'; ?>">
        <span class="desktop-mega-brand-mark"><?php echo $is_english_page ? 'EN' : 'D'; ?></span>
        <span class="desktop-mega-brand-text"><?php echo $is_english_page ? 'D.A.M.C English' : 'D.A.M.C Web'; ?></span>
      </a>
      <button class="desktop-mega-close" type="button" aria-label="<?php echo $is_russian_page ? 'Закрыть меню' : $ui('Cerrar menú','Close menu'); ?>">
        <span><?php echo $is_russian_page ? 'ЗАКРЫТЬ' : $ui('CERRAR','CLOSE'); ?></span>
        <i aria-hidden="true"></i>
      </button>
    </div>


      <form class="damc-nav-search" role="search"<?php if ($damc_compact_menu) echo ' data-damc-menu-search="1"'; ?> method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <?php if($is_english_page): ?><input type="hidden" name="damc_lang" value="en"><?php endif; ?>
        <label class="screen-reader-text" for="damc-desktop-search"><?php echo $is_english_page ? 'Search the site' : 'Buscar en el sitio'; ?></label>
        <input id="damc-desktop-search" type="search" name="s" placeholder="<?php echo esc_attr($is_english_page ? 'What are you looking for?' : '¿Qué estás buscando?'); ?>">
        <button type="submit" aria-label="<?php echo esc_attr($is_english_page ? 'Search' : 'Buscar'); ?>">↗</button>
      </form>
    <?php if ($damc_compact_menu && function_exists('damc_247_menu_config')) : $damc_menu_settings = damc_247_menu_config(); if (!empty($damc_menu_settings['enabled']) && !empty($damc_menu_settings['items'])) : ?>
      <details class="damc-compact-details damc-compact-quick">
        <summary><span class="damc-compact-summary-icon" aria-hidden="true">✦</span><span><?php echo esc_html($ui('Accesos rápidos','Quick links')); ?></span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
        <?php damc_247_render_smart_menu($is_english_page,false); ?>
      </details>
    <?php endif; elseif (!$damc_compact_menu && !$is_avanza_page && !$is_russian_page) : damc_247_render_smart_menu($is_english_page,false); endif; ?>
    <div class="desktop-mega-content">
      <?php if ($is_avanza_page) : ?>
        <div class="desktop-mega-main">
          <div class="desktop-mega-column">
            <a class="desktop-mega-link" href="#inicio">Inicio <b>›</b></a>
            <a class="desktop-mega-link" href="#acerca">Acerca</a>
            <a class="desktop-mega-link" href="#objetivos">Objetivos</a>
          </div>
          <div class="desktop-mega-column">
            <a class="desktop-mega-link" href="#novedades">Novedades</a>
            <a class="desktop-mega-link" href="#contacto">Contacto <b>›</b></a>
            <a class="desktop-mega-link" href="<?php echo esc_url(home_url('/')); ?>">D.A.M.C Web <b>›</b></a>
          </div>
        </div>
        <aside class="desktop-mega-side">
          <a href="<?php echo esc_url(damc_web_page_url('politica-de-privacidad')); ?>">Política de Privacidad</a>
          <a href="<?php echo esc_url(damc_web_page_url('terminos-y-condiciones')); ?>">Términos y Condiciones</a>
          <a href="<?php echo esc_url(damc_web_en_url('status')); ?>">Estado del sitio</a>
          <div class="desktop-mega-side-brand"><strong>D.A.M.C Web</strong><span><?php echo esc_html(wp_parse_url(home_url('/'), PHP_URL_HOST)); ?></span></div>
        </aside>
      <?php elseif ($is_russian_page) : ?>
        <div class="desktop-mega-main">
          <div class="desktop-mega-column">
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url()); ?>">Главная <b>›</b></a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url('profil')); ?>">О сайте</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url('komanda')); ?>">Команда</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url('efir')); ?>">Прямой эфир</a>
          </div>
          <div class="desktop-mega-column">
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url('status')); ?>">Статус сайта</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url('kontakty')); ?>">Контакты <b>›</b></a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url('faq')); ?>">Частые вопросы</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_ru_url('akkaunt')); ?>">Аккаунт <b>›</b></a>
          </div>
        </div>
        <aside class="desktop-mega-side">
          <a class="desktop-mega-language" href="<?php echo esc_url(home_url('/')); ?>" lang="es" hreflang="es">Español</a>
          <a href="<?php echo esc_url(damc_web_ru_url('karta-sayta')); ?>">Карта сайта</a>
          <a href="<?php echo esc_url(damc_web_ru_url('konfidentsialnost')); ?>">Конфиденциальность</a>
          <a href="<?php echo esc_url(damc_web_ru_url('usloviya')); ?>">Условия использования</a>
          <a href="<?php echo esc_url(damc_web_ru_url('oshibka')); ?>">Сообщить об ошибке</a>
          <div class="desktop-mega-side-brand"><strong>D.A.M.C Русский</strong><span><?php echo esc_html(wp_parse_url(home_url('/'), PHP_URL_HOST)); ?></span></div>
        </aside>
      <?php elseif ($is_english_page) : ?>
        <div class="desktop-mega-main english-mega-main<?php echo $damc_compact_menu && !has_nav_menu('english') ? ' damc-compact-main' : ''; ?>">
          <?php if (has_nav_menu('english')) : ?>
            <div class="english-mega-wp-menu">
              <?php wp_nav_menu(array(
                'theme_location'=>'english',
                'container'=>false,
                'menu_class'=>'english-mega-menu',
                'fallback_cb'=>false,
                'depth'=>1
              )); ?>
            </div>
          <?php else : ?>
            <?php if ($damc_compact_menu) : ?>
              <div class="damc-compact-heading"><span>DISCOVER D.A.M.C</span><strong>Everything in one place.</strong></div>
              <div class="damc-compact-main-links">
                <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url()); ?>"><span aria-hidden="true">⌂</span>Home <b>↗</b></a>
                <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('live')); ?>"><span aria-hidden="true">●</span>Live <b>↗</b></a>
                <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('profile')); ?>"><span aria-hidden="true">◈</span>About <b>↗</b></a>
                <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('contact')); ?>"><span aria-hidden="true">✉</span>Contact <b>↗</b></a>
                <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('account')); ?>"><span aria-hidden="true">◇</span>Account <b>↗</b></a>
              </div>
              <details class="damc-compact-details damc-compact-more">
                <summary><span class="damc-compact-summary-icon" aria-hidden="true">☷</span><span>Explore more</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
                <div class="damc-compact-more-links">
                  <a href="<?php echo esc_url(damc_web_en_url('team')); ?>">Team</a>
                  <a href="<?php echo esc_url(damc_web_en_url('faq')); ?>">FAQ</a>
                  <a href="<?php echo esc_url(damc_web_en_url('support')); ?>">Support</a>
                </div>
              </details>
            <?php else : ?>
            <div class="desktop-mega-column">
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url()); ?>">Home <b>›</b></a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('profile')); ?>">About</a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('team')); ?>">Team</a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('live')); ?>">Live</a>
            </div>
            <div class="desktop-mega-column">
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('contact')); ?>">Contact <b>›</b></a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('faq')); ?>">FAQ</a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('support')); ?>">Support</a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_en_url('account')); ?>">Account <b>›</b></a>
            </div>
            <?php endif; ?>
          <?php endif; ?>
        </div>
        <aside class="desktop-mega-side english-mega-side">
          <?php if ($damc_compact_menu) : ?>
            <span class="damc-compact-side-eyebrow">MORE TO EXPLORE</span>
            <details class="damc-compact-details damc-compact-side-tools">
              <summary><span class="damc-compact-summary-icon" aria-hidden="true">☷</span><span>Other options</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
              <div class="damc-compact-side-links">
          <?php endif; ?>

          <a href="<?php echo esc_url(damc_web_discovery_url('search',true)); ?>">Advanced search</a>
          <a href="<?php echo esc_url(damc_web_discovery_url('news',true)); ?>">News center</a>
          <a href="<?php echo esc_url(damc_web_press_url(true)); ?>">Press room</a>
          <a href="#damc-color-preferences" data-damc-accent-open aria-controls="damc-color-preferences" hidden>Colors</a>
          <a class="desktop-mega-language" href="<?php echo esc_url(damc_web_language_switch_url()); ?>" lang="es" hreflang="es">ES · Español</a>
          <a href="<?php echo esc_url(damc_web_en_url('status')); ?>">Site status</a>
          <a href="<?php echo esc_url(damc_web_en_url('site-map')); ?>">Site map</a>
          <a href="<?php echo esc_url(damc_web_en_url('privacy')); ?>">Privacy</a>
          <a href="<?php echo esc_url(damc_web_en_url('terms')); ?>">Terms</a>
                    <?php if ($damc_compact_menu) : ?></div></details><?php endif; ?>
          <div class="desktop-mega-side-brand"><strong>D.A.M.C English</strong><span><?php echo esc_html(wp_parse_url(home_url('/'), PHP_URL_HOST)); ?></span></div>
        </aside>
      <?php else : ?>
        <?php if ($damc_compact_menu) : ?>
          <div class="desktop-mega-main damc-compact-main">
            <div class="damc-compact-heading"><span>EXPLORA D.A.M.C</span><strong>Todo a un clic.</strong></div>
            <div class="damc-compact-main-links">
              <a class="desktop-mega-link" href="<?php echo esc_url(home_url('/')); ?>"><span aria-hidden="true">⌂</span>Inicio <b>↗</b></a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>"><span aria-hidden="true">●</span>En Vivo <b>↗</b></a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('perfil')); ?>"><span aria-hidden="true">◈</span>Perfil <b>↗</b></a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('contacto')); ?>"><span aria-hidden="true">✉</span>Contacto <b>↗</b></a>
              <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>"><span aria-hidden="true">◇</span>Mi cuenta <b>↗</b></a>
            </div>
            <details class="damc-compact-details damc-compact-more">
              <summary><span class="damc-compact-summary-icon" aria-hidden="true">☷</span><span>Explorar más</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
              <div class="damc-compact-more-links">
                <a href="<?php echo esc_url(damc_web_page_url('equipo')); ?>">Equipo</a>
                <a href="<?php echo esc_url(damc_web_page_url('estado-del-sitio')); ?>">Estado del sitio</a>
                <a href="<?php echo esc_url(damc_web_page_url('preguntas-frecuentes')); ?>">Preguntas frecuentes</a>
              </div>
            </details>
          </div>
        <?php else : ?>
        <div class="desktop-mega-main">
          <div class="desktop-mega-column">
            <a class="desktop-mega-link" href="<?php echo esc_url(home_url('/')); ?>">Inicio <b>›</b></a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('perfil')); ?>">Perfil</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('equipo')); ?>">Equipo</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>">En Vivo</a>
          </div>
          <div class="desktop-mega-column">
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('estado-del-sitio')); ?>">Estado del sitio</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">Contacto <b>›</b></a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('preguntas-frecuentes')); ?>">Preguntas frecuentes</a>
            <a class="desktop-mega-link" href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>">Cuenta <b>›</b></a>
          </div>
        </div>
        <?php endif; ?>
        <aside class="desktop-mega-side">
          <?php if ($damc_compact_menu) : ?>
            <span class="damc-compact-side-eyebrow">OTROS ACCESOS</span>
            <details class="damc-compact-details damc-compact-side-tools">
              <summary><span class="damc-compact-summary-icon" aria-hidden="true">☷</span><span>Más opciones</span><span class="damc-compact-summary-chevron" aria-hidden="true">⌄</span></summary>
              <div class="damc-compact-side-links">
          <?php endif; ?>

          <a href="<?php echo esc_url(damc_web_discovery_url('search',false)); ?>">Buscador avanzado</a>
          <a href="<?php echo esc_url(damc_web_discovery_url('news',false)); ?>">Centro de novedades</a>
          <a href="<?php echo esc_url(damc_web_press_url(false)); ?>">Sala de prensa</a>
          <a href="#damc-color-preferences" data-damc-accent-open aria-controls="damc-color-preferences" hidden>Colores</a>
          <a class="desktop-mega-language" href="<?php echo esc_url(damc_web_language_switch_url()); ?>" lang="en" hreflang="en">English</a>
          <a href="<?php echo esc_url(damc_web_page_url('mapa-del-sitio')); ?>">Mapa del sitio</a>
          <a href="<?php echo esc_url(damc_web_page_url('politica-de-privacidad')); ?>">Política de Privacidad</a>
          <a href="<?php echo esc_url(damc_web_page_url('terminos-y-condiciones')); ?>">Términos y Condiciones</a>
          <a href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>">Reportar error</a>
          <?php if (is_user_logged_in() && current_user_can('manage_options')) : ?>
            <a href="<?php echo esc_url(admin_url()); ?>">Panel de administración</a>
          <?php elseif (!is_page('login')) : ?>
            <a href="<?php echo esc_url(damc_web_page_url('login')); ?>">Iniciar sesión</a>
          <?php endif; ?>
                    <?php if ($damc_compact_menu) : ?></div></details><?php endif; ?>
          <div class="desktop-mega-side-brand"><strong>D.A.M.C Web</strong><span><?php echo esc_html(wp_parse_url(home_url('/'), PHP_URL_HOST)); ?></span></div>
        </aside>
      <?php endif; ?>
    </div>

    <?php if(!$is_russian_page && !$is_avanza_page): ?>
    <div class="damc-mega-utility">
      <a href="<?php echo esc_url(($is_english_page ? damc_web_en_url('status') : damc_web_page_url('estado-del-sitio'))); ?>" class="damc-mega-utility-status status-<?php echo esc_attr(damc_web_status_class()); ?>" data-damc-status-shell="status">
        <span class="status-dot" aria-hidden="true"></span>
        <span><small><?php echo esc_html($ui('ESTADO DEL SITIO','SITE STATUS')); ?></small><strong data-damc-status-label><?php echo esc_html(damc_web_status_label()); ?></strong></span>
      </a>
      <a href="<?php echo esc_url(($is_english_page ? damc_web_en_url('live') : damc_web_page_url('en-vivo'))); ?>"><small><?php echo esc_html($ui('CONTENIDO','CONTENT')); ?></small><strong><?php echo esc_html($ui('En Vivo','Live')); ?></strong><b>→</b></a>
      <a href="<?php echo esc_url(($is_english_page ? damc_web_en_url('support') : damc_web_page_url('reportar-error'))); ?>"><small><?php echo esc_html($ui('SOPORTE','SUPPORT')); ?></small><strong><?php echo esc_html($ui('Reportar error','Report a problem')); ?></strong><b>→</b></a>
      <a href="<?php echo esc_url(($is_english_page ? damc_web_en_url('account') : damc_web_page_url('centro-de-cuenta'))); ?>"><small><?php echo esc_html($ui('PRIVADO','PRIVATE')); ?></small><strong><?php echo esc_html($ui('Centro de cuenta','Account Center')); ?></strong><b>→</b></a>
    </div>
    <?php endif; ?>

    <div class="desktop-mega-watermark" aria-hidden="true">D.A.M.C</div>
  </div>
</div>

<div class="nav-overlay" hidden></div>
<main id="damc-main-content" tabindex="-1">
<?php damc_web_render_page_rail(); ?>
