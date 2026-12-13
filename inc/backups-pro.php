<?php
/** D.A.M.C Web 2.42.4 — respaldo reversible de configuración pública del tema. */
if(!defined('ABSPATH'))exit;

function damc_pro_backup_allowed($key){
  if(!is_string($key) || strlen($key)>100 || !preg_match('/^[a-zA-Z0-9_]+$/D',$key))return false;
  if(preg_match('/pass|secret|token|nonce|credential|smtp|face|private|auth|recaptcha|captcha|api_key|pin|session|recovery|login/i',$key))return false;
  $prefixes=array('damc_live_','damc_social_','damc_en_','damc_company_','damc_pro_','damc_home_','damc_site_title','damc_site_description','damc_hero_');
  foreach($prefixes as $prefix){if(strpos($key,$prefix)===0)return true;}
  return false;
}

function damc_pro_backup_collect(){
  $mods=get_theme_mods();
  if(!is_array($mods))$mods=array();
  $safe=array();
  foreach($mods as $key=>$value){
    if(damc_pro_backup_allowed($key) && (is_scalar($value) || $value===null) && strlen((string)$value)<=10000)$safe[$key]=$value;
  }
  // No se incluyen usuarios, contraseñas, tokens, códigos, contenido, archivos ni base de datos.
  return array(
    'format'=>'damc-theme-config',
    'schema'=>1,
    'theme'=>'D.A.M.C Web',
    'version'=>damc_web_theme_version(),
    'exported_at'=>current_time('mysql'),
    'theme_mods'=>$safe,
  );
}

function damc_pro_backup_export(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  check_admin_referer('damc_pro_backup_export');
  $json=wp_json_encode(damc_pro_backup_collect(),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
  if(!is_string($json))wp_die('No se pudo crear el respaldo.',500);
  if(function_exists('damc_pro_activity_add'))damc_pro_activity_add('respaldo','Se exportó la configuración pública del tema');
  while(ob_get_level()>0)ob_end_clean();
  nocache_headers();
  header('Content-Type: application/json; charset=UTF-8');
  header('X-Content-Type-Options: nosniff');
  header('Content-Disposition: attachment; filename="damc-config-'.gmdate('Y-m-d-His').'.json"');
  header('Content-Length: '.strlen($json));
  echo $json;
  exit;
}
add_action('admin_post_damc_pro_backup_export','damc_pro_backup_export');

function damc_pro_backup_import(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  check_admin_referer('damc_pro_backup_import');
  $redirect=admin_url('admin.php?page=damc-backups-pro');
  if(empty($_FILES['damc_backup']) || !isset($_FILES['damc_backup']['error']) || (int)$_FILES['damc_backup']['error']!==UPLOAD_ERR_OK){
    wp_safe_redirect(add_query_arg('result','upload',$redirect));exit;
  }
  $f=$_FILES['damc_backup'];
  if(empty($f['tmp_name']) || !is_uploaded_file($f['tmp_name']) || (int)$f['size']>512*1024 || (int)$f['size']<10){
    wp_safe_redirect(add_query_arg('result','size',$redirect));exit;
  }
  $raw=file_get_contents($f['tmp_name'],false,null,0,512*1024+1);
  $data=is_string($raw)?json_decode($raw,true):null;
  if(!is_array($data) || ($data['format']??'')!=='damc-theme-config' || (int)($data['schema']??0)!==1 || !isset($data['theme_mods']) || !is_array($data['theme_mods']) || count($data['theme_mods'])>120){
    wp_safe_redirect(add_query_arg('result','invalid',$redirect));exit;
  }
  $restored=0;
  foreach($data['theme_mods'] as $key=>$value){
    if(!damc_pro_backup_allowed($key) || !(is_scalar($value) || $value===null) || strlen((string)$value)>10000)continue;
    if(strpos($key,'_url')!==false || strpos($key,'damc_social_')===0){
      $clean=esc_url_raw((string)$value);
    }elseif(is_bool($value) || is_numeric($value)){
      $clean=$value;
    }else{
      $clean=sanitize_text_field((string)$value);
    }
    set_theme_mod($key,$clean);
    $restored++;
  }
  if(function_exists('damc_pro_activity_add'))damc_pro_activity_add('respaldo','Se importaron '.$restored.' ajustes públicos del tema');
  wp_safe_redirect(add_query_arg(array('result'=>'ok','count'=>$restored),$redirect));exit;
}
add_action('admin_post_damc_pro_backup_import','damc_pro_backup_import');

function damc_pro_backup_page(){
  if(!current_user_can('manage_options'))wp_die('Permiso denegado.',403);
  $result=isset($_GET['result'])?sanitize_key(wp_unslash($_GET['result'])):'';
  ?>
  <div class="wrap damc-suite"><div class="damc-suite-hero"><span>RESPALDOS · D.A.M.C WEB</span><h1>Gestor de copias de seguridad</h1><p>Descarga y restaura una copia de <strong>configuración pública del tema</strong> con validación y permisos de administrador.</p></div>
  <?php if($result==='ok'): ?><div class="notice notice-success"><p>Configuración importada: <?php echo esc_html(absint($_GET['count']??0)); ?> ajustes.</p></div><?php elseif($result!==''): ?><div class="notice notice-error"><p>No se pudo importar la copia. Revisa que sea un archivo JSON de D.A.M.C Web y tenga menos de 512 KB.</p></div><?php endif; ?>
  <div class="damc-suite-grid">
    <section class="damc-suite-panel"><h2>Descargar configuración</h2><p>Guarda colores, textos públicos, enlaces sociales y configuración de transmisiones compatible. Omite contraseñas, códigos, claves, datos faciales y ajustes privados.</p>
      <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"><input type="hidden" name="action" value="damc_pro_backup_export"><?php wp_nonce_field('damc_pro_backup_export'); ?><button class="button button-primary">Descargar copia JSON</button></form>
      <p class="description">El archivo se descarga al equipo. No queda almacenado públicamente en tu hosting.</p>
    </section>
    <section class="damc-suite-panel"><h2>Restaurar configuración</h2><p>Importa una copia anterior y reemplaza solamente los ajustes del tema incluidos en el archivo. No afecta contenido ni usuarios.</p>
      <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" enctype="multipart/form-data" onsubmit="return confirm('¿Importar ajustes públicos de este archivo?');"><input type="hidden" name="action" value="damc_pro_backup_import"><?php wp_nonce_field('damc_pro_backup_import'); ?><p><input type="file" name="damc_backup" accept=".json,application/json" required></p><button class="button">Restaurar ajustes JSON</button></form>
    </section>
  </div>
  <div class="damc-suite-panel damc-suite-note"><h2>Para una copia completa del sitio</h2><p><strong>Este gestor NO crea copias completas de WordPress.</strong> No incluye la base de datos, entradas, archivos multimedia, plugins ni usuarios. Para exportar las entradas y páginas usa <a href="<?php echo esc_url(admin_url('export.php')); ?>">Herramientas → Exportar</a>. Para un respaldo completo con restauración, utiliza las copias de tu hosting o un plugin especializado.</p></div>
  </div>
  <?php
}
