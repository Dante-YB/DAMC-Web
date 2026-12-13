<?php
if (!defined('ABSPATH')) exit;

/* D.A.M.C Web 2.12.7 · /juan/ no se debe cachear: es una página privada y cambia con frecuencia. */
if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
if (!defined('DONOTCACHEDB')) define('DONOTCACHEDB', true);
if (!defined('DONOTCACHEOBJECT')) define('DONOTCACHEOBJECT', true);
nocache_headers();

$pin_error='';
if (!damc_friend_letter_is_unlocked() && isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['damc_friend_letter_pin_submit'])) {
  $nonce=isset($_POST['damc_friend_letter_nonce'])?sanitize_text_field(wp_unslash($_POST['damc_friend_letter_nonce'])):'';
  if (!wp_verify_nonce($nonce,'damc_friend_letter_unlock')) {
    $pin_error='La sesión expiró. Intenta nuevamente.';
  } else {
    $pin=isset($_POST['damc_friend_letter_pin'])?wp_unslash($_POST['damc_friend_letter_pin']):'';
    if (damc_friend_letter_verify_pin($pin)) {
      damc_friend_letter_set_unlock_cookie();
      wp_safe_redirect(damc_web_page_url('juan'));
      exit;
    }
    $pin_error='PIN incorrecto.';
  }
}

get_header();
echo "<!-- D.A.M.C /juan/ v2.12.7 · fecha 09 / 2026 -->";

if (!damc_friend_letter_is_unlocked()) : ?>
<section class="friend-pin-page">
  <div class="friend-pin-shell">
    <div class="friend-pin-card<?php echo $pin_error!=='' ? ' has-error' : ''; ?>">
      <div class="friend-pin-eyebrow"><span class="friend-pin-status-dot" aria-hidden="true"></span> Acceso privado</div>

      <div class="friend-pin-lock" aria-hidden="true">
        <svg viewBox="0 0 24 24" focusable="false">
          <path d="M7.5 10V7.5a4.5 4.5 0 0 1 9 0V10"></path>
          <rect x="5" y="10" width="14" height="10" rx="3"></rect>
          <circle cx="12" cy="15" r="1.2"></circle>
        </svg>
      </div>

      <div class="friend-pin-heading">
        <h1 data-damc-animate="heading">Recuerdo de Juan</h1>
        <p>Este contenido está protegido. Ingresa tu PIN para continuar.</p>
      </div>

      <?php if($pin_error!==''): ?>
        <div class="friend-pin-error" role="alert">
          <span aria-hidden="true">!</span>
          <div><strong>No se pudo abrir</strong><small><?php echo esc_html($pin_error); ?></small></div>
        </div>
      <?php endif; ?>

      <form class="friend-pin-form" method="post" autocomplete="off" data-friend-pin-form>
        <?php wp_nonce_field('damc_friend_letter_unlock','damc_friend_letter_nonce'); ?>

        <div class="friend-pin-field-head">
          <label for="damc_friend_letter_pin">PIN de acceso</label>
          <span>4–12 dígitos</span>
        </div>

        <div class="friend-pin-input-wrap">
          <input class="friend-pin-input" id="damc_friend_letter_pin" name="damc_friend_letter_pin"
                 type="password" inputmode="numeric" pattern="[0-9]{4,12}" minlength="4" maxlength="12"
                 autocomplete="one-time-code" aria-describedby="friend-pin-help" autofocus required>
          <button class="friend-pin-toggle" type="button" aria-label="Mostrar PIN" aria-pressed="false" data-friend-pin-toggle>
            <svg class="friend-pin-eye-open" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"></path>
              <circle cx="12" cy="12" r="2.7"></circle>
            </svg>
            <svg class="friend-pin-eye-closed" viewBox="0 0 24 24" aria-hidden="true">
              <path d="m3 3 18 18"></path>
              <path d="M10.6 6.2A10.8 10.8 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-3 3.7"></path>
              <path d="M6.2 6.2C3.8 8 2.5 12 2.5 12s3.5 6 9.5 6a10 10 0 0 0 3.1-.5"></path>
            </svg>
          </button>
        </div>

        <div class="friend-pin-dots" aria-hidden="true" data-friend-pin-dots>
          <span></span><span></span><span></span><span></span>
        </div>

        <p class="friend-pin-help" id="friend-pin-help">Solo números. Presiona Enter o el botón para desbloquear.</p>

        <button class="friend-pin-submit" type="submit" name="damc_friend_letter_pin_submit" value="1">
          <span>Abrir recuerdo</span>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
        </button>
      </form>

      <div class="friend-pin-footer">
        <span class="friend-pin-shield" aria-hidden="true">✓</span>
        <span>Acceso temporal en este navegador</span>
      </div>
    </div>
    <div class="friend-pin-colombia-strip" aria-hidden="true"><span></span><span></span><span></span></div>
  </div>
