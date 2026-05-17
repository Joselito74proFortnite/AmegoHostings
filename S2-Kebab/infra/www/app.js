const API = 'api.php';

// ── MODAL SOLICITUD PREVIA ────────────────────────────────────

let _solicitudPendiente = null; // { tipo, id, nombre, precio }

function abrirSolicitud(tipo, id, nombre, precio) {
  _solicitudPendiente = { tipo, id, nombre, precio };
  document.getElementById('sol-menu-nombre').textContent = nombre;
  document.getElementById('sol-menu-precio').textContent = parseFloat(precio).toFixed(2) + '€/mes';
  document.getElementById('sol-subdominio').value = '';
  openModal('modal-solicitud');
}

function confirmarSolicitud() {
  if (!_solicitudPendiente) return;
  const sub = document.getElementById('sol-subdominio').value.trim();
  if (!sub) {
    document.getElementById('sol-subdominio').style.borderColor = 'rgba(196,30,30,.8)';
    document.getElementById('sol-subdominio').focus();
    flash('Indica el subdominio deseado 🌐', 'err');
    return;
  }
  // Guardar subdominio — persiste aunque el usuario tenga que hacer login después
  _solicitudPendiente.subdominio = sub;

  const { tipo, id, nombre, precio } = _solicitudPendiente;

  // Solo añadir al carrito si viene de "Añadir a la cesta" individual (no desde la cesta completa)
  if (!_solicitudPendiente.desdeCesta) {
    const pf = parseFloat(precio);
    if (tipo === 'menus' && !cartSel.menus[id]) {
      cartSel.menus[id] = pf;
    } else if (tipo === 'extras' && !cartSel.extras[id]) {
      cartSel.extras[id] = pf;
    }
    updateCartUI();
  }

  closeModal('modal-solicitud');

  // Si venimos desde la cesta (botón "Pagar"), proceder al pago
  if (_solicitudPendiente?.desdeCesta) {
    if (!sesion?.logueado) {
      openModal('modal-login');
      flash('Inicia sesión para completar el pedido 🔐', 'ok');
      // subdominio guardado en _solicitudPendiente.subdominio
      // doLogin() llamará a doPedido() que lo leerá y saltará directamente al pago
    } else {
      doPedidoDirecto();
    }
  } else {
    // Si venimos de "Añadir a la cesta", simplemente abrir la cesta
    flash(`"${nombre}" añadido a la cesta ✓`, 'ok');
    openCartModal();
  }
}

async function doPedidoDirecto() {
  const menus  = Object.keys(cartSel.menus).map(id => ({ id_menu: id, cantidad: 1 }));
  const extras = Object.keys(cartSel.extras).map(id => ({ id_extra: id, cantidad: 1 }));
  if (!menus.length && !extras.length) { flash('Selecciona algo primero 🥙', 'err'); return; }
  try {
    const payload = { menus, extras };
    if (_solicitudPendiente?.subdominio) payload.subdominio = _solicitudPendiente.subdominio;
    const r = await api('crear_pedido', payload);
    if (r.ok) {
      closeModal('modal-pedido');
      abrirPago(r.id_pedido, r.total, r.promo);
    } else {
      flash(r.msg, 'err');
    }
  } catch(e) { flash('Error de conexión', 'err'); }
}



const ICONOS = ['🫓','🌯','🥙','🗄️','📧','🔒','💾','🛡️'];



