<?php
if (!defined('ABSPATH')) exit;
// Faithful translations of the theme's existing Spanish policy and terms.
$sections=$slug==='privacy' ? array(
  'Summary'=>'D.A.M.C Web aims to use only the data needed for its account, contact, support and subscription features.',
  'Contact'=>'When you submit the contact form, your name, email address and message are stored in a private inbox so administration can respond.',
  'Problem reports'=>'Reports may store your name, email address, the page URL you provide, description, status, history, IP address, operating system, approximate device type or name when available from the browser, browser and a screenshot if you choose to attach one. The IP address and screenshot are shown only to administration.',
  'Account and security'=>'The Account Center displays active sessions, recent activity and preferences. Failed sign-in attempts are temporarily recorded to protect access, and a 15-minute block may be applied after five attempts.',
  'Changing your email address'=>'Changing your email address requires your current password and a temporary verification code sent to the new address.',
  'Passwords'=>'Password history stores only the date and type of change. D.A.M.C Web does not store previous passwords in that history.',
  'Deletion requests'=>'A deletion request is recorded for review and can be cancelled while pending. The account is not deleted automatically.',
  'Subscriptions'=>'If you subscribe to updates, the email address you provide is stored in a private list.',
  'Cookies and sessions'=>'The account system may use essential technical cookies to maintain your session and protect access.',
  'External services'=>'Embedded videos and social links may connect you to external services that have their own policies.',
) : array(
  'Using the website'=>'The website offers content, information, account features, support and contact channels related to D.A.M.C.',
  'Account'=>'You are responsible for keeping your credentials secure. Some features require you to sign in, and certain tools are reserved for administration.',
  'Reports and forms'=>'Do not use the forms to submit illegal, abusive or misleading content, or content that violates the rights of others. Reports must describe actual website problems.',
  'Availability'=>'Features may change, be interrupted or enter maintenance. Site status provides information about general incidents when applicable.',
  'External content'=>'External services, videos and links have their own terms and policies.',
  'Changes'=>'These terms may be updated when website features change.',
);
?>
<article class="prose legal-prose">
  <?php foreach($sections as $heading=>$text): ?>
    <h2 data-damc-animate="heading"><?php echo esc_html($heading); ?></h2>
    <p><?php echo esc_html($text); ?></p>
  <?php endforeach; ?>
  <a class="btn btn-secondary" lang="es" hreflang="es" href="<?php echo esc_url(damc_web_page_url($slug==='privacy'?'politica-de-privacidad':'terminos-y-condiciones')); ?>">Leer en español ↗</a>
</article>
