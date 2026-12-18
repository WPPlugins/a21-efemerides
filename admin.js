/* A21 Efemérides · Calendario, pruebas y guardado de los ajustes. */
(() => {
  'use strict';
  // --- Calendario. Distinguir los periodos incluso si comparten personaje. ---
  const calendario = document.querySelector('.a21ef-calendario[data-hoy]');
  if (!calendario) { return; }
  const txt = JSON.parse(calendario.dataset.idioma);
  const originales = JSON.parse(calendario.dataset.originales);
  const rangos = JSON.parse(calendario.dataset.rangos);
  const ajustada = id => !!(rangos[id] || (id==='reyes' && rangos.inocentes));
  let opciones = JSON.parse(calendario.dataset.opciones);
  const ajax=document.querySelector('.a21ef-preferencias').dataset.url+'?a21ef_ano='+calendario.dataset.ano;
  const controles = [...calendario.querySelectorAll('.a21ef-evento')];
  const bases = JSON.parse(calendario.dataset.bases);
  let textos = JSON.parse(calendario.dataset.textos);
  const borrar = document.querySelector('#a21ef-borrar');
  const apagadas = () => controles.filter(c => !c.checked).map(c => c.value);
  const anoVista = Number(calendario.dataset.ano);
  const horario = id => ['adelanto','atraso'].includes(id);
  const lluvias = ['geminidas','liridas','perseidas','orionidas'];
  const selector = document.querySelector('#a21ef-ano');
  selector.onchange = async () => {
    const cancelar = () => { selector.value=anoVista; };
    if (!alta.hidden && !confirm(txt.perder)) return cancelar();
    clearTimeout(pausa);
    await guardar();
    while (ocupado) await new Promise(resolve=>setTimeout(resolve,50));
    if (estado.classList.contains('error-guardado') || !ids.validity.valid) return cancelar();
    const url=new URL(location.href);
    url.searchParams.set('a21ef_ano',selector.value);
    url.hash='a21ef-calendario';
    location.assign(url);
  };
  // Los días de calendario no deben cambiar al viajar entre zonas horarias.
  const semanal=new Intl.DateTimeFormat(document.documentElement.lang || undefined,
    {weekday:'long',timeZone:'UTC'});
  function fechaCompleta(texto) {
    const [d,m,y]=texto.split('/').map(Number);
    const fecha=new Date(Date.UTC(y,m-1,d));
    const el=document.createElement('time');
    el.textContent=texto;
    if(fecha.getUTCDate()!==d) return el;
    const dia=semanal.format(fecha);
    el.dateTime=fecha.toISOString().slice(0,10);
    el.title=dia.charAt(0).toLocaleUpperCase()+dia.slice(1);
    el.setAttribute('aria-label',el.title+', '+texto);
    return el;
  }
  function fechaCorta(dia) {
    const dos = n => String(n).padStart(2, '0');
    return dos(dia % 100) + '/' + dos(Math.floor(dia / 100));
  }
  function actualizarCalendario() {
    const ocultas = new Set(apagadas());
    const dobles = ['reyes','drupalwiki'];
    const totalEventos = controles.length + dobles.filter(id => bases[id]).length;
    const fuera = ocultas.size + dobles.filter(id => ocultas.has(id)).length;
    document.querySelector('#a21ef-cifras').textContent =
      txt.cifras.replace('{on}',totalEventos-fuera).replace('{off}',fuera);
    const hoy = Number(calendario.dataset.hoy);
    const ano = Number(calendario.dataset.ano);
    const dias = Number(calendario.dataset.dias);
    const tramos = [];
    let con = 0;
    for (let i = 0; i < dias; i++) {
      const fecha = new Date(Date.UTC(ano, 0, i + 1));
      const dia = (fecha.getUTCMonth() + 1) * 100 + fecha.getUTCDate();
      const id = opciones[dia]?.find(clave => !ocultas.has(clave));
      if (!id) { continue; }
      con++;
      const previo = tramos[tramos.length - 1];
      if (previo?.id === id && previo.indice === i - 1) {
        previo.fin = dia;
        previo.indice = i;
      } else {
        tramos.push({id, inicio:dia, fin:dia, indice:i});
      }
    }
    const ultimo = tramos[tramos.length - 1];
    if (tramos.length > 1 && tramos[0].inicio === 101 && ultimo.fin === 1231 &&
        ultimo.id === tramos[0].id) {
      tramos[0].inicio = tramos.pop().inicio;
    }
    const porcentaje = n => (100*n/dias).toLocaleString(document.documentElement.lang || undefined,
      {minimumFractionDigits:2,maximumFractionDigits:2})+'\u00a0%';
    calendario.querySelector('.a21ef-cobertura').textContent = txt.cobertura.replace('{year}',ano)
      .replace('{a}',con).replace('{b}',dias-con).replace('{pa}',porcentaje(con)).replace('{pb}',porcentaje(dias-con));
    for (const control of controles) {
      const fila = control.closest('tr');
      fila.classList.toggle('a21ef-inactiva', !control.checked);
      fila.classList.remove('a21ef-hoy');
      const celda = fila.querySelector('.a21ef-fecha');
      celda.replaceChildren();
      for (const tramo of tramos.filter(t => t.id === control.value)) {
        const fecha = document.createElement('span');
        fecha.className = 'a21ef-tramo';
        fecha.dataset.inicio = tramo.inicio;
        fecha.dataset.fin = tramo.fin;
        const anual=tramo.inicio>tramo.fin;
        const y=anual && hoy && hoy<=tramo.fin ? ano-1 : ano;
        fecha.append(fechaCompleta(fechaCorta(tramo.inicio)+'/'+y));
        if(tramo.inicio!==tramo.fin) fecha.append(' – ',fechaCompleta(fechaCorta(tramo.fin)+'/'+(anual?y+1:y)));
        celda.append(fecha);
      }
      if (!celda.childElementCount) {
        const periodo = rangos[control.value] || originales[control.value] || propias[control.value];
        if (periodo) {
          const y = periodo.fin && periodo.inicio>periodo.fin ? ano+1 : ano;
          celda.append(fechaCompleta(corta(periodo.inicio)+'/'+ano));
          if(periodo.fin) celda.append(' – ',fechaCompleta(corta(periodo.fin)+'/'+y));
          if (control.checked) celda.append(' · '+txt.prueba);
        } else celda.textContent = horario(control.value) ? txt.sinCambio : txt.prueba;
      }
    }
    marcar([...calendario.querySelectorAll('.a21ef-tramo')], hoy);
    plegar();
    for (const c of controles) {
      if (!ajustada(c.value)) continue;
      const td=c.closest('tr').querySelector('.a21ef-fecha');
      const icono=elemento('span',td.querySelector('.a21ef-tramo') || td);
      icono.className='dashicons dashicons-calendar-alt a21ef-modificada';
      icono.title=txt.ajustada;
      icono.setAttribute('role','img');
      icono.setAttribute('aria-label',txt.ajustada);
    }
    const variantes=calendario.querySelectorAll('tr:has(.a21ef-evento[value="reyes"]) .a21ef-variantes li span');
    if (variantes.length>=3) {
      variantes[1].textContent=txt.broma+' ('+resumenFecha(rangos.inocentes || originales.inocentes)+')';
      variantes[2].textContent=txt.recuerdo;
    }
    filtrar();
  }
  function marcar(tramos, hoy) {
    let actual, anterior, siguiente;
    let distanciaAnterior = Infinity, distanciaSiguiente = Infinity;
    for (const tramo of tramos) {
      const inicio = Number(tramo.dataset.inicio), fin = Number(tramo.dataset.fin);
      if (!hoy) break;
      const dentro = inicio <= fin ? hoy >= inicio && hoy <= fin : hoy >= inicio || hoy <= fin;
      if (dentro) { actual = tramo; continue; }
      // El orden mes/día basta para localizar el vecino en el ciclo anual.
      const antes = (hoy - fin + 1300) % 1300;
      const despues = (inicio - hoy + 1300) % 1300;
      if (antes < distanciaAnterior) { distanciaAnterior = antes; anterior = tramo; }
      if (despues < distanciaSiguiente) { distanciaSiguiente = despues; siguiente = tramo; }
    }
    const cuerpo = calendario.querySelector('tbody');
    const foco = document.activeElement;
    const primeras = new Set([anterior,actual,siguiente].filter(Boolean).map(t=>t.closest('tr')));
    const filas = controles.map(c=>c.closest('tr'));
    const orden = fila => Number(fila.querySelector('.a21ef-tramo')?.dataset.inicio ||
      fila.dataset.orden || 9999);
    for (const fila of filas) { fila.dataset.orden ||= orden(fila); }
    const otras = filas.filter(f=>!primeras.has(f)).sort((a,b)=>orden(a)-orden(b));
    for (const fila of [...primeras,...otras]) {
      cuerpo.append(fila);
      if (abierto && fila.contains(abierto)) cuerpo.append(editor);
    }
    if (cuerpo.contains(foco)) foco.focus({preventScroll:true});
    for (const [tramo, clase, texto] of [
      [anterior,'anterior',txt.anterior], [actual,'hoy',txt.hoy], [siguiente,'siguiente',txt.siguiente]
    ]) {
      if (!tramo) { continue; }
      const marca = document.createElement('span');
      marca.className = 'a21ef-marca a21ef-marca-' + clase;
      marca.textContent = texto;
      tramo.append(marca);
      if (clase === 'hoy') {
        tramo.setAttribute('aria-current','date');
        tramo.closest('tr').classList.add('a21ef-hoy');
      }
    }
  }
  const panel = document.querySelector('.a21ef-preferencias');
  if (!panel) { return; }
  const total = panel.querySelector('#a21ef-total');
  const minutos = panel.querySelector('#a21ef-minutos');
  const estado = panel.querySelector('.a21ef-estado');
  const resumen = panel.querySelector('.a21ef-resumen');
  // La consulta de registro se inicia exclusivamente con una acción del administrador.
  const fechaWeb = document.querySelector('#a21ef-fecha-web');
  const propias = JSON.parse(calendario.dataset.propias);
  const origen = JSON.parse(calendario.dataset.origen);
  const alta = document.querySelector('#a21ef-alta');
  const nueva = document.querySelector('#a21ef-nueva');
  let volver = '';
  const corta = dia => dia.split('-').reverse().join('/');
  const resumenFecha = r => corta(r.inicio)+(r.fin?' – '+corta(r.fin):'');
  function validarDia(campo,obligatorio) {
    campo.setCustomValidity('');
    const v=campo.value.trim();
    if (!v && !obligatorio) return '';
    const [d,m]=v.split('/').map(Number);
    const fecha=new Date(Date.UTC(2000,m-1,d));
    if (!/^\d{1,2}\/\d{1,2}$/.test(v) || fecha.getUTCDate()!==d || fecha.getUTCMonth()!==m-1) {
      campo.setCustomValidity(txt.invalida);
      campo.reportValidity();
      return null;
    }
    return fecha.toISOString().slice(5,10);
  }
  function formulario(id) {
    const evento = propias[id];
    if (!alta.hidden && !confirm(txt.perder)) return;
    if (abierto) cerrarEditor();
    const destino=document.querySelector('#a21ef-borrador');
    destino.replaceChildren();
    alta.querySelector('[type=submit]').textContent=id?txt.editarFicha:txt.nuevo;
    alta.hidden = false;
    alta.dataset.id = id;
    delete alta.dataset.borrador;
    for (const k of ['nombre','inicio','fin','ano']) {
      const campo = alta.elements[k];
      const valor = evento?.[k] || '';
      campo.value = ['inicio','fin'].includes(k) ? corta(valor) : valor;
      campo.oninput = () => campo.setCustomValidity('');
    }
    // El borrador permanece fuera de la configuración hasta confirmar el formulario.
    const campos=JSON.parse(calendario.dataset.nuevo);
    campos.titulo=evento?.nombre || txt.nuevo;
    const cambios={borrador:{...textos[id]}};
    alta.cambios=cambios;
    const actualizar=mensajes(destino,'borrador',null,campos,cambios);
    const titulo=destino.querySelector('#a21ef-borrador-titulo');
    alta.elements.nombre.oninput=()=>{
      campos.titulo=alta.elements.nombre.value.trim() || txt.nuevo;
      if(!cambios.borrador?.titulo) titulo.value=campos.titulo;
      titulo.dispatchEvent(new Event('input'));
    };
    alta.elements.ano.oninput=actualizar;
    alta.elements.nombre.focus();
  }
  nueva.onclick = () => formulario('');
  alta.onreset = () => {
    alta.hidden=true;
    document.querySelector('#a21ef-borrador').replaceChildren();
    nueva.focus();
  };
  alta.onsubmit = async e => {
    e.preventDefault();
    const dato = {};
    for (const k of ['nombre','inicio','fin','ano']) {
      const campo = alta.elements[k];
      const v = campo.value.trim();
      if (k === 'nombre' && !v) { campo.value=''; campo.reportValidity(); return; }
      if (k === 'inicio' || k === 'fin') {
        dato[k] = validarDia(campo,k === 'inicio');
        if (dato[k] === null) return;
      } else dato[k] = v;
    }
    if (manual() && !ids.validity.valid) { lugar.closest('details').open=true; ids.reportValidity(); return; }
    if (ocupado) { estado.textContent=txt.guardando; return; }
    const id = alta.dataset.id || alta.dataset.borrador || 'local'+Array.from(crypto.getRandomValues(new Uint8Array(6)),
      n=>n.toString(16).padStart(2,'0')).join('');
    if (!propias[id] && Object.keys(propias).length >= 20) return;
    const grupo=alta.cambios.borrador || {};
    alta.dataset.borrador=id;
    const copia=valores();
    copia.propias[id]=dato;
    if(Object.keys(grupo).length) copia.textos[id]=grupo;
    else delete copia.textos[id];
    if(JSON.stringify(copia)===JSON.stringify(guardado)) { alta.reset(); return; }
    clearTimeout(pausa);
    const envio=alta.querySelector('[type=submit]');
    envio.disabled=true;
    const controlesAlta=[...alta.elements].filter(c=>!c.disabled);
    for(const c of controlesAlta) c.disabled=true;
    try {
      await sustituir(copia,false,false,true);
      history.replaceState(null,'','#a21ef-'+(alta.dataset.id?'edit':'add')+'-'+id);
      location.reload();
    } catch {
      informar(txt.fallored);
      envio.disabled=false;
      for(const c of controlesAlta) c.disabled=false;
    }
  };
  const detalle = document.querySelector('#a21ef-detalle');
  const propuesta = document.querySelector('#a21ef-propuesta');
  const consulta = document.querySelector('#a21ef-rdap');
  const copiar = document.querySelector('#a21ef-copiar');
  let esperaCopia;
  const textoCopiar=copiar.textContent;
  copiar.onclick = async () => {
    try {
      await navigator.clipboard.writeText('[a21ef_foto_grupo]');
      clearTimeout(esperaCopia);
      copiar.textContent = txt.usado;
      esperaCopia=setTimeout(()=>{ copiar.textContent=textoCopiar; },3000);
    } catch { window.getSelection().selectAllChildren(copiar.previousElementSibling); }
  };
  const usos=document.querySelector('#a21ef-usos');
  usos.onclick=async()=>{
    usos.disabled=true;
    const salida=document.querySelector('#a21ef-enlaces');
    salida.replaceChildren();
    elemento('span',salida).className='spinner is-active';
    try {
      const html=await solicitar('usos');
      salida.replaceChildren();
      if (!html) salida.textContent=txt.sinUsos;
      for(const enlace of new DOMParser().parseFromString(html,'text/html').links) {
        const url=new URL(enlace.href,location.href);
        if (!['https:','http:'].includes(url.protocol)) continue;
        if(salida.childNodes.length) salida.append(' · ');
        elemento('a',salida,enlace.textContent).href=url.href;
      }
      usos.hidden=true;
    } catch { salida.textContent=txt.errorVista; usos.disabled=false; }
  };
  async function solicitar(accion,datos={}) {
    let r, json;
    try {
      r = await fetch(ajax,{method:'POST',credentials:'same-origin',
        body:new URLSearchParams({action:'a21ef_'+accion,nonce:panel.dataset.nonce,...datos})});
    } catch { throw new Error(txt.errorConexion); }
    const error = txt.errorRespuesta.replace('{status}',String(r.status));
    try { json = await r.json(); } catch { throw new Error(error); }
    if (!r.ok || !json?.success) {
      throw new Error(typeof json?.data==='string' && json.data ? json.data : error);
    }
    return json.data;
  }
  // Diferenciar los fallos de AJAX de los del reproductor o sus ilustraciones.
  async function cargarVista(c) {
    try { return await import(c.motor); }
    catch { throw new Error(txt.errorRecursos); }
  }
  consulta.onclick = async () => {
    consulta.disabled = true;
    propuesta.replaceChildren();
    elemento('span',propuesta).className='spinner is-active';
    try {
      const fecha = await solicitar('registro');
      if (!fecha) throw new Error();
      propuesta.replaceChildren(fechaCompleta(fecha.split('-').reverse().join('/')),' · ');
      const usar = elemento('button',propuesta,txt.registro);
      usar.className = 'button-link';
      usar.type = 'button';
      usar.onclick = () => {
        if (fechaWeb.value === fecha) { propuesta.textContent = txt.guardado; return; }
        fechaWeb.value = fecha;
        fechaWeb.dispatchEvent(new Event('change'));
      };
    } catch { propuesta.textContent = txt.vacio; }
    finally { consulta.disabled = false; }
  };
  function describir(p) {
    const lista = detalle.querySelector('ul');
    lista.replaceChildren();
    const grupos = Object.entries(p.textos || {});
    const campos = grupos.reduce((n,[,g])=>n+Object.keys(g).length,0);
    const modificado=campos || p.inactivas.length || p.total!==1 || p.minutos!==5 || p.fecha ||
      !p.borrar || p.lugar!=='all' || Object.keys(p.propias).length || Object.keys(p.rangos).length ||
      Object.entries(p.campana || {}).some(([k,v])=>v!==({salida:33,llegada:67}[k]||0));
    detalle.hidden=!modificado;
    document.querySelector('#a21ef-restablecer').disabled=!modificado;
    const bytes = p.bytes ?? detalle.dataset.bytes;
    detalle.querySelector('summary').textContent = txt.borrado+' · '+bytes+' B · '+
      txt.apagadas+' '+p.inactivas.length+' · '+txt.cambios+' '+campos;
    const linea = t => elemento('li',lista,t);
    linea(txt.veces+' · '+p.total+' / '+txt.minutos+' · '+p.minutos);
    for (const e of Object.values(p.propias)) linea(e.nombre+' · '+corta(e.inicio)+' – '+corta(e.fin));
    linea(txt.limite+' · '+lugar.selectedOptions[0].text+(p.ids?' · '+p.ids:''));
    if (p.fecha) linea(txt.fechaWeb+' · ').append(fechaCompleta(p.fecha.split('-').reverse().join('/')));
    for (const [id,r] of Object.entries(p.rangos)) linea(bases[id].titulo+' · '+resumenFecha(r));
    for (const id of p.inactivas) linea(txt.apagadas+' · '+(bases[id]?.titulo || id));
    for (const [id,g] of grupos) {
      for (const [campo,valor] of Object.entries(g)) {
        linea((bases[id]?.titulo || id)+' · '+etiquetas[campo]+' · '+valor);
      }
    }
  }
  let escenaLocal, peticionLocal = 0;
  for (const boton of calendario.querySelectorAll('.a21ef-aqui')) {
    boton.addEventListener('click',async () => {
      const numero = ++peticionLocal;
      escenaLocal?.limpiar();
      boton.disabled = true;
      try {
        clearTimeout(pausa);
        await guardar();
        while (ocupado) await new Promise(resolve=>setTimeout(resolve,50));
        if (estado.classList.contains('error-guardado')) throw new Error(txt.fallored);
        if (estado.textContent.startsWith(txt.errorVista)) estado.textContent = '';
        const c = await solicitar('ver',{escena:boton.dataset.escena});
        const modulo = await cargarVista(c);
        if (numero !== peticionLocal) return;
        escenaLocal = modulo.preparar(c,()=>false,()=>{});
        try { await escenaLocal.mostrar(); } catch { throw new Error(txt.errorRecursos); }
      } catch (e) {
        if (numero === peticionLocal) estado.textContent = txt.errorVista+' '+e.message;
      } finally { boton.disabled = false; }
    });
  }
  const valores = () => ({
    campana:Object.fromEntries([...document.querySelectorAll('[data-campo]')].map(e=>
      [e.dataset.campo, Number(e.type==='checkbox'?e.checked:e.value)])),
    lugar:lugar.value, ids:manual()?listaIds().join(','):'',
    rangos:JSON.parse(JSON.stringify(rangos)),
    fecha:fechaWeb.value, propias:JSON.parse(JSON.stringify(propias)),
    total:Number(total.value), minutos:Number(minutos.value),
    inactivas:apagadas(), borrar:borrar.checked, textos:JSON.parse(JSON.stringify(textos))
  });
  // Un único editor para toda la tabla, creado solo al abrir una fila.
  const etiquetas = {titulo:txt.titulo, saludo:txt.saludo, adios:txt.adios, lluvia:txt.lluvia,
    izquierda:txt.izquierda, derecha:txt.derecha,cta:txt.cta,url:txt.url,descripcion:txt.descripcion,ocultar:txt.ocultar};
  let editor, abierto, pausa;
  function indicadores() {
    for (const control of controles) {
      const boton = control.closest('tr').querySelector('.a21ef-editar');
      const cambio = textos[control.value] || (control.value === 'reyes' && textos.inocentes);
      boton.classList.toggle('personal',!!cambio);
      boton.title = cambio ? txt.propio : txt.editar;
    }
  }
  function cerrarEditor() {
    editor?.remove();
    abierto?.setAttribute('aria-expanded','false');
    abierto?.removeAttribute('aria-controls');
    abierto = null;
    filtrar();
  }
  function elemento(tipo, padre, texto) {
    const nodo = document.createElement(tipo);
    if (texto) nodo.textContent = texto;
    padre.append(nodo);
    return nodo;
  }
  // Se aplican ambos extremos juntos para no mover la fila mientras se escribe.
  function fechasEditor(celda,id) {
    const base=originales[id];
    if (!base) return;
    const caja=elemento('form',celda);
    caja.className='a21ef-periodo';
    caja.dataset.clave=id;
    const arriba=elemento('div',caja);
    elemento('strong',arriba,txt.periodo+(id==='inocentes'?' · '+bases[id].titulo:''));
    const estadoFecha=elemento('small',arriba);
    const campo=(clave,etiqueta)=>{
      const label=elemento('label',caja,etiqueta);
      const input=elemento('input',label);
      input.name=clave;
      input.type='text';
      input.autocomplete='off';
      input.placeholder='dd/mm';
      input.maxLength=5;
      input.oninput=()=>input.setCustomValidity('');
      return input;
    };
    const inicio=campo('inicio',txt.desde), fin=campo('fin',txt.hasta);
    const aplicar=elemento('button',caja,txt.fechar);
    aplicar.className='button button-primary';
    aplicar.type='submit';
    const restaurar=elemento('button',caja,txt.reponer);
    restaurar.className='button-link';
    restaurar.type='button';
    const nota=elemento('small',caja);
    nota.setAttribute('role','status');
    function rellenar() {
      const dato=rangos[id] || base;
      inicio.value=corta(dato.inicio);
      fin.value=corta(dato.fin);
      inicio.setCustomValidity('');
      fin.setCustomValidity('');
      restaurar.hidden=!rangos[id];
      estadoFecha.textContent=rangos[id] ? txt.ajustada : txt.predeterminada;
      estadoFecha.classList.toggle('a21ef-azul',!!rangos[id]);
      restaurar.title=resumenFecha(base);
      const linea=id==='inocentes' ? txt.inocencia : txt.unDia;
      const extra=dato.inicio==='02-29'||dato.fin==='02-29'?' '+txt.soloBisiesto:'';
      nota.textContent=linea+extra+(rangos[id]?' '+txt.predeterminada+' · '+resumenFecha(base):'');
      if(lluvias.includes(id)) nota.textContent+=' '+txt.fechaCielo;
      nota.dataset.base=nota.textContent;
    }
    function actualizar() {
      rellenar();
      clearTimeout(pausa);
      guardar();
    }
    caja.onsubmit=e=>{
      e.preventDefault();
      const a=validarDia(inicio,true);
      if (!a) return;
      const b=validarDia(fin,false);
      if (b===null) return;
      rangos[id]={inicio:a,fin:a===b?'':b};
      actualizar();
    };
    restaurar.onclick=()=>{ delete rangos[id]; actualizar(); inicio.focus(); };
    rellenar();
  }
  function avisarCruces() {
    for (const caja of calendario.querySelectorAll('.a21ef-periodo')) {
      const clave=caja.dataset.clave;
      const id=clave==='inocentes'?'reyes':clave;
      const aviso=caja.lastElementChild;
      const coincide=rangos[clave] && Object.values(opciones).some(ids=>ids.includes(id) &&
        ids.some(k=>k!==id && !apagadas().includes(k)));
      aviso.classList.toggle('a21ef-aviso',!!coincide);
      aviso.textContent=aviso.dataset.base+(coincide?' '+txt.solapada:'');
    }
  }
  // Se comparte la vista y los campos entre el alta y la edición en línea.
  // La descarga copia solo la ilustración que ya está abierta. No se envía al servidor.
  function descarga(cabecera,muestra,clave) {
    const dibujos=muestra.firstElementChild?.shadowRoot?.querySelectorAll('svg.actor');
    if(!dibujos?.length) return;
    const menu=elemento('details',cabecera);
    const titulo=elemento('summary',menu,txt.exportar);
    titulo.className='button-link';
    const lista=elemento('div',menu);
    dibujos.forEach((dibujo,i)=>{
      const nombre=dibujo.closest('button').getAttribute('aria-label');
      if(dibujos.length>1) elemento('small',lista,nombre);
      const poses=dibujo.querySelector('.front,.frente,.reveal,.arm,.after,.rueda,.brazo')?[true,false]:[true];
      for(const quieto of poses) {
        const linea=elemento('div',lista);
        if(poses.length>1) elemento('span',linea,quieto?txt.frente:txt.perfil);
        for(const formato of ['svg','png']) {
          const boton=elemento('button',linea,formato.toUpperCase());
          boton.className='button-link';
          boton.type='button';
          boton.onclick=async()=>{
            boton.disabled=true;
            try {
              const archivo=await exportar(dibujo,quieto,formato);
              const a=document.createElement('a');
              a.href=URL.createObjectURL(archivo);
              a.download='a21ef-'+clave+'-'+(i+1)+(quieto?'-saludo.':'-marcha.')+formato;
              a.click();
              setTimeout(()=>URL.revokeObjectURL(a.href),30000);
              menu.open=false;
            } catch { muestra.textContent=txt.falloImagen; }
            finally { boton.disabled=false; }
          };
        }
      }
    });
    menu.onkeydown=e=>{ if(e.key==='Escape'){ e.stopPropagation(); menu.open=false; titulo.focus(); } };
  }
  async function exportar(dibujo,quieto,formato) {
    const copia=dibujo.cloneNode(true);
    copia.classList.toggle('parado',quieto);
    copia.classList.toggle('saludo',quieto);
    const v=copia.viewBox.baseVal;
    const factor=2048/Math.max(v.width,v.height);
    copia.setAttribute('width',Math.round(v.width*factor));
    copia.setAttribute('height',Math.round(v.height*factor));
    const estilo=document.createElementNS('http://www.w3.org/2000/svg','style');
    estilo.textContent='*{animation:none!important;transition:none!important}';
    copia.append(estilo);
    const svg=new Blob([new XMLSerializer().serializeToString(copia)],{type:'image/svg+xml'});
    if(formato==='svg') return svg;
    const img=new Image();
    img.src=URL.createObjectURL(svg);
    try {
      await img.decode();
      const lienzo=document.createElement('canvas');
      lienzo.width=img.naturalWidth;
      lienzo.height=img.naturalHeight;
      lienzo.getContext('2d').drawImage(img,0,0);
      return await new Promise((ok,error)=>lienzo.toBlob(blob=>blob?ok(blob):error(),'image/png'));
    } finally { URL.revokeObjectURL(img.src); }
  }
  function mensajes(celda,clave,boton,defecto,valores) {
    const borrador=!boton;
    defecto.descripcion ||= '';
    defecto.cta=txt.enlaceBase;
    defecto.url=txt.destino;
    const bloque = elemento('div',celda);
    bloque.className='a21ef-bloque';
    const grupo = elemento('fieldset',bloque);
    const vista = elemento('div',bloque);
    vista.className='a21ef-panel-vista';
    const cabecera=elemento('div',vista);
    cabecera.className='a21ef-vista';
    elemento('strong',cabecera,txt.aqui);
    const botones = elemento('div',vista);
    const muestra = elemento('div',vista);
    const estadoCta = elemento('small',vista);
    const reproducir = elemento('button',vista,txt.reproducir);
    reproducir.type='button';
    reproducir.hidden=borrador;
    reproducir.className = 'button';
    reproducir.onclick = () => boton.closest('tr').querySelector(
      '.a21ef-aqui[data-escena="'+(modo==='lluvia'?'noelgem':clave)+'"]').click();
    let modo = 'saludo', pintarVista;
    const modos = clave==='noel' ? ['saludo','lluvia','adios'] : ['saludo','adios'];
    for (const nombre of modos) {
      const b = elemento('button',botones,etiquetas[nombre]);
      b.type='button';
      b.className = 'button';
      b.onclick = () => { modo = nombre; refrescar(); };
    }
    const valoresVista = () => ({...defecto,...valores[clave]});
    function refrescar() {
      const v = valoresVista();
      const nacimiento=borrador ? Number(alta.elements.ano.value) : origen[clave];
      const edad = anoVista - nacimiento;
      const anos = Number.isFinite(edad) && nacimiento ? String(edad) : '';
      const titulo = v.titulo + (anos && !(v.titulo+v[modo]).includes('{edad}') ?
        ' · '+anos+' '+(edad===1 ? txt.edad1 : txt.edad2) : '');
      const formatear = valor => {
        const texto=valor.replaceAll('{edad}',anos);
        if(!horario(clave)) return texto;
        const avanza=clave==='adelanto';
        return texto.replaceAll('{cuando}','Mañana').replaceAll('{when}','Tomorrow')
          .replace(/\{(?:from|desde)\}/g,avanza?'02:00':'03:00')
          .replace(/\{(?:to|hasta)\}/g,avanza?'03:00':'02:00');
      };
      estadoCta.textContent = !v.url && valores[clave]?.cta ? txt.avisocta : '';
      [...botones.children].forEach((b,i)=>b.setAttribute('aria-pressed',String(modo===modos[i])));
      pintarVista?.(modo==='adios'?'':formatear(titulo),formatear(v[modo]),
        !v.ocultar && v.url ? v.cta : '',v.izquierda,v.derecha);
    }
    refrescar();
    solicitar('ver',{escena:clave}).then(async c=>{
      const modulo = await cargarVista(c);
      if (!vista.isConnected) return;
      c.muestra = muestra;
      try { pintarVista = await modulo.preparar(c,()=>false,()=>{}).mostrar(); }
      catch { throw new Error(txt.errorRecursos); }
      if(vista.isConnected) descarga(cabecera,muestra,clave);
      refrescar();
    }).catch(e=>{
      if (!vista.isConnected) return;
      muestra.setAttribute('role','alert');
      muestra.textContent=txt.errorVista+' '+e.message;
    });
    elemento('legend',grupo,defecto.titulo).className=clave==='inocentes'?'':'screen-reader-text';
    for (const [tipo,base] of Object.entries(defecto)) {
      const caja = elemento('div',grupo);
      const label = elemento('label',caja,etiquetas[tipo]);
      const meta = elemento('small',caja);
      const campo = elemento(tipo==='descripcion'?'textarea':'input',caja);
      meta.id = 'a21ef-hint-'+clave+'-'+tipo;
      campo.setAttribute('aria-describedby',meta.id);
      if (tipo!=='descripcion') campo.type='text'; else campo.rows=3;
      campo.id = label.htmlFor = 'a21ef-'+clave+'-'+tipo;
      campo.value = valores[clave]?.[tipo] ?? base;
      const max = ({izquierda:6,derecha:6,titulo:60,adios:60,cta:32,url:1024,descripcion:500})[tipo] || 80;
      const restaurar = elemento('button',caja,txt.restaurar);
      restaurar.type = 'button';
      restaurar.setAttribute('aria-label',txt.restaurar+' · '+etiquetas[tipo]);
      restaurar.className = 'button-link';
      function mostrar() {
        const propio = !!valores[clave]?.[tipo];
        meta.textContent = (propio ? txt.personal : txt.normal) +
          ' · ' + Array.from(campo.value).length + '/' + max;
        restaurar.hidden = !propio;
      }
      function cambiar() {
        campo.value = Array.from(campo.value).slice(0,max).join('');
        const valor = campo.value.trim();
        if (borrador) {
          for(const otro of grupo.querySelectorAll('input')) {
            if(otro.validationMessage===txt.avisocta) otro.setCustomValidity('');
          }
        }
        if (tipo==='url') {
          let correcta = !valor;
          try {
            if (/^(https?:\/\/|\/(?!\/))/i.test(valor) && !/[\s\\]/.test(valor)) {
              const url = new URL(valor,location.origin);
              correcta = !url.username && !url.password;
            }
          } catch {}
          campo.setCustomValidity(correcta?'':txt.enlace);
          if (!correcta) { meta.textContent = txt.enlace; return; }
        }
        if (!valor || valor === (defecto[tipo] || '')) {
          if (valores[clave]) {
            delete valores[clave][tipo];
            if (!Object.keys(valores[clave]).length) delete valores[clave];
          }
        } else {
          valores[clave] ||= {};
          valores[clave][tipo] = valor;
        }
        mostrar();
        refrescar();
        if (borrador) return;
        indicadores();
        clearTimeout(pausa);
        pausa = setTimeout(guardar,600);
      }
      campo.addEventListener('input',e => { if (!e.isComposing) cambiar(); });
      campo.addEventListener('compositionend',cambiar);
      campo.addEventListener('change',() => {
        if (!campo.validity.valid) { campo.reportValidity(); return; }
        campo.value = campo.value.trim() || defecto[tipo] || '';
        mostrar();
        if (borrador) return;
        clearTimeout(pausa);
        guardar();
      });
      restaurar.onclick = () => { campo.value = defecto[tipo] || ''; cambiar(); campo.focus(); };
      mostrar();
    }
    const ocultar=elemento('label',grupo,txt.ocultar);
    const check=document.createElement('input');
    check.type='checkbox';
    check.checked=!!valores[clave]?.ocultar;
    ocultar.prepend(check);
    check.onchange=()=>{
      if(check.checked) (valores[clave] ||= {}).ocultar='1';
      else if(valores[clave]) {
        delete valores[clave].ocultar;
        if(!Object.keys(valores[clave]).length) delete valores[clave];
      }
      refrescar();
      if(!borrador) guardar();
    };
    return refrescar;
  }
  function editar(boton,id) {
    if(!alta.hidden) { if(!confirm(txt.perder)) return; alta.reset(); }
    const repetir = abierto === boton;
    cerrarEditor();
    if (repetir) return;
    abierto = boton;
    boton.setAttribute('aria-expanded','true');
    editor = document.createElement('tr');
    editor.className = 'a21ef-editor';
    editor.id = 'a21ef-editor-'+id;
    boton.setAttribute('aria-controls',editor.id);
    boton.closest('tr').after(editor);
    const celda = elemento('td',editor);
    celda.colSpan = 6;
    if (propias[id]) {
      const herramientas = elemento('p',celda);
      const cambiar = elemento('button',herramientas,txt.modificar);
      cambiar.className = 'button';
      cambiar.onclick = () => formulario(id);
      const eliminar = elemento('button',herramientas,txt.quitar);
      eliminar.className = 'button-link-delete';
      eliminar.onclick = () => {
        if (!confirm(txt.confirmar)) return;
        avisoRecarga='delete';
        delete propias[id];
        delete textos[id];
        boton.closest('tr').querySelector('.a21ef-evento').checked = true;
        clearTimeout(pausa);
        guardar();
      };
      if (Object.values(opciones).some(ids=>ids.includes(id) && ids.length>1)) {
        elemento('p',celda,txt.conflicto).className='a21ef-aviso';
      }
    }
    for (const clave of id === 'reyes' ? ['reyes','inocentes'] : [id]) {
      fechasEditor(celda,clave);
      if(horario(clave)) elemento('p',celda,txt.reloj);
      mensajes(celda,clave,boton,bases[clave],textos);
    }
    const nota = elemento('p',celda,txt.nota);
    const cerrar = elemento('button',nota,txt.cerrar);
    cerrar.type = 'button';
    cerrar.className = 'button button-small';
    cerrar.onclick = () => { cerrarEditor(); boton.focus(); };
    editor.addEventListener('keydown',e => { if (e.key === 'Escape') cerrar.click(); });
    avisarCruces();
    editor.querySelector('input')?.focus({preventScroll:true});
  }
  for (const c of controles) {
    const b = c.closest('tr').querySelector('.a21ef-editar');
    b.onclick = () => editar(b,c.value);
  }
  indicadores();
  // Los filtros no cambian la programación. Las acciones en lote usan los interruptores visibles o todos.
  const [buscar,mes,tema,filtro,reset,grupoLote,aplicar,deshacer,lugar,ids] =
    ['buscar','mes','tema','estado','reset','grupo','aplicar','deshacer','lugar','ids'].map(
      k=>document.querySelector('#a21ef-'+k));
  lugar.value = lugar.dataset.actual;
  const manual = () => ['only','except'].includes(lugar.value);
  const listaIds = () => [...new Set(ids.value.split(/[, ]+/).filter(Boolean))];
  function alcance() {
    ids.parentElement.hidden = !manual();
    lugar.closest('details').querySelector('summary span').textContent = lugar.selectedOptions[0].text;
    ids.setCustomValidity(!manual() || (listaIds().length>0 && listaIds().length<=100 &&
      listaIds().every(n=>/^[1-9][0-9]{0,9}$/.test(n))) ? '' : txt.ids);
  }
  alcance();
  lugar.onchange = () => {
    alcance();
    if (manual() && !ids.validity.valid) ids.focus();
    else guardar();
  };
  ids.oninput = alcance;
  ids.onchange = () => { if (ids.reportValidity()) guardar(); };
  const limpio = s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  function plegar() {
    for (const c of controles) {
      const td = c.closest('tr').querySelector('.a21ef-fecha');
      const partes = [...td.querySelectorAll('.a21ef-tramo')];
      const principal = partes.find(t=>t.querySelector('.a21ef-marca-hoy')) ||
        partes.find(t=>t.querySelector('.a21ef-marca')) || partes[0];
      if (!principal) continue;
      td.prepend(principal);
      if (lluvias.includes(c.value)) {
        const info = elemento('abbr',principal,'≈');
        info.title = txt.aprox;
        info.setAttribute('aria-label',txt.aprox);
      }
      if (partes.length<2) continue;
      const boton = elemento('button',principal);
      boton.className = 'button-link a21ef-mas';
      const cambiar = mostrar=>{
        boton.setAttribute('aria-expanded',String(mostrar));
        boton.title = mostrar ? txt.menos : partes.length===2 ? txt.intervalo :
          txt.intervalos.replace('{n}',partes.length-1);
        boton.setAttribute('aria-label',boton.title+' · '+c.getAttribute('aria-label'));
        boton.textContent = mostrar ? '−' : '+'+(partes.length-1);
        for (const t of partes) t.hidden = !mostrar && t!==principal;
      };
      cambiar(false);
      boton.onclick = ()=>cambiar(boton.getAttribute('aria-expanded')==='false');
    }
  }
  function filtrar() {
    const q = limpio(buscar.value.trim());
    const m = Number(mes.value);
    const claves = new Set();
    if (m) for (const [d,lista] of Object.entries(opciones)) {
      if (Math.floor(Number(d)/100)===m) lista.forEach(id=>claves.add(id));
    }
    let n=0;
    for (const fila of calendario.querySelectorAll('tbody tr[data-tema]')) {
      const c=fila.querySelector('.a21ef-evento');
      const id=c.value;
      for(const td of fila.querySelectorAll('.a21ef-titulo,.a21ef-personaje')) td.title=td.textContent.trim();
      const grupos=[textos[id],id==='reyes' && textos.inocentes].filter(Boolean);
      const coincide = !filtro.value || ({propias:!!propias[id],on:c.checked,off:!c.checked,edit:grupos.length||propias[id]||ajustada(id),dates:ajustada(id),
        cta:!(textos[id]?.ocultar) && (textos[id]?.url || txt.destino)})[filtro.value];
      fila.hidden = !coincide || (!!m && !claves.has(id)) || (!!tema.value && tema.value!==fila.dataset.tema)
        || (!!q && !limpio(fila.textContent+' '+Object.values(bases[id]).join(' ')).includes(q));
      if (!fila.hidden) fila.querySelector('.a21ef-num').textContent=String(++n);
      if (abierto && fila.contains(abierto)) editor.hidden = fila.hidden;
    }
    reset.hidden = !(q || m || tema.value || filtro.value);
    grupoLote.options[0].hidden=reset.hidden;
    grupoLote.value=reset.hidden?'all':'visible';
    calendario.querySelector('.a21ef-resultados').textContent = n ?
      txt.filas.replace('{n}',n).replace('{total}',controles.length) : txt.ninguna;
  }
  for (const c of [buscar,mes,tema,filtro]) c.oninput=filtrar;
  reset.onclick=()=>{ buscar.value=mes.value=tema.value=filtro.value=''; filtrar(); buscar.focus(); };
  const lote=document.querySelector('.a21ef-lote');
  const accion=document.querySelector('#a21ef-accion');
  const avisos=document.querySelector('#a21ef-avisos');
  let respaldo, avisoRecarga='', resultado='';
  function informar(mensaje, reversible=false) {
    avisos.replaceChildren();
    const caja=elemento('div',avisos);
    caja.className='notice notice-success inline is-dismissible';
    const p=elemento('p',caja,mensaje+' ');
    if (reversible) {
      const enlace=elemento('button',p,txt.deshacer);
      enlace.className='button-link';
      enlace.onclick=()=>deshacer.click();
    }
    const cerrar=elemento('button',caja);
    cerrar.className='notice-dismiss';
    cerrar.setAttribute('aria-label',txt.cerrarAviso);
    cerrar.onclick=()=>caja.remove();
  }
  function aplicarCambios(mensaje) {
    lote.open=false;
    resultado=mensaje;
    actualizarCalendario();
    avisarCruces();
    guardar();
  }
  aplicar.onclick=()=>{
    if(ocupado || !ids.validity.valid) return;
    const todos=grupoLote.value==='all';
    const lista=controles.filter(c=>todos || !c.closest('tr').hidden);
    const modificados=lista.filter(c=>accion.value==='flip' || c.checked!==(accion.value==='on'));
    if(!modificados.length) { estado.textContent=txt.sinCambios; lote.open=false; return; }
    const filtros=[buscar.value,...[mes,tema,filtro].filter(el=>el.value).map(el=>el.selectedOptions[0].text)];
    const alcance=grupoLote.selectedOptions[0].text+(todos?'':' · '+filtros.filter(Boolean).join(', '));
    if (!confirm(txt.confirmarLote.replace('{action}',accion.selectedOptions[0].text)
      .replace('{n}',modificados.length).replace('{total}',lista.length).replace('{scope}',()=>alcance))) return;
    respaldo=new Map(modificados.map(c=>[c,c.checked]));
    for(const c of modificados) c.checked=!c.checked;
    deshacer.hidden=false;
    aplicarCambios(txt.hecho.replace('{n}',modificados.length));
  };
  deshacer.onclick=()=>{
    if(!respaldo || ocupado) return;
    for(const [c,valor] of respaldo) c.checked=valor;
    respaldo=null;
    deshacer.hidden=true;
    aplicarCambios(txt.deshecho);
  };
  // Las variantes flotan sobre la tabla sin aumentar el alto de la fila.
  const menus=[...calendario.querySelectorAll('.a21ef-variantes')];
  menus.push(lote);
  for (const menu of menus) {
    menu.ontoggle=()=>{
      if (!menu.open) return;
      for (const otro of menus) if (otro!==menu) otro.open=false;
      const caja=menu.querySelector('ul,div');
      const r=menu.getBoundingClientRect();
      menu.classList.toggle('arriba',innerHeight-r.bottom < caja.offsetHeight+16 && r.top>caja.offsetHeight+50);
    };
    menu.addEventListener('keydown',e=>{
      if (e.key==='Escape') { menu.open=false; menu.querySelector('summary').focus(); }
    });
    menu.addEventListener('click',e=>{ if(e.target.closest('li button,li a')) menu.open=false; });
    menu.addEventListener('focusout',e=>{ if (e.relatedTarget && !menu.contains(e.relatedTarget)) menu.open=false; });
  }
  document.addEventListener('click',e=>{ for(const m of menus) if(!m.contains(e.target)) m.open=false; });
  document.querySelector('#a21ef-propias').onclick=()=>{
    buscar.value=mes.value=tema.value='';
    filtro.value='propias';
    filtrar();
    calendario.scrollIntoView();
  };
  const campana=document.querySelector('#a21ef-campana');
  for(const campo of campana.querySelectorAll('[data-campo]')) {
    if(campo.type==='range') {
      const valor=campana.querySelector('output[for="'+campo.id+'"]');
      campo.oninput=()=>{
        valor.textContent=campo.value+' %';
        campo.setAttribute('aria-valuetext',valor.textContent);
        campo.parentElement.style.setProperty('--'+campo.dataset.campo,campo.value+'%');
      };
      campo.oninput();
    }
    campo.onchange=async ()=>{
      const pagina=campo.dataset.campo==='pagina';
      if(pagina && ocupado) { campo.value=guardado.campana.pagina; return; }
      if(pagina && !alta.hidden && !confirm(txt.perder)) { campo.value=guardado.campana.pagina; return; }
      await guardar();
      if(pagina && !ocupado && !estado.classList.contains('error-guardado')) location.reload();
    };
  }
  for(const busqueda of campana.querySelectorAll('.a21ef-selector details')) {
    const entrada=busqueda.querySelector('input');
    const [buscarLista,mas]=busqueda.querySelectorAll('button');
    const info=busqueda.querySelector('[role=status]');
    const lista=busqueda.previousElementSibling;
    let pagina=1;
    async function consultar(n) {
      entrada.disabled=buscarLista.disabled=mas.disabled=true;
      try {
        const r=await solicitar('buscar',{campo:lista.dataset.campo,texto:entrada.value.trim(),pagina:n});
        if(n===1) for(const op of [...lista.options]) if(!op.selected && op.value!=='0') op.remove();
        for(const it of r.items) {
          if(String(it.id)!==lista.value) lista.add(new Option(it.nombre,it.id));
        }
        pagina=n;
        mas.hidden=!r.mas;
        info.textContent=txt.resultados.replace('{n}',r.items.length);
        if(r.items.length) lista.focus();
      } catch { info.textContent=txt.fallo; }
      finally { entrada.disabled=buscarLista.disabled=mas.disabled=false; }
    }
    entrada.onkeydown=e=>{ if(e.key==='Enter') { e.preventDefault(); consultar(1); } };
    entrada.oninput=()=>{ mas.hidden=true; };
    buscarLista.onclick=()=>consultar(1);
    mas.onclick=()=>consultar(pagina+1);
  }
  async function enviar(datos) {
    const respuesta=await fetch(ajax,{method:'POST',body:new URLSearchParams({nonce:panel.dataset.nonce,...datos})});
    const json=await respuesta.json();
    if(!respuesta.ok || !json.success) throw new Error(typeof json.data==='string'?json.data:txt.fallo);
  }
  for(const b of campana.querySelectorAll('[data-operacion]')) b.onclick=async ()=>{
    if(ocupado || (!alta.hidden && !confirm(txt.perder)) || (b.dataset.aviso && !confirm(b.dataset.aviso))) return;
    b.disabled=true;
    try {
      await enviar({action:'a21ef_pagina',operacion:b.dataset.operacion,
        slug:document.querySelector('#a21ef-slug')?.value||'',pagina:guardado.campana.pagina,huella:b.dataset.huella||''});
      location.reload();
    } catch(e) { alert(e.message); b.disabled=false; }
  };
  // Las copias portátiles excluyen las referencias a páginas y cupones locales.
  const claveCopia='a21ef-copia-'+location.pathname+panel.dataset.url;
  const archivo=document.querySelector('#a21ef-archivo');
  const recuperar=document.querySelector('#a21ef-recuperar');
  try { recuperar.hidden=!sessionStorage.getItem(claveCopia); } catch {}
  document.querySelector('#a21ef-previos').hidden=recuperar.hidden;
  document.querySelector('#a21ef-exportar').onclick=()=>{
    const copia=valores();
    delete copia.campana.pagina;
    delete copia.campana.cupon;
    const a=document.createElement('a');
    a.href=URL.createObjectURL(new Blob([JSON.stringify({a21:1,datos:copia},null,2)],{type:'application/json'}));
    a.download='a21-efemerides.json';
    a.click();
    setTimeout(()=>URL.revokeObjectURL(a.href),1000);
  };
  async function sustituir(p,deshacer=false,reinicio=false,altaManual=false) {
    if(ocupado || !p || typeof p.borrar!=='boolean' || !Array.isArray(p.inactivas) ||
      !p.textos || !p.rangos || !p.propias || !p.campana) throw new Error(txt.fallo);
    const mensaje=(reinicio?txt.reiniciar:txt.sustituir)+'\n'+txt.veces+' · '+p.total+' · '+txt.apagadas+' · '+p.inactivas.length+
      ' · '+txt.cambios+' · '+Object.keys(p.textos).length;
    if(!altaManual && !confirm(mensaje)) return;
    const copia=JSON.stringify(guardado);
    await enviar({action:'a21ef_guardar',total:p.total,minutos:p.minutos,borrar:Number(p.borrar),
      lugar:p.lugar,ids:p.ids,fecha:p.fecha,recalcular:1,campana:JSON.stringify(p.campana),
      propias:JSON.stringify(p.propias),inactivas:JSON.stringify(p.inactivas),
      rangos:JSON.stringify(p.rangos),textos:JSON.stringify(p.textos).replace(/%/g,'\\u0025')});
    if(altaManual) return;
    try {
      if(deshacer) sessionStorage.removeItem(claveCopia);
      else sessionStorage.setItem(claveCopia,copia);
    } catch {}
    location.reload();
  }
  recuperar.onclick=()=>sustituir(JSON.parse(sessionStorage.getItem(claveCopia)),true).catch(()=>alert(txt.fallo));
  document.querySelector('#a21ef-restablecer').onclick=()=>sustituir({total:1,minutos:5,borrar:true,
    lugar:'all',ids:'',fecha:'',inactivas:[],textos:{},propias:{},rangos:{},campana:{}},false,true).catch(()=>alert(txt.fallo));
  document.querySelector('#a21ef-importar').onclick=()=>archivo.click();
  archivo.onchange=async ()=>{
    try {
      if(!archivo.files.length) return;
      if(archivo.files[0].size>1000000) throw new Error();
      const f=JSON.parse(await archivo.files[0].text());
      if(f.a21!==1) throw new Error();
      for(const k of ['pagina','cupon']) f.datos.campana[k]=guardado.campana[k];
      await sustituir(f.datos);
    } catch { alert(txt.fallo); }
    finally { archivo.value=''; }
  };

  let guardado = valores();
  describir(guardado);
  let pendiente = null;
  let aviso;
  let ocupado = false;
  function pintar() {
    const n = Number(total.value), m = Number(minutos.value);
    for (const barra of [total,minutos]) {
      const pos=Number(barra.value)-Number(barra.min);
      const pasos=Number(barra.max)-Number(barra.min);
      barra.style.setProperty('--avance',100*pos/pasos+'%');
      [...barra.nextElementSibling.children].forEach((marca,i)=>marca.classList.toggle('elegida',i===pos));
    }
    total.previousElementSibling.textContent = n;
    minutos.previousElementSibling.textContent = m + ' min';
    minutos.disabled = n < 2;
    total.setAttribute('aria-valuetext',txt.veces+' '+n);
    minutos.setAttribute('aria-valuetext',txt.minutos+' '+m);
    resumen.textContent = n === 0 ? txt.cero : n === 1 ? txt.una :
      txt.varias.replace('{n}',n).replace('{m}',m);
  }
  async function guardar() {
    // Agrupa cambios rápidos y escribe siempre el último valor elegido.
    if (manual() && !ids.validity.valid) {
      lugar.closest('details').open=true; ids.reportValidity(); return;
    }
    const actual = valores();
    if (!ocupado && !estado.classList.contains('error-guardado') && JSON.stringify(actual) === JSON.stringify(guardado)) { return; }
    pendiente = actual;
    if (ocupado) { return; }
    ocupado = true;
    while (pendiente) {
      const envio = pendiente;
      pendiente = null;
      estado.classList.remove('error-guardado','notice','notice-error','inline');
      clearTimeout(aviso);
      estado.textContent = txt.guardando;
      elemento('span',estado).className='spinner is-active';
      try {
        const respuesta = await fetch(ajax, {method:'POST', credentials:'same-origin',
          body:new URLSearchParams({action:'a21ef_guardar', nonce:panel.dataset.nonce, ...envio,
            campana:JSON.stringify(envio.campana), rangos:JSON.stringify(envio.rangos),
            ...(JSON.stringify(guardado.rangos)!==JSON.stringify(envio.rangos)?{recalcular:1}:{}),
            textos:JSON.stringify(envio.textos).replace(/%/g,'\\u0025'), inactivas:JSON.stringify(envio.inactivas), propias:JSON.stringify(envio.propias), borrar:Number(envio.borrar)})});
        const json = await respuesta.json();
        if (!respuesta.ok || !json.success) { throw new Error(); }
        const recargar = envio.fecha !== guardado.fecha || JSON.stringify(envio.propias) !== JSON.stringify(guardado.propias);
        guardado = {...envio, textos:json.data.textos || {}};
        if (json.data.opciones) {
          const y=abierto?.getBoundingClientRect().top;
          opciones=json.data.opciones;
          actualizarCalendario();
          avisarCruces();
          if (abierto && !editor.hidden) window.scrollBy(0,abierto.getBoundingClientRect().top-y);
        }
        detalle.dataset.bytes = json.data.bytes;
        describir(guardado);
        if (recargar && !pendiente) {
          if (avisoRecarga) history.replaceState(null,'','#a21ef-'+avisoRecarga+'-'+volver);
          location.reload(); return;
        }
        if (!pendiente && JSON.stringify(textos) === JSON.stringify(envio.textos)) {
          textos = JSON.parse(JSON.stringify(guardado.textos));
          indicadores();
          if (!abierto) filtrar();
        }
        if(resultado && !pendiente) {
          informar(resultado,!!respaldo);
          resultado='';
        }
        estado.textContent = txt.guardado;
        aviso = setTimeout(() => { estado.textContent = ''; }, 1800);
      } catch {
        if (!pendiente) {
          alta.querySelector('[type=submit]').disabled=false;
          estado.classList.add('error-guardado','notice','notice-error','inline');
          estado.textContent = txt.fallored+' ';
          const reintentar = elemento('button',estado,txt.reintentar);
          reintentar.className='button-link';
          reintentar.onclick=guardar;
        }
      }
    }
    ocupado = false;
  }
  fechaWeb.onchange = () => {
    if (fechaWeb.validity.valid) guardar();
  };

  for (const barra of [total,minutos]) {
    barra.addEventListener('input', () => { pintar(); estado.textContent = ''; });
    barra.addEventListener('change', guardar);
  }
  for (const control of [...controles, borrar]) {
    control.addEventListener('change', () => {
      respaldo?.delete(control);
      if(respaldo && !respaldo.size) { respaldo=null; deshacer.hidden=true; avisos.replaceChildren(); }
      actualizarCalendario();
      avisarCruces();
      guardar();
    });
  }
  actualizarCalendario();
  pintar();
  const cambio=location.hash.match(/^#a21ef-(add|delete|edit)-(local[a-f0-9]{12})?$/);
  if(cambio) {
    informar(cambio[1]==='add'?txt.avisoAlta:cambio[1]==='delete'?txt.avisoBaja:txt.guardado);
    const fila=controles.find(c=>c.value===cambio[2]);
    fila?.closest('tr').scrollIntoView({block:'center'});
    history.replaceState(null,'',location.pathname+location.search);
  }
  // Solo en esta página. Cada botón visible recibe tres turnos, sin guardar marcas.
  const pie = document.querySelector('.a21ef-autor');
  const reducir = matchMedia('(prefers-reduced-motion: reduce)');
  if (!pie || !window.IntersectionObserver || reducir.matches) return;
  const botones = [...pie.querySelectorAll('a.button')];
  const visibles = new Set();
  const turnos = botones.map(() => 0);
  let anterior = -1, activo, espera, fin, reposo = 0;
  function parar() {
    clearTimeout(espera);
    clearTimeout(fin);
    activo?.classList.remove('a21ef-pulso');
    activo = null;
  }
  function iniciar() {
    if (document.hidden || reducir.matches || activo) return;
    for (let i = 1; i <= botones.length; i++) {
      const n = (anterior + i) % botones.length;
      if (turnos[n] >= 3 || !visibles.has(botones[n])) continue;
      anterior = n;
      activo = botones[n];
      activo.classList.add('a21ef-pulso');
      fin = setTimeout(() => {
        turnos[n]++;
        activo.classList.remove('a21ef-pulso');
        activo = null;
        reposo = performance.now() + 2000;
        if (turnos.every(t => t === 3)) {
          observador.disconnect();
          window.removeEventListener('scroll', desplazar);
          document.removeEventListener('visibilitychange', revisarPie);
          reducir.removeEventListener?.('change', revisarPie);
        } else {
          programar();
        }
      }, 2000);
      return;
    }
  }
  function programar() {
    clearTimeout(espera);
    if (!activo && !document.hidden && !reducir.matches && visibles.size) {
      espera = setTimeout(iniciar, Math.max(1000, reposo - performance.now()));
    }
  }
  function revisarPie() {
    if (document.hidden || reducir.matches || (activo && !visibles.has(activo))) parar();
    programar();
  }
  function desplazar() {
    if (visibles.size && !activo) programar();
  }
  const observador = new IntersectionObserver(entradas => {
    for (const e of entradas) {
      if (e.intersectionRatio >= 0.95) visibles.add(e.target);
      else visibles.delete(e.target);
    }
    revisarPie();
  }, {threshold:0.95});
  botones.forEach(b => observador.observe(b));
  window.addEventListener('scroll', desplazar, {passive:true});
  document.addEventListener('visibilitychange', revisarPie);
  reducir.addEventListener?.('change', revisarPie);
})();
