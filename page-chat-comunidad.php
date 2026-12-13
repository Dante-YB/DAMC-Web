<?php
/** Template Name: D.A.M.C · Chat de comunidad */
if (!defined('ABSPATH')) exit;
get_header();
$messages = damc24224_chat_recent();
?>
<main id="content" class="damc-engagement-page damc24224-page">
  <div class="damc-engagement-backdrop" aria-hidden="true"></div>
  <div class="container damc24224-container">
    <nav class="damc24224-breadcrumb" aria-label="Navegación secundaria">
      <a href="<?php echo esc_url(damc24224_url('comunidad')); ?>">← Comunidad</a>
      <span> / Chat</span>
    </nav>
    <header class="damc24224-hero">
      <div><span class="damc24224-eyebrow"><span class="damc24224-live-dot"></span> COMUNIDAD · CONVERSACIÓN</span>
        <h1>Chat de la comunidad<span class="damc24224-heading-dot">.</span></h1>
        <p>Comparte ideas, saluda y conversa con otros miembros. Sin enlaces ni datos personales.</p>
      </div>
      <a class="damc24224-outline-link" href="<?php echo esc_url(damc24224_url('miembros')); ?>">👥 Ver miembros ↗</a>
    </header>
    <section class="damc24224-chat-shell" aria-label="Chat de comunidad">
      <div class="damc24224-chat-toolbar">
        <span><span class="damc24224-live-dot"></span> Conversación pública</span>
        <span>Mensajes moderados · actualización automática</span>
      </div>
      <div id="damc24224-messages" class="damc24224-messages" role="log" aria-live="polite" aria-relevant="additions text" aria-label="Mensajes publicados">
        <?php if (!$messages): ?><p class="damc24224-chat-empty" id="damc24224-chat-empty">Todavía no hay mensajes aprobados. ¡Sé el primero en saludar! 👋</p><?php endif; ?>
        <?php foreach ($messages as $item): ?>
          <article class="damc24224-bubble" data-message-id="<?php echo (int)$item['id']; ?>">
            <div class="damc24224-avatar" aria-hidden="true"><?php echo esc_html($item['avatar']); ?></div>
            <div class="damc24224-bubble-content">
              <div class="damc24224-bubble-top">
                <?php if ($item['url']): ?><a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['name']); ?></a><?php else: ?><strong><?php echo esc_html($item['name']); ?></strong><?php endif; ?>
                <time datetime="<?php echo esc_attr($item['datetime']); ?>"><?php echo esc_html($item['time']); ?></time>
              </div>
              <p><?php echo nl2br(esc_html($item['message'])); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <div class="damc24224-chat-compose">
        <?php if (is_user_logged_in()): ?>
          <form id="damc24224-chat-form" novalidate>
            <label for="damc24224-chat-input">Tu mensaje <small>2–500 caracteres</small></label>
            <div class="damc24224-chat-input-row"><textarea id="damc24224-chat-input" name="message" maxlength="500" minlength="2" rows="2" required placeholder="Escribe un mensaje para la comunidad..."></textarea><button type="submit" class="damc24224-primary-button">Enviar ↑</button></div>
            <div class="damc24224-compose-foot"><p id="damc24224-chat-status" role="status" aria-live="polite">El primer mensaje requiere aprobación; los siguientes aparecen al enviarlos. Límite: 25 por hora.</p><output id="damc24224-counter" for="damc24224-chat-input">0/500</output></div>
          </form>
        <?php else: ?>
          <div class="damc24224-chat-guest"><span>🔒 Inicia sesión para conversar.</span><a class="damc24224-primary-button" href="<?php echo esc_url(damc24224_url('login')); ?>">Iniciar sesión</a></div>
        <?php endif; ?>
      </div>
    </section>
    <div class="damc24224-notice">🛡️ Los mensajes se pueden revisar o eliminar mediante la moderación de comentarios de WordPress. Respeta la privacidad de los demás.</div>
  </div>
</main>
<?php get_footer(); ?>
