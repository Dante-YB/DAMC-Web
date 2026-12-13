<?php
/** Template Name: D.A.M.C · Miembros */
if (!defined('ABSPATH')) exit;
get_header();
$slug = isset($_GET['perfil']) && is_string($_GET['perfil']) ? sanitize_title(wp_unslash($_GET['perfil'])) : '';
$member = $slug !== '' ? get_user_by('slug', $slug) : false;
$public_member = $member instanceof WP_User && damc24224_public_profile((int)$member->ID);
$page = isset($_GET['pagina']) ? max(1, min(100, absint($_GET['pagina']))) : 1;
$query = null;
if ($slug === '') {
  $query = new WP_User_Query(array(
    'number' => 24, 'offset' => ($page - 1) * 24,
    'orderby' => 'registered', 'order' => 'DESC', 'count_total' => true,
    'meta_query' => array(array('key' => '_damc24224_profile_public', 'value' => '1', 'compare' => '=')),
  ));
}
?>
<main id="content" class="damc-engagement-page damc24224-page">
  <div class="damc-engagement-backdrop" aria-hidden="true"></div>
  <div class="container damc24224-container">
    <nav class="damc24224-breadcrumb"><a href="<?php echo esc_url(damc24224_url('comunidad')); ?>">← Comunidad</a><span> / Miembros</span></nav>
    <?php if ($slug !== ''): ?>
      <?php if ($public_member): ?>
        <section class="damc24224-profile-panel">
          <div class="damc24224-profile-art" aria-hidden="true"><?php echo esc_html(damc24224_avatar($member->ID)); ?></div>
          <div class="damc24224-profile-data">
            <span class="damc24224-eyebrow">PERFIL PÚBLICO · D.A.M.C</span>
            <h1><?php echo esc_html(damc24224_alias($member->ID)); ?></h1>
            <p><?php $bio = (string)get_user_meta($member->ID, '_damc24224_bio', true); echo $bio !== '' ? nl2br(esc_html($bio)) : 'Este miembro todavía no ha agregado una biografía.'; ?></p>
            <div class="damc24224-profile-actions"><a href="<?php echo esc_url(damc24224_url('miembros')); ?>">← Todos los miembros</a><?php if (get_current_user_id() === (int)$member->ID): ?><a href="<?php echo esc_url(damc24224_url('mi-perfil')); ?>">Editar mi perfil ↗</a><?php endif; ?></div>
          </div>
        </section>
      <?php else: ?>
        <section class="damc24224-panel"><h1>Perfil no disponible</h1><p>Este perfil es privado o no existe.</p><a href="<?php echo esc_url(damc24224_url('miembros')); ?>">← Volver a miembros</a></section>
      <?php endif; ?>
    <?php else: ?>
      <header class="damc24224-hero"><div><span class="damc24224-eyebrow">PERSONAS · COMUNIDAD D.A.M.C</span><h1>Miembros de la comunidad<span class="damc24224-heading-dot">.</span></h1><p>Conoce a las personas que decidieron compartir su perfil públicamente.</p></div><a class="damc24224-outline-link" href="<?php echo esc_url(damc24224_url('mi-perfil')); ?>">⚙️ Configurar mi perfil</a></header>
      <div class="damc24224-member-grid">
        <?php $users = $query ? $query->get_results() : array(); ?>
        <?php if (!$users): ?><section class="damc24224-panel"><h2>Aún no hay perfiles públicos.</h2><p>¡Sé el primero en participar!</p></section><?php endif; ?>
        <?php foreach ($users as $user): ?>
          <article class="damc24224-member-card"><div class="damc24224-member-avatar" aria-hidden="true"><?php echo esc_html(damc24224_avatar($user->ID)); ?></div><div><h2><?php echo esc_html(damc24224_alias($user->ID)); ?></h2><p><?php $bio=(string)get_user_meta($user->ID, '_damc24224_bio', true); echo esc_html(damc24224_trim_text($bio ?: 'Miembro de la comunidad D.A.M.C.', 100)); ?></p><a href="<?php echo esc_url(damc24224_profile_url($user->ID)); ?>">Ver perfil →</a></div></article>
        <?php endforeach; ?>
      </div>
      <?php if ($query && $query->get_total() > 24): ?>
        <nav class="damc24224-pagination" aria-label="Páginas de miembros">
          <?php if ($page > 1): ?><a href="<?php echo esc_url(add_query_arg('pagina', $page-1, damc24224_url('miembros'))); ?>">← Anterior</a><?php endif; ?>
          <span>Página <?php echo (int)$page; ?> de <?php echo (int)ceil($query->get_total()/24); ?></span>
          <?php if ($page * 24 < $query->get_total()): ?><a href="<?php echo esc_url(add_query_arg('pagina', $page+1, damc24224_url('miembros'))); ?>">Siguiente →</a><?php endif; ?>
        </nav>
      <?php endif; ?>
      <p class="damc24224-notice">🔒 Solo aparecen miembros que activaron voluntariamente la visibilidad de su perfil. Ningún correo electrónico es público.</p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
