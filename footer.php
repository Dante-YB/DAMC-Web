</main>
<div class="damc-footer-topline"><div class="container"><span>D.A.M.C WEB</span><a href="#damc-page-top"><?php echo (function_exists('damc_web_is_english_section') && damc_web_is_english_section()) ? 'Back to top ↑' : 'Volver arriba ↑'; ?></a></div></div>
<?php if (function_exists('damc_web_is_english_section') && damc_web_is_english_section()) : ?>
<footer class="site-footer site-footer-pro english-footer" lang="en">
  <div class="container">
    <div class="footer-grid footer-grid-pro">
      <section class="footer-brand footer-brand-pro">
        <div class="footer-brand-lockup"><span class="footer-brand-mark" aria-hidden="true">EN</span><div><span class="footer-kicker">DIGITAL PROJECT</span><h2>D.A.M.C English</h2></div></div>
        <p>Content, projects, live broadcasts and support from D.A.M.C Web.</p>
        <div class="footer-brand-pills"><span>Content</span><span>Live</span><span>Support</span><span>Account</span></div>
        <div class="footer-status status-<?php echo esc_attr(damc_web_status_class()); ?>" data-damc-status-shell="status"><span class="status-dot"></span><span data-damc-status-label><?php echo esc_html(damc_web_status_label()); ?></span></div>
      </section>
      <section class="footer-nav-group"><h3>Explore</h3><p class="footer-nav-copy">Quick links to the website.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(damc_web_en_url('about')); ?>">What is D.A.M.C?</a></li><li><a href="<?php echo esc_url(damc_web_en_url()); ?>">English Home</a></li><li><a href="<?php echo esc_url(damc_web_discovery_url('search',true)); ?>">Advanced search</a></li><li><a href="<?php echo esc_url(damc_web_discovery_url('news',true)); ?>">News center</a></li><li><a href="<?php echo esc_url(damc_web_press_url(true)); ?>">Press room</a></li><li><a href="<?php echo esc_url(damc_web_en_url('profile')); ?>">Profile</a></li><li><a href="<?php echo esc_url(damc_web_en_url('team')); ?>">Team</a></li><li><a href="<?php echo esc_url(damc_web_en_url('live')); ?>">Live</a></li></ul></section>
      <section class="footer-nav-group"><h3>Support</h3><p class="footer-nav-copy">Help and account tools.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(damc_web_en_url('contact')); ?>">Contact</a></li><li><a href="<?php echo esc_url(damc_web_en_url('faq')); ?>">FAQ</a></li><li><a href="<?php echo esc_url(damc_web_en_url('status')); ?>">Site status</a></li><li><a href="<?php echo esc_url(damc_web_en_url('support')); ?>">Report a problem</a></li><li><a href="<?php echo esc_url(damc_web_en_url('account')); ?>">Account Center</a></li></ul></section>
      <section class="footer-nav-group"><h3>Language</h3><p class="footer-nav-copy">Language and legal pages.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(home_url('/')); ?>">Español</a></li><li><a href="<?php echo esc_url(damc_web_en_url('privacy')); ?>">Privacy</a></li><li><a href="<?php echo esc_url(damc_web_en_url('terms')); ?>">Terms</a></li></ul></section>
    </div>
<div class="footer-bottom footer-bottom-pro"><span>© <?php echo esc_html(date_i18n('Y')); ?> D.A.M.C Web · All rights reserved.</span><span><span class="footer-safe-dot" aria-hidden="true"></span>Version <span data-damc-theme-version><?php echo esc_html(damc_web_theme_version()); ?></span></span></div>
  </div>
</footer>
<?php elseif (function_exists('damc_web_is_russian_section') && damc_web_is_russian_section()) : ?>
<footer class="site-footer site-footer-pro russian-footer" lang="ru">
  <div class="container">
    <div class="footer-grid footer-grid-pro">
      <section class="footer-brand footer-brand-pro">
        <div class="footer-brand-lockup"><span class="footer-brand-mark" aria-hidden="true">RU</span><div><span class="footer-kicker">ЦИФРОВОЙ ПРОЕКТ</span><h2>D.A.M.C Русский</h2></div></div>
        <p>Полная русская версия D.A.M.C Web: информация, прямые эфиры, статус, поддержка и учётная запись.</p>
        <div class="footer-brand-pills"><span>Контент</span><span>Эфир</span><span>Поддержка</span><span>Статус</span></div>
        <div class="footer-status status-<?php echo esc_attr(damc_web_status_class()); ?>"><span class="status-dot"></span><span>Система активна</span></div>
        <div class="footer-social-block footer-social-block-pro"><span class="footer-social-accent" aria-hidden="true"></span><h3>Официальные каналы</h3><p>D.A.M.C Web в социальных сетях.</p><?php damc_web_render_socials(true,'footer-pro'); ?></div>
      </section>
      <section class="footer-nav-group"><h3>Навигация</h3><p class="footer-nav-copy">Быстрые разделы сайта.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(damc_web_ru_url()); ?>">Главная</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('profil')); ?>">Профиль</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('komanda')); ?>">Команда</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('efir')); ?>">Прямой эфир</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('karta-sayta')); ?>">Карта сайта</a></li></ul></section>
      <section class="footer-nav-group"><h3>Поддержка</h3><p class="footer-nav-copy">Помощь, статус и полезные инструменты.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(damc_web_ru_url('kontakty')); ?>">Контакты</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('faq')); ?>">Частые вопросы</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('status')); ?>">Статус сайта</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('oshibka')); ?>">Сообщить об ошибке</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('akkaunt')); ?>">Аккаунт</a></li></ul></section>
      <section class="footer-nav-group"><h3>Язык и правила</h3><p class="footer-nav-copy">Язык, конфиденциальность и условия.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(home_url('/')); ?>">Español</a></li><li><a href="<?php echo esc_url(damc_web_ru_url()); ?>">Русский</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('konfidentsialnost')); ?>">Конфиденциальность</a></li><li><a href="<?php echo esc_url(damc_web_ru_url('usloviya')); ?>">Условия</a></li></ul></section>
    </div>
    <div class="footer-bottom footer-bottom-pro"><span>© <?php echo esc_html(date_i18n('Y')); ?> D.A.M.C Web · Все права защищены.</span><span><span class="footer-safe-dot" aria-hidden="true"></span>Версия <span data-damc-theme-version><?php echo esc_html(damc_web_theme_version()); ?></span></span></div>
  </div>
