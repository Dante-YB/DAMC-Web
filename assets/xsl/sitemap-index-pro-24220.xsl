<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform" xmlns:sm="http://www.sitemaps.org/schemas/sitemap/0.9">
<xsl:output method="html" encoding="UTF-8" indent="yes"/>
<xsl:template match="/">
<html lang="es">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Mapa del sitio · __DAMC_SITE_NAME__</title>
<style type="text/css"><![CDATA[
:root {color-scheme:dark;--bg:#071123;--deep:#091936;--ink:#f1f6ff;--muted:#abbfd9;--line:rgba(194,217,255,.19);--glass:rgba(25,47,83,.57);--cyan:#75daf5;--gold:#ebc781;--accent:#91b8ff;}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;min-width:300px;background:radial-gradient(circle at 72% 6%,rgba(34,87,163,.23),transparent 34%),radial-gradient(circle at 1% 65%,rgba(40,136,169,.12),transparent 34%),linear-gradient(135deg,#061021,#0b1833 72%,#071324);font:400 16px/1.56 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:var(--ink);}
body::before{content:"";position:fixed;inset:0;pointer-events:none;z-index:-1;background-image:linear-gradient(rgba(190,215,255,.028) 1px,transparent 1px),linear-gradient(90deg,rgba(190,215,255,.028) 1px,transparent 1px);background-size:52px 52px;mask-image:linear-gradient(to bottom,black,transparent 85%)}
a{color:inherit;text-decoration:none}a:focus-visible,input:focus-visible{outline:3px solid #84e8fb;outline-offset:4px}a:hover{text-decoration:none}button,input{font:inherit}
.wrap{width:min(1150px,calc(100% - 38px));margin:0 auto}.topbar{border-bottom:1px solid rgba(175,206,255,.13);background:rgba(7,16,35,.6);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.topbar .wrap{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:17px 0}.identity{display:inline-flex;align-items:center;gap:11px;font-weight:800;letter-spacing:.018em}.logo{width:36px;height:36px;border-radius:13px;display:grid;place-items:center;background:linear-gradient(135deg,rgba(197,227,255,.35),rgba(74,123,191,.16));box-shadow:inset 0 1px rgba(255,255,255,.53),0 8px 25px rgba(0,0,0,.15);border:1px solid rgba(216,237,255,.34);font-size:21px}.navlinks{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.navlinks a{display:inline-flex;align-items:center;padding:9px 14px;border-radius:30px;border:1px solid rgba(202,224,252,.20);font-size:13px;font-weight:650;transition:background .2s,border .2s}.navlinks a:hover{background:rgba(117,218,245,.14);border-color:rgba(144,220,252,.45)}
.hero{position:relative;margin:42px 0 24px;padding:40px 44px 38px;overflow:hidden;border-radius:28px;border:1px solid rgba(210,232,255,.24);background:linear-gradient(115deg,rgba(28,57,98,.78),rgba(16,39,79,.78) 60%,rgba(13,45,82,.56));box-shadow:0 22px 75px rgba(0,0,0,.20),inset 0 1px rgba(255,255,255,.24);backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px)}.hero::before{content:"";pointer-events:none;position:absolute;width:320px;height:320px;right:-96px;top:-156px;border-radius:50%;border:60px solid rgba(120,204,245,.08);box-shadow:0 0 100px 45px rgba(66,123,249,.14)}.hero::after{content:"";height:2px;position:absolute;left:0;right:0;top:0;background:linear-gradient(90deg,transparent,var(--cyan),var(--gold),transparent);opacity:.86;transform-origin:left center;animation:shimmer 6s ease-in-out infinite}
.eyebrow{font-size:11px;font-weight:850;text-transform:uppercase;letter-spacing:.22em;color:#addbf6;display:flex;align-items:center;gap:10px}.eyebrow i{width:7px;height:7px;border-radius:50%;background:#8bf0ef;box-shadow:0 0 14px #77dbea;display:inline-block}h1{font-size:clamp(30px,4vw,47px);letter-spacing:-.045em;font-weight:850;line-height:1.14;margin:15px 0 12px;max-width:720px}h1 em{font-style:normal;background:linear-gradient(110deg,#e9f8ff,#8dd0ff 42%,#f2d098);-webkit-background-clip:text;background-clip:text;color:transparent}.hero p{color:#c1d1e6;max-width:650px;margin:0;font-size:15px}.hero-bottom{margin-top:28px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}.pill{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:750;padding:9px 13px;border:1px solid rgba(144,201,244,.26);background:rgba(12,35,68,.56);border-radius:50px;color:#d8e7fa}.pill::before{content:"";width:7px;height:7px;background:#7fe4c2;border-radius:50%;box-shadow:0 0 10px rgba(93,232,203,.4)}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;margin-bottom:24px}.stat{padding:20px 23px;border:1px solid var(--line);background:rgba(17,37,72,.60);border-radius:19px;box-shadow:inset 0 1px rgba(250,255,255,.075)}.stat .k{display:block;color:var(--muted);font-size:12px;font-weight:650;letter-spacing:.02em}.stat strong{display:block;font-size:29px;letter-spacing:-.025em;margin-top:5px}.stat small{font-size:12px;color:#8fc3e8}.section{border:1px solid rgba(190,216,249,.16);border-radius:24px;padding:28px;background:rgba(13,30,58,.60);box-shadow:inset 0 1px rgba(255,255,255,.06)}.section-heading{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:20px}.section-heading h2{font-size:21px;letter-spacing:-.025em;margin:0}.section-heading p{margin:4px 0 0;color:var(--muted);font-size:13px}.searchbox{min-width:280px;flex:0 1 340px;position:relative}.searchbox::before{content:"⌕";position:absolute;left:15px;top:7px;font-size:23px;opacity:.7;pointer-events:none}.searchbox input{display:block;width:100%;border:1px solid rgba(170,205,243,.24);background:rgba(5,17,38,.53);color:#fff;appearance:none;padding:12px 15px 12px 43px;border-radius:13px;outline:none;font-size:14px;transition:box-shadow .2s,border-color .2s}.searchbox input:focus{box-shadow:0 0 0 3px rgba(130,194,244,.15);border-color:#8ddcf7}.searchbox input::placeholder{color:#94a9c5}
.entries{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px}.entry{min-width:0;position:relative;display:block;padding:20px 21px 19px;border-radius:17px;border:1px solid rgba(184,215,255,.19);background:linear-gradient(145deg,rgba(34,57,92,.76),rgba(18,37,70,.7));box-shadow:inset 0 1px rgba(255,255,255,.11);transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease}.entry:hover{transform:translateY(-3px);border-color:rgba(128,213,250,.61);box-shadow:0 16px 35px rgba(0,0,0,.18),inset 0 1px rgba(255,255,255,.20)}.entry[hidden]{display:none!important}.entry-top{display:flex;align-items:center;justify-content:space-between;gap:9px}.entry-icon{display:grid;place-items:center;width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,rgba(107,180,240,.27),rgba(120,130,241,.13));border:1px solid rgba(161,217,248,.22);font-size:17px}.entry-link-icon{font-size:18px;color:#98dffc}.entry-title{font-size:16px;font-weight:760;letter-spacing:-.017em;margin:13px 0 3px;overflow-wrap:anywhere}.entry-url{font-size:12px;line-height:1.4;color:#b5c8e1;overflow-wrap:anywhere;word-break:break-word}.entry-meta{margin-top:18px;padding-top:13px;border-top:1px solid rgba(188,218,252,.13);font-size:11px;display:flex;gap:10px;justify-content:space-between;align-items:center;color:#c9d8ed}.entry-badge{border-radius:40px;background:rgba(99,190,226,.1);border:1px solid rgba(99,190,226,.22);padding:3px 8px;color:#a8e7f3;font-weight:750}.empty{display:none;text-align:center;color:var(--muted);padding:30px 10px;margin:0}.empty.show{display:block}.footer{padding:24px 0 40px;text-align:center;font-size:12px;color:#99afcb}.footer a{color:#b7e8f2;text-decoration:underline;text-underline-offset:3px}.screen-reader-text{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
@keyframes shimmer{0%,100%{opacity:.48;filter:brightness(.8)}50%{opacity:1;filter:brightness(1.3)}}
@media(max-width:760px){.wrap{width:min(100% - 22px,600px)}.topbar .wrap{padding:12px 0}.identity{font-size:13px}.navlinks a{padding:8px 10px;font-size:12px}.hero{padding:28px 22px;margin-top:19px;border-radius:22px}.hero-bottom{margin-top:22px}.stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.stat{padding:15px 16px}.stat:last-child{grid-column:1/-1}.stat strong{font-size:25px}.section{padding:19px 15px}.section-heading{align-items:stretch}.searchbox{flex-basis:100%;min-width:0}.entries{grid-template-columns:1fr}.entry{padding:17px}.footer{font-size:11px}}
@media(max-width:380px){.topbar .wrap{align-items:flex-start}.navlinks{justify-content:flex-end}.navlinks a{padding:7px 9px}.stats{gap:8px}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
]]></style>
</head>
<body>
<header class="topbar"><div class="wrap"><a class="identity" href="__DAMC_SITE_URL__"><span class="logo">D</span><span>__DAMC_SITE_NAME__</span></a><nav class="navlinks" aria-label="Navegación"><a href="__DAMC_SITE_URL__">Inicio</a><a href="__DAMC_SITE_URL__mapa-del-sitio/">Mapa visual</a></nav></div></header>
<main class="wrap" id="main">
<section class="hero"><span class="eyebrow"><i></i> D.A.M.C · ORGANIZACIÓN DIGITAL</span><h1>Mapa del sitio<br/><em>Edición Premium.</em></h1><p>Explora los índices que WordPress genera para organizar el contenido público y facilitar su descubrimiento.</p><div class="hero-bottom"><span class="pill">XML nativo · compatible con buscadores</span><a class="pill" href="__DAMC_SITE_URL__">Volver al sitio ↗</a></div></section>
<section class="stats" aria-label="Resumen"><div class="stat"><span class="k">Índices publicados</span><strong><xsl:value-of select="count(sm:sitemapindex/sm:sitemap)"/></strong><small>Sincronizado con WordPress</small></div><div class="stat"><span class="k">Formato</span><strong>XML</strong><small>Protocolo estándar</small></div><div class="stat"><span class="k">Presentación</span><strong>Pro</strong><small>Sin alterar el XML</small></div></section>
<section class="section" aria-labelledby="listing"><div class="section-heading"><div><h2 id="listing">Índices disponibles</h2><p>El contenido del XML se actualiza automáticamente desde WordPress. <span id="damc-match-count" aria-live="polite"></span></p></div><div class="searchbox"><label class="screen-reader-text" for="damc-sitemap-search">Buscar enlaces</label><input id="damc-sitemap-search" type="search" placeholder="Buscar enlaces o categorías..." autocomplete="off"/></div></div>
<div class="entries" id="damc-list"><xsl:for-each select="sm:sitemapindex/sm:sitemap">
<a class="entry" href="{sm:loc}">
 <div class="entry-top"><span class="entry-icon" aria-hidden="true">▤</span><span class="entry-link-icon" aria-hidden="true">↗</span></div>
 <div class="entry-title"><xsl:choose>
  <xsl:when test="contains(sm:loc,'wp-sitemap-posts-page-')">Páginas</xsl:when>
  <xsl:when test="contains(sm:loc,'wp-sitemap-posts-post-')">Artículos y noticias</xsl:when>
  <xsl:when test="contains(sm:loc,'wp-sitemap-posts-')">Otros contenidos</xsl:when>
  <xsl:when test="contains(sm:loc,'wp-sitemap-taxonomies-')">Categorías y etiquetas</xsl:when>
  <xsl:when test="contains(sm:loc,'wp-sitemap-users-')">Autores</xsl:when>
  <xsl:otherwise>Índice XML</xsl:otherwise>
 </xsl:choose></div>
 <div class="entry-url"><xsl:value-of select="sm:loc"/></div>
 <div class="entry-meta"><span class="entry-badge">Abrir índice</span><span><xsl:choose><xsl:when test="normalize-space(sm:lastmod)!=''">Actualizado: <xsl:value-of select="substring(sm:lastmod,1,10)"/></xsl:when><xsl:otherwise>XML nativo</xsl:otherwise></xsl:choose></span></div>
</a>
</xsl:for-each></div>
<p class="empty" id="damc-no-results" role="status">Sin coincidencias. Prueba con otra palabra.</p>
</section>
<footer class="footer">Vista visual de sitemap · Los datos XML originales permanecen intactos. <a href="__DAMC_SITE_URL__">__DAMC_SITE_NAME__</a></footer>
</main>
<script type="text/javascript"><![CDATA[(function(){
  'use strict';
  var field=document.getElementById('damc-sitemap-search');
  var items=document.querySelectorAll('.entry');
  var label=document.getElementById('damc-match-count');
  var empty=document.getElementById('damc-no-results');
  if(!field){return;}
  function filter(){
    var q=field.value.trim().toLocaleLowerCase();
    var visible=0;
    for(var i=0;i<items.length;i++){
      var show=!q||items[i].textContent.toLocaleLowerCase().indexOf(q)!==-1;
      items[i].hidden=!show;
      if(show){visible++;}
    }
    if(label){label.textContent=visible+' resultados';}
    if(empty){empty.classList.toggle('show',visible===0);}
  }
  field.addEventListener('input',filter);
  document.addEventListener('keydown',function(e){
    if(e.key==='/' && !e.ctrlKey && !e.metaKey && !e.altKey && !e.shiftKey && !/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName) && !document.activeElement.isContentEditable){e.preventDefault();field.focus();}
    if(e.key==='Escape' && document.activeElement===field){field.value='';filter();field.blur();}
  });
  filter();
}());]]></script>
</body>
</html>
</xsl:template>
</xsl:stylesheet>
