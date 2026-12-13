/* D.A.M.C Web 2.42.21 - filtro de enlaces del menú y acordeón accesible. */
(function(){
  'use strict';
  var groups=Array.prototype.slice.call(document.querySelectorAll('.damc-menu-compact-active'));
  if(!groups.length)return;
  var english=(document.documentElement.lang||'').toLowerCase().indexOf('en')===0;
  var options=english?{found:'Quick results',more:'Press Enter to search the entire website',empty:'No direct menu matches. Press Enter to search the site.'}:{found:'Accesos encontrados',more:'Enter busca en todo el sitio',empty:'No hay enlaces directos. Pulsa Enter para buscar en el sitio.'};
  function clean(t){return String(t||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/\s+/g,' ').trim()}
  // One set of results for desktop, one for mobile. Forms still submit real WordPress search.
  groups.forEach(function(container){
    var form=container.querySelector('.damc-nav-search[data-damc-menu-search]');
    if(!form)return;
    var input=form.querySelector('input[type="search"]');
    if(!input)return;
    var results=document.createElement('div');results.className='damc-menu-smart-results';results.hidden=true;
    results.setAttribute('role','region');results.setAttribute('aria-label',options.found);
    var title=document.createElement('div');title.className='damc-menu-smart-title';
    var summary=document.createElement('strong'); var helper=document.createElement('span');helper.textContent=options.more;
    title.appendChild(summary);title.appendChild(helper);
    var linksWrap=document.createElement('div');linksWrap.className='damc-menu-smart-links';
    results.appendChild(title);results.appendChild(linksWrap);form.insertAdjacentElement('afterend',results);
    var links=[],seen={};
    Array.prototype.forEach.call(container.querySelectorAll('a[href]'),function(a){
      if(a.closest('.damc-menu-smart-results'))return;
      var href=a.getAttribute('href');if(!href||href.charAt(0)==='#'||/^javascript:/i.test(href))return;
      var label=(a.textContent||'').replace(/[↗›⌄]/g,' ').trim();
      var key=href.replace(/\/$/,'');if(!clean(label)||seen[key])return;
      seen[key]=true;links.push({href:href,label:label,index:clean(label)});
    });
    var inputId='damc-menu-results-'+(container.id||'nav');results.id=inputId;input.setAttribute('aria-controls',inputId);input.setAttribute('aria-expanded','false');
    function update(){
      var query=clean(input.value);linksWrap.replaceChildren();
      if(!query){results.hidden=true;input.setAttribute('aria-expanded','false');return}
      var found=links.filter(function(a){return a.index.indexOf(query)!==-1}).slice(0,8);
      summary.textContent=options.found+' · '+found.length;
      if(!found.length){var empty=document.createElement('p');empty.className='damc-menu-smart-empty';empty.textContent=options.empty;linksWrap.appendChild(empty)}
      else found.forEach(function(link){var anchor=document.createElement('a');anchor.href=link.href;anchor.textContent=link.label;linksWrap.appendChild(anchor)});
      results.hidden=false;input.setAttribute('aria-expanded','true');
    }
    input.addEventListener('input',update);
    input.addEventListener('keydown',function(e){
      if(e.key==='ArrowDown'&&!results.hidden){var first=linksWrap.querySelector('a');if(first){e.preventDefault();first.focus()}}
      if(e.key==='Escape'&&input.value){e.stopPropagation();input.value='';update()}
    });
    linksWrap.addEventListener('keydown',function(e){if(e.key==='ArrowUp'&&e.target===linksWrap.querySelector('a')){e.preventDefault();input.focus()}});
    // Keep each menu compact by closing other categories when a group is expanded.
    var details=Array.prototype.slice.call(container.querySelectorAll('.damc-compact-details'));
    details.forEach(function(item){item.addEventListener('toggle',function(){if(!item.open)return;details.forEach(function(other){if(other!==item)other.open=false})})});
    // Clear results when the menu closes or changes viewport mode.
    var observer=new MutationObserver(function(){if(container.classList.contains('is-open'))return;input.value='';update();details.forEach(function(d){d.open=false})});
    observer.observe(container,{attributes:true,attributeFilter:['class']});
  });
  // Universal keyboard shortcut. Ignore inputs to avoid disrupting typing.
  document.addEventListener('keydown',function(e){
    var key=(e.key||'').toLowerCase();
    if(key!=='k'||!(e.ctrlKey||e.metaKey)||e.altKey||e.shiftKey)return;
    var target=e.target;
    if(target&&target.closest('input,textarea,select,[contenteditable="true"]'))return;
    var mobile=window.innerWidth<=1024;
    var menu=document.querySelector(mobile?'#primary-nav.damc-menu-compact-active':'#desktop-mega-menu.damc-menu-compact-active');
    if(!menu)return;
    e.preventDefault();
    var opener=document.querySelector('.menu-toggle');
    if(!menu.classList.contains('is-open')&&opener)opener.click();
    window.setTimeout(function(){var field=menu.querySelector('[data-damc-menu-search] input[type="search"]');if(field)field.focus()},110);
  });
})();
