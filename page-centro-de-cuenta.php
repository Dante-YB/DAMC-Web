<?php get_header(); ?>
<section class="page-hero account-page-hero" data-damc-animate="panel"><div class="container account-page-hero-inner" data-damc-animate="panel"><div><span class="eyebrow">Cuenta y seguridad</span><h1 data-damc-animate="heading"><?php the_title(); ?></h1><p>Tu panel privado para identidad, personalización, protección, sesiones, privacidad y recuperación.</p></div><div class="account-page-hero-mark" aria-hidden="true" data-damc-animate="panel"><span>D</span><i></i></div></div></section>
<section class="content-shell"><div class="container">
<?php if(!is_user_logged_in()): $next=isset($_GET['next'])?sanitize_key(wp_unslash($_GET['next'])):'centro-de-cuenta'; ?>
  <div class="account-login-pro">
    <div class="prose auth-card account-login-card" data-damc-animate="panel"><span class="eyebrow">Acceso privado</span><h2 data-damc-animate="heading">Inicia sesión</h2><p>Accede a tu identidad, seguridad, sesiones y personalización desde un solo lugar.</p>
      <?php if(isset($_GET['cuenta']) && sanitize_key(wp_unslash($_GET['cuenta']))==='login-error'): ?><div class="notice error">Usuario/correo o contraseña incorrectos, o acceso temporalmente bloqueado.</div><?php endif; ?>
      <form method="post" action=""><input type="hidden" name="damc_action" value="account_login"><input type="hidden" name="next" value="<?php echo esc_attr($next); ?>"><?php wp_nonce_field('damc_account_login','damc_nonce'); ?><div class="field"><label for="account-login">Usuario o correo</label><input id="account-login" name="login" required autocomplete="username" placeholder="Tu usuario o correo"></div><div class="field"><label for="account-password">Contraseña</label><input id="account-password" name="password" type="password" required autocomplete="current-password" placeholder="Tu contraseña"></div><label class="remember-row account-remember-row"><span><input type="checkbox" name="remember" value="1"> Recordarme en este dispositivo</span></label><button class="btn btn-primary account-login-submit" type="submit">Entrar al Centro de cuenta</button></form>
      <div class="account-login-links"><a href="<?php echo esc_url(add_query_arg('mode','facial',damc_web_page_url('login'))); ?>">¿Olvidaste tu contraseña?</a><span>Acceso protegido por bloqueo temporal ante intentos fallidos.</span></div>
    </div>
    <aside class="account-login-side" aria-label="Información de seguridad"><span class="account-login-side-kicker">D.A.M.C Web</span><div class="account-login-side-icon" aria-hidden="true">✓</div><h2 data-damc-animate="heading">Tu cuenta, en un solo panel.</h2><p>Gestiona datos sensibles sin salir del Centro de cuenta.</p><div class="account-login-benefits"><div><i></i><span><strong>Protección de acceso</strong><small>5 intentos fallidos activan un bloqueo temporal.</small></span></div><div><i></i><span><strong>Privacidad</strong><small>Las herramientas privadas solo aparecen después de iniciar sesión.</small></span></div><div><i></i><span><strong>Recuperación</strong><small>Códigos de un solo uso para confirmar acciones sensibles.</small></span></div></div></aside>
  </div>