</section>
<script>
(function(){
  var form=document.querySelector('[data-friend-pin-form]');
  if(!form)return;
  var input=form.querySelector('#damc_friend_letter_pin');
  var toggle=form.querySelector('[data-friend-pin-toggle]');
  var dots=form.querySelectorAll('[data-friend-pin-dots] span');

  function paintDots(){
    var len=(input.value||'').length;
    dots.forEach(function(dot,index){ dot.classList.toggle('is-filled',index<len); });
  }

  input.addEventListener('input',function(){
    var clean=this.value.replace(/\D+/g,'').slice(0,12);
    if(this.value!==clean)this.value=clean;
    paintDots();
  });

  if(toggle){
    toggle.addEventListener('click',function(){
      var show=input.type==='password';
      input.type=show?'text':'password';
      this.setAttribute('aria-pressed',show?'true':'false');
      this.setAttribute('aria-label',show?'Ocultar PIN':'Mostrar PIN');
      this.classList.toggle('is-visible',show);
      input.focus();
    });
  }

  paintDots();
})();
</script>
<?php get_footer(); return; endif;

$fallback = get_template_directory_uri().'/assets/images/carta-de-amigo.jpg';
$image = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(),'full') : $fallback;
$memory_photo = get_template_directory_uri().'/assets/images/juan-amistad.webp';
?>
<main class="juanpro-page" data-juanpro-page>
  <div class="juanpro-progress" aria-hidden="true"><span data-juanpro-progress></span></div>

  <nav class="juanpro-nav" aria-label="Navegación del recuerdo">
    <div class="container juanpro-nav-inner">
      <a class="juanpro-brand" href="#inicio">
        <span class="juanpro-brand-mark" aria-hidden="true">J</span>
        <span class="juanpro-brand-copy"><strong>Recuerdo de Juan</strong><small>Archivo personal · D.A.M.C Web</small></span>
      </a>
      <div class="juanpro-nav-links">
        <a href="#historia" data-juanpro-nav>Historia</a>
        <a href="#capitulos" data-juanpro-nav>Capítulos</a>
        <a href="#foto" data-juanpro-nav>Foto</a>
        <a href="#instagram" data-juanpro-nav>Instagram</a>
        <a href="#carta" data-juanpro-nav>Carta</a>
        <a href="#distancia" data-juanpro-nav>Distancia</a>
        <a href="#recuerdo" data-juanpro-nav>Recuerdo</a>
      </div>
      <div class="juanpro-nav-actions">
        <button type="button" class="juanpro-cinema-toggle" data-juanpro-cinema aria-pressed="false">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v10H4z"></path><path d="M8 4v3M16 4v3M8 17v3M16 17v3"></path></svg>
          <span>Modo inmersivo</span>
        </button>
        <span class="juanpro-nav-status"><i aria-hidden="true"></i> Privado</span>
      </div>
    </div>
  </nav>

  <section class="juanpro-hero" id="inicio" data-damc-animate="panel">
    <div class="juanpro-ambient juanpro-ambient-a" aria-hidden="true"></div>
    <div class="juanpro-ambient juanpro-ambient-b" aria-hidden="true"></div>
    <div class="juanpro-grid" aria-hidden="true"></div>

    <div class="container juanpro-hero-layout" data-damc-animate="panel">
      <div class="juanpro-hero-copy" data-damc-animate="panel">
        <div class="juanpro-kicker">
          <span class="juanpro-kicker-dot" aria-hidden="true"></span>
          PRIVATE MEMORY ARCHIVE
          <span aria-hidden="true">/</span>
          JUAN · DANTE
          <span aria-hidden="true">/</span>
          2026
        </div>

        <h1 data-damc-animate="heading">Un recuerdo que<br><em>se queda.</em></h1>
        <p>Una experiencia privada para conservar una amistad, una despedida y esos momentos que siguen importando aunque cambie la distancia.</p>

        <div class="juanpro-hero-actions" data-damc-animate="panel">
          <a class="juanpro-btn juanpro-btn-primary" href="#historia">
            <span>Explorar historia</span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
          </a>
          <a class="juanpro-btn juanpro-btn-ghost" href="#carta">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l3 3v15H6z"></path><path d="M9 11h6M9 15h6"></path></svg>
            <span>Ver carta</span>
          </a>
        </div>

        <div class="juanpro-route" aria-label="Chile a Colombia">
          <div class="juanpro-route-place">
            <span class="juanpro-flag juanpro-flag-cl" aria-hidden="true"></span>
            <div><small>Origen</small><strong>Chile</strong></div>
          </div>
          <div class="juanpro-route-track" aria-hidden="true"><span></span><i>✈</i><span></span></div>
          <div class="juanpro-route-place">
            <span class="juanpro-flag juanpro-flag-co" aria-hidden="true"></span>
            <div><small>Nueva etapa</small><strong>Colombia</strong></div>
          </div>
        </div>

        <div class="juanpro-hero-metrics" aria-label="Resumen del recuerdo" data-damc-animate="panel">
          <div><small>ARCHIVO</small><strong>Activo</strong></div>
          <div><small>PRIVACIDAD</small><strong>PIN</strong></div>
          <div><small>HISTORIA</small><strong>2026</strong></div>
          <div><small>VÍNCULO</small><strong>Amistad</strong></div>
        </div>
      </div>

      <aside class="juanpro-identity" aria-label="Identidad del recuerdo">
        <div class="juanpro-identity-top">
          <span>ARCHIVO DE AMISTAD</span>
          <strong>D.A.M.C / 2026</strong>
        </div>
        <div class="juanpro-monogram" aria-hidden="true">
          <span class="juanpro-orbit juanpro-orbit-a"></span>
          <span class="juanpro-orbit juanpro-orbit-b"></span>
          <b>J</b><i>+</i><b>D</b>
          <em>ARCHIVE 2026</em>
        </div>
        <div class="juanpro-identity-copy" data-damc-animate="panel">
          <small>ESTADO DEL RECUERDO</small>
          <strong>Guardado</strong>
          <p>Un espacio privado para volver a lo importante.</p>
        </div>
        <div class="juanpro-identity-meta">
          <div><small>Tipo</small><strong>Amistad</strong></div>
          <div><small>Año</small><strong>2026</strong></div>
          <div><small>Acceso</small><strong>PIN</strong></div>
        </div>
      </aside>
    </div>

    <div class="container juanpro-scroll">
      <span aria-hidden="true"></span>
      <small>Continúa para ver el recuerdo</small>
    </div>
  </section>

  <section class="juanpro-story juanpro-section" id="historia" data-juanpro-section>
    <div class="container">
      <header class="juanpro-section-head" data-damc-animate="panel">
        <div><span class="juanpro-index">01</span><span class="juanpro-label">NUESTRA HISTORIA</span></div>
        <h2 data-damc-animate="heading">Hay amistades que merecen su propio lugar.</h2>
        <p>Este espacio guarda lo esencial: la cercanía, los momentos simples y el valor de haber compartido una etapa que ahora forma parte del recuerdo.</p>
      </header>

      <div class="juanpro-bento">
        <article class="juanpro-bento-card juanpro-bento-main" data-damc-animate="panel">
          <span class="juanpro-card-number">01</span>
          <small>ANTES</small>
          <h3>Los días normales.</h3>
          <p>Conversaciones, recreos, risas y momentos que parecían comunes hasta que se convirtieron en parte de la historia.</p>
          <div class="juanpro-line-art" aria-hidden="true"><span></span><span></span><span></span></div>
        </article>

        <article class="juanpro-bento-card" data-damc-animate="panel">
          <span class="juanpro-card-number">02</span>
          <small>CAMBIO</small>
          <h3>Una nueva etapa.</h3>
          <p>La distancia cambia la rutina, pero no borra lo vivido.</p>
        </article>

        <article class="juanpro-bento-card" data-damc-animate="panel">
          <span class="juanpro-card-number">03</span>
          <small>AHORA</small>
          <h3>Guardar lo importante.</h3>
          <p>La página queda aquí para volver a esos momentos cuando quieras.</p>
        </article>

        <article class="juanpro-bento-card juanpro-bento-quote" data-damc-animate="panel">
          <span class="juanpro-quote-mark" aria-hidden="true">“</span>
          <p>Aunque cambie el lugar, la amistad sigue aquí.</p>
          <small>Recuerdo de Juan para Dante</small>
        </article>
      </div>
    </div>
  </section>

  
  <section class="juanpro-timeline juanpro-section" id="capitulos" data-juanpro-section>
    <div class="container">
      <header class="juanpro-section-head juanpro-section-head-wide" data-damc-animate="panel">
        <div><span class="juanpro-index">02</span><span class="juanpro-label">CAPÍTULOS DEL RECUERDO</span></div>
        <h2 data-damc-animate="heading">Una historia contada en cuatro momentos.</h2>
        <p>No todo recuerdo necesita una fecha exacta. A veces basta con saber qué significó cada etapa.</p>
      </header>

      <div class="juanpro-timeline-track" aria-label="Línea del tiempo del recuerdo">
        <article class="juanpro-timeline-card" data-damc-animate="panel">
          <span class="juanpro-timeline-dot" aria-hidden="true"></span>
          <small>CAPÍTULO I</small>
          <strong>Coincidir</strong>
          <p>El comienzo de una amistad que fue tomando forma en los días normales.</p>
        </article>

        <article class="juanpro-timeline-card" data-damc-animate="panel">
          <span class="juanpro-timeline-dot" aria-hidden="true"></span>
          <small>CAPÍTULO II</small>
          <strong>Compartir</strong>
          <p>Conversaciones, recreos, risas y momentos que después se vuelven importantes.</p>
        </article>

        <article class="juanpro-timeline-card" data-damc-animate="panel">
          <span class="juanpro-timeline-dot" aria-hidden="true"></span>
          <small>CAPÍTULO III</small>
          <strong>Despedirse</strong>
          <p>Cuando aparece la distancia y cada recuerdo empieza a tener otro significado.</p>
        </article>

        <article class="juanpro-timeline-card" data-damc-animate="panel">
          <span class="juanpro-timeline-dot" aria-hidden="true"></span>
          <small>CAPÍTULO IV</small>
          <strong>Recordar</strong>
          <p>Guardar lo vivido para que el paso del tiempo no borre lo que fue especial.</p>
        </article>
      </div>
    </div>
  </section>