const MENUS_FALLBACK = [

  {id_menu:1,nombre:'Menú Correo',         precio:'4.50', almacenamiento_gb:0,   dominios:0,  emails:25,  descripcion:'Servidor Postfix + Roundcube, 25 Cuentas Email, Filtro Antispam, SSL incluido'},

  {id_menu:2,nombre:'Menú MySQL',          precio:'3.50', almacenamiento_gb:20,  dominios:0,  emails:0,   descripcion:'Base de Datos MySQL, phpMyAdmin, Backups diarios, SSL incluido'},

  {id_menu:3,nombre:'Menú DHCP + DNS',     precio:'3.00', almacenamiento_gb:0,   dominios:1,  emails:0,   descripcion:'Servidor DNS Bind9, DHCP Kea, Resolución local, Panel de gestión'},

  {id_menu:4,nombre:'Menú Web',            precio:'5.00', almacenamiento_gb:50,  dominios:1,  emails:5,   descripcion:'Hosting Web Apache/Nginx, 50 GB SSD, 1 Dominio, 5 Emails, SSL gratuito'}

];



const EXTRAS_FALLBACK = [

  {id_extra:1,nombre:'+50 GB Almacenamiento',precio:'3.00',tipo:'mensual'},

  {id_extra:2,nombre:'+100 GB Almacenamiento',precio:'5.00',tipo:'mensual'},

  {id_extra:3,nombre:'+10 Cuentas Email',precio:'2.00',tipo:'mensual'},

  {id_extra:4,nombre:'Dominio .es / .com',precio:'12.00',tipo:'anual'},

  {id_extra:5,nombre:'SSL Wildcard',precio:'49.00',tipo:'anual'},

  {id_extra:6,nombre:'Migración Web Asistida',precio:'49.00',tipo:'unico'},

  {id_extra:7,nombre:'WAF + Anti-DDoS',precio:'15.00',tipo:'mensual'},

  {id_extra:8,nombre:'CDN 100 GB',precio:'10.00',tipo:'mensual'}

];



let MENUS = [], EXTRAS = [], OFERTAS = [], sesion = {};

let cartSel = { menus: {}, extras: {} };

// Estado de carrito bloqueado (no se puede modificar desde el registro)

let cartLocked = false;



// ── UTILS ────────────────────────────────────────────────────



function getWeekNumber() {

  const d = new Date();

  const oneJan = new Date(d.getFullYear(), 0, 1);

  return Math.ceil(((d - oneJan) / 86400000 + oneJan.getDay() + 1) / 7);

}



function getWeeklyFeatured(menus) {

  const week = getWeekNumber();

  const arr = menus.map((m, i) => ({ m, sort: ((week * 2654435761 + i * 40503) >>> 0) }));

  arr.sort((a, b) => a.sort - b.sort);

  return arr.slice(0, 3).map(x => x.m);

}



async function api(action, data = null) {

  const opts = { headers: { 'Content-Type': 'application/json' } };

  if (data) { opts.method = 'POST'; opts.body = JSON.stringify(data); }

  const r = await fetch(API + '?action=' + action, opts);

  return r.json();

}



function flash(msg, tipo = 'ok') {

  const el = document.getElementById('flash');

  el.textContent = msg; el.className = tipo;

  setTimeout(() => el.className = '', 4500);

}



// ── CARRITO ──────────────────────────────────────────────────



function updateCartUI() {

  const total = [...Object.values(cartSel.menus), ...Object.values(cartSel.extras)].reduce((a,b)=>a+b, 0);

  const count = Object.keys(cartSel.menus).length + Object.keys(cartSel.extras).length;

  document.getElementById('cart-total').textContent = total.toFixed(2) + '€';

  const badge = document.getElementById('cart-badge');

  const fab   = document.getElementById('cart-fab');

  badge.textContent = count;

  badge.classList.toggle('has-items', count > 0);

}



