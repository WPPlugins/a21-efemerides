/* A21 Efemérides · Motor bajo demanda · GPL-2.0-or-later */
export function preparar(cfg, ocupado, finalizar) {
  const movimiento = matchMedia('(prefers-reduced-motion: reduce)');
  let vista = null;
  let peticion = null;
  // --- 02. Presentación. El SVG aporta todo el dibujo, incluidos sus fotogramas ---
  const estilos = `
    :host{all:initial;position:fixed;inset:auto 0 0;
      display:block;z-index:10000000;pointer-events:none;color-scheme:light}
    .figura{appearance:none;padding:0;border:0;background:transparent;line-height:0;position:absolute;left:0;bottom:0;width:clamp(115px,12vw,154px);pointer-events:none}
    .figura:enabled .actor :is(path,rect,ellipse,circle,line,polyline,polygon,text,use){
      pointer-events:visiblePainted;cursor:pointer}
    .figura:focus-visible{outline:2px solid #2271b1;outline-offset:2px}
    .actor{display:block;width:100%;height:auto;overflow:visible}
    .figura.grupo{width:clamp(170px,23vw,264px)}.figura.papel{width:clamp(70px,8vw,95px)}
    .figura.ancha{width:clamp(158px,19vw,210px)}
    .mensaje{position:absolute;bottom:calc(100% + 6px);left:clamp(8px,var(--x),100%);
      transform:translateX(-50%);box-sizing:border-box;width:max-content;max-width:min(310px,94vw);
      background:#fffdf6;color:#242126;border:1px solid #c9c1b4;border-radius:16px 16px 16px 5px;
      padding:10px 14px;box-shadow:0 3px 12px #28202a32;
      font:normal 20px/1.26 system-ui,sans-serif;text-align:center;pointer-events:auto}
    .mensaje.pizarra{bottom:calc(100% + 3px);border:5px solid #aa794d;border-radius:6px;
      background:#203c37;color:#fff9dc;box-shadow:inset 0 0 0 1px #61716a,0 2px 6px #30241b40;
      transform-origin:50% 100%;animation:a21ef-mostrar .35s ease-out}
    @keyframes a21ef-mostrar{from{transform:translateX(-50%) rotateY(55deg)}}
    @media(prefers-reduced-motion:reduce){.mensaje.pizarra,.actor,.actor *{animation:none!important}}
    :host([data-pausa]) :is(.fugaz,.actor,.actor *){animation-play-state:paused!important}
    .fugaz{position:fixed;top:15vh;width:85px;height:3px;opacity:0;border-radius:50%;
      pointer-events:none;background:linear-gradient(90deg,#ffce68,transparent);
      filter:drop-shadow(0 1px 3px #935c28);animation:meteoro 1.8s ease-in 2}
    @keyframes meteoro{0%{transform:rotate(-33deg);opacity:0}22%{opacity:1}
      100%{transform:translate(-23vw,15vw) rotate(-33deg);opacity:0}}
    @media(prefers-reduced-motion:reduce){.fugaz{display:none}}
    .mensaje{overflow-wrap:anywhere;max-height:65vh;overflow:auto}
    .mensaje.oferta{max-height:calc(100dvh - 185px)}
    .destino{display:block;margin:10px auto 4px;max-width:100%}
    /* El tema tiene prioridad sobre los valores del bloque Botón de WordPress. */
    ::slotted(a){display:inline-block;box-sizing:border-box;max-width:100%;overflow-wrap:anywhere;
      background:#32373c;color:#fff;border-radius:9999px;text-decoration:none;
      padding:calc(.667em + 2px) calc(1.333em + 2px);font-size:1.125em;line-height:1.25}
    .mensaje button{font:normal 14px/1.35 system-ui;cursor:pointer;border:0;background:none;
      color:inherit;text-decoration:underline;min-height:36px;padding:6px 10px;margin:3px 1px 0}
    .acciones{display:flex;justify-content:center;flex-wrap:wrap}
    .mensaje :focus-visible,.destino:focus-within{outline:2px solid currentColor;outline-offset:2px}
    ::slotted(span){pointer-events:none}
    @media(max-height:400px){
      .figura{width:min(94px,26vh)}
      .figura.ancha,.figura.grupo{width:min(145px,42vh)}
      .mensaje{font-size:16px;max-width:94vw;padding:6px 12px}
    }
    .solo-lector{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}
    strong,span{display:block}strong{font-size:1.04em}
    [hidden]{display:none!important}@media(max-width:600px){.mensaje{left:50%;font-size:18px}
      strong{font-size:20px}} `;
  // Localiza el instante exacto solo si se va a mostrar el aviso de cambio de hora.
  function avisoHorario() {
    let [a,b,inicial,final] = cfg.cambio;
    while(b-a>1) {
      const m=Math.floor((a+b)/2);
      if(new Date(m).getTimezoneOffset()===inicial) a=m; else b=m;
    }
    const antes=Date.now()<b, manana=b>=cfg.hasta;
    const hora=z=>new Date(b-z*60000).toISOString().slice(11,16);
    const frase=cfg.textos[1].replace(/\{(cuando|when|desde|from|hasta|to)\}/g,(_,k)=>({
      cuando:manana?'Mañana':antes?'Hoy':'Hoy (cambio realizado)',
      when:manana?'Tomorrow':antes?'Today':'Earlier today',
      desde:hora(inicial),from:hora(inicial),hasta:hora(final),to:hora(final)
    })[k]);
    return frase;
  }
  function limpiar() {
    if (peticion) { peticion.abort(); peticion = null; }
    if (vista) { vista.remove(); vista = null; }
  }
  async function escena(id, fecha, prueba) {
    limpiar();
    const control = new AbortController();
    peticion = control;
    const {dibujo, textos} = cfg;
    const url = cfg.ruta + dibujo + '.svg?v=' + cfg.version;
    const respuesta = await fetch(url, {signal:control.signal, credentials:'same-origin'});
    if (!respuesta.ok) { throw new Error('Escena no disponible'); }
    const xml = new DOMParser().parseFromString(await respuesta.text(), 'image/svg+xml');
    const originales = [...xml.documentElement.children].filter(el => el.localName === 'svg');
    if (!originales.length) { throw new Error('SVG sin personajes'); }
    if (control.signal.aborted || (!prueba && ocupado())) { return false; }
    const host = document.createElement('div');
    vista = host;
    const raiz = host.attachShadow({mode:'open'});
    const css = document.createElement('style');
    css.textContent = estilos;
    raiz.append(css);
    const actores = originales.map(el => {
      const actor = document.importNode(el, true);
      actor.setAttribute('aria-hidden','true');
      if (id === 'aspirador') actor.classList.add('invertir');
      if (id === 'atraso' || id === 'unix') actor.classList.add('retroceso');
      if (id === 'perseidas' && fecha.dia >= 811 && fecha.dia <= 813) { actor.classList.add('maximo'); }
      const hola = actor.querySelector('[data-hola]');
      if (hola) { hola.textContent = cfg.hola; }
      const velas = actor.querySelector('[data-velas]');
      if (velas) { velas.textContent = String(fecha.year - 2003); }
      const figura = document.createElement('button');
      figura.type = 'button';
      figura.disabled = true;
      // El botón describe el dibujo. Sus trazos SVG son decorativos para el lector.
      const nombre = actor.classList.contains('papel') ? cfg.papel : textos[3];
      figura.setAttribute('aria-label', cfg.despedir.replace('%s', nombre));
      figura.setAttribute('aria-describedby', 'a21ef-mensaje');
      figura.className = 'figura ' + [...actor.classList].filter(c => c !== 'actor').join(' ');
      if (dibujo === 'mascotas') figura.classList.add('ancha');
      figura.append(actor);
      raiz.append(figura);
      return actor;
    });
    // Solo la escena elegida ilumina el cielo. El editor conserva su vista estática.
    const lluvia = cfg.gem || ['liridas','perseidas','orionidas','geminidas'].includes(id);
    if (lluvia && !cfg.muestra && !movimiento.matches) {
      for (let i = 0; i < 3; i++) {
        const luz = document.createElement('i');
        luz.className = 'fugaz';
        luz.setAttribute('aria-hidden', 'true');
        luz.style.left = (24 + i * 31) + '%';
        luz.style.animationDelay = (i * 3 + 1) + 's';
        raiz.append(luz);
      }
    }
    const cuadro = document.createElement('div');
    cuadro.className = 'mensaje';
    cuadro.id = 'a21ef-mensaje';
    cuadro.hidden = true;
    const titulo = document.createElement('strong');
    const frase = document.createElement('span');
    titulo.textContent = textos[0];
    if (['pizarra','ciencia','codigo','robot'].includes(dibujo)) { cuadro.classList.add('pizarra'); }
    frase.textContent = cfg.cambio ? avisoHorario() : textos[1];
    cuadro.append(titulo, frase);
    // Solo el botón participa en la cascada de WordPress. El dibujo sigue aislado.
    let destino, enlace;
    const conUrl = !cfg.muestra && cfg.cta && /^https?:\/\//i.test(cfg.cta[1]);
    if (cfg.muestra || conUrl) {
      destino = document.createElement('slot');
      destino.className = 'destino';
      destino.hidden = true;
      cuadro.append(destino);
      enlace = document.createElement(cfg.muestra ? 'span' : 'a');
      enlace.className = cfg.muestra || document.body.classList.contains('wp-admin')
        ? 'button button-primary' : 'button wp-block-button__link wp-element-button';
      if (conUrl) {
        enlace.textContent = cfg.cta[0];
        enlace.href = cfg.cta[1];
      }
      host.append(enlace);
    }
    // La región existe antes del saludo para que el lector anuncie los cambios sin tomar el foco.
    const aviso = document.createElement('span');
    aviso.className = 'solo-lector';
    aviso.setAttribute('role','status');
    aviso.setAttribute('aria-atomic','true');
    raiz.append(cuadro, aviso);
    (cfg.muestra || document.body).append(host);
    if (cfg.pantallas) {
      raiz.querySelectorAll('[data-monitor]').forEach((el,i) => {
        el.textContent = cfg.pantallas[i];
        if (el.getComputedTextLength() > 42) {
          el.setAttribute('textLength','42');
          el.setAttribute('lengthAdjust','spacingAndGlyphs');
        }
      });
    }
    // El editor usa el mismo SVG en reposo, sin temporizadores ni listeners públicos.
    if (cfg.muestra) {
      css.textContent += `
        :host{position:static;display:flex;flex-wrap:wrap;justify-content:center;align-items:end}
        .mensaje,.mensaje.pizarra{position:static;transform:none;width:100%;margin:12px auto;
          font-size:17px;max-width:100%;animation:none}
        .figura{position:static;width:52%;max-width:205px}
        .figura.ancha,.figura.grupo{width:70%;max-width:240px}
        .figura.papel{width:30%}
        .actor *{animation:none!important}`;
      actores.forEach(a=>a.classList.add('parado','saludo'));
      if (id==='inocentes') actores[0].classList.add('ayer');
      cuadro.hidden=false;
      return (t,f,cta,izq,der) => {
        titulo.hidden=!t;
        titulo.textContent=t;
        frase.textContent=f;
        destino.hidden=!cta;
        enlace.textContent=cta || '';
        if (izq) raiz.querySelectorAll('[data-monitor]').forEach((el,i) => {
          el.textContent = i ? der : izq;
          el.removeAttribute('textLength');
          if (el.getComputedTextLength()>42) el.setAttribute('textLength','42');
        });
      };
    }
    const acciones=document.createElement('div');
    acciones.className='acciones';
    const fijar=document.createElement('button');
    const omitir=document.createElement('button');
    fijar.type=omitir.type='button';
    omitir.textContent=cfg.omitir;
    acciones.append(fijar,omitir);
    cuadro.append(acciones);
    // Solo se devuelve el foco si estaba dentro al cerrar y el origen sigue visible.
    let origen;
    function cerrar() {
      const devolver=host.contains(document.activeElement) && origen?.isConnected && origen!==document.body;
      limpiar();
      finalizar();
      if(devolver) origen.focus({preventScroll:true});
    }
    omitir.onclick=cerrar;
    const doble=actores.length>1;
    const paradas=cfg.paradas || [33,67];
    const botones=actores.map(a=>a.parentElement);
    let quieto=movimiento.matches;
    const posiciones=actores.map(a=>{
      const derecha=a.dataset.lado==='derecha';
      return [derecha?'103vw':'-110%',...paradas.map(n=>
        'calc('+(derecha?100-n:n)+'vw - 50%)'),derecha?'-110%':'103vw'];
    });
    let fase=0, encima=false, foco=false, fijo=false, visita=false;
    let animaciones=[], salir, temporizador, inicio, reaccion, pendiente=0;
    const saludo=frase.textContent;
    const ajustar=()=>{
      host.style.height=Math.ceil(Math.max(...actores.map(a=>a.getBoundingClientRect().height)))+'px';
    };
    ajustar();
    const observador=new ResizeObserver(ajustar);
    actores.forEach(a=>observador.observe(a));
    const situar=()=>{
      const r=botones[0].getBoundingClientRect();
      const x=doble ? innerWidth/2 : r.left+r.width/2;
      host.style.setProperty('--x',Math.max(160,Math.min(innerWidth-160,x))+'px');
    };
    // El reloj de lectura solo avanza si el visitante no está interactuando.
    function actualizar() {
      if(control.signal.aborted) return;
      const pausa=encima || foco || fijo || visita;
      host.toggleAttribute('data-pausa',pausa);
      for(const anim of animaciones) {
        if(anim.playState==='finished') continue;
        if(pausa) anim.pause();
        else if(anim.playState==='paused') anim.play();
      }
      if(pausa && temporizador) {
        clearTimeout(temporizador);
        temporizador=0;
        pendiente=Math.max(1500,pendiente-performance.now()+inicio);
      } else if(!pausa && salir && !temporizador) {
        inicio=performance.now();
        temporizador=setTimeout(salir,pendiente);
      }
      actores.forEach(a=>{
        a.classList.toggle('parado',!!fase || pausa || quieto);
        a.classList.toggle('saludo',!!fase || pausa || quieto);
      });
      const mostrar=!!enlace && (visita || (fase===2 && cfg.auto));
      cuadro.hidden=!fase && !visita && !foco && !fijo;
      cuadro.classList.toggle('oferta',mostrar);
      if (destino) destino.hidden=!mostrar;
      fijar.textContent=fijo || visita ? cfg.seguir : cfg.pausa;
      titulo.hidden=fase===2;
      frase.textContent=fase===2 ? textos[2] : saludo;
      if(!cuadro.hidden) {
        situar();
        const mensaje=(titulo.hidden?'':titulo.textContent+' ')+frase.textContent;
        if(aviso.textContent!==mensaje) aviso.textContent=mensaje;
      }
    }
    function continuar() {
      clearTimeout(reaccion);
      visita=fijo=encima=foco=false;
      actualizar();
    }
    fijar.onclick=()=>{
      if(fijo || visita) continuar();
      else { fijo=true; actualizar(); }
    };
    for(const b of botones) {
      b.disabled=false;
      b.title=b.getAttribute('aria-label');
      b.onclick=e=>{
        e.stopPropagation();
        if(visita) { continuar(); return; }
        visita=true;
        if(!enlace) reaccion=setTimeout(continuar,2000);
        actualizar();
      };
    }
    for(const el of [...botones,cuadro]) {
      el.onpointerenter=e=>{ if(e.pointerType==='mouse') { encima=true; actualizar(); } };
      el.onpointerleave=()=>{ encima=false; actualizar(); };
    }
    raiz.addEventListener('focusin',e=>{
      if(!raiz.contains(e.relatedTarget) && !host.contains(e.relatedTarget)) origen=e.relatedTarget;
      foco=e.target.matches(':focus-visible');
      actualizar();
    });
    raiz.addEventListener('focusout',e=>{
      if(raiz.contains(e.relatedTarget) || host.contains(e.relatedTarget)) return;
      foco=false;
      actualizar();
    });
    movimiento.addEventListener('change',e=>{
      if (!e.matches) return;
      quieto=true;
      for(const a of animaciones) a.finish();
    },{signal:control.signal});
    window.addEventListener('resize',situar,{signal:control.signal});
    document.addEventListener('keydown',e=>{
      if(e.key==='Escape' && !e.defaultPrevented && host.isConnected &&
        (host.contains(document.activeElement) || !document.querySelector('dialog[open],[aria-modal="true"]'))) cerrar();
    },{signal:control.signal});
    control.signal.addEventListener('abort',()=>{
      observador.disconnect();
      clearTimeout(reaccion);
      clearTimeout(temporizador);
      if(salir) salir();
      animaciones.forEach(a=>a.cancel());
    },{once:true});
    const leer=ms=>new Promise(fin=>{
      pendiente=ms;
      salir=()=>{ salir=null; temporizador=0; fin(); };
      actualizar();
    });
    const pegar=()=>actores[0].classList.add('ayer');
    function cruce() {
      if(!host.isConnected || control.signal.aborted || fase===2) return;
      const marca=actores[0].querySelector('.after').getBoundingClientRect();
      const papel=actores[1].getBoundingClientRect();
      if(papel.left+papel.width*.45<=marca.left+marca.width*.5) pegar();
      else requestAnimationFrame(cruce);
    }
    // Tres tramos, dos paradas. Cada tramo completa vueltas enteras de la calabaza.
    async function representar() {
      if(id==='reyes' && fecha.dia===1229) actores[0].classList.add('ayer');
      for(let tramo=0;tramo<3;tramo++) {
        if(!host.isConnected) return;
        fase=0;
        const puntos=[0,...paradas,100];
        const distancia=puntos[tramo+1]-puntos[tramo];
        if(!quieto) {
          const duration=1000*Math.max(2,Math.round(13*distancia/100));
          const rueda=raiz.querySelector('.rueda');
          const easing=rueda?'ease-in-out':'linear';
          animaciones=botones.map((b,k)=>b.animate([tramo,tramo+1].map(n=>
            ({transform:'translateX('+posiciones[k][n]+')'})),{duration,fill:'forwards',easing}));
          if(rueda) {
            const radio=actores[0].getBoundingClientRect().width*47/128;
            const vueltas=Math.max(1,Math.round((innerWidth*distancia/100+(tramo===1?0:radio*1.4))/(2*Math.PI*radio)));
            animaciones.push(rueda.animate([{transform:'rotate(0deg)'},{transform:'rotate('+360*vueltas+'deg)'}],
              {duration,easing}));
          }
          actualizar();
          if(id==='inocentes' && tramo===1) requestAnimationFrame(cruce);
          await Promise.all(animaciones.map(a=>a.finished));
          animaciones=[];
        } else {
          botones.forEach((b,k)=>{ b.style.transform='translateX('+(doble?posiciones[k][2]:'calc(50vw - 50%)')+')'; });
        }
        if(!host.isConnected || tramo===2) break;
        if(id==='inocentes' && (tramo===1 || quieto)) pegar();
        fase=tramo+1;
        const letras=fase===1 ? saludo.length+titulo.textContent.length : textos[2].length;
        await leer(1000*Math.max(fase===2 && cfg.auto && enlace ? 9 : 5,Math.ceil(letras/10)));
      }
      if(vista===host) cerrar();
    }
    representar().catch(() => { if (vista === host) cerrar(); });
    return true;
  }

  return {limpiar, mostrar:() => escena(cfg.id,cfg,cfg.prueba)};
}
