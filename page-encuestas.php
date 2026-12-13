<?php
/** Template Name: D.A.M.C · Encuestas */
if (!defined('ABSPATH')) exit;
get_header(); $polls=damc_24222_polls();
?>
<main id="content" class="damc-engagement-page damc-polls-page">
  <div class="damc-engagement-backdrop" aria-hidden="true"></div>
  <div class="container damc-engagement-layout">
    <div class="damc-engagement-eyebrow"><span class="damc-engagement-dot"></span> TU OPINIÓN CUENTA · D.A.M.C</div>
    <div class="damc-engagement-intro"><div><h1>Tu voz, nuestro próximo paso.</h1><p>Participa en las encuestas y ayúdanos a decidir los próximos contenidos. Cada voto cuenta.</p></div><a class="damc-engagement-link" href="<?php echo esc_url(home_url('/comunidad/')); ?>">Conoce la comunidad <span>↗</span></a></div>
    <div class="damc-poll-grid">
      <?php if (!$polls): ?><article class="damc-engagement-card"><h2>Pronto habrá nuevas encuestas</h2><p>Regresa para participar.</p></article><?php endif; ?>
      <?php foreach ($polls as $index=>$poll): if(empty($poll['active'])) continue;
        $results=array();foreach($poll['options'] as $i=>$opt)$results[]=damc_24222_count($poll['id'],$i);
        $total=array_sum($results);$already=(bool)get_transient(damc_24222_dedupe_key('poll',$poll['id'])); ?>
      <article class="damc-engagement-card damc-poll-card" data-damc-poll="<?php echo esc_attr($poll['id']); ?>">
        <div class="damc-poll-card-top"><span>ENCUESTA <?php echo esc_html(str_pad($index+1,2,'0',STR_PAD_LEFT)); ?></span><span class="damc-poll-live"><i></i> Abierta</span></div>
        <h2><?php echo esc_html($poll['question']); ?></h2>
        <form class="damc-poll-form" data-already="<?php echo $already?'1':'0'; ?>">
          <fieldset><legend class="screen-reader-text">Elige una respuesta</legend>
            <?php foreach($poll['options'] as $i=>$option):?>
              <label class="damc-poll-option"><input name="choice" type="radio" value="<?php echo (int)$i; ?>" <?php disabled($already); ?> required><span class="damc-poll-radio"></span><span><?php echo esc_html($option); ?></span></label>
            <?php endforeach; ?>
          </fieldset>
          <button class="damc-action-primary" type="submit" <?php disabled($already); ?>><?php echo $already?'Ya participaste ✓':'Enviar mi voto →'; ?></button>
          <p class="damc-poll-feedback" aria-live="polite"><?php echo $already?'Tu voto ya fue registrado.':''; ?></p>
        </form>
        <div class="damc-poll-results" <?php echo $already?'':'hidden'; ?>>
          <?php foreach($poll['options'] as $i=>$option): $pct=$total?round(100*$results[$i]/$total):0; ?>
            <div class="damc-poll-result"><div class="damc-poll-result-label"><span><?php echo esc_html($option); ?></span><strong data-result-percent="<?php echo (int)$i; ?>"><?php echo (int)$pct; ?>%</strong></div><div class="damc-poll-track"><span data-result-bar="<?php echo (int)$i; ?>" style="width:<?php echo (int)$pct; ?>%"></span></div></div>
          <?php endforeach; ?>
          <p class="damc-poll-total"><strong data-total-votes><?php echo (int)$total; ?></strong> votos registrados</p>
        </div>
        <?php if(current_user_can('manage_options')): ?><form class="damc-poll-admin-delete" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('¿Eliminar esta encuesta?');"><input type="hidden" name="action" value="damc24222_manage"><input type="hidden" name="poll_action" value="delete"><input type="hidden" name="poll" value="<?php echo esc_attr($poll['id']); ?>"><?php wp_nonce_field('damc_24222_manage'); ?><button type="submit">Eliminar encuesta</button></form><?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if(current_user_can('manage_options')): ?>
      <details class="damc-engagement-card damc-poll-editor"><summary>+ Crear encuesta nueva <small>Solo administrador</small></summary><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="damc24222_manage"><input type="hidden" name="poll_action" value="create"><?php wp_nonce_field('damc_24222_manage'); ?>
        <label>Pregunta <input name="question" required minlength="8" maxlength="170" placeholder="¿Qué te gustaría ver en D.A.M.C?"></label>
        <label>Respuestas (una por línea; mínimo 2, máximo 6) <textarea name="options" required rows="5" placeholder="Opción A&#10;Opción B&#10;Opción C"></textarea></label>
        <button class="damc-action-primary" type="submit">Publicar encuesta</button></form></details>
    <?php endif; ?>
    <div class="damc-engagement-foot"><span>Votación limitada por participante · Resultados orientativos.</span><a href="<?php echo esc_url(home_url('/')); ?>">← Volver al inicio</a></div>
  </div>
</main>
<?php get_footer(); ?>