</footer>
<?php else : ?>
<footer class="site-footer site-footer-pro footer-clean-layout">
  <div class="container">
    <div class="footer-grid footer-grid-pro">
      <section class="footer-brand footer-brand-pro">
        <div class="footer-brand-lockup">
          <span class="footer-brand-mark" aria-hidden="true"><?php echo function_exists('damc_pro_brand_icon')?damc_pro_brand_icon('D'):'D'; ?></span>
          <div><span class="footer-kicker">PROYECTO DIGITAL</span><h2><?php echo esc_html(get_theme_mod('damc_pro_brand_title','D.A.M.C Web')); ?></h2></div>
        </div>
        <p><?php echo esc_html(get_theme_mod('damc_pro_footer_tagline','Sitio digital para contenido, proyectos, directos, soporte y contacto.')); ?></p>
        <div class="footer-brand-pills"><span>Contenido</span><span>Directos</span><span>Soporte</span><span>Estado</span></div>
        <div class="footer-status status-<?php echo esc_attr(damc_web_status_class()); ?>" data-damc-status-shell="status"><span class="status-dot"></span><span data-damc-status-label><?php echo esc_html(damc_web_status_label()); ?></span></div>
      </section>
      <section class="footer-nav-group"><h3>Explorar</h3><p class="footer-nav-copy">Accesos rápidos al contenido principal.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(damc_web_page_url('que-es-damc')); ?>">¿Qué es D.A.M.C?</a></li><li><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li><li><a href="<?php echo esc_url(damc_web_discovery_url('search',false)); ?>">Buscador avanzado</a></li><li><a href="<?php echo esc_url(damc_web_discovery_url('news',false)); ?>">Centro de novedades</a></li><li><a href="<?php echo esc_url(home_url('/encuestas/')); ?>">Encuestas</a></li><li><a href="<?php echo esc_url(home_url('/comunidad/')); ?>">Comunidad</a></li><li><a href="<?php echo esc_url(damc_web_press_url(false)); ?>">Sala de prensa</a></li><li><a href="<?php echo esc_url(damc_web_page_url('perfil')); ?>">Perfil</a></li><li><a href="<?php echo esc_url(damc_web_page_url('equipo')); ?>">Equipo</a></li><li><a href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>">En Vivo</a></li><li><a href="<?php echo esc_url(damc_web_page_url('mapa-del-sitio')); ?>">Mapa del sitio</a></li></ul></section>
      <section class="footer-nav-group"><h3>Soporte</h3><p class="footer-nav-copy">Ayuda, estado del sitio y reportes.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(damc_web_page_url('contacto')); ?>">Contacto</a></li><li><a href="<?php echo esc_url(damc_web_page_url('preguntas-frecuentes')); ?>">Preguntas frecuentes</a></li><li><a href="<?php echo esc_url(damc_web_page_url('estado-del-sitio')); ?>">Estado del sitio</a></li><li><a href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>">Reportar error</a></li><li><a href="<?php echo esc_url(damc_web_page_url('estado-reporte')); ?>">Consultar reporte</a></li><li><a href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>">Centro de cuenta</a></li></ul></section>
      <section class="footer-nav-group"><h3>Legal</h3><p class="footer-nav-copy">Privacidad, términos y documentos útiles.</p><ul class="list-clean footer-list"><li><a href="<?php echo esc_url(damc_web_page_url('politica-de-privacidad')); ?>">Privacidad</a></li><li><a href="<?php echo esc_url(damc_web_page_url('terminos-y-condiciones')); ?>">Términos</a></li><li><a href="<?php echo esc_url(home_url('/wp-sitemap.xml')); ?>">Sitemap XML</a></li></ul></section>
    </div>
