<?php
/** Template Name: D.A.M.C · Configurar perfil de miembro */
if (!defined('ABSPATH')) exit;
get_header();
$user_id = get_current_user_id();
$avatar = $user_id ? damc24224_avatar($user_id) : '✨';
$alias = $user_id ? (string)get_user_meta($user_id, '_damc24224_alias', true) : '';
$bio = $user_id ? (string)get_user_meta($user_id, '_damc24224_bio', true) : '';
$public = $user_id && damc24224_public_profile($user_id);
?>
<main id="content" class="damc-engagement-page damc24224-page">
  <div class="damc-engagement-backdrop" aria-hidden="true"></div>
  <div class="container damc24224-container">
    <nav class="damc24224-breadcrumb"><a href="<?php echo esc_url(damc24224_url('miembros')); ?>">← Miembros</a><span> / Mi perfil</span></nav>
    <header class="damc24224-hero"><div><span class="damc24224-eyebrow">MI CUENTA · COMUNIDAD</span><h1>Personaliza tu perfil<span class="damc24224-heading-dot">.</span></h1><p>Elige qué compartir con otros miembros. Tu perfil es privado por defecto.</p></div></header>
    <?php if (!$user_id): ?>
      <section class="damc24224-panel"><h2>Inicia sesión para configurar tu perfil.</h2><p>Tu cuenta se gestiona desde el acceso habitual de D.A.M.C Web.</p><a class="damc24224-primary-button" href="<?php echo esc_url(damc24224_url('login')); ?>">Iniciar sesión</a></section>
    <?php else: ?>
      <?php if (isset($_GET['guardado']) && $_GET['guardado'] === '1'): ?><p class="damc24224-success" role="status">✅ Tus preferencias se guardaron correctamente.</p><?php endif; ?>
      <form method="post" class="damc24224-panel damc24224-profile-form" action="<?php echo esc_url(damc24224_url('mi-perfil')); ?>">
        <?php wp_nonce_field('damc24224_profile_' . $user_id, 'damc24224_nonce'); ?>
        <label for="damc24224-alias">Nombre público o alias <small>Máximo 32 caracteres</small></label>
        <input id="damc24224-alias" name="alias" maxlength="32" value="<?php echo esc_attr($alias); ?>" placeholder="Ej.: Fan de D.A.M.C" autocomplete="nickname">
        <label for="damc24224-bio">Biografía <small>Máximo 240 caracteres</small></label>
        <textarea id="damc24224-bio" name="bio" maxlength="240" rows="4" placeholder="Cuenta un poco sobre tus intereses..."><?php echo esc_textarea($bio); ?></textarea>
        <fieldset class="damc24224-avatar-pick"><legend>Avatar de la comunidad</legend><div>
          <?php foreach (array('✨','😎','🎮','💙','🚀','🎧','🐱','🌟') as $emoji): ?>
            <label><input type="radio" name="avatar" value="<?php echo esc_attr($emoji); ?>" <?php checked($avatar, $emoji); ?>><span aria-label="Avatar <?php echo esc_attr($emoji); ?>"><?php echo esc_html($emoji); ?></span></label>
          <?php endforeach; ?>
        </div></fieldset>
        <label class="damc24224-checkbox"><input type="checkbox" name="public" value="1" <?php checked($public); ?>><span><strong>Mostrar mi perfil públicamente</strong><small>Si desactivas esto, desaparecerás del directorio y el chat mostrará «Miembro».</small></span></label>
        <div class="damc24224-form-actions"><button type="submit" class="damc24224-primary-button">Guardar preferencias →</button><?php if ($public): ?><a href="<?php echo esc_url(damc24224_profile_url($user_id)); ?>">Ver mi perfil ↗</a><?php endif; ?></div>
        <p class="damc24224-muted-note">No se muestra tu correo ni se modifica la configuración de seguridad o acceso de tu cuenta.</p>
      </form>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
