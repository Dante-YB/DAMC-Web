<?php get_header(); ?>
<section class="msgcenter-page">
  <div class="container">
    <header class="msgcenter-hero" data-damc-animate="panel">
      <div>
        <span class="msgcenter-eyebrow">PRIVADO · ADMINISTRACIÓN</span>
        <h1 data-damc-animate="heading">Mensajes de contacto</h1>
        <p>Revisa los mensajes recibidos y responde o bórralos directamente desde esta bandeja.</p>
      </div>
      <div class="msgcenter-hero-badge" data-damc-animate="panel">
        <span aria-hidden="true">✉</span>
        <strong>Bandeja D.A.M.C</strong>
      </div>
    </header>

    <?php if(!is_user_logged_in()): ?>
      <div class="msgcenter-auth">
        <h2 data-damc-animate="heading">Inicia sesión</h2>
        <p>Esta página es privada para administración.</p>
        <a class="btn btn-primary" href="<?php echo esc_url(add_query_arg('next','mensajes-contacto',damc_web_page_url('centro-de-cuenta'))); ?>">Ir al Centro de cuenta</a>
      </div>

    <?php elseif(!current_user_can('manage_options')): ?>
      <div class="notice error">Tu cuenta no tiene permisos para ver esta bandeja.</div>

    <?php else:
      $messages=get_posts(array(
        'post_type'=>'damc_message',
        'post_status'=>'publish',
        'posts_per_page'=>50,
        'orderby'=>'date',
        'order'=>'DESC'
      ));
      $unread=0;
      foreach($messages as $mm){
        if(get_post_meta($mm->ID,'_damc_read',true)!=='1') $unread++;
      }
    ?>

      <div class="msgcenter-stats">
        <div><small>TOTAL</small><strong><?php echo esc_html(count($messages)); ?></strong></div>
        <div><small>NUEVOS</small><strong><?php echo esc_html($unread); ?></strong></div>
        <div><small>LEÍDOS</small><strong><?php echo esc_html(max(0,count($messages)-$unread)); ?></strong></div>
      </div>

      <?php if(isset($_GET['respondido'])): ?>
        <div class="msgcenter-alert is-success">Respuesta enviada correctamente.</div>
      <?php elseif(isset($_GET['respuesta_error'])): ?>
        <div class="msgcenter-alert is-error">No se pudo enviar la respuesta por correo. Revisa la configuración SMTP.</div>
      <?php elseif(isset($_GET['borrado'])): ?>
        <div class="msgcenter-alert is-success">Mensaje movido a la papelera.</div>
      <?php elseif(isset($_GET['actualizado'])): ?>
        <div class="msgcenter-alert is-success">Cambios guardados.</div>
      <?php endif; ?>

      <div class="msgcenter-list">
        <?php if(!$messages): ?>
          <div class="msgcenter-empty">
            <span aria-hidden="true">✉</span>
            <h2 data-damc-animate="heading">No hay mensajes</h2>
            <p>Los mensajes nuevos aparecerán aquí.</p>
          </div>
        <?php endif; ?>

        <?php foreach($messages as $m):
          $email=(string)get_post_meta($m->ID,'_damc_email',true);
          $name=(string)get_post_meta($m->ID,'_damc_name',true);
          $read=get_post_meta($m->ID,'_damc_read',true)==='1';
          $topic=(string)get_post_meta($m->ID,'_damc_topic',true);
          $case_id=(string)get_post_meta($m->ID,'_damc_case_id',true);
          $source=(string)get_post_meta($m->ID,'_damc_source',true);
          $reply=(string)get_post_meta($m->ID,'_damc_last_reply',true);
          $reply_time=(string)get_post_meta($m->ID,'_damc_last_reply_time',true);
        ?>
          <article class="msgcenter-item <?php echo $read?'is-read':'is-unread'; ?>">
            <div class="msgcenter-item-head">
              <div class="msgcenter-sender">
                <span class="msgcenter-avatar" aria-hidden="true"><?php echo esc_html(strtoupper(substr($name?:'M',0,1))); ?></span>
                <div>
                  <div class="msgcenter-state-row">
                    <span class="msgcenter-state <?php echo $read?'is-read':'is-new'; ?>"><?php echo $read?'Leído':'Nuevo'; ?></span>
                    <?php if($topic): ?><span class="msgcenter-topic"><?php echo esc_html($topic); ?></span><?php endif; ?>
                    <?php if($case_id): ?><span class="msgcenter-case"><?php echo esc_html($case_id); ?></span><?php endif; ?>
                  </div>
                  <h2 data-damc-animate="heading"><?php echo esc_html($name?:$m->post_title); ?></h2>
                  <p>
                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                    <span>·</span>
                    <?php echo esc_html(get_the_date('d/m/Y H:i',$m)); ?>
                  </p>
                </div>
              </div>

              <div class="msgcenter-head-actions">
                <?php if(!$read): ?>
                  <form method="post" action="">
                    <input type="hidden" name="damc_action" value="message_admin">
                    <input type="hidden" name="message_id" value="<?php echo esc_attr($m->ID); ?>">
                    <input type="hidden" name="do" value="read">
                    <?php wp_nonce_field('damc_message_admin_'.$m->ID,'damc_nonce'); ?>
                    <button class="msgcenter-mini-btn" type="submit">Marcar leído</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

            <div class="msgcenter-message">
              <?php echo nl2br(esc_html($m->post_content)); ?>
            </div>

            <?php if($reply!==''): ?>
              <div class="msgcenter-last-reply">
                <span>ÚLTIMA RESPUESTA</span>
                <p><?php echo nl2br(esc_html($reply)); ?></p>
                <?php if($reply_time!==''): ?><small><?php echo esc_html($reply_time); ?></small><?php endif; ?>
              </div>
            <?php endif; ?>

            <details class="msgcenter-reply">
              <summary>
                <span>Responder</span>
                <b aria-hidden="true">↗</b>
              </summary>
              <form method="post" action="">
                <input type="hidden" name="damc_action" value="message_admin">
                <input type="hidden" name="message_id" value="<?php echo esc_attr($m->ID); ?>">
                <input type="hidden" name="do" value="reply">
                <?php wp_nonce_field('damc_message_admin_'.$m->ID,'damc_nonce'); ?>

                <label for="reply-<?php echo esc_attr($m->ID); ?>">Respuesta para <?php echo esc_html($name?:$email); ?></label>
                <textarea id="reply-<?php echo esc_attr($m->ID); ?>" name="reply_message" maxlength="5000" required placeholder="Escribe tu respuesta..."></textarea>

                <div class="msgcenter-reply-actions">
                  <span>Se enviará a <strong><?php echo esc_html($email); ?></strong></span>
                  <button class="msgcenter-reply-send" type="submit">Enviar respuesta →</button>
                </div>
              </form>
            </details>

            <div class="msgcenter-actions">
              <a class="msgcenter-action is-mail" href="mailto:<?php echo esc_attr($email); ?>?subject=<?php echo rawurlencode('Respuesta D.A.M.C Web'.($case_id?' · '.$case_id:'')); ?>">
                Abrir correo
              </a>

              <form method="post" action="" onsubmit="return confirm('¿Borrar este mensaje? Se moverá a la papelera.');">
                <input type="hidden" name="damc_action" value="message_admin">
                <input type="hidden" name="message_id" value="<?php echo esc_attr($m->ID); ?>">
                <input type="hidden" name="do" value="delete">
                <?php wp_nonce_field('damc_message_admin_'.$m->ID,'damc_nonce'); ?>
                <button class="msgcenter-action is-delete" type="submit">Borrar</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
