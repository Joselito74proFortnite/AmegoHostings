<!DOCTYPE html>

<html lang="es">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Amego Hostings</title>

  <link rel="icon" type="image/png" href="logo.png">
  
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Oswald:wght@300;400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="styles.css">

  <style>

    /* ── OFERTAS DEL MES ─────────────────────────── */

    .ofertas-wrap{background:var(--charcoal);position:relative;overflow:hidden;padding:3rem 2.5rem;}

    .ofertas-wrap::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 60% 60% at 50% 50%,rgba(232,184,75,.08) 0%,transparent 65%);}

    .ofertas-grid{display:grid;grid-template-columns:1fr;gap:1.5rem;position:relative;z-index:1;max-width:480px;margin:0 auto;}

    .oferta-card{background:linear-gradient(145deg,rgba(255,255,255,.06),rgba(255,255,255,.03));border:1px solid rgba(232,184,75,.25);border-radius:18px;padding:2rem 1.5rem;position:relative;display:flex;flex-direction:column;gap:.6rem;transition:transform .3s,box-shadow .3s;overflow:hidden;animation:fup .5s ease both;}

    .oferta-card:hover{transform:translateY(-8px);box-shadow:0 24px 60px rgba(232,184,75,.15);border-color:rgba(232,184,75,.5);}

    .oferta-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--gold),var(--red));}

    .oferta-badge{position:absolute;top:1.2rem;right:1.2rem;background:var(--red);color:#fff;font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:.05em;padding:.2rem .8rem;border-radius:99px;box-shadow:0 4px 12px rgba(196,30,30,.5);}

    .oferta-urgente{background:rgba(232,184,75,.15);border:1px solid rgba(232,184,75,.4);color:var(--gold);font-family:'Oswald',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:.3rem .8rem;border-radius:6px;display:inline-flex;align-items:center;gap:.4rem;width:fit-content;}

    .oferta-icon{font-size:2.5rem;line-height:1;}

    .oferta-titulo{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;color:#fff;letter-spacing:.05em;line-height:1;}

    .oferta-desc{font-size:.85rem;color:rgba(255,255,255,.5);line-height:1.6;font-weight:300;flex:1;}

    .oferta-precios{display:flex;align-items:flex-end;gap:1rem;margin-top:.5rem;}

    .oferta-antes{font-family:'Oswald',sans-serif;font-size:1.1rem;color:rgba(255,255,255,.3);text-decoration:line-through;}

    .oferta-ahora{font-family:'Bebas Neue',sans-serif;font-size:2.6rem;color:var(--gold);letter-spacing:.02em;line-height:1;}

    .oferta-ahora sub{font-family:'Lato',sans-serif;font-size:.85rem;color:rgba(255,255,255,.4);font-weight:300;}

    .oferta-ahorro{font-family:'Oswald',sans-serif;font-size:.78rem;font-weight:700;color:var(--green);letter-spacing:.08em;text-transform:uppercase;}

    .oferta-btn{background:linear-gradient(135deg,var(--gold),#c9922a);color:var(--red-dark);border:none;font-family:'Oswald',sans-serif;font-size:.85rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:.7rem 1.2rem;border-radius:99px;cursor:pointer;transition:all .2s;margin-top:.5rem;width:100%;}

    .oferta-btn:hover{transform:scale(1.03);box-shadow:0 6px 20px rgba(232,184,75,.4);}

    .oferta-vence{font-family:'Oswald',sans-serif;font-size:.72rem;color:rgba(255,255,255,.3);letter-spacing:.08em;text-align:center;}



    /* ── MODAL PAGO ──────────────────────────────── */

    .pago-wrap{display:flex;flex-direction:column;gap:1.2rem;}

    .pago-resumen{background:rgba(255,255,255,.04);border:1px solid rgba(232,184,75,.2);border-radius:12px;padding:1rem 1.2rem;display:flex;justify-content:space-between;align-items:center;}

    .pago-resumen .pr-label{font-family:'Oswald',sans-serif;font-size:.78rem;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.4);}

    .pago-resumen .pr-val{font-family:'Bebas Neue',sans-serif;font-size:2rem;color:var(--gold);}

    .pago-promo{background:rgba(45,122,58,.2);border:1px solid rgba(45,122,58,.4);border-radius:10px;padding:.7rem 1rem;font-family:'Oswald',sans-serif;font-size:.8rem;color:#a0e0a8;text-align:center;display:none;}

    .card-visual{background:linear-gradient(135deg,#1a1a2e,#16213e);border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:1.5rem;position:relative;overflow:hidden;margin:.5rem 0;}

    .card-visual::before{content:'';position:absolute;top:-30%;right:-10%;width:150px;height:150px;border-radius:50%;background:rgba(232,184,75,.07);}

    .card-chip{font-size:1.6rem;margin-bottom:.8rem;display:block;}

    .card-num-display{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:.2em;color:rgba(255,255,255,.7);margin-bottom:.5rem;}

    .card-meta{display:flex;justify-content:space-between;font-family:'Oswald',sans-serif;font-size:.7rem;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.4);}

    .card-network{position:absolute;top:1.2rem;right:1.2rem;font-family:'Oswald',sans-serif;font-size:.8rem;font-weight:700;color:rgba(255,255,255,.3);}

    #pago-btn{background:linear-gradient(135deg,var(--green),#1a5225);color:#fff;font-family:'Oswald',sans-serif;font-size:1rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:.9rem;border-radius:99px;border:none;cursor:pointer;width:100%;transition:all .2s;box-shadow:0 6px 20px rgba(45,122,58,.4);}

    #pago-btn:hover:not(:disabled){transform:translateY(-2px);}

    #pago-btn:disabled{opacity:.6;cursor:not-allowed;}

    .pago-seguro{display:flex;justify-content:center;align-items:center;gap:.5rem;font-family:'Oswald',sans-serif;font-size:.7rem;letter-spacing:.1em;color:rgba(255,255,255,.3);text-transform:uppercase;}



    /* ── MODAL CONFIRMACIÓN ──────────────────────── */

    .conf-check{font-size:4rem;text-align:center;display:block;margin-bottom:1rem;animation:bounce .6s ease;}

    @keyframes bounce{0%{transform:scale(0)}70%{transform:scale(1.2)}100%{transform:scale(1)}}

    .conf-titulo{font-family:'Bebas Neue',sans-serif;font-size:2.2rem;color:#fff;text-align:center;letter-spacing:.06em;}

    .conf-sub{font-family:'Oswald',sans-serif;font-size:.85rem;color:rgba(255,255,255,.45);text-align:center;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.2rem;}

    .conf-pedido{background:rgba(232,184,75,.1);border:1px solid rgba(232,184,75,.3);border-radius:10px;padding:.8rem 1rem;text-align:center;font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:var(--gold);letter-spacing:.1em;margin-bottom:.8rem;}

    .conf-promo{background:rgba(45,122,58,.2);border:1px solid rgba(45,122,58,.4);border-radius:10px;padding:.8rem 1rem;font-family:'Oswald',sans-serif;font-size:.85rem;color:#a0e0a8;text-align:center;}

    .conf-detalle{font-size:.82rem;color:rgba(255,255,255,.4);line-height:1.7;text-align:center;margin:.8rem 0;}



    /* ── ADMIN STYLES (admin.html los usa también) ── */

    @media(max-width:768px){

      .ofertas-grid{grid-template-columns:1fr;}

      .pago-resumen{flex-direction:column;gap:.5rem;text-align:center;}

    }

  </style>

</head>

<body>



<div id="flash"></div>



<button id="cart-fab" onclick="openCartModal()" title="Ver cesta">

  🛒

  <span id="cart-badge">0</span>

</button>



<nav class="top-nav" id="tnav">

  <button onclick="goTo('inicio')" style="background:none;border:none;cursor:pointer;padding:0;display:flex;align-items:center;gap:.6rem;">

    <img src="logo.png" alt="Amego Hostings" style="height:42px;width:42px;object-fit:contain;" onerror="this.style.display='none'">

    <span style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:.1em;color:#fff;">Amego Hostings</span>

  </button>

  <div id="nc"></div>

  <div id="nr"></div>

</nav>



<!-- ===== INICIO ===== -->

<div class="page active fade-in" id="page-inicio">

  <section class="hero">

    <div class="hi">

      <span class="hkebab">🥙</span>

      <div class="hey">El Sabor de la Zona · Santa Coloma de Gramenet</div>

      <div style="position:relative;z-index:1;animation:fup .7s ease .2s both;margin-bottom:.5rem;">

        <img src="gay.png" alt="Amego Hostings" style="width:clamp(220px,40vw,360px);filter:drop-shadow(0 0 40px rgba(196,30,30,.6)) brightness(1.05);" onerror="this.outerHTML='<h1 style=\'font-family:Bebas Neue,sans-serif;font-size:clamp(5rem,14vw,12rem);line-height:.88;color:#fff\'><span style=\'color:#e8b84b\'>Amego</span><span style=\'display:block;-webkit-text-stroke:2px rgba(255,255,255,.2);color:transparent;font-size:clamp(3rem,10vw,8rem)\'>Hostings</span></h1>'">

      </div>

      <p class="hsub">Es tu primera vez? No pasa nada, te seguimos llamando amego</p>

      <div class="stats">

        <div class="stat"><div class="stn">+4</div><div class="stl">Años de experiencia</div></div>

        <div class="stsep"></div>

        <div class="stat"><div class="stn" id="stat-menus">8</div><div class="stl">Menús disponibles</div></div>

        <div class="stsep"></div>

        <div class="stat"><div class="stn">100%</div><div class="stl">Software libre</div></div>

        <div class="stsep"></div>

        <div class="stat"><div class="stn">24/7</div><div class="stl">Soporte VIP</div></div>

      </div>

      <div class="ctar">

        <button class="btnp" onclick="goTo('catalogo')">Ver Carta Completa →</button>

        <button class="btng" onclick="document.getElementById('ccontacto').scrollIntoView({behavior:'smooth'})">Contactar</button>

      </div>

      <div class="feats">

        <div class="feat"><span class="fic">⚡</span><div class="ftit">SSD NVMe</div><div class="ftxt">Infraestructura de alta velocidad con almacenamiento flash de última generación</div></div>

        <div class="feat"><span class="fic">🛡️</span><div class="ftit">Seguridad Total</div><div class="ftxt">Firewall, Anti-DDoS, WAF y SSL gratuito incluido en todos los planes</div></div>

        <div class="feat"><span class="fic">📦</span><div class="ftit">Contenedores</div><div class="ftxt">Tecnología Podman y VirtualBox para aislamiento y máximo rendimiento</div></div>

      </div>

    </div>

    <div class="shint"><span>Scroll</span><div class="sline"></div></div>

  </section>



  <section class="csec" id="ccontacto">

    <div class="cey">Estamos en Santa Coloma de Gramenet</div>

    <h2 class="ctit">Haz tu pedido</h2>

    <p class="csub">Pide tu hosting como pedirías un durum — rápido y sin complicaciones</p>

    <div class="ccards">

      <div class="ccard"><span class="cci">☎️</span><div class="ccl">Teléfono</div><div class="ccv">933 91 61 11</div></div>

      <div class="ccard"><span class="cci">📧</span><div class="ccl">Email</div><div class="ccv">soporte@amegohostings.es</div></div>

      <div class="ccard"><span class="cci">🌐</span><div class="ccl">Web</div><div class="ccv">amegohostings.es</div></div>

      <div class="ccard"><span class="cci">📍</span><div class="ccl">Dirección</div><div class="ccv">C/ Puig Castellar, 2</div></div>

    </div>

  </section>



  <footer class="finicio">

    <div class="flogo">Amego Hostings</div>

    <div class="flegal">© 2026 Amego Hostings · IVA incluido · Software 100% libre<br>Precios válidos para contrataciones de 12 meses</div>

    <div class="faddr">Institut Puig Castellar<br>C/ Puig Castellar, 2 · 08921 Santa Coloma de Gramenet</div>

  </footer>

</div>



<!-- ===== CATÁLOGO ===== -->

<div class="page" id="page-catalogo">

  <header class="cath">

    <div class="cathi">

      <div class="hbadge">

        <div class="hbfl">¡CONTRATA<br>NUESTRO<br>HOSTING!</div>

        <div class="hbfs"><br>+4 años de experiencia<br>nº 933 91 61 11</div>

      </div>

      <div class="hcen">

        <div class="hey2">🥙 El Sabor de la Zona · Santa Coloma</div>

        <h1 class="htit2"><span class="g">Amego</span><span class="s">Hostings</span></h1>

        <p class="htag">¡Tu Kebab del Hosting!</p>

      </div>

      <div class="hcon">

        <div class="hph">933 91 61 11</div><br>

        <div class="hwa">🌐 amegohostings.es</div>

        <div class="hdet">

          C/ Puig Castellar, 2<br>(SANTA COLOMA) 08921<br>

          <strong>Lunes a Viernes: 16:00–20:00 h</strong>

        </div>

      </div>

    </div>

  </header>



  <div class="ticker">

    <div class="ttrack">

      <span>🔥 Oferta cuatrimestral activa</span><span>🥇 Nº 1 en Servicios de Hosting</span><span>★ Más de 4 años de experiencia</span><span>🔒 SSL gratuito incluido</span><span>⚡ Infraestructura SSD NVMe</span><span>📦 Contenedores Podman</span><span>🎁 Primer mes GRATIS</span><span>🔥 Oferta cuatrimestral activa</span><span>🥇 Nº 1 en Servicios de Hosting</span><span>★ Más de 4 años de experiencia</span><span>🔒 SSL gratuito incluido</span><span>⚡ Infraestructura SSD NVMe</span><span>📦 Contenedores Podman</span><span>🎁 Primer mes GRATIS</span>

    </div>

  </div>



  <div class="hbanner">

    <div class="hbl"><h2>HOSTING COMPLETO</h2></div>

    <div class="hbprom">PEDIDO SUPERIOR A 20€*<br>DE REGALO REFRESCO 2L<small>No incluye Ofertas</small></div>

  </div>



  <!-- ── OFERTAS DEL MES ── -->

  <div id="cofertas" style="background:var(--charcoal);">

    <div class="ofertas-wrap">

      <div class="sh" style="margin-bottom:1.5rem;">

        <h2 style="color:#fff;">🔥 Ofertas</h2>

        <div class="ln" style="background:linear-gradient(90deg,var(--gold),transparent)"></div>

        <span style="font-family:'Oswald',sans-serif;font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:rgba(255,255,255,.3);white-space:nowrap;">Descuento exclusivo cuatrimestral</span>

      </div>

      <div class="ofertas-grid" id="grid-ofertas">

        <!-- Cargado dinámicamente -->

        <div style="grid-column:1/-1;text-align:center;padding:2rem;color:rgba(255,255,255,.3);font-family:'Oswald',sans-serif;letter-spacing:.1em;">Cargando ofertas…</div>

      </div>

    </div>

  </div>



  <!-- MENÚS -->

  <div class="pbg" id="cmenus">

    <div class="sec">

      <div class="sh"><h2>📋 Carta de Menús</h2><div class="ln"></div></div>

      <div class="mg" id="grid-menus"></div>

    </div>



    <!-- PLANES DESTACADOS -->

    <div class="sec" id="cplanes">

      <div class="sh"><h2>⭐ Planes Destacados</h2><div class="ln"></div></div>

      <div class="week-tag">🗓 Rotación semanal · Semana <strong id="week-num">–</strong> de 2026</div>

      <div class="plg" id="grid-planes"></div>

    </div>

  </div>



  <!-- EXTRAS -->

  <div class="exwrap" id="cextras">

    <div class="sh" style="margin-bottom:1.5rem;">

      <h2 style="color:#fff;">🍟 Extras y Complementos</h2>

      <div class="ln" style="background:linear-gradient(90deg,rgba(255,255,255,.3),transparent)"></div>

    </div>

    <div class="exg" id="grid-extras">

      <div class="ec"><h4>💾 Almacenamiento Extra</h4><p><strong>+50 GB:</strong> 3.00€/mes<br><strong>+100 GB:</strong> 5.00€/mes</p></div>

      <div class="ec"><h4>📧 Emails Extra</h4><p><strong>+10 cuentas:</strong> 2.00€/mes<br><strong>+50 cuentas:</strong> 7.00€/mes</p></div>

      <div class="ec"><h4>🌐 Dominio Adicional</h4><p><strong>.es / .com:</strong> 12.00€/año<br><strong>.net / .org:</strong> 15.00€/año</p></div>

      <div class="ec"><h4>🔒 SSL Premium</h4><p><strong>Wildcard:</strong> 49.00€/año<br><strong>EV SSL:</strong> 149.00€/año</p></div>

      <div class="ec"><h4>📊 Monitorización Pro</h4><p><strong>Nagios + Grafana:</strong> 8.00€/mes<br>Alertas personalizadas</p></div>

      <div class="ec"><h4>🔄 Migración Web</h4><p><strong>Asistida:</strong> 49.00€<br>Incluye BD + emails</p></div>

      <div class="ec"><h4>🛡️ Seguridad Avanzada</h4><p><strong>WAF + Anti-DDoS:</strong> 15.00€/mes<br>Protección empresarial</p></div>

      <div class="ec"><h4>⚡ CDN Premium</h4><p><strong>100 GB:</strong> 10.00€/mes<br><strong>500 GB:</strong> 35.00€/mes</p></div>

    </div>

  </div>





  <footer class="cfooter">

    <div class="cfi">

      <div class="cfc"><h4>Dirección</h4><p>C/ Puig Castellar, 2<br>08921 Santa Coloma de Gramenet<br>Barcelona</p></div>

      <div class="cfc"><h4>Contacto</h4><p>☎️ 933 91 61 11<br>📧 soporte@amegohostings.es<br>🌐 amegohostings.es</p></div>

      <div class="cfc"><h4>Horario</h4><p>Lunes a Viernes<br>16:00 – 20:00 h</p></div>

    </div>

    <div class="cfbot">

      <div class="cflogo">Amego Hostings</div>

      <div class="cflegal">© 2026 Amego Hostings · IVA incluido · Software 100% libre<br>Precios válidos para contrataciones de 12 meses</div>

      <button class="cfback" onclick="goTo('inicio')">← Volver al inicio</button>

    </div>

  </footer>

</div>



<!-- ════ MODALES ════════════════════════════════════════════ -->



<!-- Login -->

<div class="modal-bg" id="modal-login">

  <div class="modal">

    <button class="mclose" onclick="closeModal('modal-login')">✕</button>

    <h2>Iniciar <span>Sesión</span></h2>

    <div class="msub">Accede a tu cuenta Amego Hostings</div>

    <div class="fg"><label>Email</label><input id="l-email" type="email" placeholder="tu@email.com"></div>

    <div class="fg"><label>Contraseña</label><input id="l-pass" type="password" placeholder="••••••••"></div>

    <button class="sub-btn" onclick="doLogin()">Entrar →</button>

    <div class="modal-link">¿No tienes cuenta? <span onclick="switchModal('modal-login','modal-registro')">Regístrate aquí</span></div>

  </div>

</div>



<!-- Registro -->

<div class="modal-bg" id="modal-registro">

  <div class="modal">

    <button class="mclose" onclick="closeModal('modal-registro')">✕</button>

    <h2>Crear <span>Cuenta</span></h2>

    <div class="msub">Únete a Amego Hostings</div>

    <div class="fg"><label>Nombre completo</label><input id="r-nombre" placeholder="Tu Nombre"></div>

    <div class="fg"><label>Correo electrónico</label><input id="r-email" type="email" placeholder="tu@email.com"></div>

    <div class="fg"><label>Contraseña</label><input id="r-pass" type="password" placeholder="Mínimo 8 caracteres"></div>

    <div class="fg"><label>Confirmar contraseña</label><input id="r-pass2" type="password" placeholder="Repite tu contraseña"></div>

    <div class="fg" id="campo-codigo" style="display:none;">

      <label>Código de registro <span style="color:var(--red);font-size:.8rem;">*requerido</span></label>

      <input id="r-codigo" placeholder="Introduce el código">

    </div>

    <button class="sub-btn" onclick="doRegistro()">Crear cuenta →</button>

    <div class="modal-link">¿Ya tienes cuenta? <span onclick="switchModal('modal-registro','modal-login')">Inicia sesión</span></div>

  </div>

</div>



<!-- Carrito -->

<div class="modal-bg" id="modal-pedido">

  <div class="modal">

    <button class="mclose" onclick="closeModal('modal-pedido')">✕</button>

    <h2>Tu <span>Cesta</span></h2>

    <div class="msub">Selecciona menús y extras · IVA incluido</div>

    <div id="cart-login-note" class="cart-login-note" style="display:none;">

      Inicia sesión para confirmar tu pedido. <span onclick="closeModal('modal-pedido');openModal('modal-login')">Entrar →</span>

    </div>

    <div class="cart-section-label">Menús</div>

    <div class="carrito-grid" id="cart-menus"></div>

    <div class="cart-section-label">Extras</div>

    <div class="carrito-grid" id="cart-extras"></div>

    <div class="total-bar">

      <span class="tl">Total / mes</span>

      <span class="tv" id="cart-total">0.00€</span>

    </div>

    <div id="cart-empty-msg" class="cart-empty" style="display:none;">Tu cesta está vacía 🥙</div>

    <button class="sub-btn" onclick="doPedido()">Confirmar y pagar →</button>

  </div>

</div>



<!-- Pago -->

<div class="modal-bg" id="modal-pago">

  <div class="modal">

    <button class="mclose" onclick="closeModal('modal-pago')">✕</button>

    <h2>Pago <span>Seguro</span></h2>

    <div class="msub">Simulación de pasarela de pago</div>



    <input type="hidden" id="pago-hidden-id">

    <input type="hidden" id="pago-hidden-total">



    <div class="pago-wrap">

      <div class="pago-resumen">

        <div>

          <div class="pr-label">Pedido #<span id="pago-id-pedido">–</span></div>

          <div class="pr-label" style="margin-top:.2rem;">Total a pagar</div>

        </div>

        <div class="pr-val"><span id="pago-total">0.00</span>€</div>

      </div>



      <div class="pago-promo" id="pago-promo">

        🎁 ¡Pedido superior a 20€! Incluye <strong>refresco 2L de regalo</strong>

      </div>



      <!-- Tarjeta visual -->

      <div class="card-visual">

        <span class="card-chip">💳</span>

        <div class="card-num-display" id="card-num-display">•••• •••• •••• ••••</div>

        <div class="card-meta">

          <div><div style="font-size:.6rem;margin-bottom:.2rem;">Titular</div><div id="card-name-display" style="color:rgba(255,255,255,.7);font-size:.8rem;">NOMBRE APELLIDO</div></div>

          <div><div style="font-size:.6rem;margin-bottom:.2rem;">Válido hasta</div><div id="card-exp-display" style="color:rgba(255,255,255,.7);font-size:.8rem;">MM/AA</div></div>

        </div>

        <div class="card-network">VISA</div>

      </div>



      <div class="fg">

        <label>Nombre del titular</label>

        <input id="pago-nombre" placeholder="NOMBRE APELLIDO" style="text-transform:uppercase;" oninput="document.getElementById('card-name-display').textContent=this.value.toUpperCase()||'NOMBRE APELLIDO'">

      </div>

      <div class="fg">

        <label>Número de tarjeta</label>

        <input id="pago-card" placeholder="1234 5678 9012 3456" maxlength="19" oninput="formatCard(event);document.getElementById('card-num-display').textContent=this.value||'•••• •••• •••• ••••'">

      </div>

      <div class="fg-row">

        <div class="fg">

          <label>Expiración</label>

          <input id="pago-exp" placeholder="MM/AA" maxlength="5" oninput="formatExp(event);document.getElementById('card-exp-display').textContent=this.value||'MM/AA'">

        </div>

        <div class="fg">

          <label>CVV</label>

          <input id="pago-cvv" placeholder="•••" maxlength="4" type="password">

        </div>

      </div>



      <button id="pago-btn" onclick="confirmarPago()">🔒 Pagar ahora →</button>

      <div class="pago-seguro">🔒 Conexión cifrada SSL · Pago 100% seguro (simulado)</div>

    </div>

  </div>

</div>



<!-- Confirmación de pago -->

<div class="modal-bg" id="modal-confirmacion">

  <div class="modal" style="text-align:center;">

    <button class="mclose" onclick="closeModal('modal-confirmacion')">✕</button>

    <span class="conf-check">✅</span>

    <div class="conf-titulo">¡Pago Completado!</div>

    <div class="conf-sub">Tu servicio está siendo provisionado</div>

    <div class="conf-pedido">Pedido #<span id="conf-id">–</span> confirmado</div>

    <div class="conf-promo" id="conf-promo">🎁 ¡Refresco 2L de regalo incluido!</div>

    <div class="conf-detalle">

      En breves recibirás un email de confirmación.<br>

      Tu contenedor Podman se está configurando.<br>

      Si contrataste email, tu cuenta <strong>@amegohostings.es</strong> estará lista en unos minutos.

    </div>

    <button class="sub-btn" onclick="closeModal('modal-confirmacion');cargarMisPedidos()">Ver mis pedidos →</button>

  </div>

</div>



<!-- Mis pedidos -->

<div class="modal-bg" id="modal-mispedidos">

  <div class="modal">

    <button class="mclose" onclick="closeModal('modal-mispedidos')">✕</button>

    <h2>Mis <span>Pedidos</span></h2>

    <div class="msub" id="mp-nombre"></div>

    <div class="mped-list" id="mp-list">

      <p style="color:rgba(255,255,255,.3);text-align:center;padding:2rem 0;">Cargando…</p>

    </div>

  </div>

</div>



<!-- ===== MODAL: NUEVA SOLICITUD ===== -->
<div class="modal-bg" id="modal-solicitud">
  <div class="modal" style="padding:0;overflow:hidden;max-width:420px;border-radius:20px;">

    <!-- Cabecera roja -->
    <div style="background:linear-gradient(135deg,#c41e1e 0%,#9b1010 100%);padding:2rem 1.8rem 1.6rem;position:relative;overflow:hidden;">
      <!-- Círculo decorativo -->
      <div style="position:absolute;top:-40px;right:-40px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none;"></div>
      <button class="mclose" onclick="closeModal('modal-solicitud')" style="color:#fff;opacity:.7;top:1rem;right:1rem;">✕</button>
      <div style="font-size:2.2rem;margin-bottom:.6rem;">🌐</div>
      <div style="font-family:'Bebas Neue',sans-serif;font-size:2rem;color:#fff;letter-spacing:.06em;line-height:1;">NUEVA SOLICITUD</div>
      <div style="font-family:'Oswald',sans-serif;font-size:.72rem;letter-spacing:.15em;text-transform:uppercase;color:rgba(255,255,255,.65);margin-top:.3rem;">RELLENA LOS DATOS Y TE CONTACTAMOS EN MENOS DE 24H</div>
    </div>

    <!-- Cuerpo -->
    <div style="padding:1.8rem;background:var(--charcoal,#1c1c1c);display:flex;flex-direction:column;gap:1.2rem;">

      <!-- Info del menú seleccionado -->
      <div id="sol-menu-info" style="background:rgba(232,184,75,.08);border:1px solid rgba(232,184,75,.2);border-radius:10px;padding:.8rem 1rem;display:flex;justify-content:space-between;align-items:center;">
        <span id="sol-menu-nombre" style="font-family:'Oswald',sans-serif;font-size:.9rem;color:#fff;letter-spacing:.05em;">–</span>
        <span id="sol-menu-precio" style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;color:#e8b84b;"></span>
      </div>

      <!-- Campo subdominio -->
      <div class="fg" style="margin:0;">
        <label style="font-family:'Oswald',sans-serif;font-size:.72rem;letter-spacing:.15em;text-transform:uppercase;color:rgba(255,255,255,.45);">NOMBRE DE SUBDOMINIO DESEADO</label>
        <input id="sol-subdominio"
               placeholder="ejemplo: mitienda.amegohostings.es"
               style="width:100%;box-sizing:border-box;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:.85rem 1rem;color:#fff;font-family:'Oswald',sans-serif;font-size:.95rem;outline:none;transition:border .2s;"
               onfocus="this.style.borderColor='rgba(232,184,75,.5)'"
               onblur="this.style.borderColor='rgba(255,255,255,.12)'">
      </div>

      <!-- Botón contratar -->
      <button onclick="confirmarSolicitud()"
              style="width:100%;background:linear-gradient(135deg,#c41e1e,#9b1010);color:#fff;font-family:'Oswald',sans-serif;font-size:1rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;padding:.95rem;border:none;border-radius:99px;cursor:pointer;transition:all .2s;box-shadow:0 6px 20px rgba(196,30,30,.4);"
              onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 10px 28px rgba(196,30,30,.5)'"
              onmouseout="this.style.transform='';this.style.boxShadow='0 6px 20px rgba(196,30,30,.4)'">
        CONTRATAR AHORA →
      </button>

      <!-- Pie seguridad -->
      <div style="text-align:center;font-family:'Oswald',sans-serif;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.25);">
        🔒 TUS DATOS ESTÁN SEGUROS · IVA INCLUIDO EN TODOS LOS PRECIOS
      </div>

    </div>
  </div>
</div>

<script src="./app.js?v=2"></script>



<!-- Comprobar si el código de registro está activo al abrir el modal -->

<script>

  const _origOpenModal = openModal;

  window.openModal = function(id) {

    if (id === 'modal-registro') {

      api('check_session').catch(()=>{});

      // Comprobar si el código está activo

      fetch('api.php?action=admin_get_codigo_registro', {

        method:'POST',

        headers:{'Content-Type':'application/json'},

        body: JSON.stringify({admin_token:'__public_check__'})

      }).catch(()=>{});

      // Por seguridad, mostrar campo código solo si el servidor lo requiere

      // El servidor validará el código en el POST, el campo siempre visible por defecto

    }

    _origOpenModal(id);

  };

</script>


<!-- INTERCEPTOR DE SEGURIDAD PARA SUBDOMINIOS -->
<script>
  (function() {
    const originalAddToCart = window.addToCart;
    window.addToCart = function(tipo, id, nombre, precio) {
      if (tipo === 'menus') {
        console.log("Interceptor: Redirigiendo a apertura de solicitud para subdominio.");
        if (typeof abrirSolicitud === 'function') {
          abrirSolicitud(tipo, id, nombre, precio);
        } else {
          originalAddToCart(tipo, id, nombre, precio);
        }
      } else {
        originalAddToCart(tipo, id, nombre, precio);
      }
    };
  })();
</script>
</body>

</html>
