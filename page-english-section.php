<?php
/*
Template Name: English Section
*/
if (!defined('ABSPATH')) exit;
global $post;
$slug=$post instanceof WP_Post ? $post->post_name : '';
$damc_en_lookup=$slug==='report-status'?damc_web_prepare_english_report_lookup():null;

if($slug==='live'){
  get_header();
  $damc_live_lang='en';
  include get_template_directory().'/template-parts/live-hq.php';
  get_footer();
  return;
}

get_header();

$data=array(
  'profile'=>array('About','Profile','Learn more about D.A.M.C, the project and its digital identity.'),
  'team'=>array('People','Team','Meet the people and roles that participate in D.A.M.C Web.'),
  'live'=>array('Broadcasts','Live','Watch live content and check the current broadcast status.'),
  'contact'=>array('Contact','Contact us','Send a private message to D.A.M.C Web.'),
  'write-us'=>array('Messages','Write to us','Send a message and use D.A.M.C Web communication tools.'),
  'earthquakes'=>array('Chile','Earthquakes','Access the earthquake monitoring tools available on D.A.M.C Web.'),
  'faq'=>array('Help','Frequently Asked Questions','Quick answers about the website, account and support tools.'),
  'status'=>array('System','Site status','Check the current operating status of D.A.M.C Web.'),
  'support'=>array('Technical support','Report a problem','Create a technical report and receive a tracking ID.'),
  'report-status'=>array('Support','Report status','Enter your report ID to check its current status.'),
  'account'=>array('Private area','Account Center','Manage your account, security and sessions.'),
  'site-map'=>array('Navigation','Site map','Browse the main English sections of D.A.M.C Web.'),
  'privacy'=>array('Legal','Privacy Policy','Privacy information for D.A.M.C Web.'),
  'terms'=>array('Legal','Terms and Conditions','Terms that apply to the use of D.A.M.C Web.'),
  'login'=>array('Account','Sign in','Access your D.A.M.C Web account.'),
);
$info=$data[$slug]??array('D.A.M.C English',get_the_title(),'English version of D.A.M.C Web.');
?>
<section class="english-sub-hero" data-damc-animate="panel">
  <div class="container english-sub-hero-inner" data-damc-animate="panel">
    <div>
      <span class="english-page-kicker"><i></i><?php echo esc_html($info[0]); ?></span>
      <h1 data-damc-animate="heading"><?php echo esc_html($info[1]); ?></h1>
      <p><?php echo esc_html($info[2]); ?></p>
    </div>
    <a class="english-sub-back" href="<?php echo esc_url(damc_web_en_url()); ?>">EN Home</a>
  </div>
</section>

<section class="content-shell english-sub-shell">
  <div class="container">
<?php if($slug==='profile'): ?>
    <div class="profile-grid">
      <article class="prose"><h2 data-damc-animate="heading">D.A.M.C Web</h2><p>D.A.M.C Web is a digital project that brings together content, live experiences, account tools, support and special pages.</p><p>This English version provides access to the main public areas of the website while keeping the same account and support systems.</p></article>
      <aside class="stack"><div class="card" data-damc-animate="panel"><h3>Information</h3><ul class="list-clean"><li><strong>Name:</strong> D.A.M.C</li><li><strong>Type:</strong> Digital project</li><li><strong>Website:</strong> D.A.M.C Web</li><li><strong>Language:</strong> English</li></ul></div><div class="card" data-damc-animate="panel"><h3>Official channels</h3><?php if(damc_web_social_links())damc_web_render_socials(); ?></div></aside>
    </div>

<?php elseif($slug==='team'): ?>
    <div class="english-simple-grid">
      <article class="card english-info-card" data-damc-animate="panel"><span>D</span><h2 data-damc-animate="heading">D.A.M.C</h2><p>Direction and development of the D.A.M.C Web project.</p></article>
      <article class="card english-info-card" data-damc-animate="panel"><span>GPT</span><h2 data-damc-animate="heading">ChatGPT</h2><p>AI collaboration used for ideas, writing and technical assistance.</p></article>
      <article class="card english-info-card" data-damc-animate="panel"><span>+</span><h2 data-damc-animate="heading">Collaborators</h2><p>Additional people and roles may participate in specific areas of the project.</p></article>
    </div>