<section class="juanpro-photo juanpro-section" id="foto" data-juanpro-section>
    <div class="container juanpro-photo-layout">
      <div class="juanpro-photo-copy" data-damc-animate="panel">
        <div><span class="juanpro-index">03</span><span class="juanpro-label">UNA FOTO · UN MOMENTO</span></div>
        <h2 data-damc-animate="heading">Una imagen puede guardar mucho más de lo que se ve.</h2>
        <p>Esta foto queda como una pieza central del recuerdo: un momento juntos que ahora también forma parte de la historia de esta página.</p>

        <div class="juanpro-stats">
          <div><strong>2</strong><span>amigos</span></div>
          <div><strong>1</strong><span>recuerdo especial</span></div>
          <div><strong>∞</strong><span>valor guardado</span></div>
        </div>
      </div>

      <figure class="juanpro-photo-card">
        <button type="button" class="juanpro-expand" data-juanpro-open-photo aria-label="Ampliar foto">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3H3v5M16 3h5v5M8 21H3v-5M16 21h5v-5"></path></svg>
        </button>
        <img src="<?php echo esc_url($memory_photo); ?>" width="1672" height="941" alt="Foto de Juan y Dante juntos" loading="lazy" decoding="async">
        <figcaption>
          <div class="juanpro-photo-caption-top">
            <span>JUAN + DANTE</span>
            <time datetime="2026-09-10">10 de septiembre de 2026</time>
          </div>
          <strong>Un recuerdo de amistad guardado en D.A.M.C Web.</strong>
        </figcaption>
      </figure>
    </div>
  </section>

  
  <section class="juanpro-instagram juanpro-section" id="instagram" data-juanpro-section>
    <div class="container juanpro-instagram-layout">
      <div class="juanpro-instagram-copy" data-damc-animate="panel">
        <div><span class="juanpro-index">04</span><span class="juanpro-label">PUBLICACIÓN OFICIAL DE INSTAGRAM</span></div>
        <h2 data-damc-animate="heading">Este recuerdo también quedó compartido.</h2>
        <p>La foto pasó de ser un momento guardado a formar parte de una publicación en Instagram. Aquí queda integrada como otro capítulo de la historia de Juan y Dante.</p>
        <div class="juanpro-instagram-meta">
          <div><small>FOTO</small><strong>10 de septiembre de 2026</strong></div>
          <div><small>PUBLICACIÓN</small><strong>Septiembre de 2026</strong></div>
          <div><small>ESTADO</small><strong>Compartido</strong></div>
        </div>
      </div>
      <div class="juanpro-instagram-real">
        <div class="juanpro-instagram-real-head">
          <div>
            <span>PUBLICACIÓN REAL</span>
            <strong>Instagram · D.A.M.C</strong>
          </div>
          <a href="https://www.instagram.com/p/Ddd_roQFcUE/" target="_blank" rel="noopener noreferrer">Abrir en Instagram ↗</a>
        </div>

        <div class="juanpro-instagram-embed-shell">
          <blockquote
            class="instagram-media"
            data-instgrm-captioned
            data-instgrm-permalink="https://www.instagram.com/p/Ddd_roQFcUE/"
            data-instgrm-version="14"
            style="background:#FFF; border:0; border-radius:12px; box-shadow:none; margin:0 auto; max-width:540px; min-width:326px; padding:0; width:100%;">
            <div class="juanpro-instagram-fallback">
              <p>Cargando publicación oficial de Instagram…</p>
              <a href="https://www.instagram.com/p/Ddd_roQFcUE/" target="_blank" rel="noopener noreferrer">Ver publicación en Instagram</a>
            </div>
          </blockquote>
        </div>

        <div class="juanpro-instagram-real-foot">
          <span>Foto: 10 de septiembre de 2026</span>
          <span>Publicación oficial de Instagram</span>
        </div>
      </div>
    </div>
  </section>

