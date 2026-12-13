<?php
if (!defined('ABSPATH')) exit;
get_header();

$track_id = isset($_GET['seguimiento']) ? sanitize_text_field(wp_unslash($_GET['seguimiento'])) : '';
$track_result = null;

if ($track_id !== '') {
  $found = get_posts(array(
    'post_type'=>'damc_message',
    'post_status'=>'any',
    'posts_per_page'=>1,
    'meta_key'=>'_damc_case_id',
    'meta_value'=>$track_id,
    'fields'=>'ids',
  ));

  if (!empty($found)) {
    $message_id = (int)$found[0];
    $status = (string)get_post_meta($message_id,'_damc_case_status',true);
    if ($status === '') $status='recibido';
    $labels=array('recibido'=>'Recibido','revisando'=>'En revisión','respondido'=>'Respondido','cerrado'=>'Cerrado');

    $track_result=array(
      'id'=>(string)get_post_meta($message_id,'_damc_case_id',true),
      'status'=>$status,
      'status_label'=>isset($labels[$status])?$labels[$status]:'Recibido',
      'topic'=>(string)get_post_meta($message_id,'_damc_topic',true),
      'date'=>get_the_date('d/m/Y',$message_id),
    );
  } else {
    $track_result=false;
  }
}
?>
<main class="damc-write-child damc-write-track-page">
  <section class="damc-write-child-hero is-red" data-damc-animate="panel">
    <div class="container">
      <a class="damc-write-back" href="<?php echo esc_url(home_url('/escribenos/')); ?>">← Volver a Escríbenos</a>
      <span class="damc-write-child-kicker">SEGUIMIENTO D.A.M.C · 02</span>
      <h1 data-damc-animate="heading">Revisa tu mensaje.</h1>
      <p>Consulta el estado de tu caso usando el código privado DAMC-MSG.</p>
    </div>
  </section>

  <section class="damc-write-child-content">
    <div class="container damc-write-track-shell">
      <div class="damc-write-track-card" data-damc-animate="panel">
        <span class="damc-write-child-index">02</span>
        <h2 data-damc-animate="heading">Ingresa tu código.</h2>
        <p>El código se genera automáticamente cuando envías un mensaje desde D.A.M.C Web.</p>

        <form method="get" action="<?php echo esc_url(home_url('/escribenos/seguimiento/')); ?>" class="damc-write-track-form">
          <label for="dw-track">Código de seguimiento</label>
          <div>
            <input id="dw-track" name="seguimiento" type="text" value="<?php echo esc_attr($track_id); ?>" placeholder="DAMC-MSG-XXXXXXXX-XXXXXX" required>
            <button type="submit">Consultar</button>
          </div>
        </form>

        <?php if ($track_result === false): ?>
          <div class="damc-write-track-result is-error">
            <strong>No encontramos ese código.</strong>
            <span>Comprueba que esté escrito exactamente como fue entregado.</span>
          </div>
        <?php elseif (is_array($track_result)): ?>
          <div class="damc-write-track-result is-found">
            <div><small>CASO</small><strong><?php echo esc_html($track_result['id']); ?></strong></div>
            <div><small>ESTADO</small><strong><?php echo esc_html($track_result['status_label']); ?></strong></div>
            <div><small>TIPO</small><strong><?php echo esc_html($track_result['topic'] ?: 'Mensaje'); ?></strong></div>
            <div><small>INGRESO</small><strong><?php echo esc_html($track_result['date']); ?></strong></div>
          </div>

          <div class="damc-write-progress" data-status="<?php echo esc_attr($track_result['status']); ?>">
            <div class="is-done"><span>1</span><strong>Recibido</strong></div>
            <i></i>
            <div class="<?php echo in_array($track_result['status'],array('revisando','respondido','cerrado'),true)?'is-done':''; ?>"><span>2</span><strong>En revisión</strong></div>
            <i></i>
            <div class="<?php echo in_array($track_result['status'],array('respondido','cerrado'),true)?'is-done':''; ?>"><span>3</span><strong>Respondido</strong></div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
