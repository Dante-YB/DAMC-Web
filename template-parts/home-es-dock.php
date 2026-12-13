<?php if (!defined('ABSPATH')) exit; ?>
<section class="home-quick-dock" aria-label="Accesos rápidos">
  <div class="container">
    <div class="home-quick-dock-inner">
      <div class="home-quick-dock-label">
        <span class="home-quick-pulse" aria-hidden="true"></span>
        <div><small>ACCESO RÁPIDO</small><strong>D.A.M.C Web</strong></div>
      </div>
      <div class="home-quick-links">
        <a href="<?php echo esc_url(damc_web_page_url('en-vivo')); ?>"><span>▶</span><div><small>CONTENIDO</small><strong>En Vivo</strong></div><b>→</b></a>
        <a href="<?php echo esc_url(damc_web_page_url('estado-del-sitio')); ?>"><span>✓</span><div><small>SISTEMA</small><strong>Estado</strong></div><b>→</b></a>
        <a href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>"><span>◎</span><div><small>PRIVADO</small><strong>Cuenta</strong></div><b>→</b></a>
        <a href="<?php echo esc_url(damc_web_page_url('reportar-error')); ?>"><span>!</span><div><small>AYUDA</small><strong>Soporte</strong></div><b>→</b></a>
      </div>
    </div>
  </div>
</section>
