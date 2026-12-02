<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Papelería · Inventario</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&display=swap" rel="stylesheet">
<style>
:root{--navy:#15213E;--bg:#F3F5FB;--line:#DDE3F1;--text:#1D2433;--muted:#5E6880;--yellow:#FFC93C;--coral:#E8466B;
--font:"Bricolage Grotesque","Segoe UI",system-ui,-apple-system,sans-serif}
*{box-sizing:border-box}
html{background:var(--bg)}
body{margin:0;font:400 16px/1.5 var(--font);color:var(--text)}
button,input,select,textarea{font:inherit;color:inherit}
:focus-visible{outline:3px solid #5B7CFA;outline-offset:2px}

.hero{background:var(--navy);color:#fff;padding:32px 20px 92px;position:relative;overflow:hidden}
.hero-in{max-width:1080px;margin:0 auto;position:relative;z-index:1}
.hero-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.status{display:inline-flex;align-items:center;gap:8px;font-size:.85rem;background:rgba(255,255,255,.1);padding:6px 12px;border-radius:99px}
.dot{width:9px;height:9px;border-radius:50%;background:#9AA4BF}.dot.on{background:#4ADE9B}.dot.off{background:#FF7A93}
.logout-btn{background:rgba(255,255,255,.12);color:#fff;border:1px solid rgba(255,255,255,.25);padding:6px 14px;border-radius:99px;font-size:.85rem;font-weight:600;cursor:pointer}
.logout-btn:hover{background:rgba(255,255,255,.22)}
h1{margin:22px 0 10px;font-size:clamp(3.2rem,10vw,6rem);line-height:.92;font-weight:800;letter-spacing:-.035em}
.lead{margin:0;max-width:32ch;font-size:1.15rem;color:#C9D2EA}
.pencils{position:absolute;right:max(8px,calc(50% - 530px));top:-24px;display:flex;align-items:flex-start;gap:9px;transform:rotate(16deg);transform-origin:top right}
.pencils i{display:block;width:26px;height:var(--h);clip-path:polygon(0 0,100% 0,100% 88%,50% 100%,0 88%);
  background:linear-gradient(to bottom,var(--p) 0 74%,#F1D3A8 74% 90%,#2A2F3D 90%);box-shadow:inset 6px 0 0 rgba(255,255,255,.22),inset -6px 0 0 rgba(0,0,0,.16)}

.wrap{max-width:1080px;margin:0 auto;padding:0 20px 56px}
.tools{position:relative;z-index:2;margin-top:-46px;background:#fff;border-radius:18px;padding:16px;display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;box-shadow:0 16px 36px rgba(21,33,62,.18)}
.field{display:flex;flex-direction:column;gap:4px}
.field label{font-size:.8125rem;font-weight:600;color:var(--muted)}
.line{border:2px solid var(--line);background:#F7F9FD;padding:9px 12px;border-radius:10px;min-width:0}
.line:focus{outline:none;border-color:#5B7CFA;background:#fff}
.grow{flex:1 1 240px}.grow .line{width:100%}
.btn{border:2px solid var(--navy);background:var(--navy);color:#fff;padding:10px 20px;font-weight:700;cursor:pointer;border-radius:10px}
.btn:hover{background:#22335F;border-color:#22335F}
.btn.new{background:var(--yellow);border-color:var(--yellow);color:var(--navy)}
.btn.new::before{content:"+";font-weight:800;margin-right:8px}
.btn.new:hover{background:#FFD866;border-color:#FFD866}
.btn.ghost{background:transparent;color:var(--navy)}
.btn.ghost:hover{background:rgba(21,33,62,.07)}
.btn.danger{background:var(--coral);border-color:var(--coral)}
.count{margin:20px 4px 12px;color:var(--muted);font-size:.9rem}

.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-top:20px}
.tab-panel{margin-top:16px}
.sec-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.sec-head h2{margin:0;color:var(--navy);font-size:1.35rem}

.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px}
.card{--c:#FFB703;background:#fff;border-radius:16px;border:1px solid var(--line);border-top:8px solid var(--c);padding:16px 18px 14px;display:flex;flex-direction:column;gap:8px}
.card:hover{border-color:var(--c)}
.tag{display:flex;justify-content:space-between;align-items:center;gap:8px}
.chip{background:color-mix(in srgb,var(--c) 24%,#fff);color:var(--navy);font-size:.8125rem;font-weight:700;padding:3px 10px;border-radius:99px}
.code{font-size:.8125rem;color:var(--muted);font-variant-numeric:tabular-nums}
.card h3{margin:4px 0 0;font-size:1.2rem;line-height:1.2;color:var(--navy)}
.meta{margin:0;font-size:.9rem;color:var(--muted);min-height:1.4em}
.meta b{color:var(--text);margin-right:6px}
.bar{height:6px;border-radius:9px;background:#E9EDF7;overflow:hidden;margin-top:4px}
.bar i{display:block;height:100%;background:var(--c);border-radius:9px}
.bar.low i{background:var(--coral)}
.foot{display:flex;justify-content:space-between;align-items:baseline;gap:8px}
.price{font-size:1.7rem;font-weight:800;letter-spacing:-.02em;color:var(--navy);font-variant-numeric:tabular-nums}
.stk{font-size:.85rem;color:var(--muted)}.stk.low{color:var(--coral);font-weight:700}
.acts{display:flex;gap:6px;border-top:1px solid var(--line);padding-top:8px;margin-top:auto}
.link{border:0;background:none;padding:6px 10px;cursor:pointer;color:var(--navy);font-weight:700;border-radius:8px}
.link:hover{background:rgba(21,33,62,.07)}.link.del{color:var(--coral)}

.msg{padding:32px 4px;max-width:46ch}.msg p{margin:0 0 12px}

dialog{border:0;border-radius:18px;padding:0;width:min(540px,calc(100vw - 24px));background:#fff;color:var(--text);box-shadow:0 24px 60px rgba(21,33,62,.35)}
dialog::backdrop{background:rgba(21,33,62,.55)}
dialog[open]{animation:pop .16s ease-out}
@keyframes pop{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
.dlg{padding:26px}
.dlg h2{margin:0 0 16px;color:var(--navy);font-size:1.6rem}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:12px 16px}
.grid2 .full{grid-column:1/-1}
.line.box{width:100%}
.errs{margin:14px 0 0;padding:10px 12px 10px 30px;border-left:4px solid var(--coral);background:#FDECEF;border-radius:6px;font-size:.9375rem}
.errs:empty{display:none}
.foot-btns{display:flex;justify-content:flex-end;gap:8px;margin-top:20px}

#toast{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);background:var(--navy);color:#fff;padding:12px 18px;border-radius:12px;max-width:calc(100vw - 24px);opacity:0;pointer-events:none;font-weight:600}
#toast.show{opacity:1;transition:opacity .15s}#toast.err{background:var(--coral)}
.log{max-width:1080px;margin:0 auto;padding:0 20px 40px;font-size:.8125rem;color:var(--muted)}
.log summary{cursor:pointer}
.log ol{margin:8px 0 0;padding-left:20px;font-family:ui-monospace,Consolas,monospace}

@media (max-width:640px){
  .hero{padding-bottom:84px}.pencils{opacity:.35}
  .grid2{grid-template-columns:1fr}
}
@media (prefers-reduced-motion:reduce){dialog[open]{animation:none}#toast.show{transition:none}}
</style>
</head>
<body>
<header class="hero">
  <div class="pencils" aria-hidden="true">
    <i style="--p:#FFB703;--h:250px"></i><i style="--p:#FB6F92;--h:210px"></i><i style="--p:#2EC4B6;--h:270px"></i>
    <i style="--p:#7B6CF6;--h:225px"></i><i style="--p:#4CC9F0;--h:255px"></i>
  </div>
  <div class="hero-in">
    <div class="hero-top">
      <div class="status" role="status"><span class="dot" id="dot"></span><span id="host">Conectando…</span></div>
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button class="logout-btn" type="submit">Cerrar sesión</button>
      </form>
    </div>
    <h1>Papelería</h1>
    <p class="lead">Administra el catálogo y las existencias de tus productos.</p>
  </div>
</header>

<main class="wrap">
  <div class="tools" id="productTools">
    <div class="field grow"><label for="q">Buscar</label>
      <input class="line" id="q" type="search" placeholder="Nombre, código o marca" autocomplete="off"></div>
    <div class="field" id="catWrap"><label for="cat">Categoría</label>
      <select class="line" id="cat"><option value="">Todas</option></select></div>
    <button class="btn new" id="btnNew" type="button">Nuevo producto</button>
  </div>

  <div class="tabs" role="tablist">
    <button class="btn" type="button" data-tab="productos">Productos</button>
    <button class="btn ghost" type="button" data-tab="categorias">Categorías</button>
    <button class="btn ghost" type="button" data-tab="proveedores">Proveedores</button>
    <button class="btn ghost" type="button" data-tab="clientes">Clientes</button>
    <button class="btn ghost" type="button" data-tab="ventas">Ventas</button>
  </div>

  <section id="panel-productos" class="tab-panel">
    <p class="count" id="count" aria-live="polite"></p>
    <div id="list"></div>
  </section>

  <section id="panel-categorias" class="tab-panel" hidden>
    <div class="sec-head">
      <h2>Categorías</h2>
      <p class="count" id="count-categorias" style="margin:0"></p>
    </div>
    <div id="list-categorias"></div>
  </section>

  <section id="panel-proveedores" class="tab-panel" hidden>
    <div class="sec-head">
      <h2>Proveedores</h2>
      <p class="count" id="count-proveedores" style="margin:0"></p>
    </div>
    <div id="list-proveedores"></div>
  </section>

  <section id="panel-clientes" class="tab-panel" hidden>
    <div class="sec-head">
      <h2>Clientes</h2>
      <p class="count" id="count-clientes" style="margin:0"></p>
    </div>
    <div id="list-clientes"></div>
  </section>

  <section id="panel-ventas" class="tab-panel" hidden>
    <div class="sec-head">
      <h2>Ventas</h2>
      <p class="count" id="count-ventas" style="margin:0"></p>
    </div>
    <div id="list-ventas"></div>
  </section>
</main>

<details class="log">
  <summary>Últimas peticiones a la API</summary>
  <ol id="log"></ol>
</details>

<dialog id="dlgForm" aria-labelledby="dlgTitle">
  <form id="form" class="dlg" novalidate>
    <h2 id="dlgTitle">Nuevo producto</h2>
    <div class="grid2">
      <div class="field full"><label for="f-nombre">Nombre</label><input class="line box" id="f-nombre" name="nombre" maxlength="120"></div>
      <div class="field"><label for="f-codigo">Código</label><input class="line box" id="f-codigo" name="codigo" maxlength="30"></div>
      <div class="field"><label for="f-categoria">Categoría</label><select class="line box" id="f-categoria" name="categoria"></select></div>      <div class="field"><label for="f-marca">Marca</label><input class="line box" id="f-marca" name="marca" maxlength="60"></div>
      <div class="field"><label for="f-precio">Precio (MXN)</label><input class="line box" id="f-precio" name="precio" type="number" step="0.01" min="0" inputmode="decimal"></div>
      <div class="field"><label for="f-stock">Existencias</label><input class="line box" id="f-stock" name="stock" type="number" step="1" min="0" inputmode="numeric"></div>
      <div class="field full"><label for="f-descripcion">Descripción</label><textarea class="line box" id="f-descripcion" name="descripcion" rows="2"></textarea></div>
    </div>
    <ul class="errs" id="errs" role="alert"></ul>
    <div class="foot-btns">
      <button class="btn ghost" type="button" id="btnCancel">Cancelar</button>
      <button class="btn" type="submit" id="btnSave">Guardar producto</button>
    </div>
  </form>
</dialog>

<dialog id="dlgCat">
  <form id="formCat" class="dlg" novalidate>
    <h2>Nueva categoría</h2>
    <div class="grid2">
      <div class="field full"><label for="c-nombre">Nombre</label><input class="line box" id="c-nombre" name="nombre" maxlength="80" required></div>
      <div class="field full"><label for="c-descripcion">Descripción</label><textarea class="line box" id="c-descripcion" name="descripcion" rows="2"></textarea></div>
    </div>
    <ul class="errs" id="errsCat" role="alert"></ul>
    <div class="foot-btns">
      <button class="btn ghost" type="button" id="cancelCat">Cancelar</button>
      <button class="btn" type="submit">Guardar categoría</button>
    </div>
  </form>
</dialog>

<dialog id="dlgProv">
  <form id="formProv" class="dlg" novalidate>
    <h2>Nuevo proveedor</h2>
    <div class="grid2">
      <div class="field full"><label for="pr-nombre">Nombre</label><input class="line box" id="pr-nombre" name="nombre" maxlength="120" required></div>
      <div class="field"><label for="pr-contacto">Contacto</label><input class="line box" id="pr-contacto" name="contacto" maxlength="100"></div>
      <div class="field"><label for="pr-telefono">Teléfono</label><input class="line box" id="pr-telefono" name="telefono" maxlength="25"></div>
      <div class="field full"><label for="pr-correo">Correo</label><input class="line box" id="pr-correo" name="correo" type="email" maxlength="120"></div>
    </div>
    <ul class="errs" id="errsProv" role="alert"></ul>
    <div class="foot-btns">
      <button class="btn ghost" type="button" id="cancelProv">Cancelar</button>
      <button class="btn" type="submit">Guardar proveedor</button>
    </div>
  </form>
</dialog>

<dialog id="dlgCli">
  <form id="formCli" class="dlg" novalidate>
    <h2>Nuevo cliente</h2>
    <div class="grid2">
      <div class="field full"><label for="cl-nombre">Nombre</label><input class="line box" id="cl-nombre" name="nombre" maxlength="120" required></div>
      <div class="field"><label for="cl-telefono">Teléfono</label><input class="line box" id="cl-telefono" name="telefono" maxlength="25"></div>
      <div class="field"><label for="cl-correo">Correo</label><input class="line box" id="cl-correo" name="correo" type="email" maxlength="120"></div>
      <div class="field full"><label for="cl-direccion">Dirección</label><input class="line box" id="cl-direccion" name="direccion" maxlength="200"></div>
    </div>
    <ul class="errs" id="errsCli" role="alert"></ul>
    <div class="foot-btns">
      <button class="btn ghost" type="button" id="cancelCli">Cancelar</button>
      <button class="btn" type="submit">Guardar cliente</button>
    </div>
  </form>
</dialog>

<dialog id="dlgVenta">
  <form id="formVenta" class="dlg" novalidate>
    <h2>Nueva venta</h2>
    <div class="grid2">
      <div class="field full"><label for="v-cliente">Cliente (opcional)</label><select class="line box" id="v-cliente" name="cliente_id"><option value="">Público general</option></select></div>
      <div class="field full"><label for="v-producto">Producto</label><select class="line box" id="v-producto" name="producto_id" required></select></div>
      <div class="field"><label for="v-cantidad">Cantidad</label><input class="line box" id="v-cantidad" name="cantidad" type="number" min="1" step="1" value="1" required></div>
      <div class="field"><label for="v-estado">Estado</label><input class="line box" id="v-estado" name="estado" value="completada" maxlength="30"></div>
    </div>
    <ul class="errs" id="errsVenta" role="alert"></ul>
    <div class="foot-btns">
      <button class="btn ghost" type="button" id="cancelVenta">Cancelar</button>
      <button class="btn" type="submit">Registrar venta</button>
    </div>
  </form>
</dialog>

<dialog id="dlgDel" aria-labelledby="delTitle">
  <div class="dlg">
    <h2 id="delTitle">Eliminar producto</h2>
    <p id="delText"></p>
    <div class="foot-btns">
      <button class="btn ghost" type="button" id="delCancel">Cancelar</button>
      <button class="btn danger" type="button" id="delOk">Eliminar producto</button>
    </div>
  </div>
</dialog>

<dialog id="dlgConfirm" aria-labelledby="confTitle">
  <div class="dlg">
    <h2 id="confTitle">Confirmar eliminación</h2>
    <p id="confText"></p>
    <div class="foot-btns">
      <button class="btn ghost" type="button" id="confCancel">Cancelar</button>
      <button class="btn danger" type="button" id="confOk">Eliminar</button>
    </div>
  </div>
</dialog>

<div id="toast" role="status" aria-live="polite"></div>

<script>
const API = (new URLSearchParams(location.search).get('api') || location.origin + '/api/v1').replace(/\/$/, '');const HTTP = {200:'OK',201:'Created',400:'Bad Request',404:'Not Found',422:'Unprocessable Content',500:'Internal Server Error'};
const mxn = new Intl.NumberFormat('es-MX', {style:'currency', currency:'MXN'});
const $ = s => document.querySelector(s);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

let productos = [], editId = null, delId = null, toastTimer;
let categoriasData = [], proveedoresData = [], clientesData = [], ventasData = [];
let editCatId = null, editProvId = null, editCliId = null, editVentaId = null;
let pendingDelete = null, activeTab = 'productos';

const TAB_CONFIG = {
  productos: {
    placeholder: 'Nombre, código o marca',
    btnText: 'Nuevo producto',
    showCat: true,
    onNew: () => openProductModal(),
    render: () => render()
  },
  categorias: {
    placeholder: 'Nombre o descripción de categoría',
    btnText: 'Nueva categoría',
    showCat: false,
    onNew: () => openCatModal(),
    render: () => renderCategorias()
  },
  proveedores: {
    placeholder: 'Nombre, contacto, teléfono o correo',
    btnText: 'Nuevo proveedor',
    showCat: false,
    onNew: () => openProvModal(),
    render: () => renderProveedores()
  },
  clientes: {
    placeholder: 'Nombre, teléfono, correo o dirección',
    btnText: 'Nuevo cliente',
    showCat: false,
    onNew: () => openCliModal(),
    render: () => renderClientes()
  },
  ventas: {
    placeholder: 'Folio, producto, cliente, estado o fecha',
    btnText: 'Nueva venta',
    showCat: false,
    onNew: () => openVentaModal(),
    render: () => renderVentas()
  }
};

$('#host').textContent = API.replace(/^https?:\/\//, '').replace(/\/api\/v1$/, '');

function log(method, url, result){
  const li = document.createElement('li');
  li.textContent = method + ' ' + url + ' ' + result;
  const ol = $('#log'); ol.prepend(li);
  while (ol.children.length > 6) ol.lastChild.remove();
}
function setStatus(ok){ $('#dot').className = 'dot ' + (ok ? 'on' : 'off'); }
function toast(text, isErr){
  const t = $('#toast'); t.textContent = text; t.className = 'show' + (isErr ? ' err' : '');
  clearTimeout(toastTimer); toastTimer = setTimeout(() => t.className = '', 3500);
}

async function request(method, path, body){
  const url = API + '/productos' + path;
  let res;
  try{
    res = await fetch(url, {method, headers:{'Accept':'application/json','Content-Type':'application/json'}, body: body ? JSON.stringify(body) : undefined});
  }catch(e){
    log(method, url, 'sin conexión'); setStatus(false);
    return {network:true};
  }
  let data = null; try{ data = await res.json(); }catch(e){}
  setStatus(true);
  log(method, url, res.status + ' ' + (HTTP[res.status] || ''));
  return {ok:res.ok, status:res.status, data};
}

async function webRequest(method, url, body){
  let res;
  try{
    res = await fetch(url, {
      method,
      headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf()},
      body: body ? JSON.stringify(body) : undefined
    });
  }catch(e){
    log(method, url, 'sin conexión');
    return {network:true};
  }
  let data = null; try{ data = await res.json(); }catch(e){}
  log(method, url, res.status + ' ' + (HTTP[res.status] || ''));
  return {ok:res.ok, status:res.status, data};
}

const label = r => r.status + ' ' + (HTTP[r.status] || '');
const query = () => $('#q').value.trim().toLowerCase();

function showErrors(el, r){
  const errs = (r.data && r.data.errors) || {};
  const items = Object.values(errs).flat();
  if (items.length) el.innerHTML = items.map(m => '<li>' + esc(m) + '</li>').join('');
  else el.innerHTML = '<li>' + esc(r.data?.message || 'Revisa los datos ingresados.') + '</li>';
}

function askConfirm(title, text, onConfirm){
  $('#confTitle').textContent = title;
  $('#confText').textContent = text;
  pendingDelete = onConfirm;
  $('#dlgConfirm').showModal();
}
$('#confCancel').onclick = () => { pendingDelete = null; $('#dlgConfirm').close(); };
$('#confOk').onclick = async () => {
  const fn = pendingDelete;
  pendingDelete = null;
  $('#dlgConfirm').close();
  if (fn) await fn();
};

function syncToolbar(){
  const cfg = TAB_CONFIG[activeTab];
  $('#productTools').hidden = false;
  $('#q').placeholder = cfg.placeholder;
  $('#catWrap').hidden = !cfg.showCat;
  $('#btnNew').textContent = cfg.btnText;
  $('#btnNew').onclick = cfg.onNew;
}

async function load(){
  $('#list').innerHTML = '<div class="msg"><p>Cargando productos…</p></div>';
  const r = await request('GET', '');
  if (r.network){
    $('#count').textContent = '';
    $('#list').innerHTML = '<div class="msg"><p>No se pudo conectar con la API en ' + esc(API) + '. Revisa que la VM esté encendida y que el puerto 80 esté abierto.</p><button class="btn" id="retry" type="button">Reintentar</button></div>';
    $('#retry').onclick = load; return;
  }
  if (!r.ok){
    $('#count').textContent = '';
    $('#list').innerHTML = '<div class="msg"><p>La API respondió con error ' + esc(label(r)) + '. Intenta de nuevo en unos segundos.</p><button class="btn" id="retry" type="button">Reintentar</button></div>';
    $('#retry').onclick = load; return;
  }
  productos = (r.data && r.data.data) || [];
  fillCategories(); render();
}

function fillCategories(){
  const cats = [...new Set(productos.map(p => p.categoria).filter(Boolean))].sort();
  const sel = $('#cat'), cur = sel.value;
  sel.innerHTML = '<option value="">Todas</option>' + cats.map(c => '<option>' + esc(c) + '</option>').join('');
  sel.value = cats.includes(cur) ? cur : '';
}

const PAL = ['#FFB703','#FB6F92','#2EC4B6','#7B6CF6','#4CC9F0','#8AC926','#FF8E3C'];
const colorOf = s => { let h = 0; for (const ch of String(s)) h = (h * 31 + ch.charCodeAt(0)) >>> 0; return PAL[h % PAL.length]; };

function render(){
  const q = query(), c = $('#cat').value;
  const list = productos.filter(p => (!c || p.categoria === c) &&
    (!q || [p.nombre, p.codigo, p.marca, p.categoria, p.descripcion].join(' ').toLowerCase().includes(q)));
  $('#count').textContent = list.length + ' de ' + productos.length + ' productos';
  if (!productos.length){
    $('#list').innerHTML = '<div class="msg"><p>Todavía no hay productos. Usa “Nuevo producto” para agregar el primero.</p></div>'; return;
  }
  if (!list.length){
    $('#list').innerHTML = '<div class="msg"><p>No hay productos que coincidan con la búsqueda. Cambia el texto o la categoría.</p></div>'; return;
  }
  $('#list').innerHTML = '<div class="grid">' + list.map(p => {
    const n = Number(p.stock), low = n <= 10;
    return '<article class="card" style="--c:' + colorOf(p.categoria) + '">' +
      '<div class="tag"><span class="chip">' + esc(p.categoria) + '</span><span class="code">' + esc(p.codigo) + '</span></div>' +
      '<h3>' + esc(p.nombre) + '</h3>' +
      '<p class="meta">' + (p.marca ? '<b>' + esc(p.marca) + '</b>' : '') + esc(p.descripcion) + '</p>' +
      '<div class="bar' + (low ? ' low' : '') + '"><i style="width:' + Math.max(4, Math.min(100, n)) + '%"></i></div>' +
      '<div class="foot"><span class="price">' + mxn.format(Number(p.precio)) + '</span>' +
      '<span class="stk' + (low ? ' low' : '') + '">' + (low ? 'Quedan ' + n : n + ' en existencia') + '</span></div>' +
      '<div class="acts"><button class="link" data-edit="' + p.id + '" type="button">Editar</button>' +
      '<button class="link del" data-del="' + p.id + '" type="button">Eliminar</button></div>' +
    '</article>';
  }).join('') + '</div>';
}

function getVentaProductoTexto(v){
  if (Array.isArray(v.detalles) && v.detalles.length){
    return v.detalles
      .map(d => (d.producto?.nombre || 'Producto') + (d.cantidad ? ' (x' + d.cantidad + ')' : ''))
      .join(', ');
  }
  if (v.producto?.nombre){
    return v.producto.nombre + (v.cantidad ? ' (x' + v.cantidad + ')' : '');
  }
  return 'Sin producto';
}

function renderCategorias(){
  const q = query();
  const list = categoriasData.filter(x =>
    !q || [x.id, x.nombre, x.descripcion].join(' ').toLowerCase().includes(q)
  );
  $('#count-categorias').textContent = list.length + ' de ' + categoriasData.length + ' categorías';
  if (!categoriasData.length){
    $('#list-categorias').innerHTML = '<div class="msg"><p>No hay categorías registradas.</p></div>';
    return;
  }
  if (!list.length){
    $('#list-categorias').innerHTML = '<div class="msg"><p>No hay categorías que coincidan con la búsqueda.</p></div>';
    return;
  }
  $('#list-categorias').innerHTML = '<div class="grid">' + list.map(x => {
    const col = colorOf(x.nombre);
    return '<article class="card" style="--c:' + col + '">' +
      '<div class="tag"><span class="chip">Categoría</span><span class="code">#' + esc(x.id) + '</span></div>' +
      '<h3>' + esc(x.nombre) + '</h3>' +
      '<p class="meta">' + esc(x.descripcion || 'Sin descripción') + '</p>' +
      '<div class="acts">' +
        '<button class="link" data-edit-cat="' + x.id + '" type="button">Editar</button>' +
        '<button class="link del" data-del-cat="' + x.id + '" type="button">Eliminar</button>' +
      '</div>' +
    '</article>';
  }).join('') + '</div>';
}

function renderProveedores(){
  const q = query();
  const list = proveedoresData.filter(x =>
    !q || [x.id, x.nombre, x.contacto, x.telefono, x.correo].join(' ').toLowerCase().includes(q)
  );
  $('#count-proveedores').textContent = list.length + ' de ' + proveedoresData.length + ' proveedores';
  if (!proveedoresData.length){
    $('#list-proveedores').innerHTML = '<div class="msg"><p>No hay proveedores registrados.</p></div>';
    return;
  }
  if (!list.length){
    $('#list-proveedores').innerHTML = '<div class="msg"><p>No hay proveedores que coincidan con la búsqueda.</p></div>';
    return;
  }
  $('#list-proveedores').innerHTML = '<div class="grid">' + list.map(x => {
    const col = colorOf(x.nombre);
    return '<article class="card" style="--c:' + col + '">' +
      '<div class="tag"><span class="chip">Proveedor</span><span class="code">' + esc(x.telefono || 'Sin tel.') + '</span></div>' +
      '<h3>' + esc(x.nombre) + '</h3>' +
      '<p class="meta">' + (x.contacto ? '<b>' + esc(x.contacto) + '</b><br>' : '') + esc(x.correo || 'Sin correo') + '</p>' +
      '<div class="acts">' +
        '<button class="link" data-edit-prov="' + x.id + '" type="button">Editar</button>' +
        '<button class="link del" data-del-prov="' + x.id + '" type="button">Eliminar</button>' +
      '</div>' +
    '</article>';
  }).join('') + '</div>';
}

function renderClientes(){
  const q = query();
  const list = clientesData.filter(x =>
    !q || [x.id, x.nombre, x.telefono, x.correo, x.direccion].join(' ').toLowerCase().includes(q)
  );
  $('#count-clientes').textContent = list.length + ' de ' + clientesData.length + ' clientes';
  if (!clientesData.length){
    $('#list-clientes').innerHTML = '<div class="msg"><p>No hay clientes registrados.</p></div>';
    return;
  }
  if (!list.length){
    $('#list-clientes').innerHTML = '<div class="msg"><p>No hay clientes que coincidan con la búsqueda.</p></div>';
    return;
  }
  $('#list-clientes').innerHTML = '<div class="grid">' + list.map(x => {
    const col = colorOf(x.nombre);
    return '<article class="card" style="--c:' + col + '">' +
      '<div class="tag"><span class="chip">Cliente</span><span class="code">' + esc(x.telefono || 'Sin tel.') + '</span></div>' +
      '<h3>' + esc(x.nombre) + '</h3>' +
      '<p class="meta">' + (x.correo ? '<b>' + esc(x.correo) + '</b><br>' : '') + esc(x.direccion || 'Sin dirección') + '</p>' +
      '<div class="acts">' +
        '<button class="link" data-edit-cli="' + x.id + '" type="button">Editar</button>' +
        '<button class="link del" data-del-cli="' + x.id + '" type="button">Eliminar</button>' +
      '</div>' +
    '</article>';
  }).join('') + '</div>';
}

function renderVentas(){
  const q = query();
  const list = ventasData.filter(x => {
    const prodTxt = getVentaProductoTexto(x);
    const cliTxt = x.cliente?.nombre || 'Público general';
    const fechaTxt = String(x.fecha || '').slice(0, 10);
    return !q || [x.id, prodTxt, cliTxt, x.estado, fechaTxt, x.total].join(' ').toLowerCase().includes(q);
  });
  $('#count-ventas').textContent = list.length + ' de ' + ventasData.length + ' ventas';
  if (!ventasData.length){
    $('#list-ventas').innerHTML = '<div class="msg"><p>No hay ventas registradas.</p></div>';
    return;
  }
  if (!list.length){
    $('#list-ventas').innerHTML = '<div class="msg"><p>No hay ventas que coincidan con la búsqueda.</p></div>';
    return;
  }
  $('#list-ventas').innerHTML = '<div class="grid">' + list.map(x => {
    const col = colorOf(x.estado || 'completada');
    const prodTxt = getVentaProductoTexto(x);
    return '<article class="card" style="--c:' + col + '">' +
      '<div class="tag"><span class="chip">' + esc(x.estado || 'completada') + '</span><span class="code">Venta #' + esc(x.id) + '</span></div>' +
      '<h3>' + esc(prodTxt) + '</h3>' +
      '<p class="meta">Cliente: <b>' + esc(x.cliente?.nombre || 'Público general') + '</b></p>' +
      '<div class="foot"><span class="price">' + mxn.format(Number(x.total || 0)) + '</span>' +
      '<span class="stk">' + esc(String(x.fecha || '').slice(0, 10)) + '</span></div>' +
      '<div class="acts">' +
        '<button class="link" data-edit-venta="' + x.id + '" type="button">Editar</button>' +
        '<button class="link del" data-del-venta="' + x.id + '" type="button">Eliminar</button>' +
      '</div>' +
    '</article>';
  }).join('') + '</div>';
}

async function loadCategorias(){
  $('#list-categorias').innerHTML = '<div class="msg"><p>Cargando categorías…</p></div>';
  const r = await webRequest('GET', '/categorias');
  if (!r.ok){ $('#list-categorias').innerHTML = '<div class="msg"><p>No se pudieron cargar las categorías.</p></div>'; return; }
  categoriasData = r.data?.data || [];
  renderCategorias();
}

async function loadProveedores(){
  $('#list-proveedores').innerHTML = '<div class="msg"><p>Cargando proveedores…</p></div>';
  const r = await webRequest('GET', '/proveedores');
  if (!r.ok){ $('#list-proveedores').innerHTML = '<div class="msg"><p>No se pudieron cargar los proveedores.</p></div>'; return; }
  proveedoresData = r.data?.data || [];
  renderProveedores();
}

async function loadClientes(){
  $('#list-clientes').innerHTML = '<div class="msg"><p>Cargando clientes…</p></div>';
  const r = await webRequest('GET', '/clientes');
  if (!r.ok){ $('#list-clientes').innerHTML = '<div class="msg"><p>No se pudieron cargar los clientes.</p></div>'; return; }
  clientesData = r.data?.data || [];
  renderClientes();
}

async function loadVentas(){
  $('#list-ventas').innerHTML = '<div class="msg"><p>Cargando ventas…</p></div>';
  const r = await webRequest('GET', '/ventas');
  if (!r.ok){ $('#list-ventas').innerHTML = '<div class="msg"><p>No se pudieron cargar las ventas.</p></div>'; return; }
  ventasData = r.data?.data || [];
  renderVentas();
}
async function cargarCategoriasEnFormulario(valorActual){
  const sel = $('#f-categoria');
  const r = await webRequest('GET', '/categorias');
  const lista = r.ok ? (r.data?.data || []) : [];
  const nombres = lista.map(c => c.nombre);
  // Si el producto tiene una categoría que ya no está registrada, se conserva para no perderla al editar
  if (valorActual && !nombres.includes(valorActual)) nombres.unshift(valorActual);
  sel.innerHTML = '<option value="">Selecciona una categoría</option>' +
    nombres.map(n => '<option>' + esc(n) + '</option>').join('');
  sel.value = valorActual || '';
}

async function openProductModal(prod = null){
  editId = prod ? prod.id : null;
  $('#dlgTitle').textContent = prod ? 'Editar producto' : 'Nuevo producto';
  $('#btnSave').textContent = prod ? 'Guardar cambios' : 'Guardar producto';
  $('#errs').innerHTML = '';
  $('#form').reset();
  if (prod){
    $('#f-nombre').value = prod.nombre || '';
    $('#f-codigo').value = prod.codigo || '';
    $('#f-marca').value = prod.marca || '';
    $('#f-precio').value = prod.precio ?? '';
    $('#f-stock').value = prod.stock ?? '';
    $('#f-descripcion').value = prod.descripcion || '';
  }
  $('#dlgForm').showModal();
  await cargarCategoriasEnFormulario(prod ? prod.categoria : '');
}

function openCatModal(cat = null){
  editCatId = cat ? cat.id : null;
  $('#dlgCat h2').textContent = cat ? 'Editar categoría' : 'Nueva categoría';
  $('#formCat').reset();
  $('#errsCat').innerHTML = '';
  if (cat){
    $('#c-nombre').value = cat.nombre || '';
    $('#c-descripcion').value = cat.descripcion || '';
  }
  $('#dlgCat').showModal();
}

function openProvModal(prov = null){
  editProvId = prov ? prov.id : null;
  $('#dlgProv h2').textContent = prov ? 'Editar proveedor' : 'Nuevo proveedor';
  $('#formProv').reset();
  $('#errsProv').innerHTML = '';
  if (prov){
    $('#pr-nombre').value = prov.nombre || '';
    $('#pr-contacto').value = prov.contacto || '';
    $('#pr-telefono').value = prov.telefono || '';
    $('#pr-correo').value = prov.correo || '';
  }
  $('#dlgProv').showModal();
}

function openCliModal(cli = null){
  editCliId = cli ? cli.id : null;
  $('#dlgCli h2').textContent = cli ? 'Editar cliente' : 'Nuevo cliente';
  $('#formCli').reset();
  $('#errsCli').innerHTML = '';
  if (cli){
    $('#cl-nombre').value = cli.nombre || '';
    $('#cl-telefono').value = cli.telefono || '';
    $('#cl-correo').value = cli.correo || '';
    $('#cl-direccion').value = cli.direccion || '';
  }
  $('#dlgCli').showModal();
}

async function openVentaModal(venta = null){
  editVentaId = venta ? venta.id : null;
  $('#dlgVenta h2').textContent = venta ? 'Editar venta #' + venta.id : 'Nueva venta';
  $('#errsVenta').innerHTML = '';
  $('#formVenta').reset();
  const [rc, rp] = await Promise.all([webRequest('GET', '/clientes'), request('GET', '')]);
  const clientes = rc.ok ? (rc.data?.data || []) : [];
  const prods = rp.ok ? (rp.data?.data || []) : productos;
  $('#v-cliente').innerHTML = '<option value="">Público general</option>' +
    clientes.map(c => '<option value="' + esc(c.id) + '">' + esc(c.nombre) + '</option>').join('');
  $('#v-producto').innerHTML = prods.length
    ? prods.map(p => '<option value="' + esc(p.id) + '">' + esc(p.nombre) + ' (' + mxn.format(Number(p.precio || 0)) + ')</option>').join('')
    : '<option value="">Sin productos disponibles</option>';

  const det = Array.isArray(venta?.detalles) ? venta.detalles[0] : null;
  $('#v-cliente').value = venta?.cliente_id ? String(venta.cliente_id) : '';
  const prodId = det?.producto_id ?? venta?.producto_id ?? '';
  const cantVal = det?.cantidad ?? venta?.cantidad ?? 1;
  if (prodId) $('#v-producto').value = String(prodId);
  $('#v-cantidad').value = String(cantVal);
  $('#v-estado').value = venta?.estado || 'completada';
  $('#dlgVenta').showModal();
}

document.querySelectorAll('[data-tab]').forEach(btn => {
  btn.addEventListener('click', () => {
    activeTab = btn.dataset.tab;
    document.querySelectorAll('[data-tab]').forEach(b => b.classList.toggle('ghost', b !== btn));
    document.querySelectorAll('.tab-panel').forEach(p => p.hidden = p.id !== 'panel-' + activeTab);
    $('#q').value = '';
    $('#cat').value = '';
    syncToolbar();
    if (activeTab === 'productos') load();
    if (activeTab === 'categorias') loadCategorias();
    if (activeTab === 'proveedores') loadProveedores();
    if (activeTab === 'clientes') loadClientes();
    if (activeTab === 'ventas') loadVentas();
  });
});

$('#q').addEventListener('input', () => TAB_CONFIG[activeTab].render());
$('#cat').addEventListener('change', () => { if (activeTab === 'productos') render(); });

// Productos
$('#btnCancel').onclick = () => $('#dlgForm').close();
$('#form').addEventListener('submit', async e => {
  e.preventDefault();
  const f = e.target;
  const payload = {
    nombre: f.nombre.value.trim(),
    codigo: f.codigo.value.trim(),
    categoria: f.categoria.value.trim(),
    marca: f.marca.value.trim() || null,
    precio: Number(f.precio.value),
    stock: Number(f.stock.value),
    descripcion: f.descripcion.value.trim() || null
  };
  const r = editId ? await request('PUT', '/' + editId, payload) : await request('POST', '', payload);
  if (r.network){ $('#errs').innerHTML = '<li>Sin conexión con la API.</li>'; return; }
  if (!r.ok){ showErrors($('#errs'), r); return; }
  $('#dlgForm').close();
  toast(editId ? 'Producto actualizado' : 'Producto guardado');
  load();
});

$('#list').addEventListener('click', e => {
  const ed = e.target.closest('[data-edit]');
  const dl = e.target.closest('[data-del]');
  if (ed){
    const item = productos.find(x => String(x.id) === ed.dataset.edit);
    if (item) openProductModal(item);
  }
  if (dl){
    const item = productos.find(x => String(x.id) === dl.dataset.del);
    if (!item) return;
    delId = item.id;
    $('#delText').textContent = '¿Eliminar “' + item.nombre + '”? Esta acción no se puede deshacer.';
    $('#dlgDel').showModal();
  }
});
$('#delCancel').onclick = () => { delId = null; $('#dlgDel').close(); };
$('#delOk').onclick = async () => {
  if (!delId) return;
  const r = await request('DELETE', '/' + delId);
  delId = null;
  $('#dlgDel').close();
  if (r.ok){ toast('Producto eliminado'); load(); }
  else toast('No se pudo eliminar el producto', true);
};

// Categorías
$('#cancelCat').onclick = () => $('#dlgCat').close();
$('#formCat').addEventListener('submit', async e => {
  e.preventDefault();
  const f = e.target;
  const payload = { nombre: f.nombre.value.trim(), descripcion: f.descripcion.value.trim() || null };
  const r = editCatId ? await webRequest('PUT', '/categorias/' + editCatId, payload) : await webRequest('POST', '/categorias', payload);
  if (r.network){ $('#errsCat').innerHTML = '<li>Sin conexión.</li>'; return; }
  if (!r.ok){ showErrors($('#errsCat'), r); return; }
  $('#dlgCat').close(); toast(editCatId ? 'Categoría actualizada' : 'Categoría guardada'); loadCategorias();
});
$('#list-categorias').addEventListener('click', e => {
  const ed = e.target.closest('[data-edit-cat]');
  const dl = e.target.closest('[data-del-cat]');
  if (ed){
    const item = categoriasData.find(x => String(x.id) === ed.dataset.editCat);
    if (item) openCatModal(item);
  }
  if (dl){
    const item = categoriasData.find(x => String(x.id) === dl.dataset.delCat);
    if (!item) return;
    askConfirm('Eliminar categoría', '¿Eliminar “' + item.nombre + '”?', async () => {
      const r = await webRequest('DELETE', '/categorias/' + item.id);
      if (r.ok){ toast('Categoría eliminada'); loadCategorias(); }
      else toast('No se pudo eliminar la categoría', true);
    });
  }
});

// Proveedores
$('#cancelProv').onclick = () => $('#dlgProv').close();
$('#formProv').addEventListener('submit', async e => {
  e.preventDefault();
  const f = e.target;
  const payload = {
    nombre: f.nombre.value.trim(),
    contacto: f.contacto.value.trim() || null,
    telefono: f.telefono.value.trim() || null,
    correo: f.correo.value.trim() || null
  };
  const r = editProvId ? await webRequest('PUT', '/proveedores/' + editProvId, payload) : await webRequest('POST', '/proveedores', payload);
  if (r.network){ $('#errsProv').innerHTML = '<li>Sin conexión.</li>'; return; }
  if (!r.ok){ showErrors($('#errsProv'), r); return; }
  $('#dlgProv').close(); toast(editProvId ? 'Proveedor actualizado' : 'Proveedor guardado'); loadProveedores();
});
$('#list-proveedores').addEventListener('click', e => {
  const ed = e.target.closest('[data-edit-prov]');
  const dl = e.target.closest('[data-del-prov]');
  if (ed){
    const item = proveedoresData.find(x => String(x.id) === ed.dataset.editProv);
    if (item) openProvModal(item);
  }
  if (dl){
    const item = proveedoresData.find(x => String(x.id) === dl.dataset.delProv);
    if (!item) return;
    askConfirm('Eliminar proveedor', '¿Eliminar “' + item.nombre + '”?', async () => {
      const r = await webRequest('DELETE', '/proveedores/' + item.id);
      if (r.ok){ toast('Proveedor eliminado'); loadProveedores(); }
      else toast('No se pudo eliminar el proveedor', true);
    });
  }
});

// Clientes
$('#cancelCli').onclick = () => $('#dlgCli').close();
$('#formCli').addEventListener('submit', async e => {
  e.preventDefault();
  const f = e.target;
  const payload = {
    nombre: f.nombre.value.trim(),
    telefono: f.telefono.value.trim() || null,
    correo: f.correo.value.trim() || null,
    direccion: f.direccion.value.trim() || null
  };
  const r = editCliId ? await webRequest('PUT', '/clientes/' + editCliId, payload) : await webRequest('POST', '/clientes', payload);
  if (r.network){ $('#errsCli').innerHTML = '<li>Sin conexión.</li>'; return; }
  if (!r.ok){ showErrors($('#errsCli'), r); return; }
  $('#dlgCli').close(); toast(editCliId ? 'Cliente actualizado' : 'Cliente guardado'); loadClientes();
});
$('#list-clientes').addEventListener('click', e => {
  const ed = e.target.closest('[data-edit-cli]');
  const dl = e.target.closest('[data-del-cli]');
  if (ed){
    const item = clientesData.find(x => String(x.id) === ed.dataset.editCli);
    if (item) openCliModal(item);
  }
  if (dl){
    const item = clientesData.find(x => String(x.id) === dl.dataset.delCli);
    if (!item) return;
    askConfirm('Eliminar cliente', '¿Eliminar “' + item.nombre + '”?', async () => {
      const r = await webRequest('DELETE', '/clientes/' + item.id);
      if (r.ok){ toast('Cliente eliminado'); loadClientes(); }
      else toast('No se pudo eliminar el cliente', true);
    });
  }
});

// Ventas
$('#cancelVenta').onclick = () => $('#dlgVenta').close();
$('#formVenta').addEventListener('submit', async e => {
  e.preventDefault();
  const f = e.target;
  const payload = {
    cliente_id: f.cliente_id.value || null,
    producto_id: Number(f.producto_id.value),
    cantidad: Number(f.cantidad.value),
    estado: f.estado.value.trim() || 'completada'
  };
  const r = editVentaId ? await webRequest('PUT', '/ventas/' + editVentaId, payload) : await webRequest('POST', '/ventas', payload);
  if (r.network){ $('#errsVenta').innerHTML = '<li>Sin conexión.</li>'; return; }
  if (!r.ok){ showErrors($('#errsVenta'), r); return; }
  $('#dlgVenta').close(); toast(editVentaId ? 'Venta actualizada' : 'Venta registrada'); loadVentas();
});
$('#list-ventas').addEventListener('click', e => {
  const ed = e.target.closest('[data-edit-venta]');
  const dl = e.target.closest('[data-del-venta]');
  if (ed){
    const item = ventasData.find(x => String(x.id) === ed.dataset.editVenta);
    if (item) openVentaModal(item);
  }
  if (dl){
    const item = ventasData.find(x => String(x.id) === dl.dataset.delVenta);
    if (!item) return;
    askConfirm('Eliminar venta', '¿Eliminar la venta #' + item.id + '?', async () => {
      const r = await webRequest('DELETE', '/ventas/' + item.id);
      if (r.ok){ toast('Venta eliminada'); loadVentas(); }
      else toast('No se pudo eliminar la venta', true);
    });
  }
});

syncToolbar();
load();
</script>
</body>
</html>