<?php elseif($slug==='contact'): ?>
    <?php $contact_result=isset($_GET['contacto'])?sanitize_key(wp_unslash($_GET['contacto'])):''; ?>
    <div class="contact-grid">
      <form class="card form-card" method="post" action="">
        <input type="hidden" name="damc_action" value="contact">
        <input type="hidden" name="lang" value="en">
        <?php wp_nonce_field('damc_contact','damc_nonce'); ?>
        <div class="hp-field" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
        <h2 data-damc-animate="heading">Send a message</h2>
        <?php if($contact_result==='ok'): ?><div class="notice success">Message sent successfully.</div><?php elseif($contact_result!==''): ?><div class="notice error">We could not send your message. Please check the form and try again.</div><?php endif; ?>
        <div class="form-grid">
          <div class="field"><label for="damc-en-name">Name</label><input id="damc-en-name" name="name" required></div>
          <div class="field"><label for="damc-en-email">Email</label><input id="damc-en-email" name="email" type="email" required></div>
          <div class="field"><label for="damc-en-topic">Topic</label><input id="damc-en-topic" name="topic" placeholder="What is your message about?"></div>
          <div class="field"><label for="damc-en-message">Message</label><textarea id="damc-en-message" name="message" required></textarea></div>
          <?php damc_web_captcha_field('contact'); ?>
          <button class="btn btn-primary" type="submit">Send message</button>
        </div>
      </form>
      <aside class="stack"><div class="card" data-damc-animate="panel"><h3>Private contact</h3><p>Your message is sent to the same private D.A.M.C Web inbox used by the main website.</p></div><div class="card" data-damc-animate="panel"><h3>Technical problem?</h3><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_en_url('support')); ?>">Open Support</a></div></aside>
    </div>

<?php elseif($slug==='write-us'): ?>
    <div class="english-simple-grid">
      <a class="card english-info-card" href="<?php echo esc_url(damc_web_en_url('contact')); ?>"><span>✉</span><h2 data-damc-animate="heading">Message</h2><p>Send a private message.</p></a>
      <a class="card english-info-card" href="<?php echo esc_url(damc_web_en_url('support')); ?>"><span>!</span><h2 data-damc-animate="heading">Support</h2><p>Create a technical report.</p></a>
      <a class="card english-info-card" href="<?php echo esc_url(damc_web_en_url('report-status')); ?>"><span>◎</span><h2 data-damc-animate="heading">Tracking</h2><p>Check an existing report.</p></a>
    </div>

<?php elseif($slug==='earthquakes'): ?>
    <article class="prose english-centered-panel" data-damc-animate="panel"><span class="eyebrow">CHILE</span><h2 data-damc-animate="heading">Earthquake monitoring</h2><p>The real-time earthquake tool remains connected to the Chilean monitoring page configured on D.A.M.C Web.</p><a class="btn btn-primary" href="<?php echo esc_url(damc_web_page_url('sismos')); ?>">Open earthquake monitor</a></article>