function renderCartItems() {

  const m   = document.getElementById('cart-menus');

  const e   = document.getElementById('cart-extras');

  const emp = document.getElementById('cart-empty-msg');



  const menuItems = MENUS.filter(x => cartSel.menus[x.id_menu]);

  m.innerHTML = menuItems.length

    ? menuItems.map(x => `

      <div class="citem sel">

        <input type="checkbox" checked onchange="toggleCart('menus',${x.id_menu},${x.precio})">

        <div class="citem-name">${x.nombre}</div>

        <div class="citem-price">${x.precio}€</div>

      </div>`).join('')

    : '<p style="color:rgba(255,255,255,.3);text-align:center;padding:1rem 0;font-size:.9rem;">Selecciona menús</p>';



  const extraItems = EXTRAS.filter(x => cartSel.extras[x.id_extra]);

  e.innerHTML = extraItems.length

    ? extraItems.map(x => `

      <div class="citem sel">

        <input type="checkbox" checked onchange="toggleCart('extras',${x.id_extra},${x.precio})">

        <div class="citem-name">${x.nombre} <span style="font-size:.7rem;color:rgba(255,255,255,.4)">(${x.tipo})</span></div>

        <div class="citem-price">${x.precio}€</div>

      </div>`).join('')

    : '<p style="color:rgba(255,255,255,.3);text-align:center;padding:1rem 0;font-size:.9rem;">Selecciona extras</p>';



  emp.style.display = (menuItems.length === 0 && extraItems.length === 0) ? 'block' : 'none';

  document.getElementById('cart-login-note').style.display = sesion?.logueado ? 'none' : 'block';

}



function toggleCart(tipo, id, precio) {

  if (cartLocked) { flash('La cesta está bloqueada durante el pago', 'err'); return; }

  precio = parseFloat(precio);

  if (tipo === 'menus') {

    if (cartSel.menus[id]) delete cartSel.menus[id];

    else cartSel.menus[id] = precio;

  } else {

    if (cartSel.extras[id]) delete cartSel.extras[id];

    else cartSel.extras[id] = precio;

  }

  updateCartUI();

}



function addToCart(tipo, id, nombre, precio) {

  if (cartLocked) { flash('La cesta está bloqueada durante el pago', 'err'); return; }

  precio = parseFloat(precio);

  const btn = event.target;

  if (tipo === 'menus') {

    if (!cartSel.menus[id]) {

      cartSel.menus[id] = precio;

      flash(`"${nombre}" añadido a la cesta ✓`, 'ok');

      btn.textContent = '✓ En la cesta'; btn.classList.add('added');

    } else {

      delete cartSel.menus[id];

      flash(`"${nombre}" eliminado de la cesta`, 'ok');

      btn.textContent = '+ Añadir a la cesta'; btn.classList.remove('added');

    }

  } else {

    if (!cartSel.extras[id]) {

      cartSel.extras[id] = precio;

      flash(`"${nombre}" añadido ✓`, 'ok');

    } else {

      delete cartSel.extras[id];

      flash(`"${nombre}" eliminado`, 'ok');

    }

  }

  updateCartUI();

}



function openCartModal() {

  renderCartItems();

  updateCartUI();

  openModal('modal-pedido');

}



// ── PEDIDO & PAGO ─────────────────────────────────────────────