<?php else:
  $u=wp_get_current_user(); $uid=$u->ID;
  $prefs=get_user_meta($uid,'_damc_privacy_prefs',true); if(!is_array($prefs))$prefs=array('activity'=>1,'avatar'=>0,'session_details'=>1);
  $activity=get_user_meta($uid,'_damc_activity',true); if(!is_array($activity))$activity=array();
  $password_history=get_user_meta($uid,'_damc_password_history',true); if(!is_array($password_history))$password_history=array();
  $delete_history=get_user_meta($uid,'_damc_delete_history',true); if(!is_array($delete_history))$delete_history=array();
  $delete_pending=get_user_meta($uid,'_damc_delete_pending',true);
  $email_change=get_user_meta($uid,'_damc_email_change',true);
  $account_id=damc_web_account_id($uid);
  $account_status=damc_web_account_status_data($uid);
  $account_level=damc_web_account_level($uid);
  $account_badges=damc_web_account_badges($uid);
  $account_avatar_url=damc_web_account_media_url($uid,'avatar','medium');
  $account_banner_url=damc_web_account_media_url($uid,'banner','large');
  $recovery_count=damc_web_recovery_codes_count($uid);
  $recovery_created=get_user_meta($uid,'_damc_recovery_codes_created',true);
  $recovery_plain=damc_web_take_recovery_codes($uid);
  $current_client=damc_web_detect_client();
  $is_verified_admin=damc_web_is_verified_admin($uid);
  $profile_completion=40;
  if($account_avatar_url) $profile_completion+=20;
  if($account_banner_url) $profile_completion+=20;
  if($recovery_count>0) $profile_completion+=20;
  $profile_completion=min(100,$profile_completion);
  $security_summary=$recovery_count>0?'Reforzada':'Estándar';
  $sessions=array(); $current_session=array();
  if(class_exists('WP_Session_Tokens')){ $manager=WP_Session_Tokens::get_instance($uid); $sessions=$manager->get_all(); $current_session=$manager->get(wp_get_session_token()); }
  $notice=isset($_GET['cuenta'])?sanitize_key(wp_unslash($_GET['cuenta'])):'';
  $site_status_key=damc_web_status_key();
  $site_status_label=damc_web_status_label();
  $site_status_class=damc_web_status_class();
  $site_status_updated=get_option('damc_site_status_updated','');
  $site_status_messages=array(
    'operational'=>'Todos los servicios principales están funcionando con normalidad.',
    'minor'=>'Hay una incidencia leve. Algunas funciones pueden presentar molestias menores.',
    'degraded'=>'Algunas funciones pueden responder lentamente o de forma limitada.',
    'partial'=>'Una parte del sitio o de sus servicios no está disponible.',
    'down'=>'El servicio principal no está disponible en este momento.',
    'maintenance'=>'D.A.M.C Web está realizando trabajos de mantenimiento o mejoras.',
  );
  $site_status_text=$site_status_messages[$site_status_key]??$site_status_messages['operational'];
  $notice_map=array(
    'sesiones'=>array('success','Las demás sesiones fueron cerradas.'),'privacidad'=>array('success','Preferencias de privacidad actualizadas.'),'actividad'=>array('success','Actividad reciente eliminada.'),'password-ok'=>array('success','Contraseña actualizada correctamente.'),'password-error'=>array('error','No se pudo cambiar la contraseña. Revisa la contraseña actual y usa al menos 8 caracteres.'),
    'correo-codigo'=>array('info','Enviamos un código de 6 dígitos al nuevo correo. Vence en 30 minutos.'),'correo-ok'=>array('success','Correo verificado y actualizado.'),'correo-cancelado'=>array('info','Cambio de correo cancelado.'),
    'correo-error'=>array('error','No se pudo iniciar el cambio. Revisa la contraseña, el correo o si ya está en uso.'),'correo-mail'=>array('error','No se pudo enviar el código. Revisa la configuración de correo del servidor.'),'correo-expirado'=>array('error','El código expiró. Solicita uno nuevo.'),'correo-bloqueado'=>array('error','Se superó el máximo de intentos del código. Solicita uno nuevo.'),'correo-codigo-error'=>array('error','El código no es correcto.'),
    'eliminar-pendiente'=>array('warning','La solicitud de eliminación quedó pendiente de revisión.'),'eliminar-cancelado'=>array('success','Solicitud de eliminación cancelada.'),'eliminar-error'=>array('error','No se pudo crear la solicitud. Confirma la contraseña y escribe ELIMINAR.'),
    'perfil-ok'=>array('success','Personalización del perfil actualizada.'),'perfil-error'=>array('error','No se pudo actualizar una de las imágenes. Usa JPG, PNG o WEBP y respeta el tamaño máximo.'),
    'recovery-ok'=>array('success','Nuevos códigos de recuperación generados. Guárdalos ahora: se muestran una sola vez.'),'recovery-error'=>array('error','No se pudieron generar los códigos. Revisa tu contraseña actual.'),'recovery-revoked'=>array('success','Los códigos de recuperación fueron revocados.'),
  );
