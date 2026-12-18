// El enlace a la tienda y el código siguen disponibles sin permiso de portapapeles.
for (const boton of document.querySelectorAll('.a21ef-regalo button[data-ok]')) {
  boton.hidden=false;
  boton.setAttribute('aria-live','polite');
  const inicial=boton.textContent;
  let espera;
  boton.onclick=async ()=>{
    const codigo=boton.previousElementSibling;
    try {
      await navigator.clipboard.writeText(codigo.textContent);
      clearTimeout(espera);
      boton.textContent=boton.dataset.ok;
      espera=setTimeout(()=>{ boton.textContent=inicial; },3000);
    } catch { window.getSelection().selectAllChildren(codigo); }
  };
}