async function doPedido() {

  const menus  = Object.keys(cartSel.menus).map(id => ({id_menu:id, cantidad:1}));
  const extras = Object.keys(cartSel.extras).map(id => ({id_extra:id, cantidad:1}));

  if (!menus.length && !extras.length) { flash('Selecciona algo primero 🥙', 'err'); return; }

  // Paso 1: calcular totales y nombre
  const primerMenu = MENUS.find(m => cartSel.menus[String(m.id_menu)] !== undefined);
  const nombre = primerMenu ? primerMenu.nombre : 'Tu selección';
  const total  = Object.values(cartSel.menus).reduce((a,b)=>a+b,0) + Object.values(cartSel.extras).reduce((a,b)=>a+b,0);

  // Paso 2: si algún menú requiere subdominio, pedirlo PRIMERO
  // IMPORTANTE: cartSel.menus guarda las claves como strings (Object.keys devuelve strings)
  // pero m.id_menu puede ser número — comparamos con String() para evitar el mismatch
  // Solo pedir subdominio si hay menús con dominios > 0 en el carrito
  const necesitaSubdominio = MENUS.some(m => cartSel.menus[String(m.id_menu)] !== undefined && m.dominios > 0);

  // Inicializar _solicitudPendiente conservando el subdominio si ya fue rellenado
  const subdominioYaIntroducido = _solicitudPendiente?.subdominio || '';
  _solicitudPendiente = {
    tipo: 'menus',
    desdeCesta: true,
    nombre,
    precio: total,
    subdominio: subdominioYaIntroducido  // conservar si el usuario ya lo había escrito
  };

  closeModal('modal-pedido');

  // Paso 3: si no está logueado, ir al login
  // Al volver del login, doLogin() llama a doPedido() de nuevo,
  // y _solicitudPendiente ya tendrá el subdominio si fue rellenado antes.
  if (!sesion?.logueado) {
    openModal('modal-login');
    flash('Inicia sesión para completar el pedido 🔐', 'ok');
    return;
  }

  // Paso 4: si necesita subdominio Y aún no lo tiene, pedirlo
  if (necesitaSubdominio && !_solicitudPendiente.subdominio) {
    document.getElementById('sol-menu-nombre').textContent = nombre + (Object.keys(cartSel.menus).length + Object.keys(cartSel.extras).length > 1 ? ' + más' : '');
    document.getElementById('sol-menu-precio').textContent = total.toFixed(2) + '€/mes';
    document.getElementById('sol-subdominio').value = '';
    openModal('modal-solicitud');
  } else {
    // Tiene subdominio (o no lo necesita): ir directo al pago
    doPedidoDirecto();
  }

}



function abrirPago(id_pedido, total, promo) {

  cartLocked = true;

  document.getElementById('pago-id-pedido').textContent = id_pedido;

  document.getElementById('pago-total').textContent = parseFloat(total).toFixed(2);

  document.getElementById('pago-promo').style.display = promo ? 'flex' : 'none';

  document.getElementById('pago-hidden-id').value = id_pedido;

  document.getElementById('pago-hidden-total').value = total;

  // Reset form

  ['pago-nombre','pago-card','pago-exp','pago-cvv'].forEach(id => {

    const el = document.getElementById(id); if(el) el.value = '';

  });

  openModal('modal-pago');

}



function formatCard(e) {

  let v = e.target.value.replace(/\D/g,'').substring(0,16);

  e.target.value = v.replace(/(.{4})/g,'$1 ').trim();

}



function formatExp(e) {

  let v = e.target.value.replace(/\D/g,'').substring(0,4);

  if (v.length > 2) v = v.slice(0,2)+'/'+v.slice(2);

  e.target.value = v;

}



async function confirmarPago() {

  const id_pedido = document.getElementById('pago-hidden-id').value;

  const nombre    = document.getElementById('pago-nombre').value.trim();

  const card      = document.getElementById('pago-card').value.replace(/\s/g,'');

  const exp       = document.getElementById('pago-exp').value;

  const cvv       = document.getElementById('pago-cvv').value;



  if (!nombre) { flash('Introduce el nombre del titular', 'err'); return; }

  if (card.length < 16) { flash('Número de tarjeta no válido', 'err'); return; }

  if (!exp.match(/^\d{2}\/\d{2}$/)) { flash('Fecha de expiración no válida (MM/AA)', 'err'); return; }

  if (cvv.length < 3) { flash('CVV no válido', 'err'); return; }



  const btn = document.getElementById('pago-btn');

  btn.disabled = true; btn.textContent = 'Procesando…';



  // Simular delay de pago

  await new Promise(r => setTimeout(r, 2000));



  try {

    const r = await api('pago_confirmar', {

      id_pedido: parseInt(id_pedido),

      card_name: nombre, card_num: card, card_exp: exp, card_cvv: cvv

    });



    if (r.ok) {

      closeModal('modal-pago');

      mostrarConfirmacion(id_pedido, r.promo);

      cartSel = {menus:{}, extras:{}};

      cartLocked = false;

      document.querySelectorAll('.mc-add').forEach(b => {

        b.textContent = '+ Añadir a la cesta'; b.classList.remove('added');

      });

      updateCartUI();

    } else {

      flash(r.msg || 'Error al procesar el pago', 'err');

      btn.disabled = false; btn.textContent = 'Pagar ahora →';

    }

  } catch(e) {

    flash('Error de conexión', 'err');

    btn.disabled = false; btn.textContent = 'Pagar ahora →';

  }

}



