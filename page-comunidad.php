<?php
/** Template Name: D.A.M.C · Comunidad */
if (!defined('ABSPATH')) exit;
get_header();$community=get_queried_object();$community_id=($community instanceof WP_Post)?$community->ID:0;
$notes=$community_id?get_comments(array('post_id'=>$community_id,'status'=>'approve','number'=>30,'orderby'=>'comment_date_gmt','order'=>'DESC','type'=>'comment')):array();
?>
<main id="content" class="damc-engagement-page damc-community-page">
  <div class="damc-engagement-backdrop" aria-hidden="true"></div>
  <div class="container damc-engagement-layout">
    <div class="damc-engagement-eyebrow"><span class="damc-engagement-dot"></span> COMUNIDAD DIGITAL · D.A.M.C</div>
    <div class="damc-engagement-intro"><div><h1>Donde las ideas conectan.</h1><p>Comparte opiniones, conversa y reacciona a los mensajes de la comunidad. Queremos escucharte.</p></div><a class="damc-engagement-link" href="<?php echo esc_url(home_url('/encuestas/')); ?>">Participar en encuestas <span>↗</span></a></div>
    <div class="damc24224-community-links" aria-label="Más opciones de la comunidad">
      <a href="<?php echo esc_url(damc24224_url('chat-comunidad')); ?>">💬 Chat de comunidad</a>
      <a href="<?php echo esc_url(damc24224_url('miembros')); ?>">👥 Miembros</a>
      <a href="<?php echo esc_url(damc24224_url('mi-perfil')); ?>">✨ Mi perfil público</a>
    </div>
    <div class="damc-community-layout">
      <div class="damc-community-feed">
        <div class="damc-community-title"><h2>Publicaciones recientes</h2><span><?php echo count($notes); ?> recientes</span></div>
        <?php if (!$notes): ?><div class="damc-engagement-card damc-empty-community"><span aria-hidden="true">✦</span><h3>La conversación comienza contigo.</h3><p>Comparte la primera idea con la comunidad.</p></div><?php endif; ?>
        <?php foreach($notes as $comment): $likes=(int)get_comment_meta($comment->comment_ID,'_damc_24222_like',true);$hearts=(int)get_comment_meta($comment->comment_ID,'_damc_24222_heart',true); ?>
          <article class="damc-engagement-card damc-community-message" data-damc-comment="<?php echo (int)$comment->comment_ID; ?>">
            <div class="damc-community-author"><span class="damc-community-avatar" aria-hidden="true"><?php echo esc_html(strtoupper(substr($comment->comment_author,0,1))); ?></span><div><strong><?php echo esc_html($comment->comment_author); ?></strong><time datetime="<?php echo esc_attr(get_comment_date('c',$comment)); ?>"><?php echo esc_html(get_comment_date('j M Y · H:i',$comment)); ?></time></div><span class="damc-community-published">Comunidad</span></div>
            <div class="damc-community-content"><?php echo wp_kses_post(wpautop($comment->comment_content)); ?></div>
            <div class="damc-community-reactions" aria-label="Reacciones"><button type="button" data-reaction="like">👍 Me gusta <b><?php echo (int)$likes; ?></b></button><button type="button" data-reaction="heart">❤️ <span class="screen-reader-text">Me encanta </span><b><?php echo (int)$hearts; ?></b></button></div>
          </article>
        <?php endforeach; ?>
      </div>
      <aside class="damc-community-sidebar">
        <section class="damc-engagement-card damc-community-compose"><div class="damc-compose-icon" aria-hidden="true">✎</div><h2>Comparte tu idea</h2><p>Tu publicación será revisada antes de aparecer. Respeta a los demás y evita compartir datos personales.</p>
          <?php if($community_id && comments_open($community_id)):
            comment_form(array('title_reply'=>'Escribe a la comunidad','label_submit'=>'Enviar para revisión →','class_submit'=>'damc-action-primary',
              'comment_notes_before'=>'<p class="damc-form-hint">Tu mensaje se publicará después de la moderación.</p>',
              'comment_notes_after'=>'', 'comment_field'=>'<p class="comment-form-comment"><label for="comment">Mensaje</label><textarea id="comment" name="comment" rows="5" maxlength="1200" minlength="3" required placeholder="¿Qué quieres compartir?"></textarea></p>',
              'fields'=>array('author'=>'<p class="comment-form-author"><label for="author">Nombre</label><input id="author" name="author" required maxlength="70" autocomplete="name"></p>',
                'email'=>'<p class="comment-form-email"><label for="email">Correo (no se mostrará)</label><input id="email" type="email" name="email" required maxlength="190" autocomplete="email"></p>',
                'url'=>''),
              'logged_in_as'=>'<p class="logged-in-as">Publicas con tu cuenta de WordPress.</p>'),$community_id);
          else: ?><p>Las publicaciones están temporalmente cerradas.</p><?php endif; ?>
        </section>
        <section class="damc-engagement-card damc-community-guide"><span>GUÍA DE LA COMUNIDAD</span><h3>Buen ambiente, mejores ideas.</h3><p>💙 Respeto para todos</p><p>🔒 No publiques datos personales</p><p>🛡️ Mensajes revisados antes de aparecer</p><a href="<?php echo esc_url(home_url('/encuestas/')); ?>">Participar en una encuesta →</a></section>
      </aside>
    </div>
    <div class="damc-engagement-foot"><span>La moderación utiliza los comentarios nativos de WordPress.</span><a href="<?php echo esc_url(home_url('/')); ?>">← Volver al inicio</a></div>
  </div>
</main>
<?php get_footer(); ?>
