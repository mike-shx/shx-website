(function(){
  const css = getComputedStyle(document.documentElement);
  const tok = n => css.getPropertyValue(n).trim();
  // Base address from the shared header (empty on ICUK, /shx-website on the GitHub Pages preview)
  const base = document.documentElement.dataset.base || '';
  const tints = ['#f9a513','#fbb317','#a7b3b5','#d9c7a3','#7f9396','#e8dcc4','#c48a1f','#f8f7f9'];
  const initials = ['MO','JS','LH','ST','OO','RB','KG','IS','GB','SI','AM','PT','CW','DN','EF','HV','NB','RK','TL','YA','BW','JM','LP','FC','AD','QE','VR','MZ','SH','KO','WD','EP','GL','CN','RT','UB','HJ'];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  // Swarm avatars (17 Nov): Inner Hive founders at the centre, example heroes around them
  const coreImgs = ["/img/avatars/core-1.jpg", "/img/avatars/core-2.jpg", "/img/avatars/core-3.jpg", "/img/avatars/core-4.jpg", "/img/avatars/core-5.jpg", "/img/avatars/core-6.jpg", "/img/avatars/core-7.jpg"].map(src => { const im = new Image(); im.src = base + src; return im; });
  const fillImgs = ["/img/avatars/member-1.jpg", "/img/avatars/member-2.jpg", "/img/avatars/member-3.jpg", "/img/avatars/member-4.jpg", "/img/avatars/member-5.jpg", "/img/avatars/member-6.jpg", "/img/avatars/member-7.jpg", "/img/avatars/member-8.jpg", "/img/avatars/member-9.jpg", "/img/avatars/member-10.jpg", "/img/avatars/member-11.jpg"].map(src => { const im = new Image(); im.src = base + src; return im; });
  const avatarFor = (i, proj) => { if (proj) { if (i===0) return null; if (i<=6) return {img:coreImgs[i],core:true}; if (i===7) return {img:coreImgs[0],core:true}; return {img:fillImgs[((i-8)*4)%fillImgs.length],core:false}; } if (i<=6) return {img:coreImgs[i],core:true}; return {img:fillImgs[((i-7)*4)%fillImgs.length],core:false}; };

  // ---------- Swarm ----------
  function hexTargets(rings){
    const pts=[[0,0]];
    const dirs=[[1,0],[0.5,0.866],[-0.5,0.866],[-1,0],[-0.5,-0.866],[0.5,-0.866]];
    for(let r=1;r<=rings;r++){
      let x=dirs[4][0]*r, y=dirs[4][1]*r;
      for(let s=0;s<6;s++){ for(let k=0;k<r;k++){ pts.push([x,y]); x+=dirs[s][0]; y+=dirs[s][1]; } }
    }
    return pts;
  }
  function swarm(canvas, opts){
    const ctx=canvas.getContext('2d');
    const T=hexTargets(3); // 37 seats
    const agents=T.map((t,i)=>{
      const a=Math.random()*Math.PI*2;
      return {t, i, a, hs:1, delay:Math.random()*0.9, ph:Math.random()*6.28, label:initials[i%initials.length], col:tints[i%tints.length], center: opts.centerProject && i===0,
        av: avatarFor(i, !!opts.centerProject)};
    });
    let W=0,H=0,dpr=1,start=null,AX=0,AY=0,AW=0,AH=0;
    const anchor=opts.anchor;
    function size(){
      const r=canvas.getBoundingClientRect(); dpr=Math.min(2,devicePixelRatio||1);
      W=r.width; H=r.height;
      if(anchor){const a=anchor.getBoundingClientRect(); AX=a.left-r.left; AY=a.top-r.top; AW=a.width; AH=a.height;} else {AX=0;AY=0;AW=W;AH=H;} canvas.width=W*dpr; canvas.height=H*dpr; ctx.setTransform(dpr,0,0,dpr,0,0);
      draw(reduce?99:((performance.now()-(start||performance.now()))/1000));
    }
    const ease=x=>1-Math.pow(1-x,3);
    function draw(time){
      ctx.clearRect(0,0,W,H);
      const unit=Math.min(AW,AH)/8.2, cx=AX+AW/2, cy=AY+AH/2-8, rad=unit*0.42;
      // soft glow where the hive gathers (replaces the old panel background)
      const g=ctx.createRadialGradient(cx,cy,0,cx,cy,unit*6); g.addColorStop(0,'rgba(249,165,19,0.10)'); g.addColorStop(1,'rgba(249,165,19,0)');
      ctx.fillStyle=g; ctx.fillRect(0,0,W,H);
      ctx.font=`700 ${Math.max(10,rad*0.62)}px "Onest", system-ui, sans-serif`;
      ctx.textAlign='center'; ctx.textBaseline='middle';
      // faint comb behind
      ctx.strokeStyle='rgba(249,165,19,0.10)'; ctx.lineWidth=1;
      for(const ag of agents){
        const tx=cx+ag.t[0]*unit, ty=cy+ag.t[1]*unit;
        const sx=cx+Math.cos(ag.a)*Math.max(W,H), sy=cy+Math.sin(ag.a)*Math.max(W,H);
        let p=Math.min(1,Math.max(0,(time-ag.delay)/1.8)); p=ease(p);
        const settle=Math.min(1,Math.max(0,time-2.6));
        const bob=settle*Math.sin(time*1.2+ag.ph)*unit*0.05;
        const x=sx+(tx-sx)*p + bob, y=sy+(ty-sy)*p + Math.cos(time*1.1+ag.ph)*settle*unit*0.05;
        // link lines once settled
        if(p>0.98 && ag.i>0){ ctx.globalAlpha=0.5*settle; ctx.beginPath(); ctx.moveTo(x,y); ctx.lineTo(cx,cy); ctx.stroke(); ctx.globalAlpha=1; }
        ag.x=x; ag.y=y; ag.p=p;
      }
      // V2: hovered avatar grows; ease each agent's scale toward its target and draw the hovered one last
      let needMore=false;
      for(const ag of agents){ const goal=(hover===ag)?2.1:1; ag.hs+= (goal-ag.hs)*(reduce?1:0.2); if(Math.abs(goal-ag.hs)>0.01) needMore=true; else ag.hs=goal; }
      const order=agents.slice().sort((a,b)=>a.hs-b.hs);
      for(const ag of order){
        if(ag.p<=0) continue;
        if(ag.center){
          const r=rad*1.35; ctx.beginPath();
          for(let k=0;k<6;k++){const an=Math.PI/6+k*Math.PI/3; ctx.lineTo(ag.x+Math.cos(an)*r, ag.y+Math.sin(an)*r);} ctx.closePath();
          ctx.fillStyle=tok('--pollen'); ctx.fill();
          ctx.fillStyle=tok('--pollen-ink'); ctx.font=`800 ${rad*0.5}px "Onest", system-ui`; ctx.fillText('YOU',ag.x,ag.y);
          ctx.font=`700 ${Math.max(10,rad*0.62)}px "Onest", system-ui, sans-serif`;
          continue;
        }
        if(ag.av && ag.av.img.complete && ag.av.img.naturalWidth){
          const r=rad*(ag.av.core?1.18:1.1)*ag.hs;
          ctx.save(); ctx.beginPath(); ctx.arc(ag.x,ag.y,r,0,Math.PI*2); ctx.clip();
          ctx.drawImage(ag.av.img,ag.x-r,ag.y-r,r*2,r*2); ctx.restore();
          ctx.beginPath(); ctx.arc(ag.x,ag.y,r,0,Math.PI*2);
          if(ag.av.core){ ctx.lineWidth=2.5; ctx.strokeStyle=tok('--pollen'); } else { ctx.lineWidth=1.25; ctx.strokeStyle='rgba(248,247,249,0.3)'; }
          ctx.stroke();
          continue;
        }
        ctx.beginPath(); ctx.arc(ag.x,ag.y,rad*ag.hs,0,Math.PI*2); ctx.fillStyle=ag.col; ctx.fill();
        ctx.lineWidth=2; ctx.strokeStyle=tok('--comb'); ctx.stroke();
        ctx.fillStyle=tok('--ink'); ctx.fillText(ag.label,ag.x,ag.y+1);
      }
      return needMore;
    }
    let hover=null;
    function pick(px,py){
      const r=canvas.getBoundingClientRect(); const x=px-r.left, y=py-r.top;
      const rr=Math.min(AW,AH)/8.2*0.42*1.25; let best=null, bd=Infinity;
      for(const ag of agents){ if(ag.center || !ag.p || ag.p<0.98) continue; const d=Math.hypot(ag.x-x,ag.y-y); if(d<rr && d<bd){bd=d;best=ag;} }
      return best;
    }
    function setHover(h){ if(h===hover) return; hover=h; kick(); }
    function kick(){ if(reduce){ draw(99); return; } if(!raf && canvas.offsetParent){ raf=requestAnimationFrame(loop); } }
    // Avatars now load as separate files: redraw once each one arrives
    [...coreImgs,...fillImgs].forEach(im=>{ if(!im.complete) im.addEventListener('load',kick,{once:true}); });
    const host=canvas.parentElement;
    if(opts.hover){
    host.addEventListener('pointermove',e=>{ if(e.pointerType==='touch') return; setHover(pick(e.clientX,e.clientY)); });
    host.addEventListener('pointerleave',()=>setHover(null));
    host.addEventListener('pointerdown',e=>{ if(e.pointerType!=='touch') return; const h=pick(e.clientX,e.clientY); setHover(h===hover?null:h); });
    }
    function loop(now){ if(start===null) start=now; const busy=draw((now-start)/1000); if(visible || busy) raf=requestAnimationFrame(loop); else raf=null; }
    let raf=null, visible=false;
    const ro=new ResizeObserver(size); ro.observe(canvas); if(anchor) ro.observe(anchor);
    const io=new IntersectionObserver(es=>{ visible=es[0].isIntersecting && canvas.offsetParent!==null; if(visible && !reduce && !raf){ raf=requestAnimationFrame(loop);} if(!visible && raf){cancelAnimationFrame(raf); raf=null;} });
    io.observe(canvas);
    return { replay(){ start=null; size(); if(!reduce && !raf && canvas.offsetParent){ visible=true; raf=requestAnimationFrame(loop);} } };
  }
  // Each page only has the parts it needs, so every feature checks its element exists first
  const byId=id=>document.getElementById(id);
  const fill=(id,html)=>{ const el=byId(id); if(el) el.innerHTML=html; return el; };
  if(byId('swarm')) swarm(byId('swarm'),{hover:true,anchor:document.querySelector('[data-page="home"] .swarm-panel')});
  if(byId('swarm2')) swarm(byId('swarm2'),{hover:true,centerProject:true,anchor:document.querySelector('[data-page="project"] .swarm-panel')});

  // ---------- Ribbon ----------
  
  const ribbonImgs=[]; for(let k=0;k<Math.max(coreImgs.length,fillImgs.length);k++){ if(coreImgs[k]) ribbonImgs.push(['face',coreImgs[k].src]); if(fillImgs[k]) ribbonImgs.push(['face ex',fillImgs[k].src]); }
  const avs=ribbonImgs.map(([c,src])=>`<span class="av ${c}" style="background-image:url(${src})"></span>`).join('');
  document.querySelectorAll('.ribbon .track').forEach(t=>{ t.innerHTML=avs+avs; });

  // ---------- Case studies filter (cards are written by PHP) ----------
  const all=document.getElementById('allCases');
  if(all) document.querySelectorAll('.chip').forEach(b=>b.addEventListener('click',()=>{
    document.querySelectorAll('.chip').forEach(x=>x.setAttribute('aria-pressed',x===b));
    const f=b.dataset.f;
    all.querySelectorAll('.case').forEach(el=>{ el.hidden = !(f==='all'||el.dataset.areas.split('|').includes(f)); });
  }));

  // ---------- Journeys ----------
  const steps=[
    ['Idea','A member spots a need','A member hears a charity is struggling to renew its supplier contracts.'],
    ['Opportunity','It\'s shared in the hive','They raise it in the weekly conversation. Two members have done similar work.'],
    ['Collaboration','A team forms','A lead is agreed, roles are invited and accepted, and a fixed scope is drafted.'],
    ['Project','The work is delivered','The team delivers, the client pays one invoice, and everyone joins the retrospective.']
  ];
  const projSteps=[
    ['Brief','You tell us what\'s stuck','Five minutes on the form below, or a call with Mike.'],
    ['Match','We gather the team','Within a week you meet two or three members who fit the work.'],
    ['Scope','We fix it','One lead, one fixed price, one clear plan.'],
    ['Deliver','The team gets it done','You deal with the lead throughout. Then an honest retrospective.']
  ];
  // The hover effect comes from the journey's "grow" class. The hexagons are decoration, so they are not Tab stops.
  const j=(arr,ex)=>arr.map((s,i)=>`<div class="step"><div class="hex">${i+1}</div><small>Step ${i+1}</small><h3>${s[0]}</h3><p class="muted">${s[1]}.</p>${ex?`<p class="ex">${s[2]}</p>`:''}</div>`).join('');
  fill('homeJourney',j(steps,false));
  fill('howJourney',j(steps,true));
  fill('projJourney',j(projSteps,true));

  // ---------- Mobile menu ----------
  // (Each page is now its own file, so the old page-switching script is gone;
  //  the server marks the current nav link with aria-current.)
  const nav=byId('mainNav'), menuBtn=byId('menuBtn');
  menuBtn.addEventListener('click',()=>{ const o=nav.classList.toggle('open'); menuBtn.setAttribute('aria-expanded',o); });

  // ---------- Forms: send to the Apps Script web app (tools/forms/Code.gs) ----------
  // Sent as ordinary form data with no custom headers, so the browser makes a "simple" cross-site
  // request (no pre-flight) and can read Google's {ok:true|false} reply. The thank-you shows only
  // when the reply says ok; anything else (error, no reply in 15 seconds) shows the email-us message.
  // The script uses `elapsed` (seconds since the page started loading) and the hidden `website`
  // field to drop spam silently.
  function wire(formId,errId,failId,doneId){
    const f=document.getElementById(formId);
    if(!f) return;
    const btn=f.querySelector('button[type="submit"]'), label=btn.textContent;
    const err=document.getElementById(errId), fail=document.getElementById(failId);
    let sending=false;
    f.addEventListener('submit',async e=>{
      e.preventDefault();
      if(sending) return;
      // Check required fields; a required choice needs one option picked.
      const bad=[...f.querySelectorAll('[required]')].filter(i=>{
        if(i.type==='radio') return !f.querySelector(`input[name="${i.name}"]:checked`);
        return !i.value.trim() || (i.type==='email' && !/^\S+@\S+\.\S+$/.test(i.value));
      });
      err.hidden = bad.length===0; fail.hidden=true;
      if(bad.length){ bad[0].focus(); return; }
      sending=true; btn.disabled=true; btn.textContent='Sending…'; f.setAttribute('aria-busy','true');
      const data=new URLSearchParams(new FormData(f));
      data.set('form',f.dataset.form);
      data.set('elapsed',(performance.now()/1000).toFixed(1));
      data.set('page',location.origin+location.pathname);
      const stop=new AbortController(), timer=setTimeout(()=>stop.abort(),15000);
      let ok=false;
      try{
        const res=await fetch(f.dataset.endpoint,{method:'POST',body:data,signal:stop.signal});
        ok=res.ok && (await res.json()).ok===true;
      }catch(_){ ok=false; }
      clearTimeout(timer);
      sending=false; f.removeAttribute('aria-busy');
      if(ok){
        f.hidden=true; const d=document.getElementById(doneId); d.hidden=false; d.scrollIntoView({block:'center'});
      }else{
        btn.disabled=false; btn.textContent=label; fail.hidden=false; fail.scrollIntoView({block:'center'});
      }
    });
  }
  wire('projForm','projErr','projFail','projDone'); wire('joinForm','joinErr','joinFail','joinDone');

  // ---------- Graphic novel lightbox ----------
  const gnBox=document.getElementById('gnBox'), gnOpen=document.getElementById('gnOpen'), gnClose=document.getElementById('gnClose');
  if(gnBox){
    const shut=()=>{gnBox.hidden=true;document.body.style.overflow='';gnOpen.focus();};
    gnOpen.addEventListener('click',()=>{gnBox.hidden=false;document.body.style.overflow='hidden';gnBox.scrollTop=0;gnClose.focus();});
    gnClose.addEventListener('click',shut);
    gnBox.addEventListener('click',e=>{ if(e.target===gnBox) shut(); });
    addEventListener('keydown',e=>{
      if(gnBox.hidden) return;
      if(e.key==='Escape') shut();
      // Keep keyboard focus inside the open view: its only control is Close
      if(e.key==='Tab'){ e.preventDefault(); gnClose.focus(); }
    });
  }
  // ---------- Analytics consent (Google Analytics 4 + Consent Mode v2) ----------
  // The header sets every consent type to denied. Nothing loads from Google until the visitor clicks
  // "Accept analytics", and then only analytics storage is granted (ads settings stay denied). The choice is kept
  // in localStorage; with no choice the banner stays up and nothing runs. GA only loads on skillshivex.co.uk,
  // so the preview and ICUK staging can show the banner without sending data.
  (function(){
    const GA=document.documentElement.dataset.ga, KEY='shx-analytics-consent';
    const live=/^(www\.)?skillshivex\.co\.uk$/.test(location.hostname);
    const gtag=window.gtag||function(){ (window.dataLayer=window.dataLayer||[]).push(arguments); };
    const bar=byId('consent'), settings=byId('cookieSettings');
    if(!GA || !bar) return;
    // First in the tab order, so keyboard users reach the choice straight away (it still sits at the bottom of the screen).
    document.body.prepend(bar);
    const read=()=>{ try{ return localStorage.getItem(KEY); }catch(_){ return null; } };
    const save=v=>{ try{ localStorage.setItem(KEY,v); }catch(_){} };
    let loaded=false;
    function start(){
      window['ga-disable-'+GA]=false;
      gtag('consent','update',{analytics_storage:'granted'});
      if(!live){ console.info('[SHX] Analytics accepted. On skillshivex.co.uk Google Analytics would load now; this is not the live site, so nothing is sent.'); return; }
      if(loaded) return; loaded=true;
      gtag('js',new Date()); gtag('config',GA);
      const s=document.createElement('script'); s.async=true; s.src='https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(GA);
      document.head.appendChild(s);
    }
    function stop(){
      gtag('consent','update',{analytics_storage:'denied'});
      window['ga-disable-'+GA]=true;
      // Delete the GA cookies on the exact host and on the parent domain, where GA usually sets them.
      const names=['_ga','_ga_'+GA.replace(/^G-/,'')];
      document.cookie.split(';').map(c=>c.split('=')[0].trim()).filter(n=>/^_ga(_|$)/.test(n)&&!names.includes(n)).forEach(n=>names.push(n));
      const doms=['', location.hostname, '.'+location.hostname, '.skillshivex.co.uk'];
      for(const n of names) for(const d of doms) document.cookie=n+'=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/'+(d?'; domain='+d:'');
      if(!live) console.info('[SHX] Analytics declined. Consent set back to denied and any _ga cookies deleted.');
    }
    let reopened=false;
    function show(focus){
      reopened=!!focus;
      bar.hidden=false;
      document.body.style.paddingBottom=bar.offsetHeight+'px';
      if(focus) bar.querySelector('button').focus({preventScroll:true});
    }
    function hide(){ bar.hidden=true; document.body.style.paddingBottom=''; }
    bar.querySelectorAll('[data-consent]').forEach(b=>b.addEventListener('click',()=>{
      const v=b.dataset.consent;
      save(v); hide();
      if(v==='granted') start(); else stop();
      // Back to Cookie settings only if the banner was opened from there; a first visit keeps its place on the page.
      if(reopened && settings) settings.focus({preventScroll:true});
    }));
    if(settings) settings.addEventListener('click',()=>show(true));
    addEventListener('resize',()=>{ if(!bar.hidden) document.body.style.paddingBottom=bar.offsetHeight+'px'; });
    const choice=read();
    if(choice==='granted') start();
    else if(choice!=='denied') show(false);
  })();

  // ---------- Founder video: click to play ----------
  // Nothing loads from YouTube until the play button is pressed; then the thumbnail is swapped
  // for a privacy-enhanced (youtube-nocookie.com) player. Ctrl/Cmd/Shift/middle-click still open YouTube.
  document.querySelectorAll('.video[data-yt]').forEach(v=>{
    const play=v.querySelector('a.play');
    if(!play) return;
    play.addEventListener('click',e=>{
      if(e.button!==0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
      e.preventDefault();
      const f=document.createElement('iframe');
      f.src='https://www.youtube-nocookie.com/embed/'+encodeURIComponent(v.dataset.yt)+'?autoplay=1&rel=0';
      f.title=v.dataset.ytTitle||'Video';
      f.allow='autoplay; encrypted-media; picture-in-picture; fullscreen';
      f.allowFullscreen=true;
      f.referrerPolicy='strict-origin-when-cross-origin';
      const yt=v.querySelector('a.yt');
      if(yt) v.after(yt);
      v.querySelectorAll('.thumb,.play,.tag,.vox').forEach(n=>n.remove());
      v.appendChild(f);
      f.focus();
    });
  });
})();