function mostrarConfirmacion(id_pedido, promo) {

  document.getElementById('conf-id').textContent = id_pedido;

  document.getElementById('conf-promo').style.display = promo ? 'block' : 'none';

  openModal('modal-confirmacion');

}



// ── AUTH ─────────────────────────────────────────────────────



async function doLogin() {

  try {

    const r = await api('login', {

      email:    document.getElementById('l-email').value,

      password: document.getElementById('l-pass').value

    });

    flash(r.msg || (r.ok ? 'Bienvenido' : 'Error'), r.ok ? 'ok' : 'err');

    if (r.ok) {

      sesion = {logueado:true, nombre:r.nombre||'', email:r.email||''};

      closeModal('modal-login'); updateNav(); updateCartUI();

      // Si había ítems en la cesta, continuar con el flujo de pago
      if (Object.keys(cartSel.menus).length || Object.keys(cartSel.extras).length) { doPedido(); }

    }

  } catch(e) { flash('Error de conexión', 'err'); }

}



async function doRegistro() {

    // 1. Capturamos los datos usando los IDs REALES de tu index.php

    const nombre = document.getElementById('r-nombre').value.trim();

    const email  = document.getElementById('r-email').value.trim();

    const pass   = document.getElementById('r-pass').value;

    const pass2  = document.getElementById('r-pass2').value;

    const codigo = document.getElementById('r-codigo').value.trim();



    // 2. Verificación rápida

    if (!nombre || !email || !pass) {

        flash('Rellena todos los campos, amego', 'err');

        return;

    }



    if (pass !== pass2) {

        flash('Las contraseñas no coinciden', 'err');

        return;

    }



    // 3. Enviamos a la API

    // Enviamos 'pass' para que api.php lo reciba como $d['pass']

    try {

        const res = await api('registro', { 

            nombre: nombre, 

            email: email, 

            pass: pass,

            codigo: codigo // Por si tu API pide el código AMEGO2024

        });

        

        if (res.status === 'ok') {

            flash(res.msg, 'ok');

            closeModal('modal-registro');

            openModal('modal-login');

        } else {

            flash(res.msg, 'err');

        }

    } catch (e) {

        flash('Tus muelas', 'err');

    }

}



async function doLogout() {

  try { await api('logout'); } catch(e) {}

  sesion = {logueado:false}; updateNav(); updateCartUI(); flash('Sesión cerrada', 'ok');

}



async function cargarMisPedidos() {

  openModal('modal-mispedidos');

  document.getElementById('mp-nombre').textContent = sesion?.nombre || '';

  try {

    const r = await api('mis_pedidos');

    if (!r.ok || !r.data?.length) {

      document.getElementById('mp-list').innerHTML = '<p style="color:rgba(255,255,255,.3);text-align:center;padding:2rem 0;">Aún no has hecho ningún pedido</p>';

      return;

    }

    document.getElementById('mp-list').innerHTML = r.data.map(p => `

      <div class="mped-item">

        <h4>

          <span>Pedido #${p.id_pedido} — ${new Date(p.fecha).toLocaleDateString('es-ES')}</span>

          <span style="color:var(--gold)">${parseFloat(p.total).toFixed(2)}€ 

            <span style="font-size:.7rem;padding:.2rem .5rem;border-radius:99px;background:${p.estado==='pagado'?'rgba(45,122,58,.3)':'rgba(196,30,30,.3)'}">${p.estado}</span>

          </span>

        </h4>

        <ul>${(p.menus||[]).map(m=>`<li>${m.nombre} ×${m.cantidad}</li>`).join('')}

            ${(p.extras||[]).map(e=>`<li>${e.nombre} ×${e.cantidad} (${e.tipo})</li>`).join('')}</ul>

      </div>`).join('');

  } catch(e) {

    document.getElementById('mp-list').innerHTML = '<p style="color:rgba(255,255,255,.3);text-align:center;padding:2rem 0;">Error al cargar pedidos</p>';

  }

}