<?php elseif($slug==='faq'): ?>
    <div class="faq-list">
      <details class="faq-item" open><summary>How do I report a problem?</summary><div><p>Open <a href="<?php echo esc_url(damc_web_en_url('support')); ?>">Support</a>, complete the form and save the tracking ID.</p></div></details>
      <details class="faq-item"><summary>How can I check a report?</summary><div><p>Use <a href="<?php echo esc_url(damc_web_en_url('report-status')); ?>">Report status</a> and enter the report ID.</p></div></details>
      <details class="faq-item"><summary>Where can I manage my account?</summary><div><p>Open the <a href="<?php echo esc_url(damc_web_en_url('account')); ?>">Account Center</a>.</p></div></details>
      <details class="faq-item"><summary>What happens after repeated failed sign-ins?</summary><div><p>After five failed attempts, access is temporarily blocked for 15 minutes for that account and source.</p></div></details>
      <details class="faq-item"><summary>How do I change my email address?</summary><div><p>Confirm your current password in the Account Center. A six-digit code is sent to the new email address and expires after 30 minutes.</p></div></details>
      <details class="faq-item"><summary>Can I request deletion of my account or data?</summary><div><p>Yes. Create a confirmed request in the Account Center. It is kept for review and can be cancelled while pending.</p></div></details>
      <details class="faq-item"><summary>How can I check maintenance and site status?</summary><div><p>Check the status shown in the header or visit <a href="<?php echo esc_url(damc_web_en_url('status')); ?>">Site status</a>. During maintenance, visitors see the temporary maintenance page.</p></div></details>
      <details class="faq-item"><summary>Where is the site map?</summary><div><p>Browse the <a href="<?php echo esc_url(damc_web_en_url('site-map')); ?>">English site map</a> or use the native <a href="<?php echo esc_url(home_url('/wp-sitemap.xml')); ?>">XML site map</a>.</p></div></details>
      <details class="faq-item"><summary>Can I return to Spanish?</summary><div><p>Yes. Use the ES button in the header or open the Spanish version from the menu.</p></div></details>
    </div>

<?php elseif($slug==='status'): ?>
    <div data-damc-status-shell="status" class="english-status-card status-<?php echo esc_attr(damc_web_status_class()); ?>">
      <span class="status-dot"></span>
      <div><small>D.A.M.C WEB</small><h2 data-damc-status-label data-damc-animate="heading"><?php echo esc_html(damc_web_status_label()); ?></h2><p>Current website status.</p></div>
      <a class="btn btn-secondary" href="<?php echo esc_url(damc_web_page_url('estado-del-sitio')); ?>">Detailed status</a>
    </div>

    <?php damc_web_section_public_summary(true); ?>

<?php elseif($slug==='support'): ?>
    <?php $report_result=isset($_GET['reporte'])?sanitize_key(wp_unslash($_GET['reporte'])):''; ?>
    <div class="report-grid">
      <form class="card form-card" method="post" enctype="multipart/form-data">
        <input type="hidden" name="damc_action" value="report">
        <input type="hidden" name="lang" value="en">
        <?php wp_nonce_field('damc_report','damc_nonce'); ?>
        <div class="hp-field" aria-hidden="true"><label>Company<input name="company" tabindex="-1" autocomplete="off"></label></div>
        <h2 data-damc-animate="heading">Create a report</h2>
        <?php if($report_result==='captcha'): ?><div class="notice error">Complete the anti-bot verification and try again.</div><?php elseif($report_result!==''): ?><div class="notice error">We could not create the report.</div><?php endif; ?>
        <div class="form-grid">
          <div class="field"><label for="damc-en-name">Name</label><input id="damc-en-name" name="name" required></div>
          <div class="field"><label for="damc-en-email">Email</label><input id="damc-en-email" type="email" name="email" required></div>
          <div class="field"><label for="damc-en-page_url">Page URL</label><input id="damc-en-page_url" type="url" name="page_url" value="<?php echo esc_attr(home_url('/')); ?>"></div>
          <div class="field"><label for="damc-en-description">Description</label><textarea id="damc-en-description" name="description" required></textarea></div>
          <div class="field"><label for="damc-en-screenshot">Screenshot (optional)</label><input id="damc-en-screenshot" type="file" name="screenshot" accept="image/jpeg,image/png,image/webp"></div>
          <?php damc_web_captcha_field('report'); ?>
          <button class="btn btn-primary" type="submit">Create report</button>
        </div>
      </form>
      <aside class="stack"><div class="card" data-damc-animate="panel"><h3>Tracking ID</h3><p>After sending the report, save the ID shown by the website.</p></div><div class="card" data-damc-animate="panel"><a class="btn btn-secondary" href="<?php echo esc_url(damc_web_en_url('report-status')); ?>">Check a report</a></div></aside>
    </div>

<?php elseif($slug==='report-status'): ?>
    <?php include get_template_directory().'/template-parts/report-status-en.php'; ?>

