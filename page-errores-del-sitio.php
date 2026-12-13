<?php get_header(); ?>
<section class="page-hero" data-damc-animate="panel"><div class="container"><span class="eyebrow">Privado</span><h1 data-damc-animate="heading"><?php the_title(); ?></h1><p>Panel de administración de reportes del sitio.</p></div></section>
<section class="content-shell"><div class="container">
<?php if(!is_user_logged_in()): ?>
  <div class="prose auth-card" data-damc-animate="panel"><h2 data-damc-animate="heading">Inicia sesión</h2><p>Necesitas una cuenta administradora para revisar reportes.</p><a class="btn btn-primary" href="<?php echo esc_url(add_query_arg('next','errores-del-sitio',damc_web_page_url('centro-de-cuenta'))); ?>">Ir al Centro de cuenta</a></div>
<?php elseif(!current_user_can('manage_options')): ?>
  <div class="notice error">Tu cuenta no tiene permisos para administrar reportes.</div>
<?php else: $reports=get_posts(array('post_type'=>'damc_report','post_status'=>'publish','posts_per_page'=>50,'orderby'=>'date','order'=>'DESC')); $labels=damc_web_report_statuses(); ?>
  <?php if(isset($_GET['actualizado'])):?><div class="notice success">Reporte actualizado.</div><?php endif; ?><?php if(isset($_GET['borrado'])):?><div class="notice success">Reporte y captura eliminados.</div><?php endif; ?>
  <div class="admin-list">
  <?php if(!$reports): ?><div class="card empty-state" data-damc-animate="panel"><h2 data-damc-animate="heading">No hay reportes</h2><p>Los nuevos reportes aparecerán aquí.</p></div><?php endif; ?>
  <?php foreach($reports as $r): $rid=get_post_meta($r->ID,'_damc_report_id',true); $status=get_post_meta($r->ID,'_damc_status',true)?:'nuevo'; $email=get_post_meta($r->ID,'_damc_email',true); $attachment=(int)get_post_meta($r->ID,'_damc_attachment_id',true); ?>
    <article class="card admin-item" data-damc-animate="panel">
      <div class="admin-item-head"><div><span class="eyebrow"><?php echo esc_html($labels[$status]??'Nuevo'); ?></span><h2 data-damc-animate="heading"><?php echo esc_html($rid); ?></h2><p><?php echo esc_html(get_post_meta($r->ID,'_damc_name',true)); ?> · <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p></div><a class="btn btn-secondary" href="<?php echo esc_url(add_query_arg('id',$rid,damc_web_page_url('estado-reporte'))); ?>" target="_blank" rel="noopener">Vista pública</a></div>
      <div class="report-admin-grid"><div><strong>Página</strong><p><?php $u=get_post_meta($r->ID,'_damc_page_url',true); echo $u?'<a href="'.esc_url($u).'" target="_blank" rel="noopener">'.esc_html($u).'</a>':'No indicada'; ?></p></div><div><strong>Dispositivo</strong><p><?php echo esc_html(get_post_meta($r->ID,'_damc_device',true).' · '.get_post_meta($r->ID,'_damc_device_name',true).' · '.get_post_meta($r->ID,'_damc_os',true).' · '.get_post_meta($r->ID,'_damc_browser',true)); ?></p></div><div><strong>IP</strong><p><?php echo esc_html(get_post_meta($r->ID,'_damc_ip',true)); ?></p></div></div>
      <?php if($attachment && wp_get_attachment_url($attachment)): ?>
        <section class="report-admin-media">
          <div class="report-admin-media-head"><h3>Captura adjunta</h3><a class="btn btn-secondary" href="<?php echo esc_url(wp_get_attachment_url($attachment)); ?>" target="_blank" rel="noopener">Abrir imagen completa</a></div>
          <figure><?php echo wp_get_attachment_image($attachment,'large',false,array('loading'=>'lazy','decoding'=>'async','alt'=>'Captura adjunta del reporte '.esc_attr($rid))); ?><figcaption>La captura solo se muestra en este panel privado de administración.</figcaption></figure>
        </section>
      <?php endif; ?>
      <div class="message-body"><?php echo nl2br(esc_html($r->post_content)); ?></div>
      <form class="report-admin-form" method="post" action=""><input type="hidden" name="damc_action" value="report_admin"><input type="hidden" name="report_id" value="<?php echo esc_attr($r->ID); ?>"><?php wp_nonce_field('damc_report_admin_'.$r->ID,'damc_nonce'); ?><label>Estado<select name="status"><?php foreach($labels as $key=>$label): ?><option value="<?php echo esc_attr($key); ?>" <?php selected($status,$key); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label><label>Nota pública<input type="text" name="note" maxlength="180" placeholder="Visible al consultar el ID"></label><button class="btn btn-primary" type="submit">Actualizar</button></form>
      <div class="report-admin-actions">
        <span class="muted">Las acciones de borrado solo están disponibles para administradores.</span>
        <details class="report-delete-details"><summary class="btn btn-danger">Borrar reporte</summary><form class="report-delete-confirm" method="post" action=""><input type="hidden" name="damc_action" value="report_delete"><input type="hidden" name="report_id" value="<?php echo esc_attr($r->ID); ?>"><?php wp_nonce_field('damc_report_delete_'.$r->ID,'damc_nonce'); ?><p><strong>Esta acción no se puede deshacer.</strong> Se eliminará el reporte y también su captura adjunta, si existe.</p><button class="btn btn-danger" type="submit">Sí, borrar definitivamente</button></form></details>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
</div></section>
<?php get_footer(); ?>