// ── CARGA DE DATOS ───────────────────────────────────────────



async function loadMenus() {

  try {

    const r = await api('listar_menus');

    MENUS = r.ok ? r.data : MENUS_FALLBACK;

  } catch(e) { MENUS = MENUS_FALLBACK; }



  document.getElementById('stat-menus').textContent = MENUS.length;

  const featured = getWeeklyFeatured(MENUS);

  document.getElementById('week-num').textContent = getWeekNumber();



  document.getElementById('grid-menus').innerHTML = MENUS.map((m, i) => `

    <div class="mc">

      <div class="mcn">${i+1}</div>

      <div class="mce">${ICONOS[i % ICONOS.length]}</div>

      <div class="mcname">${m.nombre}</div>

      <ul class="mcsp">

        <li>💾 ${m.almacenamiento_gb} GB SSD</li>

        <li>🌐 ${m.dominios} Dominio${m.dominios!=1?'s':''}</li>

        <li>📧 ${m.emails} Email${m.emails!=1?'s':''}</li>

        <li style="border:none;color:rgba(0,0,0,.5);font-size:.7rem;margin-top:.3rem;">${m.descripcion}</li>

      </ul>

      <div class="mc-actions">

        <div class="mcp">${m.precio}<sub>€/mes</sub></div>

        <button class="mc-add" onclick="addToCart('menus',${m.id_menu},'${m.nombre}',${m.precio})">+ Añadir a la cesta</button>

      </div>

    </div>`).join('');



  document.getElementById('grid-planes').innerHTML = featured.map((p, i) => `

    <div class="pc feat">

      <div class="pcn">${i+1}</div>

      <div class="badgep">⭐ Semana ${getWeekNumber()}</div>

      <div class="pce">${ICONOS[(MENUS.indexOf(p)) % ICONOS.length]}</div>

      <div class="pcname">${p.nombre}</div>

      <p class="pcdesc">${p.descripcion}</p>

      <ul class="pcsp">

        <li>💾 <strong>${p.almacenamiento_gb} GB SSD NVMe</strong></li>

        <li>🌐 <strong>${p.dominios} Dominio${p.dominios!=1?'s':''}</strong></li>

        <li>📧 <strong>${p.emails} Email${p.emails!=1?'s':''}</strong></li>

      </ul>

      <div class="prow">

        <div></div>

        <div class="pmain">${p.precio}<sup>€</sup><sub>/mes</sub></div>

      </div>

      <button class="mc-add" onclick="addToCart('menus',${p.id_menu},'${p.nombre}',${p.precio})" style="margin-top:.8rem;">+ Añadir a la cesta</button>

    </div>`).join('');

}



async function loadExtras() {

  try {

    const r = await api('listar_extras');

    EXTRAS = r.ok ? r.data : EXTRAS_FALLBACK;

  } catch(e) { EXTRAS = EXTRAS_FALLBACK; }

}



// ── LÓGICA CUATRIMESTRAL ─────────────────────────────────────
// El año se divide en 3 periodos de 4 meses:
//   Periodo 1: Enero–Abril   (meses 0-3)
//   Periodo 2: Mayo–Agosto   (meses 4-7)
//   Periodo 3: Septiembre–Diciembre (meses 8-11)
// Cada periodo selecciona 1 menú de la carta con un descuento
// aleatorio entre 10% y 40%, determinista por año+periodo.