<section class="juanpro-letter juanpro-section" id="carta" data-juanpro-section>
    <div class="container juanpro-letter-layout">
      <div class="juanpro-letter-copy" data-damc-animate="panel">
        <div><span class="juanpro-index">05</span><span class="juanpro-label">LA CARTA</span></div>
        <h2 data-damc-animate="heading">Un mensaje que también merece quedarse.</h2>
        <p>La carta forma parte de este archivo privado. Aquí se conserva junto al contexto que la hace especial y a la historia que representa.</p>

        <div class="juanpro-letter-note">
          <span aria-hidden="true">✦</span>
          <div><strong>Documento original</strong><small>Guardado como parte del recuerdo de Juan.</small></div>
        </div>
      </div>

      <aside class="juanpro-document">
        <div class="juanpro-document-bar">
          <span><i aria-hidden="true"></i> CARTA ORIGINAL</span>
          <button type="button" data-juanpro-open-letter>Ampliar</button>
        </div>
        <div class="juanpro-document-paper">
          <img src="<?php echo esc_url($image); ?>" alt="Carta original de Juan para Dante" loading="lazy" decoding="async">
        </div>
        <div class="juanpro-document-meta">
          <div><small>Autor</small><strong>Juan</strong></div>
          <div><small>Destinatario</small><strong>Dante</strong></div>
          <div><small>Estado</small><strong>Conservado</strong></div>
        </div>
      </aside>
    </div>
  </section>

  <section class="juanpro-distance juanpro-section" id="distancia" data-juanpro-section>
    <div class="container">
      <div class="juanpro-distance-panel" data-damc-animate="panel">
        <div class="juanpro-distance-copy" data-damc-animate="panel">
          <div><span class="juanpro-index">06</span><span class="juanpro-label">DOS LUGARES · UN RECUERDO</span></div>
          <h2 data-damc-animate="heading">Chile fue el comienzo. Colombia es una nueva etapa.</h2>
          <p>Los lugares pueden cambiar; la historia compartida permanece. Esta página conecta esas dos etapas sin intentar reemplazar ninguna.</p>
        </div>

        <div class="juanpro-journey">
          <article>
            <span class="juanpro-flag juanpro-flag-cl" aria-hidden="true"></span>
            <div><small>CAPÍTULO 01</small><strong>Chile</strong><p>Donde comenzó este recuerdo.</p></div>
          </article>
          <div class="juanpro-journey-line" aria-hidden="true"><span></span><i>✈</i><span></span></div>
          <article>
            <span class="juanpro-flag juanpro-flag-co" aria-hidden="true"></span>
            <div><small>CAPÍTULO 02</small><strong>Colombia</strong><p>Nuevos caminos, misma amistad.</p></div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="juanpro-memory juanpro-section" id="recuerdo" data-juanpro-section>
    <div class="container">
      <div class="juanpro-memory-card" data-damc-animate="panel">
        <div class="juanpro-memory-copy" data-damc-animate="panel">
          <div><span class="juanpro-index">07</span><span class="juanpro-label">LO QUE QUEDA</span></div>
          <h2 data-damc-animate="heading">Los buenos recuerdos también forman parte del camino.</h2>
          <p>No hace falta estar en el mismo lugar para que una amistad siga teniendo valor. Esta sección guarda lo que hace especial este recuerdo.</p>
        </div>

        <div class="juanpro-memory-grid">
          <article>
            <span class="juanpro-memory-icon" aria-hidden="true">01</span>
            <small>AMISTAD</small>
            <strong>Momentos compartidos</strong>
            <p>Las conversaciones, las risas y los días que quedaron en la memoria.</p>
          </article>

          <article>
            <span class="juanpro-memory-icon" aria-hidden="true">02</span>
            <small>RECUERDO</small>
            <strong>Una historia guardada</strong>
            <p>Fotos, cartas y detalles reunidos en un solo espacio privado.</p>
          </article>

          <article>
            <span class="juanpro-memory-icon" aria-hidden="true">03</span>
            <small>DISTANCIA</small>
            <strong>La amistad continúa</strong>
            <p>Chile y Colombia pueden estar lejos, pero los buenos recuerdos siguen cerca.</p>
          </article>
        </div>
      </div>


      <div class="juanpro-archive-strip" aria-label="Índice del archivo">
        <div><span>01</span><strong>Historia</strong><small>Lo que comenzó</small></div>
        <div><span>02</span><strong>Capítulos</strong><small>Lo que cambió</small></div>
        <div><span>03</span><strong>Foto</strong><small>Lo que quedó</small></div>
        <div><span>04</span><strong>Instagram</strong><small>Lo que se compartió</small></div>
        <div><span>05</span><strong>Carta</strong><small>Lo que se dijo</small></div>
        <div><span>06</span><strong>Distancia</strong><small>Lo que continúa</small></div>
        <div><span>07</span><strong>Recuerdo</strong><small>Lo que importa</small></div>
      </div>

      <div class="juanpro-final">
        <div>
          <span>GUARDADO EN D.A.M.C WEB</span>
          <h2 data-damc-animate="heading">Gracias por caminar conmigo.</h2>
          <p>Hay personas que cambian de lugar, pero siguen teniendo un espacio en nuestros recuerdos.</p>
        </div>
        <div class="juanpro-signature"><small>Recuerdo de Juan</small><strong>D.A.M.C</strong></div>
      </div>
    </div>
  </section>

