/* D.A.M.C Web 2.41.0: visible article text, explicit playback, short utterances. */
(function(){
  'use strict';
  var panel=document.querySelector('[data-damc-reader]');
  if(!panel)return;
  var content=document.getElementById(panel.getAttribute('data-reader-target'));
  var play=panel.querySelector('[data-reader-play]'),playLabel=panel.querySelector('[data-reader-play-label]');
  var pause=panel.querySelector('[data-reader-pause]'),stop=panel.querySelector('[data-reader-stop]');
  var language=panel.querySelector('[data-reader-lang]'),voiceSelect=panel.querySelector('[data-reader-voice]'),rate=panel.querySelector('[data-reader-rate]');
  var progress=panel.querySelector('[data-reader-progress]'),percent=panel.querySelector('[data-reader-percent]'),status=panel.querySelector('[data-reader-status]');
  if(!content||!play||!playLabel||!pause||!stop||!language||!voiceSelect||!rate||!progress||!percent||!status)return;
  var ui=window.damcReaderUI||{};
  var synth=window.speechSynthesis;
  var supported=!!(synth&&typeof synth.speak==='function'&&typeof synth.cancel==='function'&&typeof window.SpeechSynthesisUtterance==='function');
  var rates=['0.75','1','1.25','1.5','1.75','2'];
  var chunks=[],starts=[],total=0,index=0,offset=0,checkpoint=0,generation=0;
  var current=null,timer=null,nextTimer=null,state='idle',owned=false,voices=[];
  panel.hidden=false;
  function message(key){return ui[key]||key;}
  function setState(next,key){
    state=next;panel.setAttribute('data-reader-state',next);
    play.disabled=!supported||next==='playing'||next==='empty';
    pause.disabled=next!=='playing';stop.disabled=next!=='playing'&&next!=='paused';
    playLabel.textContent=message(next==='paused'?'resume':(next==='ended'?'replay':'listen'));
    status.textContent=message(key);
  }
  function setProgress(value){
    value=Math.max(0,Math.min(100,Math.floor(value)));
    progress.value=value;percent.textContent=value+'%';
  }
  function readingProgress(){setProgress(total?100*((starts[index]||0)+offset)/total:0);}
  function clearTimers(){
    if(timer!==null){window.clearTimeout(timer);timer=null;}
    if(nextTimer!==null){window.clearTimeout(nextTimer);nextTimer=null;}
  }
  function cancelCurrent(){
    generation++;clearTimers();current=null;
    if(owned){try{synth.cancel();}catch(e){}}
  }
  function blocked(element){
    if(!element||element.closest('nav,script,style,noscript,template,form,button,input,select,textarea,svg,canvas,video,audio,iframe,pre,code,[hidden],[inert],[aria-hidden="true"],[data-damc-no-read]'))return true;
    for(var node=element;node;node=node.parentElement){
      if(node.tagName==='DETAILS'&&!node.open){
        var summary=null;
        for(var child=node.firstElementChild;child;child=child.nextElementSibling){if(child.tagName==='SUMMARY'){summary=child;break;}}
        if(!summary||!summary.contains(element))return true;
      }
      var style=window.getComputedStyle(node);
      if(style.display==='none'||style.visibility==='hidden'||style.visibility==='collapse')return true;
      if(node===content)break;
    }
    return false;
  }
  function articleText(){
    var walker=document.createTreeWalker(content,window.NodeFilter.SHOW_TEXT|window.NodeFilter.SHOW_ELEMENT);
    var paragraphs=[],pieces=[],block=null,node;
    function flush(){var text=pieces.join('').replace(/\s+/g,' ').trim();if(text)paragraphs.push(text);pieces=[];}
    while((node=walker.nextNode())){
      if(node.nodeType===1){
        if((node.tagName==='BR'||node.tagName==='HR')&&!blocked(node))pieces.push(' ');
        continue;
      }
      var parent=node.parentElement;
      if(blocked(parent))continue;
      var owner=parent.closest('p,h2,h3,h4,h5,h6,li,blockquote,figcaption,td,th,div')||content;
      if(owner!==block){flush();block=owner;}
      pieces.push(node.textContent||'');
    }
    flush();
    if(!paragraphs.length)return [];
    var title=document.querySelector('[data-damc-read-title]');
    if(title){var heading=title.textContent.replace(/\s+/g,' ').trim();if(heading)paragraphs.unshift(heading);}
    return paragraphs;
  }
  function splitText(text){
    var parts=[];
    while(text.length){
      var cut=text.length;
      if(cut>160){
        cut=text.lastIndexOf(' ',160);
        var head=text.slice(0,161),match,last=0,re=/[.!?;:]\s/g;
        while((match=re.exec(head)))if(match.index+1<=160)last=match.index+1;
        if(last>=60)cut=last;
        if(cut<1)cut=160;
        var lastCode=text.charCodeAt(cut-1);
        if(lastCode>=0xD800&&lastCode<=0xDBFF)cut--;
      }
      var part=text.slice(0,cut).trim();if(part)parts.push(part);
      text=text.slice(cut).trim();
    }
    return parts;
  }
  function prepare(){
    chunks=[];starts=[];total=0;
    articleText().forEach(function(text){splitText(text).forEach(function(part){starts.push(total);chunks.push(part);total+=part.length;});});
  }
  function lang(){return language.value==='en'?'en':'es';}
  function voiceKey(voice){return [voice.voiceURI,voice.name,voice.lang].join('|');}
  function matchingVoice(voice){return String(voice.lang||'').replace(/_/g,'-').toLowerCase().split('-')[0]===lang();}
  function refreshVoices(){
    try{voices=typeof synth.getVoices==='function'?Array.prototype.slice.call(synth.getVoices()):[];}catch(e){voices=[];}
    var previous=voiceSelect.value;
    while(voiceSelect.firstChild)voiceSelect.removeChild(voiceSelect.firstChild);
    var auto=document.createElement('option');auto.value='';auto.textContent=message('autoVoice');voiceSelect.appendChild(auto);
    voices.filter(matchingVoice).forEach(function(voice){var option=document.createElement('option');option.value=voiceKey(voice);option.textContent=String(voice.name)+' — '+String(voice.lang);voiceSelect.appendChild(option);});
    voiceSelect.value=voices.some(function(voice){return matchingVoice(voice)&&voiceKey(voice)===previous;})?previous:'';
  }
  function chooseVoice(){
    var available=voices.filter(matchingVoice),choice=null,locale=lang()==='en'?'en-us':'es-cl';
    if(voiceSelect.value)choice=available.filter(function(voice){return voiceKey(voice)===voiceSelect.value;})[0];
    return choice||available.filter(function(voice){return voice.localService&&String(voice.lang).toLowerCase()===locale;})[0]||available.filter(function(voice){return voice.localService;})[0]||available.filter(function(voice){return voice.default;})[0]||available[0]||null;
  }
  function speed(){return rates.indexOf(rate.value)!==-1?Number(rate.value):1;}
  function fail(key){cancelCurrent();owned=false;setState('error',key||'error');}
  function speakChunk(){
    if(state!=='playing')return;
    if(index>=chunks.length){owned=false;current=null;clearTimers();setProgress(100);setState('ended','finished');return;}
    var token=generation,base=offset,voice=chooseVoice();
    var utterance;
    try{utterance=new window.SpeechSynthesisUtterance(chunks[index].slice(base));}catch(e){fail('error');return;}
    utterance.lang=voice?voice.lang:(lang()==='en'?'en-US':'es-CL');
    if(voice)utterance.voice=voice;
    utterance.rate=speed();current=utterance;checkpoint=base;
    utterance.onstart=function(){if(token!==generation||current!==utterance||state!=='playing')return;if(timer!==null){window.clearTimeout(timer);timer=null;}status.textContent=message('playing');};
    utterance.onboundary=function(event){
      if(token!==generation||current!==utterance||state!=='playing')return;
      if(typeof event.charIndex==='number'&&event.charIndex>=0){checkpoint=Math.min(chunks[index].length-1,base+event.charIndex);offset=checkpoint;readingProgress();}
    };
    utterance.onend=function(){
      if(token!==generation||current!==utterance||state!=='playing')return;
      if(timer!==null){window.clearTimeout(timer);timer=null;}
      current=null;index++;offset=0;checkpoint=0;
      setProgress(index>=chunks.length?100:(total?100*starts[index]/total:0));
      nextTimer=window.setTimeout(function(){nextTimer=null;if(token===generation&&state==='playing')speakChunk();},0);
    };
    utterance.onerror=function(event){
      if(token!==generation||current!==utterance)return;
      var error=event.error||'';
      fail(error==='language-unavailable'||error==='voice-unavailable'?'langError':(error==='not-allowed'?'notAllowed':'error'));
    };
    timer=window.setTimeout(function(){timer=null;if(token===generation&&current===utterance&&state==='playing')fail('error');},7000);
    try{synth.speak(utterance);}catch(e){fail('error');}
  }
  function start(){
    if(!supported||state==='playing')return;
    if(state!=='paused'){
      try{prepare();}catch(e){fail('error');return;}
      index=0;offset=0;checkpoint=0;setProgress(0);
    }
    if(!chunks.length){setState('empty','empty');return;}
    cancelCurrent();owned=true;refreshVoices();setState('playing','starting');speakChunk();
  }
  function pauseReading(){
    if(state!=='playing')return;
    offset=current?checkpoint:0;
    // Own the queue so pause/continue also work with engines without native pause.
    // With no word-boundary events, continue repeats only this short fragment.
    cancelCurrent();readingProgress();setState('paused','paused');
  }
  function stopReading(){
    cancelCurrent();owned=false;index=0;offset=0;checkpoint=0;setProgress(0);setState('idle','stopped');
  }
  function changed(){
    if(state==='playing'){offset=current?checkpoint:0;cancelCurrent();owned=true;setState('playing','starting');speakChunk();}
  }
  if(!supported){language.disabled=true;voiceSelect.disabled=true;rate.disabled=true;setState('unsupported','unsupported');return;}
  try{var saved=localStorage.getItem('damc-reading-rate');if(rates.indexOf(saved)!==-1)rate.value=saved;}catch(e){}
  refreshVoices();
  if(typeof synth.addEventListener==='function')synth.addEventListener('voiceschanged',refreshVoices);
  play.addEventListener('click',start);pause.addEventListener('click',pauseReading);stop.addEventListener('click',stopReading);
  rate.addEventListener('change',function(){if(rates.indexOf(rate.value)===-1)rate.value='1';try{localStorage.setItem('damc-reading-rate',rate.value);}catch(e){}changed();});
  voiceSelect.addEventListener('change',changed);
  language.addEventListener('change',function(){voiceSelect.value='';refreshVoices();changed();});
  window.addEventListener('pagehide',function(){if(owned||state==='paused')stopReading();});
  window.addEventListener('pageshow',function(){if(state==='idle')setState('idle','ready');});
  try{prepare();setState(chunks.length?'idle':'empty',chunks.length?'ready':'empty');}catch(e){setState('error','error');}
})();