<?php elseif($slug==='account'): ?>
    <?php if(!is_user_logged_in()): ?>
      <div class="account-login-pro">
        <div class="prose auth-card account-login-card" data-damc-animate="panel">
          <span class="eyebrow">PRIVATE ACCESS</span><h2 data-damc-animate="heading">Sign in</h2><p>Access your account, security and sessions.</p>
          <?php if(isset($_GET['cuenta']) && sanitize_key(wp_unslash($_GET['cuenta']))==='login-error'): ?><div class="notice error">Incorrect username/email or password.</div><?php endif; ?>
          <form method="post" action="">
            <input type="hidden" name="damc_action" value="account_login">
            <input type="hidden" name="lang" value="en">
            <?php wp_nonce_field('damc_account_login','damc_nonce'); ?>
            <div class="field"><label for="damc-en-login">Username or email</label><input id="damc-en-login" name="login" required autocomplete="username"></div>
            <div class="field"><label for="damc-en-password">Password</label><input id="damc-en-password" name="password" type="password" required autocomplete="current-password"></div>
            <label class="remember-row"><span><input type="checkbox" name="remember" value="1"> Remember me</span></label>
            <button class="btn btn-primary" type="submit">Sign in</button>
          </form>
          <div class="spaced"><a href="<?php echo esc_url(add_query_arg('mode','facial',damc_web_page_url('login'))); ?>">Forgot your password? Use facial recovery</a></div>
        </div>
      </div>
    <?php else: ?>
      <div class="english-action-grid">
        <article class="prose"><h2 data-damc-animate="heading">Account Center</h2><p>You are signed in. The full account tools use the same secure system as the Spanish version.</p><a class="btn btn-primary" href="<?php echo esc_url(damc_web_page_url('centro-de-cuenta')); ?>">Open full Account Center</a></article>
        <aside class="card" data-damc-animate="panel"><h3>Security</h3><p>Sessions, privacy, recovery and account settings remain available from the main Account Center.</p></aside>
      </div>
    <?php endif; ?>

<?php elseif($slug==='site-map'): ?>
    <?php $items=array(
      'search'=>'Advanced search','news'=>'News center','press'=>'Press room','profile'=>'Profile','team'=>'Team','live'=>'Live','contact'=>'Contact',
      'write-us'=>'Write to us','earthquakes'=>'Earthquakes','faq'=>'FAQ','status'=>'Site status',
      'support'=>'Support','report-status'=>'Report status','account'=>'Account Center',
      'privacy'=>'Privacy Policy','terms'=>'Terms and Conditions','login'=>'Sign in'
    ); ?>
    <article class="prose sitemap-shell"><h2 data-damc-animate="heading">English pages</h2><ul class="sitemap-list"><?php foreach($items as $s=>$label): ?><li><a href="<?php echo esc_url(damc_web_en_url($s)); ?>"><strong><?php echo esc_html($label); ?></strong><span>/english/<?php echo esc_html($s); ?>/</span></a></li><?php endforeach; ?></ul></article>

<?php elseif($slug==='privacy' || $slug==='terms'): ?>
    <?php include get_template_directory().'/template-parts/legal-en.php'; ?>

<?php elseif($slug==='login'): ?>
    <article class="prose english-centered-panel" data-damc-animate="panel"><span class="eyebrow">ACCOUNT</span><h2 data-damc-animate="heading">Sign in to D.A.M.C Web</h2><p>The secure login, password recovery and facial recovery system is shared with the main website.</p><div class="hero-actions" data-damc-animate="panel"><a class="btn btn-primary" href="<?php echo esc_url(damc_web_page_url('login')); ?>">Open secure login</a><a class="btn btn-secondary" href="<?php echo esc_url(add_query_arg('mode','facial',damc_web_page_url('login'))); ?>">Facial recovery</a></div></article>

<?php else: ?>
    <article class="prose"><p>This page is available in the English section of D.A.M.C Web.</p></article>
<?php endif; ?>
    <?php while(have_posts()):the_post(); if(trim(get_the_content())): ?><article class="prose damc-editor-content"><?php the_content(); ?></article><?php endif; endwhile; ?>
  </div>
</section>
<?php get_footer(); ?>