<div class="juanpro-lightbox" data-juanpro-lightbox hidden aria-hidden="true">
    <button type="button" class="juanpro-lightbox-backdrop" data-juanpro-close aria-label="Cerrar"></button>
    <div class="juanpro-lightbox-dialog" role="dialog" aria-modal="true" aria-label="Vista ampliada">
      <button type="button" class="juanpro-lightbox-close" data-juanpro-close aria-label="Cerrar">×</button>
      <img data-juanpro-lightbox-image src="" alt="">
    </div>
  </div>
</main>

<script>
(function(){
  var page=document.querySelector('[data-juanpro-page]');
  if(!page)return;

  var progress=document.querySelector('[data-juanpro-progress]');
  function updateProgress(){
    if(!progress)return;
    var doc=document.documentElement;
    var max=Math.max(1,doc.scrollHeight-window.innerHeight);
    var pct=Math.max(0,Math.min(100,(window.scrollY/max)*100));
    progress.style.width=pct+'%';
  }
  updateProgress();
  window.addEventListener('scroll',updateProgress,{passive:true});
  window.addEventListener('resize',updateProgress);

  var links=Array.prototype.slice.call(page.querySelectorAll('[data-juanpro-nav]'));
  var sections=Array.prototype.slice.call(page.querySelectorAll('[data-juanpro-section]'));
  if('IntersectionObserver' in window && links.length && sections.length){
    var navMap={};
    links.forEach(function(link){
      var id=(link.getAttribute('href')||'').replace('#','');
      if(id)navMap[id]=link;
    });
    var navObserver=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting){
          links.forEach(function(link){link.classList.remove('is-active');});
          if(navMap[entry.target.id])navMap[entry.target.id].classList.add('is-active');
        }
      });
    },{rootMargin:'-32% 0px -58% 0px',threshold:0});
    sections.forEach(function(section){navObserver.observe(section);});
  }

  if('IntersectionObserver' in window){
    var revealTargets=Array.prototype.slice.call(page.querySelectorAll('.juanpro-bento-card,.juanpro-photo-card,.juanpro-document,.juanpro-distance-panel,.juanpro-location-card,.juanpro-final'));
    revealTargets.forEach(function(el){el.classList.add('juanpro-reveal');});
    var revealObserver=new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting){
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    },{threshold:.12});
    revealTargets.forEach(function(el){revealObserver.observe(el);});
  }


  var cinemaButton=page.querySelector('[data-juanpro-cinema]');
  function setCinemaMode(enabled){
    document.documentElement.classList.toggle('juanpro-cinema-mode',enabled);
    if(cinemaButton){
      cinemaButton.setAttribute('aria-pressed',enabled?'true':'false');
      var label=cinemaButton.querySelector('span');
      if(label)label.textContent=enabled?'Salir del modo':'Modo inmersivo';
    }
  }
  if(cinemaButton){
    cinemaButton.addEventListener('click',function(){
      setCinemaMode(!document.documentElement.classList.contains('juanpro-cinema-mode'));
    });
  }

  var lightbox=page.querySelector('[data-juanpro-lightbox]');
  var lightboxImg=page.querySelector('[data-juanpro-lightbox-image]');
  function openLightbox(src,alt){
    if(!lightbox||!lightboxImg)return;
    lightboxImg.src=src;
    lightboxImg.alt=alt||'Vista ampliada';
    lightbox.hidden=false;
    lightbox.setAttribute('aria-hidden','false');
    document.documentElement.classList.add('juanpro-lightbox-open');
  }
  function closeLightbox(){
    if(!lightbox)return;
    lightbox.hidden=true;
    lightbox.setAttribute('aria-hidden','true');
    document.documentElement.classList.remove('juanpro-lightbox-open');
  }
  var photoButton=page.querySelector('[data-juanpro-open-photo]');
  if(photoButton){
    photoButton.addEventListener('click',function(){
      openLightbox(<?php echo wp_json_encode($memory_photo); ?>,'Foto de Juan y Dante juntos');
    });
  }
  var letterButton=page.querySelector('[data-juanpro-open-letter]');
  if(letterButton){
    letterButton.addEventListener('click',function(){
      openLightbox(<?php echo wp_json_encode($image); ?>,'Carta original de Juan para Dante');
    });
  }
  page.querySelectorAll('[data-juanpro-close]').forEach(function(button){button.addEventListener('click',closeLightbox);});
  document.addEventListener('keydown',function(event){if(event.key==='Escape'){closeLightbox();setCinemaMode(false);}});
})();
</script>
<script async src="https://www.instagram.com/embed.js"></script>
<?php get_footer(); ?>
