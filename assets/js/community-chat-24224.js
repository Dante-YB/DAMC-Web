/* D.A.M.C Web v2.42.24 — Chat público: mensajes aprobados, sin HTML arbitrario. */
(()=>{
  'use strict';
  const config=window.damcChat24224;
  const log=document.getElementById('damc24224-messages');
  if(!config||!log) return;
  const form=document.getElementById('damc24224-chat-form');
  const input=document.getElementById('damc24224-chat-input');
  const status=document.getElementById('damc24224-chat-status');
  const counter=document.getElementById('damc24224-counter');
  const known=new Set();
  let lastId=0;
  let polling=false;
  log.querySelectorAll('[data-message-id]').forEach((n)=>{
    const id=Number(n.getAttribute('data-message-id'))||0;
    known.add(id);lastId=Math.max(lastId,id);
  });
  const bottom=()=>{log.scrollTop=log.scrollHeight;};
  bottom();
  function make(tag,cls,content){
    const el=document.createElement(tag);
    if(cls)el.className=cls;
    if(content!==undefined)el.textContent=String(content);
    return el;
  }
  function addMessage(item){
    const id=Number(item.id)||0;
    if(id<=0||known.has(id))return;
    const empty=document.getElementById('damc24224-chat-empty');
    if(empty)empty.remove();
    const closeToEnd=log.scrollHeight-log.scrollTop-log.clientHeight<100;
    const box=make('article','damc24224-bubble damc24224-bubble-new');
    box.setAttribute('data-message-id',String(id));
    const avatar=make('div','damc24224-avatar',item.avatar||'💬');
    avatar.setAttribute('aria-hidden','true');
    const body=make('div','damc24224-bubble-content');
    const head=make('div','damc24224-bubble-top');
    const name=item.url?make('a','',item.name||'Miembro'):make('strong','',item.name||'Miembro');
    if(item.url && /^https?:\/\//i.test(item.url))name.href=item.url;
    const time=make('time','',item.time||'');
    if(item.datetime)time.dateTime=item.datetime;
    head.append(name,time);
    const p=make('p','',item.message||'');
    p.style.whiteSpace='pre-wrap';
    body.append(head,p);
    box.append(avatar,body);
    log.append(box);
    known.add(id);lastId=Math.max(lastId,id);
    while(log.querySelectorAll('[data-message-id]').length>60){
      const first=log.querySelector('[data-message-id]');
      if(!first)break;
      known.delete(Number(first.getAttribute('data-message-id')));
      first.remove();
    }
    if(closeToEnd)bottom();
  }
  async function refresh(){
    if(polling||document.visibilityState==='hidden')return;
    polling=true;
    try{
      const url=new URL(config.ajax,window.location.origin);
      url.searchParams.set('action','damc24224_fetch_chat');
      url.searchParams.set('after',String(lastId));
      const r=await fetch(url.toString(),{credentials:'same-origin',cache:'no-store'});
      if(!r.ok)throw new Error('Fetch failed');
      const data=await r.json();
      if(data.success&&Array.isArray(data.data?.messages))data.data.messages.forEach(addMessage);
    }catch(e){ /* Se reintentará cuando corresponda. */ }
    finally{polling=false;}
  }
  if(form&&input){
    const button=form.querySelector('button[type="submit"]');
    const update=()=>{if(counter)counter.textContent=`${Array.from(input.value).length}/500`;};
    input.addEventListener('input',update);update();
    form.addEventListener('submit',async(event)=>{
      event.preventDefault();
      const message=input.value.trim();
      if(Array.from(message).length<2||Array.from(message).length>500){
        if(status)status.textContent='Tu mensaje debe tener entre 2 y 500 caracteres.';
        return;
      }
      const body=new URLSearchParams({action:'damc24224_send_chat',nonce:config.nonce,message});
      button.disabled=true;if(status)status.textContent='Enviando mensaje...';
      try{
        const r=await fetch(config.ajax,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/x-www-form-urlencoded;charset=UTF-8'},body:body.toString()});
        const data=await r.json();
        if(!data.success)throw new Error(data.data?.message||'No se pudo enviar el mensaje.');
        if(status)status.textContent=data.data?.message||'Mensaje enviado.';
        input.value='';update();
        if(data.data?.item)addMessage(data.data.item);
        await refresh();
      }catch(e){if(status)status.textContent=e.message||'Revisa tu conexión e inténtalo de nuevo.';}
      finally{button.disabled=false;}
    });
  }
  const interval=window.setInterval(refresh,7000);
  document.addEventListener('visibilitychange',()=>{if(!document.hidden)refresh();});
  window.addEventListener('pagehide',()=>window.clearInterval(interval),{once:true});
})();