<div class="footer-bottom footer-bottom-pro"><span>© <?php echo esc_html(date_i18n('Y')); ?> D.A.M.C Web · Todos los derechos reservados.</span><span><span class="footer-safe-dot" aria-hidden="true"></span>Versión <span data-damc-theme-version><?php echo esc_html(damc_web_theme_version()); ?></span> · Conexión segura recomendada</span></div>
  </div>
</footer>
<?php endif; ?>

<?php
$damc_legal_name    = trim((string)get_theme_mod('damc_company_legal_name','D.A.M.C SpA'));
$damc_legal_rut     = trim((string)get_theme_mod('damc_company_rut',''));
$damc_legal_erut    = trim((string)get_theme_mod('damc_company_erut_url',''));
$damc_legal_address = trim((string)get_theme_mod('damc_company_address',''));
$damc_legal_rep     = trim((string)get_theme_mod('damc_company_legal_rep',''));
$damc_legal_phone   = trim((string)get_theme_mod('damc_company_phone',''));
$damc_legal_email   = trim((string)get_theme_mod('damc_company_contact_email',''));
$damc_is_english    = function_exists('damc_web_is_english_section') && damc_web_is_english_section();

$damc_na = $damc_is_english ? 'Not published' : 'No publicado';
?>
<div class="damc-company-bottom-strip" role="contentinfo" aria-label="<?php echo esc_attr($damc_is_english ? 'D.A.M.C SpA company information' : 'Información corporativa D.A.M.C SpA'); ?>">
  <div class="damc-company-strip-glow" aria-hidden="true"></div>
  <div class="container damc-company-bottom-inner">
    <div class="damc-company-strip-head">
      <div class="damc-company-strip-brand">
        <span class="damc-company-strip-mark" aria-hidden="true">D</span>
        <div>
          <strong><?php echo esc_html($damc_legal_name ?: 'D.A.M.C SpA'); ?></strong>
          <small><?php echo $damc_is_english ? 'Corporate information' : 'Información corporativa'; ?></small>
        </div>
      </div>
      <div class="damc-company-socials" aria-label="<?php echo esc_attr($damc_is_english ? 'Official social networks' : 'Redes sociales oficiales'); ?>">
        <?php damc_web_render_socials(true,'company-strip'); ?>
      </div>
    </div>

    <div class="damc-company-legal-title">
      <span><?php echo $damc_is_english ? 'LEGAL & CORPORATE' : 'DATOS LEGALES Y CORPORATIVOS'; ?></span>
      <small><?php echo $damc_is_english ? 'Official D.A.M.C SpA information' : 'Información oficial de D.A.M.C SpA'; ?></small>
    </div>
    <div class="damc-company-legal-grid">
      <div class="damc-company-legal-item">
        <span><?php echo $damc_is_english ? 'Legal Name' : 'Razón Social'; ?></span>
        <strong><?php echo esc_html($damc_legal_name ?: 'D.A.M.C SpA'); ?></strong>
      </div>
      <div class="damc-company-legal-item">
        <span>RUT</span>
        <strong><?php echo esc_html($damc_legal_rut !== '' ? $damc_legal_rut : $damc_na); ?></strong>
      </div>
      <div class="damc-company-legal-item">
        <span><?php echo $damc_is_english ? 'Head Office Address' : 'Dirección Casa Matriz'; ?></span>
        <strong><?php echo esc_html($damc_legal_address !== '' ? $damc_legal_address : $damc_na); ?></strong>
      </div>
      <div class="damc-company-legal-item">
        <span><?php echo $damc_is_english ? 'Legal Representative' : 'Representante Legal'; ?></span>
        <strong><?php echo esc_html($damc_legal_rep !== '' ? $damc_legal_rep : $damc_na); ?></strong>
      </div>
      <div class="damc-company-legal-item">
        <span><?php echo $damc_is_english ? 'Contact Phone' : 'Teléfono de contacto'; ?></span>
        <strong><?php echo esc_html($damc_legal_phone !== '' ? $damc_legal_phone : $damc_na); ?></strong>
      </div>
      <?php if($damc_legal_email!==''): ?>
      <div class="damc-company-legal-item">
        <span><?php echo $damc_is_english ? 'Email' : 'Correo'; ?></span>
        <strong><?php echo esc_html($damc_legal_email); ?></strong>
      </div>
      <?php endif; ?>
      <?php if($damc_legal_erut!==''): ?>
      <a class="damc-company-legal-item damc-company-erut-card" href="<?php echo esc_url($damc_legal_erut); ?>" target="_blank" rel="noopener noreferrer">
        <span><?php echo $damc_is_english ? 'DOCUMENT' : 'DOCUMENTO'; ?></span><strong>e-RUT ↗</strong>
      </a>
      <?php endif; ?>
    </div>

    <div class="damc-company-strip-foot">
      <span>D.A.M.C Web</span>
      <i aria-hidden="true"></i>
      <span>© <?php echo esc_html(date_i18n('Y')); ?></span>
      <i aria-hidden="true"></i>
      <span><?php echo $damc_is_english ? 'Official site footer' : 'Pie oficial del sitio'; ?></span>
    </div>
  </div>
</div><?php wp_footer(); ?>
</body></html>
