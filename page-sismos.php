<?php
if (!defined('ABSPATH')) exit;
get_header();
?>
<main class="seismo-page" data-seismo-page>
  <header class="seismo-topbar">
    <div class="seismo-shell seismo-topbar-inner">
      <a class="seismo-brand" href="<?php echo esc_url(home_url('/sismos/')); ?>">
        <span class="seismo-brand-wave" aria-hidden="true">⌁</span>
        <span><strong>D.A.M.C</strong><b>SISMOS CHILE</b></span>
      </a>
      <nav class="seismo-nav" aria-label="Sismos Chile">
        <a href="#inicio" class="is-active">Inicio</a>
        <a href="#mapa">Mapa</a>
        <a href="#recientes">Sismos</a>
        <a href="#fuente">Fuente</a>
      </nav>
      <div class="seismo-top-status"><i></i><span>CSN en línea</span><small>Tiempo real</small></div>
    </div>
  </header>

  <section class="seismo-dashboard" id="inicio">
    <div class="seismo-shell">
      <div class="seismo-dashboard-grid">
        <section class="seismo-left">
          <div class="seismo-intro">
            <span class="seismo-eyebrow">NUESTRO TERRITORIO · SIEMPRE VIGILADO</span>
            <h1 data-damc-animate="heading">Sismos en<br><em>tiempo real</em></h1>
            <p>Monitoreo de eventos sísmicos publicados por el Centro Sismológico Nacional de Chile.</p>
            <div class="seismo-feature-row">
              <span><i>⚡</i>Datos en tiempo real</span>
              <span><i>◉</i>Fuente oficial CSN</span>
              <span><i>▥</i>Solo Chile</span>
            </div>
          </div>

          <article class="seismo-card seismo-latest-card" data-damc-animate="panel">
            <div class="seismo-card-head" data-damc-animate="panel">
              <div class="seismo-icon-circle is-red">⌁</div>
              <div><strong>Último sismo</strong><small data-seismo-latest-ago>Esperando datos…</small></div>
              <span class="seismo-live-chip"><i></i>EN VIVO</span>
            </div>
            <div class="seismo-latest-values">
              <div><small>Magnitud</small><strong data-seismo-latest-mag>—</strong></div>
              <div><small>Profundidad</small><strong data-seismo-latest-depth>—</strong></div>
            </div>
            <div class="seismo-location"><span>●</span><div><small>Ubicación</small><strong data-seismo-latest-place>Esperando información del CSN</strong><em data-seismo-latest-region>Región: —</em></div></div>
            <a class="seismo-row-link" data-seismo-latest-link href="https://www.sismologia.cl/" target="_blank" rel="noopener noreferrer">Ver detalle completo <span>›</span></a>
          </article>

          <article class="seismo-card seismo-auto-card" data-damc-animate="panel">
            <div class="seismo-icon-circle is-green">↻</div>
            <div><strong>Actualización automática</strong><p>Los datos se consultan al Centro Sismológico Nacional cada 60 segundos.</p></div>
            <span class="seismo-active-chip">ACTIVADA</span>
          </article>
        </section>

        <section class="seismo-map-card seismo-real-map-card" id="mapa">
          <div class="seismo-map-head">
            <div><span>Mapa sísmico real de Chile</span><small>Regiones geográficas reales · eventos publicados por el Centro Sismológico Nacional</small></div>
            <div><b data-seismo-map-count>0 EVENTOS</b><button type="button" data-seismo-refresh aria-label="Actualizar sismos">↻</button></div>
          </div>

          <div class="seismo-map-toolbar">
            <div class="seismo-zone-controls" role="group" aria-label="Zoom por zona de Chile">
              <button type="button" class="is-active" data-seismo-zone="all">Todo Chile</button>
              <button type="button" data-seismo-zone="norte">Norte</button>
              <button type="button" data-seismo-zone="centro">Centro</button>
              <button type="button" data-seismo-zone="sur">Sur</button>
              <button type="button" data-seismo-zone="austral">Austral</button>
            </div>
            <div class="seismo-map-toolbar-actions">
              <button type="button" class="seismo-focus-btn" data-seismo-focus-strongest><span>◎</span> Enfocar más fuerte</button>
              <small class="seismo-map-toolbar-note"><i></i> Mapa interactivo · actualización automática</small>
            </div>
          </div>

          <div class="seismo-map-alert" data-seismo-alert hidden>
            <span class="seismo-map-alert-icon" aria-hidden="true">!</span>
            <div><strong>ALERTA VISUAL · SISMO M5+</strong><span data-seismo-alert-text>Se detectó un evento fuerte.</span></div>
            <a href="#recientes">Ver evento ↓</a>
          </div>

          <div class="seismo-leaflet-shell">
            <div id="seismoChileMap" class="seismo-leaflet-map" data-seismo-map aria-label="Mapa real de Chile con regiones y sismos"></div>
            <div class="seismo-map-loading" data-seismo-map-loading><i></i><span>Cargando mapa de Chile…</span></div>
            <div class="seismo-map-source-badge"><i></i><span>Mapa real · regiones de Chile</span></div>
          </div>

          <div class="seismo-map-legend">
            <span><i class="low"></i><b>Leve</b>M &lt; 3</span>
            <span><i class="mid"></i><b>Moderado</b>M 3–4.9</span>
            <span><i class="high"></i><b>Fuerte</b>M ≥ 5</span>
            <small>● tamaño = magnitud</small>
          </div>

          <div class="seismo-region-board">
            <div class="seismo-region-board-head">
              <div><strong>16 regiones de Chile</strong><small>Límites geográficos mostrados directamente sobre el mapa.</small></div>
              <span data-seismo-region-total>0 con actividad</span>
            </div>
            <div class="seismo-region-list" data-seismo-region-list>
              <div class="seismo-region-loading">Cargando regiones reales…</div>
            </div>
          </div>
        </section>

        <aside class="seismo-right">
          <article class="seismo-card seismo-focus-card" data-seismo-focus-card data-damc-animate="panel">
            <div class="seismo-focus-head">
              <div><span class="seismo-focus-kicker">EVENTO EN FOCO</span><strong data-seismo-focus-title>Último sismo</strong></div>
              <span class="seismo-focus-live"><i></i>CSN</span>
            </div>
            <div class="seismo-focus-main">
              <div class="seismo-focus-mag"><small>MAG</small><strong data-seismo-focus-mag>—</strong></div>
              <div class="seismo-focus-copy" data-damc-animate="panel"><strong data-seismo-focus-place>Esperando datos reales…</strong><span data-seismo-focus-region>Región: —</span></div>
            </div>
            <div class="seismo-focus-stats">
              <div><small>Profundidad</small><strong data-seismo-focus-depth>—</strong></div>
              <div><small>Hora Chile</small><strong data-seismo-focus-time>—</strong></div>
            </div>
            <a class="seismo-row-link" data-seismo-focus-link href="https://www.sismologia.cl/" target="_blank" rel="noopener noreferrer">Abrir ficha del evento <span>↗</span></a>
          </article>

          <article class="seismo-card seismo-source-card" id="fuente" data-damc-animate="panel">
            <div class="seismo-source-head"><span class="seismo-source-icon">CL</span><div><small>FUENTE OFICIAL</small><strong>Centro Sismológico Nacional</strong><p>Universidad de Chile</p></div><b>CSN</b></div>
            <a class="seismo-row-link" href="https://www.sismologia.cl/" target="_blank" rel="noopener noreferrer">Más información sobre el CSN <span>›</span></a>
          </article>

          <article class="seismo-card seismo-count-card" data-damc-animate="panel">
            <div class="seismo-card-head" data-damc-animate="panel"><div class="seismo-icon-circle is-blue">▥</div><div><strong>Sismos en 24 horas</strong><small>Datos publicados por el CSN</small></div><span class="seismo-count-chip" data-seismo-total-chip>0 EVENTOS</span></div>
            <div class="seismo-count-grid">
              <div><strong class="is-blue" data-seismo-count-low>0</strong><span>Leves</span><small>M &lt; 3</small></div>
              <div><strong class="is-yellow" data-seismo-count-mid>0</strong><span>Moderados</span><small>M 3–4.9</small></div>
              <div><strong class="is-red" data-seismo-count-high>0</strong><span>Fuertes</span><small>M ≥ 5</small></div>
            </div>
          </article>

          <article class="seismo-card seismo-safety-card" data-damc-animate="panel">
            <div class="seismo-card-head" data-damc-animate="panel"><div class="seismo-icon-circle is-blue">◈</div><div><strong>¿Sentiste un sismo?</strong><small>Revisa la información oficial antes de compartir datos.</small></div></div>
            <a class="seismo-row-link" href="https://www.sismologia.cl/" target="_blank" rel="noopener noreferrer">Consultar información oficial <span>↗</span></a>
          </article>

          <article class="seismo-card seismo-status-card" data-damc-animate="panel">
            <div class="seismo-status-kicker">ESTADO DE CONEXIÓN</div>
            <div class="seismo-connection" data-seismo-status><i></i><strong>Conectando al CSN…</strong></div>
            <div class="seismo-status-times">
              <span><small>Última consulta</small><b data-seismo-updated>—</b></span>
              <span><small>Próxima actualización</small><b data-seismo-next-refresh>60 s</b></span>
            </div>
          </article>
        </aside>
      </div>

      <section class="seismo-recent-card" id="recientes" data-damc-animate="panel">
        <div class="seismo-recent-head"><div><span class="seismo-icon-circle is-blue">☷</span><strong>Sismos recientes en Chile</strong></div><a href="https://www.sismologia.cl/" target="_blank" rel="noopener noreferrer">Ver todos en CSN →</a></div>
        <div class="seismo-table-wrap">
          <table class="seismo-table">
            <thead><tr><th>Fecha y hora (CL)</th><th>Magnitud</th><th>Profundidad</th><th>Ubicación</th><th>Región</th><th>Tipo</th><th></th></tr></thead>
            <tbody data-seismo-table><tr><td colspan="7"><div class="seismo-table-loading"><i></i>Cargando datos reales del CSN…</div></td></tr></tbody>
          </table>
        </div>
      </section>
    </div>
  </section>

  <footer class="seismo-footer">
    <div class="seismo-shell"><span>D.A.M.C · SISMOS CHILE</span><small>Monitoreo con datos publicados por el Centro Sismológico Nacional (CSN) · Universidad de Chile.</small><a href="https://www.sismologia.cl/" target="_blank" rel="noopener noreferrer">Sismologia.cl ↗</a></div>
  </footer>