function getOfertaCuatrimestral(menus) {

  if (!menus || !menus.length) return null;

  const hoy    = new Date();

  const anio   = hoy.getFullYear();

  const mes    = hoy.getMonth(); // 0-11

  const periodo = Math.floor(mes / 4); // 0, 1 o 2

  // Semilla determinista: año * 10 + periodo → mismo resultado durante todo el cuatrimestre

  const semilla = anio * 10 + periodo;

  // PRNG simple tipo LCG para reproducibilidad sin Math.random()

  function prng(seed) {

    let s = seed % 2147483647;

    if (s <= 0) s += 2147483646;

    return (s * 16807) % 2147483647;

  }

  const s1 = prng(semilla);

  const s2 = prng(s1);

  // Índice del menú en oferta

  const idxMenu = s1 % menus.length;

  // Descuento entre 10% y 40% en múltiplos de 5

  const descuentos = [10, 15, 20, 25, 30, 35, 40];

  const descuento  = descuentos[s2 % descuentos.length];

  const menu   = menus[idxMenu];

  const precio = parseFloat(menu.precio);

  const precioOferta = parseFloat((precio * (1 - descuento / 100)).toFixed(2));

  // Nombre del periodo para mostrar al usuario

  const nombresPeriodo = ['Enero–Abril', 'Mayo–Agosto', 'Sep–Diciembre'];

  return {

    menu,

    descuento,

    precioOferta,

    ahorro: parseFloat((precio - precioOferta).toFixed(2)),

    periodo: nombresPeriodo[periodo],

    anio

  };

}



async function loadOfertas() {

  const grid = document.getElementById('grid-ofertas');

  if (!grid) return;

  // Cargar menús si aún no están disponibles

  const menusFuente = MENUS.length ? MENUS : MENUS_FALLBACK;

  const oferta = getOfertaCuatrimestral(menusFuente);

  if (!oferta) {

    grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:2rem;color:rgba(255,255,255,.3);font-family:\'Oswald\',sans-serif;letter-spacing:.1em;">No hay ofertas disponibles en este momento.</div>';

    return;

  }

  const { menu, descuento, precioOferta, ahorro, periodo, anio } = oferta;

  const icono = ICONOS[menu.id_menu % ICONOS.length] || '🥙';

  grid.style.gridTemplateColumns = '1fr';

  grid.style.maxWidth = '420px';

  grid.style.margin   = '0 auto';

  grid.innerHTML = `

    <div class="oferta-card" style="animation-delay:0s">

      <div class="oferta-badge">${descuento}% OFF</div>

      <div class="oferta-urgente">🗓 Oferta cuatrimestral · ${periodo} ${anio}</div>

      <div class="oferta-icon">${icono}</div>

      <div class="oferta-titulo">${menu.nombre}</div>

      <div class="oferta-desc">${menu.descripcion || 'Plan especial con descuento exclusivo este cuatrimestre.'}</div>

      <div class="oferta-precios">

        <span class="oferta-antes">${parseFloat(menu.precio).toFixed(2)}€/mes</span>

        <span class="oferta-ahora">${precioOferta.toFixed(2)}€<sub>/mes</sub></span>

      </div>

      <div class="oferta-ahorro">Ahorras ${ahorro.toFixed(2)}€ al mes</div>

      <button class="mc-add oferta-btn" onclick="addToCart('menus',${menu.id_menu},'${menu.nombre}',${precioOferta})">

        🛒 Contratar Oferta

      </button>

      <div class="oferta-vence">Válida todo el cuatrimestre: ${periodo} ${anio}</div>

    </div>`;

}



// ── NAV ──────────────────────────────────────────────────────



