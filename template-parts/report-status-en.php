<?php
if (!defined('ABSPATH')) exit;
$lookup=$damc_en_lookup;
$report=$lookup['report'];
?>
<div class="damc-en-lookup-grid">
  <form class="card form-card" method="post">
    <input type="hidden" name="damc_lookup" value="1">
    <?php wp_nonce_field('damc_report_lookup','damc_lookup_nonce'); ?>
    <div class="hp-field" aria-hidden="true"><label>Company<input name="company" tabindex="-1" autocomplete="off"></label></div>
    <span class="eyebrow">SUPPORT</span>
    <h2 data-damc-animate="heading">Check your report</h2>
    <p>Enter your tracking ID and complete the verification.</p>
    <?php if($lookup['error']): ?><div class="notice error" role="alert">Check the ID and complete the anti-bot verification again.</div><?php endif; ?>
    <div class="field"><label for="en-report-id">Report ID</label><input id="en-report-id" name="id" value="<?php echo esc_attr($lookup['id']); ?>" placeholder="DAMC-..." required autocomplete="off"></div>
    <?php damc_web_captcha_field('report_lookup'); ?>
    <button class="btn btn-primary" type="submit">Check status</button>
    <p class="damc-en-lookup-note">Keep your ID private. This summary does not display email addresses, IP addresses or device data.</p>
  </form>
  <?php if($report):
    $status=get_post_meta($report->ID,'_damc_status',true)?:'nuevo';
    $labels=array('nuevo'=>'New','revisando'=>'In review','resuelto'=>'Resolved');
    $progress=damc_web_report_progress($status);
    $detail_args=array('id'=>$lookup['id'],'view'=>$lookup['token']);
  ?>
    <article class="card damc-en-report-card" data-damc-animate="panel">
      <span class="eyebrow">REPORT STATUS</span>
      <h2 data-damc-animate="heading"><?php echo esc_html($lookup['id']); ?></h2>
      <strong class="damc-en-report-state"><?php echo esc_html($labels[$status]??'New'); ?></strong>
      <label class="damc-en-progress-label" for="en-report-progress">Progress <span><?php echo esc_html($progress); ?>%</span></label>
      <progress id="en-report-progress" class="damc-en-report-progress" value="<?php echo esc_attr($progress); ?>" max="100"><?php echo esc_html($progress); ?>%</progress>
      <dl class="damc-en-report-dates">
        <div><dt>Created</dt><dd><?php echo esc_html(get_the_date('d/m/Y · H:i',$report)); ?></dd></div>
        <div><dt>Updated</dt><dd><?php echo esc_html(get_the_modified_date('d/m/Y · H:i',$report)); ?></dd></div>
      </dl>
      <a class="btn btn-secondary" lang="es" hreflang="es" href="<?php echo esc_url(add_query_arg($detail_args,damc_web_page_url('estado-reporte'))); ?>">Full history in Spanish ↗</a>
    </article>
  <?php else: ?>
    <aside class="card" data-damc-animate="panel">
      <span class="eyebrow">D.A.M.C WEB</span>
      <?php if($lookup['allowed']): ?><h2 data-damc-animate="heading">Report not found</h2><p>Check that the ID is complete and try again.</p><?php else: ?><h2 data-damc-animate="heading">Track your request</h2><p>After verification, you can see the current status, progress and update dates here in English.</p><?php endif; ?>
      <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_en_url('support')); ?>">Create a report</a>
    </aside>
  <?php endif; ?>
</div>