</main>

<script>
(function(){
  'use strict';
  var page=document.querySelector('[data-seismo-page]');
  if(!page)return;

  var FEED=<?php echo wp_json_encode(rest_url('damc/v1/sismos')); ?>;
  var REGIONS_FEED=<?php echo wp_json_encode(rest_url('damc/v1/chile-regions')); ?>;
  var refreshBtn=page.querySelector('[data-seismo-refresh]');
  var status=page.querySelector('[data-seismo-status]');
  var updated=page.querySelector('[data-seismo-updated]');
  var table=page.querySelector('[data-seismo-table]');
  var mapCount=page.querySelector('[data-seismo-map-count]');
  var mapLoading=page.querySelector('[data-seismo-map-loading]');
  var mapLoadingText=mapLoading?mapLoading.querySelector('span'):null;
  var regionList=page.querySelector('[data-seismo-region-list]');
  var regionTotal=page.querySelector('[data-seismo-region-total]');
  var alertBox=page.querySelector('[data-seismo-alert]');
  var alertText=page.querySelector('[data-seismo-alert-text]');
  var zoneButtons=Array.prototype.slice.call(page.querySelectorAll('[data-seismo-zone]'));
  var focusStrongestBtn=page.querySelector('[data-seismo-focus-strongest]');
  var nextRefreshEl=page.querySelector('[data-seismo-next-refresh]');
  var focusedEvent=null;
  var focusedMarker=null;
  var nextRefreshAt=Date.now()+60000;

  var events=[];
  var regionFeatures=[];
  var busy=false;
  var map=null;
  var regionLayer=null;
  var quakeLayer=null;
  var currentZone='all';

  var ZONES={
    all:{label:'Todo Chile',bounds:[[-56.7,-76.9],[-17.2,-65.0]]},
    norte:{label:'Norte',bounds:[[-29.1,-76.4],[-17.2,-66.0]]},
    centro:{label:'Centro',bounds:[[-38.5,-75.9],[-28.5,-68.0]]},
    sur:{label:'Sur',bounds:[[-45.2,-75.8],[-36.0,-69.5]]},
    austral:{label:'Austral',bounds:[[-56.7,-76.9],[-43.0,-66.5]]}
  };

  function esc(v){return String(v==null?'':v).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot',"'":'&#039;'}[c];});}
  function mag(e){var v=Number(e&&e.magnitude);return Number.isFinite(v)?v:0;}
  function depth(e){var v=Number(e&&e.depth);return Number.isFinite(v)?v:0;}
  function cls(m){return m>=5?'high':(m>=3?'mid':'low');}
  function coords(e){var lat=Number(e&&e.latitude),lon=Number(e&&e.longitude);return Number.isFinite(lat)&&Number.isFinite(lon)?[lat,lon]:null;}
  function timeAgo(local){if(!local)return '—';try{var d=new Date(local.replace(' ','T')+'-03:00'),s=Math.max(0,Math.floor((Date.now()-d.getTime())/1000));if(s<60)return 'Hace '+s+' segundos';if(s<3600)return 'Hace '+Math.floor(s/60)+' minutos';if(s<86400)return 'Hace '+Math.floor(s/3600)+' horas';return 'Hace '+Math.floor(s/86400)+' días';}catch(e){return local;}}
  function setStatus(text,state){if(!status)return;status.classList.remove('is-live','is-loading','is-error');if(state)status.classList.add(state);var strong=status.querySelector('strong');if(strong)strong.textContent=text;}
  function regionName(feature){var p=feature&&feature.properties||{};return p.Region||p.NOM_REG||p.region||p.name||'Región de Chile';}

  function pointInRing(lon,lat,ring){
    var inside=false;
    for(var i=0,j=ring.length-1;i<ring.length;j=i++){
      var xi=Number(ring[i][0]),yi=Number(ring[i][1]),xj=Number(ring[j][0]),yj=Number(ring[j][1]);
      var hit=((yi>lat)!==(yj>lat))&&(lon<(xj-xi)*(lat-yi)/((yj-yi)||1e-12)+xi);
      if(hit)inside=!inside;
    }
    return inside;
  }
  function pointInPolygon(lon,lat,poly){
    if(!poly||!poly.length||!pointInRing(lon,lat,poly[0]))return false;
    for(var i=1;i<poly.length;i++)if(pointInRing(lon,lat,poly[i]))return false;
    return true;
  }
  function pointInGeometry(lon,lat,geometry){
    if(!geometry)return false;
    if(geometry.type==='Polygon')return pointInPolygon(lon,lat,geometry.coordinates);
    if(geometry.type==='MultiPolygon')return geometry.coordinates.some(function(poly){return pointInPolygon(lon,lat,poly);});
    return false;
  }
  function regionForEvent(e){
    var c=coords(e);if(!c||!regionFeatures.length)return '';
    var lat=c[0],lon=c[1];
    for(var i=0;i<regionFeatures.length;i++)if(pointInGeometry(lon,lat,regionFeatures[i].geometry))return regionName(regionFeatures[i]);
    return 'Zona marítima de Chile';
  }

  function zoneForLat(lat){if(lat>=-28.8)return 'norte';if(lat>=-37.2)return 'centro';if(lat>=-44.0)return 'sur';return 'austral';}
  function eventsForZone(list){if(currentZone==='all')return list;return list.filter(function(e){var c=coords(e);return c&&zoneForLat(c[0])===currentZone;});}

  function initMap(){
    if(map||typeof L==='undefined')return;
    map=L.map('seismoChileMap',{zoomControl:false,minZoom:3,maxZoom:12,attributionControl:true,preferCanvas:true});
    L.control.zoom({position:'topright'}).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
      maxZoom:19,
      attribution:'&copy; OpenStreetMap contributors'
    }).addTo(map);
    quakeLayer=L.layerGroup().addTo(map);
    map.fitBounds(ZONES.all.bounds,{padding:[12,12]});
  }

  function regionStyle(){return {color:'#58b7ff',weight:1.2,opacity:.82,fillColor:'#0b5fa7',fillOpacity:.08};}
  function renderRegionsLayer(data){
    if(typeof L==='undefined'||!map)return;
    if(regionLayer)regionLayer.remove();
    regionFeatures=Array.isArray(data&&data.features)?data.features:[];
    regionLayer=L.geoJSON(data,{
      style:regionStyle,
      onEachFeature:function(feature,layer){
        layer.bindTooltip(regionName(feature),{sticky:true,className:'seismo-region-tooltip'});
        layer.on({
          mouseover:function(ev){ev.target.setStyle({weight:2.2,fillOpacity:.18,color:'#a5dcff'});},
          mouseout:function(ev){if(regionLayer)regionLayer.resetStyle(ev.target);},
          click:function(ev){map.fitBounds(ev.target.getBounds(),{padding:[28,28],maxZoom:7});}
        });
      }
    }).addTo(map);
    regionLayer.bringToBack();
    renderRegionBoard();
    renderTable();
    renderLatest();
  }

  function markerRadius(m){return Math.max(6,Math.min(16,5+m*1.8));}
  function markerStyle(m){
    if(m>=5)return {color:'#ff9aac',fillColor:'#ff5571',fillOpacity:.96,weight:3,radius:markerRadius(m),className:'seismo-leaflet-quake is-high'};
    if(m>=3)return {color:'#ffe1a0',fillColor:'#ffc247',fillOpacity:.95,weight:3,radius:markerRadius(m),className:'seismo-leaflet-quake is-mid'};
    return {color:'#8bd3ff',fillColor:'#46b8ff',fillOpacity:.95,weight:3,radius:markerRadius(m),className:'seismo-leaflet-quake is-low'};
  }
  function renderQuakes(){
    if(!map||!quakeLayer)return;
    quakeLayer.clearLayers();
    var visible=eventsForZone(events).filter(function(e){return !!coords(e);}).slice(0,60);
    if(mapCount)mapCount.textContent=visible.length+' EVENTOS'+(currentZone!=='all'?' · '+ZONES[currentZone].label.toUpperCase():'');
    visible.forEach(function(e){
      var c=coords(e),m=mag(e),region=regionForEvent(e),style=markerStyle(m);
      var marker=L.circleMarker(c,style);
      marker.bindPopup('<div class="seismo-quake-popup"><b>M '+m.toFixed(1)+'</b><strong>'+esc(e.place||'Chile')+'</strong><span>'+esc(region)+'</span><small>'+Math.round(depth(e))+' km · '+esc(e.local_time||'—')+'</small></div>');
      marker.on('click',function(){renderFocusedEvent(e,'Evento seleccionado');});
      marker.addTo(quakeLayer);
    });
    if(mapLoading)mapLoading.hidden=true;
  }

  function updateZoneButtons(){zoneButtons.forEach(function(btn){var on=(btn.getAttribute('data-seismo-zone')||'all')===currentZone;btn.classList.toggle('is-active',on);btn.setAttribute('aria-pressed',on?'true':'false');});}
  function zoomZone(zone){currentZone=ZONE_LABEL(zone);updateZoneButtons();if(map)map.fitBounds(ZONES[currentZone].bounds,{padding:[18,18],maxZoom:6});renderQuakes();renderRegionBoard();}
  function ZONE_LABEL(zone){return ZONES[zone]?zone:'all';}

  function renderFocusedEvent(e,title){
    if(!e)return;
    focusedEvent=e;
    var q=function(s){return page.querySelector(s)},m=mag(e),region=regionForEvent(e);
    if(q('[data-seismo-focus-title]'))q('[data-seismo-focus-title]').textContent=title||'Evento seleccionado';
    if(q('[data-seismo-focus-mag]'))q('[data-seismo-focus-mag]').textContent=m.toFixed(1);
    if(q('[data-seismo-focus-place]'))q('[data-seismo-focus-place]').textContent=e.place||'Chile';
    if(q('[data-seismo-focus-region]'))q('[data-seismo-focus-region]').textContent='Región: '+region;
    if(q('[data-seismo-focus-depth]'))q('[data-seismo-focus-depth]').textContent=Math.round(depth(e))+' km';
    if(q('[data-seismo-focus-time]'))q('[data-seismo-focus-time]').textContent=e.local_time||'—';
    var link=q('[data-seismo-focus-link]');if(link)link.href=e.url||'https://www.sismologia.cl/';
    var card=q('[data-seismo-focus-card]');if(card){card.classList.toggle('is-strong',m>=5);card.classList.toggle('is-medium',m>=3&&m<5);}
  }
  function focusEventOnMap(e,title){
    if(!e)return;renderFocusedEvent(e,title);
    var c=coords(e);if(map&&c)map.setView(c,Math.max(map.getZoom(),7),{animate:true});
  }
  function strongestEvent(){
    if(!events.length)return null;
    return events.slice().sort(function(a,b){return mag(b)-mag(a);})[0];
  }
  function updateRefreshCountdown(){
    if(!nextRefreshEl)return;
    var seconds=Math.max(0,Math.ceil((nextRefreshAt-Date.now())/1000));
    nextRefreshEl.textContent=seconds+' s';
  }

  function updateSummary(){
    var low=0,mid=0,high=0;events.forEach(function(e){var m=mag(e);if(m>=5)high++;else if(m>=3)mid++;else low++;});
    var q=function(s){return page.querySelector(s)};
    if(q('[data-seismo-count-low]'))q('[data-seismo-count-low]').textContent=low;
    if(q('[data-seismo-count-mid]'))q('[data-seismo-count-mid]').textContent=mid;
    if(q('[data-seismo-count-high]'))q('[data-seismo-count-high]').textContent=high;
    if(q('[data-seismo-total-chip]'))q('[data-seismo-total-chip]').textContent=events.length+' EVENTOS';
  }
  function renderLatest(){
    var q=function(s){return page.querySelector(s)},latest=events[0];if(!latest)return;
    if(q('[data-seismo-latest-mag]'))q('[data-seismo-latest-mag]').textContent=mag(latest).toFixed(1);
    if(q('[data-seismo-latest-depth]'))q('[data-seismo-latest-depth]').textContent=Math.round(depth(latest))+' km';
    if(q('[data-seismo-latest-place]'))q('[data-seismo-latest-place]').textContent=latest.place||'Chile';
    if(q('[data-seismo-latest-region]'))q('[data-seismo-latest-region]').textContent='Región: '+regionForEvent(latest);
    if(q('[data-seismo-latest-ago]'))q('[data-seismo-latest-ago]').textContent=timeAgo(latest.local_time);
    var link=q('[data-seismo-latest-link]');if(link)link.href=latest.url||'https://www.sismologia.cl/';
    if(!focusedEvent)renderFocusedEvent(latest,'Último sismo');
  }
  function renderAlert(){
    var strong=events.filter(function(e){return mag(e)>=5;}).sort(function(a,b){return mag(b)-mag(a);});
    var has=strong.length>0;
    if(alertBox)alertBox.hidden=!has;
    var card=page.querySelector('.seismo-real-map-card');if(card)card.classList.toggle('has-alert',has);
    if(has&&alertText){var top=strong[0];alertText.textContent='M '+mag(top).toFixed(1)+' · '+(top.place||'Chile')+' · '+regionForEvent(top);}
  }
  function renderRegionBoard(){
    if(!regionList)return;
    if(!regionFeatures.length){regionList.innerHTML='<div class="seismo-region-loading">Regiones no disponibles temporalmente.</div>';return;}
    var stats=regionFeatures.map(function(feature){
      var name=regionName(feature),count=0,max=0;
      events.forEach(function(e){if(regionForEvent(e)===name){count++;max=Math.max(max,mag(e));}});
      return {name:name,count:count,max:max};
    }).sort(function(a,b){return a.name.localeCompare(b.name,'es');});
    if(regionTotal)regionTotal.textContent=stats.filter(function(s){return s.count>0;}).length+' con actividad';
    regionList.innerHTML=stats.map(function(s){return '<article class="seismo-region-pill'+(s.count?' is-active':'')+'"><strong>'+esc(s.name.replace(/^Región de /,'').replace(/^Región del /,''))+'</strong><span>'+s.count+' evento'+(s.count===1?'':'s')+'</span><small>'+(s.max?('M máx '+s.max.toFixed(1)):'Sin eventos continentales')+'</small></article>';}).join('');
  }
  function renderTable(){
    if(!table)return;
    if(!events.length){table.innerHTML='<tr><td colspan="7"><div class="seismo-empty">No hay eventos disponibles en este momento.</div></td></tr>';return;}
    table.innerHTML=events.slice(0,10).map(function(e,i){var m=mag(e),c=cls(m);return '<tr class="seismo-event-row" data-seismo-event-index="'+i+'"><td>'+esc(e.local_time||'—')+'</td><td><span class="seismo-mag-dot '+c+'"></span><b>'+m.toFixed(1)+'</b></td><td>'+Math.round(depth(e))+' km</td><td>'+esc(e.place||'Chile')+'</td><td>'+esc(regionForEvent(e))+'</td><td>'+esc(e.magnitude_type||'—')+'</td><td><button type="button" class="seismo-row-focus" aria-label="Enfocar evento">◎</button><a href="'+esc(e.url||'https://www.sismologia.cl/')+'" target="_blank" rel="noopener noreferrer" aria-label="Abrir ficha oficial">↗</a></td></tr>';}).join('');
  }

  async function loadRegions(){
    initMap();
    try{
      var r=await fetch(REGIONS_FEED+'?v=1',{cache:'force-cache',headers:{Accept:'application/json'}});
      var data=await r.json();
      if(!r.ok||!data||data.type!=='FeatureCollection')throw new Error('Regiones no disponibles');
      renderRegionsLayer(data);
      renderQuakes();
    }catch(err){
      console.error('D.A.M.C regiones:',err);
      if(regionList)regionList.innerHTML='<div class="seismo-region-loading is-error">No se pudieron cargar los límites regionales. El mapa base sigue disponible.</div>';
      if(mapLoadingText)mapLoadingText.textContent='Mapa base cargado · límites regionales no disponibles';
      if(mapLoading)mapLoading.hidden=true;
    }
  }

  async function loadEvents(){
    if(busy)return;busy=true;setStatus('Consultando al CSN…','is-loading');if(refreshBtn)refreshBtn.disabled=true;
    try{
      var sep=FEED.indexOf('?')===-1?'?':'&';
      var r=await fetch(FEED+sep+'refresh=1&_='+Date.now(),{cache:'no-store',headers:{Accept:'application/json'}});
      var data=await r.json();
      if(!r.ok||!data||data.ok!==true)throw new Error((data&&data.message)||'No disponible');
      events=Array.isArray(data.events)?data.events:[];
      updateSummary();renderLatest();renderAlert();renderQuakes();renderRegionBoard();renderTable();
      setStatus('CSN conectado · datos reales','is-live');if(updated)updated.textContent=data.fetched_at_local||'Ahora';nextRefreshAt=Date.now()+60000;updateRefreshCountdown();
    }catch(err){
      console.error('D.A.M.C Sismos:',err);setStatus('CSN no disponible','is-error');
      if(table&&!events.length)table.innerHTML='<tr><td colspan="7"><div class="seismo-empty is-error">No se pudo consultar el CSN. No se muestran datos inventados.</div></td></tr>';
    }finally{busy=false;if(refreshBtn)refreshBtn.disabled=false;}
  }

  zoneButtons.forEach(function(btn){btn.addEventListener('click',function(){zoomZone(this.getAttribute('data-seismo-zone')||'all');});});
  if(refreshBtn)refreshBtn.addEventListener('click',loadEvents);
  if(focusStrongestBtn)focusStrongestBtn.addEventListener('click',function(){var e=strongestEvent();if(e)focusEventOnMap(e,mag(e)>=5?'Evento M5+ en foco':'Sismo más fuerte');});
  if(table)table.addEventListener('click',function(ev){
    var row=ev.target.closest('[data-seismo-event-index]');if(!row)return;
    if(ev.target.closest('a'))return;
    var idx=parseInt(row.getAttribute('data-seismo-event-index'),10);if(Number.isInteger(idx)&&events[idx])focusEventOnMap(events[idx],'Evento seleccionado');
  });
  window.setInterval(updateRefreshCountdown,1000);
  updateRefreshCountdown();

  initMap();
  loadRegions();
  loadEvents();
  window.setInterval(loadEvents,60000);
})();
</script>
<?php get_footer(); ?>