const NAV = {

  inicio: {

    c: '',

    r: () => sesion?.logueado

      ? `<div style="display:flex;align-items:center;gap:.7rem;flex-wrap:wrap"><span style="font-family:Oswald,sans-serif;font-size:.78rem;letter-spacing:.08em;color:rgba(255,255,255,.55);white-space:nowrap;">Sesión iniciada como: <strong style="color:#e8b84b;">${sesion.nombre || sesion.email}</strong></span><button class="nbtn nbtn-gold" onclick="goTo('catalogo')">Ver Catálogo →</button><button class="nbtn nbtn-g" onclick="cargarMisPedidos()">📦 Mis pedidos</button><button class="nbtn nbtn-g" onclick="doLogout()">Salir</button></div>`

      : `<div style="display:flex;gap:.5rem;flex-wrap:wrap"><button class="nbtn nbtn-g" onclick="openModal('modal-login')">Entrar</button><button class="nbtn nbtn-p" onclick="goTo('catalogo')">Ver Catálogo →</button></div>`

  },

  catalogo: {

    c: `<div style="display:flex;align-items:center;gap:.3rem;flex-wrap:wrap">

          <button class="nl act" onclick="sid('cmenus')">Menús</button>

          <button class="nl" onclick="sid('cofertas')">Ofertas</button>

          <button class="nl" onclick="sid('cplanes')">Destacados</button>

          <button class="nl" onclick="sid('cextras')">Extras</button>

        </div>`,

    r: () => sesion?.logueado

      ? `<div style="display:flex;align-items:center;gap:.7rem;flex-wrap:wrap"><span style="font-family:Oswald,sans-serif;font-size:.78rem;letter-spacing:.08em;color:rgba(255,255,255,.55);white-space:nowrap;">Sesión iniciada como: <strong style="color:#e8b84b;">${sesion.nombre || sesion.email}</strong></span><button class="nbtn nbtn-gold" onclick="openCartModal()">🛒 Cesta</button><button class="nbtn nbtn-g" onclick="cargarMisPedidos()">📦 Mis pedidos</button><button class="nbtn nbtn-g" onclick="goTo('inicio')">← Inicio</button></div>`

      : `<div style="display:flex;gap:.5rem;flex-wrap:wrap"><button class="nbtn nbtn-gold" onclick="openCartModal()">🛒 Cesta</button><button class="nbtn nbtn-g" onclick="openModal('modal-login')">Entrar</button><button class="nbtn nbtn-g" onclick="goTo('inicio')">← Inicio</button></div>`

  }

};



let paginaActual = 'inicio';



function updateNav() {

  document.getElementById('nc').innerHTML = NAV[paginaActual].c;

  document.getElementById('nr').innerHTML = NAV[paginaActual].r();

}



function goTo(p) {

  document.querySelectorAll('.page').forEach(x => x.classList.remove('active','fade-in'));

  document.getElementById('page-'+p).classList.add('active','fade-in');

  paginaActual = p; updateNav();

  document.getElementById('cart-fab').classList.toggle('visible', p==='catalogo');

  window.scrollTo({top:0, behavior:'smooth'});

}



function sid(id) { document.getElementById(id)?.scrollIntoView({behavior:'smooth'}); }



function openModal(id) {

  if (id === 'modal-pedido') { renderCartItems(); updateCartUI(); }

  document.getElementById(id).classList.add('open');

}



function closeModal(id) {

  document.getElementById(id).classList.remove('open');

  if (id === 'modal-pago') { cartLocked = false; }

}



function switchModal(a, b) { closeModal(a); openModal(b); }



document.querySelectorAll('.modal-bg').forEach(bg =>

  bg.addEventListener('click', e => { if(e.target===bg) { bg.classList.remove('open'); cartLocked=false; } })

);

async function init() {

  await loadMenus();

  await loadExtras();

  await loadOfertas();

  updateNav();

  updateCartUI();

  // Sesión NO se restaura automáticamente al cargar la página.
  // El usuario debe iniciar sesión manualmente.

}

init();