?>
  <?php if($notice && isset($notice_map[$notice])): ?><div class="notice <?php echo esc_attr($notice_map[$notice][0]); ?> account-notice"><?php echo esc_html($notice_map[$notice][1]); ?></div><?php endif; ?>

  <?php if(function_exists('damc_248_render_account_dashboard'))damc_248_render_account_dashboard($uid,$recovery_count); ?>

  <nav class="account-pro-nav" aria-label="Secciones del Centro de cuenta">
    <a href="#vista-general" class="is-active">Resumen</a>
    <a href="#personalizacion">Perfil</a>
    <a href="#apariencia-pro">Apariencia</a>
    <a href="#seguridad">Seguridad</a>
    <a href="#sesiones">Sesiones</a>
    <a href="#correo">Correo</a>
    <a href="#actividad">Actividad</a>
    <a href="#privacidad">Privacidad</a>
  </nav>

  <div class="account-hero card account-hero-pro" data-damc-animate="panel">
    <div class="account-profile-banner<?php echo $account_banner_url?' has-image':''; ?>">
      <?php if($account_banner_url): ?><img src="<?php echo esc_url($account_banner_url); ?>" alt="Banner del perfil"><?php else: ?><span class="account-banner-pattern" aria-hidden="true">D.A.M.C</span><?php endif; ?>
      <span class="account-banner-label">Perfil de cuenta</span>
    </div>
    <div class="account-profile-main">
      <div class="account-avatar account-avatar-pro">
        <?php if($account_avatar_url): ?><img class="account-avatar-img" src="<?php echo esc_url($account_avatar_url); ?>" alt="Avatar de <?php echo esc_attr($u->display_name?:$u->user_login); ?>">
        <?php elseif(!empty($prefs['avatar'])): echo get_avatar($uid,120,'','',array('class'=>'account-avatar-img'));
        else: ?><span><?php echo esc_html(strtoupper(substr($u->display_name?:$u->user_login,0,1))); ?></span><?php endif; ?>
      </div>
      <div class="account-profile-copy" data-damc-animate="panel"><span class="account-state-pill account-state-<?php echo esc_attr($account_status['class']); ?>"><i></i><?php echo esc_html($account_status['label']); ?></span><div class="account-name-row"><h2 data-damc-animate="heading"><?php echo esc_html($u->display_name?:$u->user_login); ?></h2><?php if($is_verified_admin): ?><span class="damc-admin-verified-badge" title="Administrador verificado por D.A.M.C" aria-label="Administrador verificado"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6 14.4 5l3.35-.05.65 3.28 2.74 1.92-1.58 2.95.99 3.2-3.13 1.2-1.08 3.18L12 19.45l-4.34 1.23-1.08-3.18-3.13-1.2.99-3.2-1.58-2.95L5.6 8.23l.65-3.28L9.6 5 12 2.6Z" fill="currentColor"/><path d="m8.1 12.2 2.35 2.35 5.45-5.45" fill="none" stroke="#171006" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Verificado</span></span><?php endif; ?></div><p><?php echo esc_html($u->user_email); ?></p></div>
      <div class="account-hero-actions" data-damc-animate="panel"><a class="btn btn-secondary" href="#personalizacion">Personalizar perfil</a><a class="btn btn-secondary" href="#contrasena">Cambiar contraseña</a><a class="btn btn-primary" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Cerrar sesión</a></div>
    </div>
  </div>

  <section class="account-dashboard-overview" id="vista-general" aria-label="Vista general de la cuenta">
    <article class="account-overview-card account-overview-primary" data-damc-animate="panel"><span class="account-overview-label">Estado de la cuenta</span><div class="account-overview-value"><i class="account-overview-dot"></i><strong><?php echo esc_html($account_status['label']); ?></strong></div><p><?php echo esc_html($account_status['text']); ?></p><a href="#identidad-cuenta">Ver identidad <span>→</span></a></article>
    <article class="account-overview-card" data-damc-animate="panel"><span class="account-overview-label">Perfil configurado</span><div class="account-overview-value"><strong><?php echo esc_html($profile_completion); ?>%</strong></div><div class="account-overview-progress" aria-label="Perfil configurado al <?php echo esc_attr($profile_completion); ?> por ciento"><span style="width:<?php echo esc_attr($profile_completion); ?>%"></span></div><p>Avatar, banner y opciones de recuperación.</p><a href="#personalizacion">Personalizar <span>→</span></a></article>
    <article class="account-overview-card" data-damc-animate="panel"><span class="account-overview-label">Protección</span><div class="account-overview-value"><strong><?php echo esc_html($security_summary); ?></strong></div><p><?php echo $recovery_count>0?'Tienes códigos de recuperación disponibles.':'Genera códigos de recuperación para reforzar acciones sensibles.'; ?></p><a href="#codigos-recuperacion">Revisar seguridad <span>→</span></a></article>
    <article class="account-overview-card" data-damc-animate="panel"><span class="account-overview-label">Este dispositivo</span><div class="account-overview-value"><strong><?php echo esc_html($current_client['device']); ?></strong></div><p><?php echo esc_html($current_client['browser'].' · '.$current_client['os']); ?></p><a href="#sesiones">Ver sesiones <span>→</span></a></article>
  </section>

  <div class="account-summary account-summary-pro">
    <div class="mini-stat mini-stat-id"><small>ID de cuenta</small><strong><?php echo esc_html($account_id); ?></strong></div>
    <div class="mini-stat"><small>Usuario</small><strong><?php echo esc_html($u->user_login); ?></strong></div>
    <div class="mini-stat"><small>Estado</small><strong><?php echo esc_html($account_status['label']); ?></strong></div>
    <div class="mini-stat"><small>Nivel</small><strong>Nivel <?php echo esc_html($account_level); ?></strong></div>
    <div class="mini-stat"><small>Registro</small><strong><?php echo esc_html(mysql2date(get_option('date_format'),$u->user_registered)); ?></strong></div>
    <div class="mini-stat"><small>Sesiones</small><strong><?php echo esc_html(count($sessions)); ?></strong></div>
  </div>

  <section class="card account-identity-card" id="identidad-cuenta" data-damc-animate="panel">
    <div class="account-level-orb" aria-hidden="true"><small>NIVEL</small><strong><?php echo esc_html($account_level); ?></strong></div>
    <div class="account-identity-copy" data-damc-animate="panel">
      <span class="eyebrow">Identidad de cuenta</span><h2 data-damc-animate="heading">Insignias y estado</h2>
      <p><?php echo esc_html($account_status['text']); ?> El estado y el nivel son administrados por D.A.M.C.</p>
      <div class="account-badges" aria-label="Insignias de la cuenta"><?php if($is_verified_admin): ?><span class="account-badge account-badge-verified"><span aria-hidden="true">✓</span> Administrador verificado</span><?php endif; ?><?php foreach($account_badges as $badge): ?><span class="account-badge">★ <?php echo esc_html($badge); ?></span><?php endforeach; ?></div>
    </div>
    <div class="account-id-box"><small>ID de cuenta</small><code><?php echo esc_html($account_id); ?></code></div>
  </section>

  <section class="card account-site-status account-site-status-<?php echo esc_attr($site_status_class); ?>" data-damc-status-shell="account" id="estado-del-sitio">
    <div class="account-site-status-main">
      <div class="account-site-status-icon status-<?php echo esc_attr($site_status_class); ?>" data-damc-status-shell="status" aria-hidden="true"><span class="status-dot"></span></div>
      <div class="account-site-status-copy" data-damc-animate="panel">
        <span class="eyebrow">Disponibilidad</span>
        <h2 data-damc-animate="heading">Estado del sitio</h2>
        <div class="account-site-status-label status-<?php echo esc_attr($site_status_class); ?>" data-damc-status-shell="status" data-damc-status-label><?php echo esc_html($site_status_label); ?></div>
        <p><?php echo esc_html($site_status_text); ?></p>
        <?php if($site_status_updated): ?><small>Último cambio: <?php echo esc_html(mysql2date('d/m/Y · H:i',$site_status_updated)); ?></small><?php endif; ?>
      </div>
    </div>
    <div class="account-site-status-actions">
      <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('estado-del-sitio')); ?>">Ver estado completo</a>
      <?php if(current_user_can('manage_options')): ?><a class="btn btn-primary" href="<?php echo esc_url(admin_url('admin.php?page=damc-web-status')); ?>">Administrar estado</a><?php endif; ?>
    </div>
  </section>

  <div class="account-sections">
    <section class="card account-section account-personalization account-section-pro account-section-profile" id="personalizacion" data-damc-animate="panel">
      <div class="section-title-row"><div><span class="eyebrow">Tu apariencia</span><h2 data-damc-animate="heading">Personalización del perfil</h2><p>Usa un avatar y un banner propios dentro del Centro de cuenta.</p></div><span class="profile-custom-badge">Avatar + Banner</span></div>
      <div class="account-profile-preview">
        <div class="account-preview-banner"><?php if($account_banner_url): ?><img src="<?php echo esc_url($account_banner_url); ?>" alt="Vista previa del banner"><?php else: ?><span>D.A.M.C</span><?php endif; ?></div>
        <div class="account-preview-avatar"><?php if($account_avatar_url): ?><img src="<?php echo esc_url($account_avatar_url); ?>" alt="Vista previa del avatar"><?php else: ?><span><?php echo esc_html(strtoupper(substr($u->display_name?:$u->user_login,0,1))); ?></span><?php endif; ?></div>
        <div class="account-preview-name"><strong><?php echo esc_html($u->display_name?:$u->user_login); ?></strong><span><?php echo esc_html($account_id); ?></span></div>
      </div>
      <form class="form-grid account-media-form" method="post" action="" enctype="multipart/form-data"><input type="hidden" name="damc_action" value="account_profile_media"><?php wp_nonce_field('damc_account_profile_media','damc_nonce'); ?>
        <div class="field"><label for="profile-avatar">Avatar</label><input id="profile-avatar" type="file" name="profile_avatar" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG o WEBP · máximo 5 MB.</small></div>
        <div class="field"><label for="profile-banner">Banner</label><input id="profile-banner" type="file" name="profile_banner" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG o WEBP · máximo 10 MB.</small></div>
        <div class="account-media-remove"><?php if($account_avatar_url): ?><label><input type="checkbox" name="remove_avatar" value="1"> Quitar avatar actual</label><?php endif; ?><?php if($account_banner_url): ?><label><input type="checkbox" name="remove_banner" value="1"> Quitar banner actual</label><?php endif; ?></div>
        <button class="btn btn-primary" type="submit">Guardar personalización</button>
      </form>
    </section>

    <section class="card account-section account-recovery-card account-section-pro account-section-recovery" id="codigos-recuperacion" data-damc-animate="panel">
      <div class="section-title-row"><div><span class="eyebrow">Acceso de emergencia</span><h2 data-damc-animate="heading">Códigos de recuperación</h2><p>Códigos de un solo uso para confirmar cambios sensibles dentro de una sesión ya iniciada. No sirven para iniciar sesión por sí solos.</p></div><span class="recovery-count"><?php echo esc_html($recovery_count); ?> disponibles</span></div>
      <?php if($recovery_plain): ?><div class="recovery-once"><strong>Guárdalos ahora.</strong><p>Por seguridad, estos códigos no volverán a mostrarse.</p><div class="recovery-code-grid"><?php foreach($recovery_plain as $code): ?><code><?php echo esc_html($code); ?></code><?php endforeach; ?></div></div><?php endif; ?>
      <div class="recovery-meta"><div><small>Disponibles</small><strong><?php echo esc_html($recovery_count); ?> / 8</strong></div><div><small>Última generación</small><strong><?php echo $recovery_created?esc_html(mysql2date('d/m/Y H:i',$recovery_created)):'Nunca'; ?></strong></div></div>
      <div class="recovery-actions">
        <form class="form-grid compact-form" method="post" action=""><input type="hidden" name="damc_action" value="account_recovery_generate"><?php wp_nonce_field('damc_account_recovery_generate','damc_nonce'); ?><div class="field"><label for="recovery-password">Contraseña actual</label><input id="recovery-password" type="password" name="current_password" required autocomplete="current-password"></div><button class="btn btn-primary" type="submit"><?php echo $recovery_count?'Regenerar códigos':'Generar códigos'; ?></button></form>
        <?php if($recovery_count): ?><form method="post" action="" onsubmit="return confirm('¿Revocar todos los códigos de recuperación?');"><input type="hidden" name="damc_action" value="account_recovery_revoke"><?php wp_nonce_field('damc_account_recovery_revoke','damc_nonce'); ?><button class="btn btn-secondary" type="submit">Revocar códigos</button></form><?php endif; ?>
      </div>
      <p class="account-security-note">Al regenerar códigos, los anteriores dejan de funcionar. Puedes usar uno en lugar de la contraseña actual al cambiar contraseña, correo o solicitar eliminación de datos desde una sesión ya abierta.</p>
    </section>

    <section class="card account-section account-section-pro account-section-security" id="seguridad" data-damc-animate="panel"><div class="section-title-row"><div><span class="eyebrow">Protección</span><h2 data-damc-animate="heading">Centro de seguridad</h2></div><span class="security-badge">Protección activa</span></div>
      <div class="security-grid"><div><strong>Bloqueo de acceso</strong><p>5 intentos fallidos → bloqueo temporal de 15 minutos.</p></div><div><strong>Correo</strong><p><?php echo esc_html($u->user_email); ?></p></div><div><strong>Sesiones activas</strong><p><?php echo esc_html(count($sessions)); ?> sesión(es)</p></div><div><strong>Último cambio de contraseña</strong><p><?php if($password_history){$last=end($password_history); echo esc_html(mysql2date('d/m/Y H:i',$last['time']));}else echo 'Sin registro todavía'; ?></p></div></div>
      <?php damc_web_pro_render_security_history($uid); ?>
    </section>

    <section class="card account-section account-section-pro damc-account-appearance" id="apariencia-pro" data-damc-animate="panel">
      <div class="section-title-row"><div><span class="eyebrow">Tu experiencia</span><h2>Personalización visual</h2></div><span class="security-badge">Por dispositivo</span></div>
      <p>Ajusta colores, tamaño de texto, espaciado y animaciones. Estas preferencias se guardan solo en este navegador.</p>
      <div class="damc-appearance-highlights"><span>● Colores</span><span>↕ Tamaño de texto</span><span>▦ Espaciado</span><span>◌ Animaciones</span></div>
      <button class="btn btn-primary" type="button" data-damc-accent-open hidden>Abrir personalización</button>
    </section>

    <section class="card account-section account-section-pro account-section-sessions" id="sesiones" data-damc-animate="panel"><div class="section-title-row"><div><span class="eyebrow">Dispositivos</span><h2 data-damc-animate="heading">Sesiones activas</h2></div></div>
      <div class="session-list">
      <?php if(!$sessions): ?><p>No hay sesiones disponibles.</p><?php endif; ?>
      <?php foreach($sessions as $session): $client=damc_web_detect_client($session['ua']??''); $is_current=!empty($current_session) && (int)($session['login']??0)===(int)($current_session['login']??-1) && ($session['ua']??'')===($current_session['ua']??''); ?>
        <div class="session-card" data-damc-animate="panel"><div><strong><?php echo esc_html($client['device'].' · '.$client['browser']); ?></strong><?php if($is_current): ?><span class="tag-current">Sesión actual</span><?php endif; ?><p><?php echo esc_html($client['os']); ?><?php if(!empty($prefs['session_details'])): ?> · inicio <?php echo esc_html(date_i18n('d/m/Y H:i',(int)($session['login']??time()))); ?> · vence <?php echo esc_html(date_i18n('d/m/Y H:i',(int)($session['expiration']??time()))); ?><?php endif; ?></p></div></div>
      <?php endforeach; ?>
      </div>
      <?php if(count($sessions)>1): ?><form method="post" action=""><input type="hidden" name="damc_action" value="account_logout_others"><?php wp_nonce_field('damc_account_logout_others','damc_nonce'); ?><button class="btn btn-secondary" type="submit">Cerrar las demás sesiones</button></form><?php endif; ?>
    </section>

    <section class="card account-section account-section-pro account-section-email" id="correo" data-damc-animate="panel"><div class="section-title-row"><div><span class="eyebrow">Verificación</span><h2 data-damc-animate="heading">Cambiar correo</h2></div></div>
      <?php if(is_array($email_change) && !empty($email_change['new_email'])): ?>
        <div class="notice info">Cambio pendiente a <strong><?php echo esc_html($email_change['new_email']); ?></strong>.</div>
        <div class="two-form-grid"><form class="form-grid" method="post" action=""><input type="hidden" name="damc_action" value="account_email_verify"><?php wp_nonce_field('damc_account_email_verify','damc_nonce'); ?><div class="field"><label for="email-code">Código de verificación</label><input id="email-code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required></div><button class="btn btn-primary" type="submit">Verificar correo</button></form><form method="post" action=""><input type="hidden" name="damc_action" value="account_email_cancel"><?php wp_nonce_field('damc_account_email_cancel','damc_nonce'); ?><button class="btn btn-secondary" type="submit">Cancelar cambio</button></form></div>
      <?php else: ?>
        <p>Enviaremos un código de 6 dígitos al correo nuevo. El código vence en 30 minutos.</p>
        <form class="form-grid compact-form" method="post" action=""><input type="hidden" name="damc_action" value="account_email_request"><?php wp_nonce_field('damc_account_email_request','damc_nonce'); ?><div class="field"><label for="new-email">Nuevo correo</label><input id="new-email" type="email" name="new_email" required autocomplete="email"></div><div class="field"><label for="email-password">Contraseña actual</label><input id="email-password" type="password" name="current_password" autocomplete="current-password"><small>O usa un código de recuperación.</small></div><div class="field"><label for="email-recovery">Código de recuperación (opcional)</label><input id="email-recovery" name="recovery_code" autocomplete="off" placeholder="XXXX-XXXX-XXXX"></div><button class="btn btn-primary" type="submit">Enviar código de verificación</button></form>
      <?php endif; ?>
    </section>

    <section class="card account-section account-section-pro account-section-activity" id="actividad" data-damc-animate="panel"><div class="section-title-row"><div><span class="eyebrow">Historial</span><h2 data-damc-animate="heading">Actividad reciente</h2></div><?php if($activity): ?><form method="post" action="" onsubmit="return confirm('¿Borrar la actividad reciente?');"><input type="hidden" name="damc_action" value="account_clear_activity"><?php wp_nonce_field('damc_account_clear_activity','damc_nonce'); ?><button class="btn btn-quiet" type="submit">Borrar historial</button></form><?php endif; ?></div>
      <div class="activity-list"><?php if(!$activity): ?><p>Aún no hay actividad registrada.</p><?php endif; ?><?php foreach(array_reverse($activity) as $item): ?><div class="activity-item"><span></span><div><strong><?php echo esc_html($item['label']??'Actividad'); ?></strong><p><?php echo esc_html(($item['device']??'Dispositivo').' · '.($item['browser']??'Navegador')); ?></p><small><?php echo esc_html(mysql2date('d/m/Y H:i',$item['time'])); ?></small></div></div><?php endforeach; ?></div>
    </section>

    <section class="card account-section account-section-pro account-section-password" id="contrasena" data-damc-animate="panel"><div class="section-title-row"><div><span class="eyebrow">Seguridad</span><h2 data-damc-animate="heading">Contraseña</h2></div></div><p>Cámbiala aquí sin salir del Centro de cuenta. Usa al menos 8 caracteres.</p><form class="form-grid compact-form" method="post" action=""><input type="hidden" name="damc_action" value="account_password_change"><?php wp_nonce_field('damc_account_password_change','damc_nonce'); ?><div class="field"><label for="old-password">Contraseña actual</label><input id="old-password" type="password" name="current_password" autocomplete="current-password"><small>O usa un código de recuperación.</small></div><div class="field"><label for="password-recovery">Código de recuperación (opcional)</label><input id="password-recovery" name="recovery_code" autocomplete="off" placeholder="XXXX-XXXX-XXXX"></div><div class="field"><label for="new-password">Nueva contraseña</label><input id="new-password" type="password" name="new_password" minlength="8" required autocomplete="new-password"></div><div class="field"><label for="confirm-password">Confirmar nueva contraseña</label><input id="confirm-password" type="password" name="confirm_password" minlength="8" required autocomplete="new-password"></div><button class="btn btn-primary" type="submit">Cambiar contraseña</button></form><h3>Historial de cambios</h3><p>Este historial guarda solamente fecha y tipo de cambio. <strong>Nunca guarda tus contraseñas anteriores.</strong></p><div class="history-list"><?php if(!$password_history): ?><p>Sin cambios registrados todavía.</p><?php endif; ?><?php foreach(array_reverse($password_history) as $item): ?><div><strong><?php echo esc_html($item['source']); ?></strong><span><?php echo esc_html(mysql2date('d/m/Y H:i',$item['time'])); ?></span></div><?php endforeach; ?></div></section>

    <section class="card account-section account-section-pro account-section-privacy" id="privacidad" data-damc-animate="panel"><div class="section-title-row"><div><span class="eyebrow">Control</span><h2 data-damc-animate="heading">Preferencias de privacidad</h2></div></div>
      <form class="privacy-form" method="post" action=""><input type="hidden" name="damc_action" value="account_privacy"><?php wp_nonce_field('damc_account_privacy','damc_nonce'); ?>
        <label class="toggle-row"><span><strong>Actividad reciente</strong><small>Guardar actividad no crítica para mostrarla en este panel.</small></span><input type="checkbox" name="activity" value="1" <?php checked(!empty($prefs['activity'])); ?>></label>
        <label class="toggle-row"><span><strong>Avatar externo</strong><small>Permitir que el Centro de cuenta cargue el avatar asociado a tu correo.</small></span><input type="checkbox" name="avatar" value="1" <?php checked(!empty($prefs['avatar'])); ?>></label>
        <label class="toggle-row"><span><strong>Detalles de sesiones</strong><small>Mostrar fechas de inicio y vencimiento en la lista de sesiones.</small></span><input type="checkbox" name="session_details" value="1" <?php checked(!empty($prefs['session_details'])); ?>></label>
        <button class="btn btn-primary" type="submit">Guardar privacidad</button>
      </form>
    </section>

    <section class="card account-section danger-zone account-section-pro account-section-danger" id="eliminar" data-damc-animate="panel"><div class="section-title-row"><div><span class="eyebrow">Zona sensible</span><h2 data-damc-animate="heading">Eliminar cuenta / solicitar eliminación de datos</h2></div></div>
      <?php if($delete_pending): ?><div class="notice warning">Solicitud pendiente desde <?php echo esc_html(mysql2date('d/m/Y H:i',$delete_pending)); ?>. La cuenta no se borra automáticamente.</div><form method="post" action=""><input type="hidden" name="damc_action" value="account_delete_cancel"><?php wp_nonce_field('damc_account_delete_cancel','damc_nonce'); ?><button class="btn btn-secondary" type="submit">Cancelar solicitud</button></form>
      <?php else: ?><p>Esta acción crea una solicitud para revisión del administrador. Para evitar eliminaciones accidentales debes confirmar tu contraseña y escribir <strong>ELIMINAR</strong>.</p><form class="form-grid compact-form" method="post" action="" onsubmit="return confirm('¿Enviar la solicitud de eliminación?');"><input type="hidden" name="damc_action" value="account_delete_request"><?php wp_nonce_field('damc_account_delete_request','damc_nonce'); ?><div class="field"><label for="delete-confirm">Escribe ELIMINAR</label><input id="delete-confirm" name="confirm" required autocomplete="off"></div><div class="field"><label for="delete-password">Contraseña actual</label><input id="delete-password" type="password" name="current_password" autocomplete="current-password"><small>O usa un código de recuperación.</small></div><div class="field"><label for="delete-recovery">Código de recuperación (opcional)</label><input id="delete-recovery" name="recovery_code" autocomplete="off" placeholder="XXXX-XXXX-XXXX"></div><button class="btn btn-danger" type="submit">Solicitar eliminación</button></form><?php endif; ?>
      <h3>Historial de solicitudes</h3><div class="history-list"><?php if(!$delete_history): ?><p>No hay solicitudes anteriores.</p><?php endif; ?><?php foreach(array_reverse($delete_history) as $item): ?><div><strong><?php echo esc_html($item['status']); ?></strong><span><?php echo esc_html(mysql2date('d/m/Y H:i',$item['time'])); ?></span></div><?php endforeach; ?></div>
    </section>

    <?php if(current_user_can('manage_options')): ?><section class="card account-section" data-damc-animate="panel"><span class="eyebrow">Administración</span><h2 data-damc-animate="heading">Herramientas privadas</h2><div class="hero-actions" data-damc-animate="panel"><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('mensajes-contacto')); ?>">Mensajes</a><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('errores-del-sitio')); ?>">Errores del sitio</a><a class="btn btn-secondary" href="<?php echo esc_url(admin_url('themes.php?page=damc-web-settings')); ?>">Estado del sitio</a></div></section><?php endif; ?>
  </div>
<?php endif; ?>
</div></section>
<?php get_footer(); ?>
