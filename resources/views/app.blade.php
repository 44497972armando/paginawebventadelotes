<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lotes en Remate - Somos parte de Tus Sueños</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --green: #2d6a2d;
    --green-light: #4a9e4a;
    --green-pale: #e8f5e8;
    --gold: #c8962a;
    --dark: #1a1a1a;
    --gray: #6b7280;
    --light: #f9fafb;
    --white: #ffffff;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--dark); overflow-x: hidden; }

  /* MODO EDICIÓN VISUAL */
  body.edit-mode .editable { transition: all .2s; border-radius: 4px; }
  body.edit-mode .editable:hover { outline: 2px dashed var(--green); cursor: text; background: rgba(45, 106, 45, 0.05); }
  body.edit-mode .editable:focus { outline: 2px solid var(--green); background: rgba(45, 106, 45, 0.1); }
  body.edit-mode .editable-bg { cursor: pointer; transition: opacity .2s; }
  body.edit-mode .editable-bg:hover { opacity: 0.8; }







  .topbar { background: var(--dark); color: #ccc; font-size: 13px; padding: 8px 40px; display: flex; gap: 30px; align-items: center; }
  .topbar span { display: flex; align-items: center; gap: 6px; }
  .topbar .icon { color: var(--green-light); font-size: 15px; }

  header { background: var(--white); padding: 16px 40px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 12px rgba(0,0,0,0.08); position: sticky; top: 0; z-index: 100; }
  .logo-wrap { display: flex; align-items: center; gap: 10px; }
  .logo-icon { width: 52px; height: 52px; }
  .logo-text { line-height: 1.1; }
  .logo-text .brand { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 900; color: var(--green); }
  .logo-text .brand span { color: var(--gold); }
  .logo-text .tagline { font-size: 11px; color: var(--gray); letter-spacing: 0.5px; }
  nav { display: flex; gap: 32px; }
  nav a { text-decoration: none; color: var(--dark); font-weight: 500; font-size: 14px; position: relative; transition: color .2s; }
  nav a::after { content: ''; position: absolute; bottom: -4px; left: 0; right: 0; height: 2px; background: var(--green); transform: scaleX(0); transition: transform .25s; }
  nav a:hover { color: var(--green); }
  nav a:hover::after { transform: scaleX(1); }
  .btn-cta { background: var(--green); color: white; border: none; padding: 10px 22px; border-radius: 6px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .2s, transform .15s; text-decoration: none; }
  .btn-cta:hover { background: var(--green-light); transform: translateY(-1px); }

  .hero { position: relative; height: 540px; overflow: hidden; display: flex; align-items: center; }
  .hero-bg { position: absolute; inset: 0; background: url('https://media.istockphoto.com/id/1205274326/es/foto/exhibici%C3%B3n-de-la-mano-masculina-ofreciendo-una-nueva-casa-de-ensue%C3%B1o-en-el-campo-vac%C3%ADo-con.jpg?s=1024x1024&w=is&k=20&c=sMxq9_MXgNZ-3wCR4YtqnJvhUewKPaeiovs8fi278Rc=') center/cover no-repeat; filter: brightness(0.45); }
  .hero-content { position: relative; z-index: 2; padding: 0 80px; max-width: 650px; animation: fadeUp .8s ease both; }
  .hero-badge { display: inline-block; background: var(--gold); color: white; font-size: 12px; font-weight: 600; letter-spacing: 1.5px; padding: 5px 14px; border-radius: 3px; text-transform: uppercase; margin-bottom: 18px; }
  .hero h1 { font-family: 'Playfair Display', serif; font-size: 52px; font-weight: 900; color: white; line-height: 1.1; margin-bottom: 18px; }
  .hero h1 em { color: #7fca7f; font-style: normal; }
  .hero p { color: rgba(255,255,255,0.85); font-size: 17px; line-height: 1.6; margin-bottom: 30px; }
  .hero-btns { display: flex; gap: 14px; }
  .btn-outline { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.6); padding: 11px 24px; border-radius: 6px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: border-color .2s, background .2s; text-decoration: none; }
  .btn-outline:hover { border-color: white; background: rgba(255,255,255,0.1); }

  .stats { background: var(--green); display: flex; justify-content: center; }
  .stat { flex: 1; max-width: 240px; text-align: center; padding: 28px 20px; border-right: 1px solid rgba(255,255,255,0.15); }
  .stat:last-child { border-right: none; }
  .stat .num { font-family: 'Playfair Display', serif; font-size: 36px; color: white; font-weight: 900; }
  .stat .lbl { font-size: 13px; color: rgba(255,255,255,0.75); margin-top: 4px; }

  .section { padding: 72px 40px; }
  .section-label { font-size: 12px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--green); margin-bottom: 10px; }
  .section-title { font-family: 'Playfair Display', serif; font-size: 38px; font-weight: 900; line-height: 1.15; color: var(--dark); margin-bottom: 10px; }
  .section-sub { color: var(--gray); font-size: 16px; max-width: 540px; line-height: 1.6; margin-bottom: 48px; }

  .zones-wrap { background: var(--white); }
  .tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 40px; }
  .tab { padding: 10px 22px; border-radius: 50px; border: 2px solid #e0e0e0; background: white; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; color: var(--gray); }
  .tab.active, .tab:hover { background: var(--green); border-color: var(--green); color: white; }
  .zone-panel { display: none; }
  .zone-panel.active { display: block; }

  .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 28px; }
  .card { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.07); transition: transform .25s, box-shadow .25s; }
  .card:hover { transform: translateY(-6px); box-shadow: 0 12px 32px rgba(0,0,0,0.13); }
  .card-img { position: relative; height: 210px; overflow: hidden; }
  .card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
  .card:hover .card-img img { transform: scale(1.06); }
  .card-badge { position: absolute; top: 14px; left: 14px; background: var(--gold); color: white; font-size: 11px; font-weight: 700; letter-spacing: 1px; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; }
  .card-badge.new { background: var(--green); }
  .card-body { padding: 20px; }
  .card-zone { font-size: 12px; font-weight: 600; color: var(--green); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px; }
  .card-name { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; margin-bottom: 8px; color: var(--dark); }
  .card-desc { font-size: 13px; color: var(--gray); line-height: 1.55; margin-bottom: 16px; }
  .card-specs { display: flex; gap: 14px; margin-bottom: 16px; flex-wrap: wrap; }
  .spec { display: flex; align-items: center; gap: 5px; font-size: 13px; color: var(--gray); }
  .spec .si { color: var(--green-light); font-size: 16px; }
  .card-footer { display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #f0f0f0; padding-top: 14px; }
  .price { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 900; color: var(--green); }
  .price-label { font-size: 11px; color: var(--gray); margin-top: -2px; }
  .btn-sm { background: var(--green); color: white; border: none; padding: 8px 18px; border-radius: 6px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 13px; cursor: pointer; transition: background .2s; }
  .btn-sm:hover { background: var(--green-light); }

  .why { background: var(--green-pale); }
  .why-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 30px; }
  .why-card { background: white; border-radius: 14px; padding: 32px 28px; text-align: center; box-shadow: 0 2px 14px rgba(0,0,0,0.06); transition: transform .2s; }
  .why-card:hover { transform: translateY(-4px); }
  .why-icon { width: 58px; height: 58px; background: var(--green-pale); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 26px; margin: 0 auto 18px; }
  .why-card h3 { font-family: 'Playfair Display', serif; font-size: 18px; margin-bottom: 10px; }
  .why-card p { font-size: 14px; color: var(--gray); line-height: 1.6; }

  .cta-banner { background: linear-gradient(135deg, var(--green) 0%, #1b4d1b 100%); text-align: center; padding: 72px 40px; position: relative; overflow: hidden; }
  .cta-banner::before { content: ''; position: absolute; top: -80px; right: -80px; width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%; }
  .cta-banner h2 { font-family: 'Playfair Display', serif; font-size: 42px; color: white; margin-bottom: 16px; }
  .cta-banner p { color: rgba(255,255,255,0.8); font-size: 17px; margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto; }
  .cta-actions { display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; }
  .btn-white { background: white; color: var(--green); border: none; padding: 14px 30px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 700; font-size: 15px; cursor: pointer; transition: transform .15s, box-shadow .15s; text-decoration: none; }
  .btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
  .btn-woutline { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.6); padding: 13px 30px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 700; font-size: 15px; cursor: pointer; transition: border-color .2s; text-decoration: none; }
  .btn-woutline:hover { border-color: white; }

  footer { background: var(--dark); color: rgba(255,255,255,0.7); padding: 56px 40px 32px; }
  .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; margin-bottom: 40px; }
  .footer-brand .brand-name { font-family: 'Playfair Display', serif; font-size: 24px; color: white; margin-bottom: 6px; }
  .footer-brand .brand-name span { color: var(--gold); }
  .footer-brand .tagline { font-size: 12px; color: rgba(255,255,255,0.4); margin-bottom: 18px; }
  .footer-brand p { font-size: 14px; line-height: 1.7; }
  .footer-col h4 { font-size: 13px; font-weight: 700; color: white; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 18px; }
  .footer-col a { display: block; font-size: 14px; color: rgba(255,255,255,0.6); text-decoration: none; margin-bottom: 10px; transition: color .2s; }
  .footer-col a:hover { color: var(--green-light); }
  .footer-contact p { font-size: 14px; margin-bottom: 10px; line-height: 1.5; }
  .footer-contact strong { color: white; }
  .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 24px; display: flex; justify-content: space-between; align-items: center; font-size: 13px; }

  .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.65); z-index: 999; display: none; align-items: center; justify-content: center; padding: 20px; }
  .modal-overlay.open { display: flex; }
  .modal { background: white; border-radius: 18px; width: 100%; max-width: 520px; overflow: hidden; box-shadow: 0 30px 80px rgba(0,0,0,0.3); animation: fadeUp .3s ease both; }
  .modal-header { background: var(--green); padding: 24px 30px; color: white; }
  .modal-header h3 { font-family: 'Playfair Display', serif; font-size: 22px; }
  .modal-header p { font-size: 13px; opacity: .8; margin-top: 4px; }
  .modal-body { padding: 30px; }
  .form-row { margin-bottom: 18px; }
  .form-row label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--dark); }
  .form-row input, .form-row select, .form-row textarea { width: 100%; padding: 11px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-row input:focus, .form-row select:focus, .form-row textarea:focus { border-color: var(--green); }
  .form-row textarea { height: 90px; resize: none; }
  .modal-footer { padding: 0 30px 30px; display: flex; gap: 12px; }
  .btn-full { flex: 1; padding: 13px; font-size: 15px; }
  .btn-cancel { background: #f3f4f6; color: var(--gray); border: none; padding: 13px 20px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; cursor: pointer; transition: background .2s; }
  .btn-cancel:hover { background: #e5e7eb; }

  @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }

  #open-admin-btn { position: fixed; top: 20px; right: 20px; background: var(--green); color: white; width: 40px; height: 40px; border-radius: 50%; display: none; align-items: center; justify-content: center; cursor: pointer; z-index: 9999; box-shadow: 0 4px 12px rgba(0,0,0,0.2); font-size: 20px; }
  #nav_menu4:hover { background: var(--green); color: white !important; }
  .wa-float { position: fixed; bottom: 30px; right: 30px; background: #25d366; width: 58px; height: 58px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 20px rgba(37,211,102,0.45); cursor: pointer; z-index: 500; transition: transform .2s; text-decoration: none; }
  .wa-float:hover { transform: scale(1.1); }
  .wa-float svg { width: 30px; height: 30px; fill: white; }
</style>
</head>
<body>



<!-- TOP BAR -->
<div class="topbar">
  <span><span class="icon">📞</span> <span id="top_phone" class="editable sync-phone">+51 919 451 715</span></span>
  <span><span class="icon">📍</span> <span id="top_address" class="editable sync-address">Jr. Guido 509 Oficina 201 "Frente al Colegio Andino"</span></span>
</div>

<!-- HEADER -->
<header>
    <div id="main_logo_container" class="editable-img" style="cursor:pointer;">
      <svg id="logo_svg" class="logo-icon" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="52" height="52" rx="8" fill="#2d6a2d"/>
        <path d="M10 38 L10 22 L26 10 L42 22 L42 38 Z" fill="none" stroke="#7fca7f" stroke-width="2.5" stroke-linejoin="round"/>
        <path d="M8 24 L26 8 L44 24" fill="none" stroke="#c8962a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="20" y="28" width="12" height="10" rx="1" fill="#7fca7f"/>
        <path d="M14 38 L14 26 L20 26 L20 38" fill="#5aaa5a"/>
      </svg>
      <img id="logo_img" class="logo-icon" style="display:none; object-fit:contain;">
    </div>
    <div class="logo-text">
      <div class="brand"><span id="logo_brand_name" class="editable">Lotes</span><span id="logo_brand_span" class="editable">enremate</span>.pe</div>
      <div class="tagline editable" id="logo_tagline">Somos parte de Tus Sueños</div>
    </div>
  </div>
  <nav>
    <a href="javascript:void(0)" onclick="document.getElementById('catalogo').scrollIntoView({behavior:'smooth'})" id="nav_menu1" class="editable">Catálogo</a>
    <a href="javascript:void(0)" onclick="document.getElementById('nosotros').scrollIntoView({behavior:'smooth'})" id="nav_menu2" class="editable">Nosotros</a>
    <a href="javascript:void(0)" onclick="document.getElementById('contacto').scrollIntoView({behavior:'smooth'})" id="nav_menu3" class="editable">Contacto</a>
    <a href="/ingreso" id="nav_menu4" class="btn-outline editable" style="color: var(--green); border-color: var(--green); padding: 8px 20px;">Ingresar</a>
  </nav>
  <a class="btn-cta editable" onclick="openModal()" id="nav_btn_main">Consultar Ahora</a>
</header>

<!-- HERO -->
<section class="hero" id="section_hero">
  <div class="hero-bg editable-bg" id="hero_bg"></div>
  <div class="hero-content">
    <div class="hero-badge editable" id="hero_badge">🔥 Precios desde $20,000 USD</div>
    <h1 id="hero_title" class="editable">Tu <em>terreno ideal</em> en el Valle del Mantaro</h1>
    <p id="hero_desc" class="editable">Lotes en las mejores zonas de Junín: Huancayo, Jauja, Concepción, Mito y Chupaca. Inversión segura, escrituras garantizadas.</p>
    <div class="hero-btns">
      <a class="btn-cta editable" id="hero_btn1" onclick="document.getElementById('catalogo').scrollIntoView({behavior:'smooth'})">Ver Catálogo</a>
      <a class="btn-outline editable" id="hero_btn2" href="https://wa.me/51919451715" target="_blank">💬 WhatsApp</a>
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats" id="section_stats">
  <div class="stat"><div class="num editable" id="stat1_num">+200</div><div class="lbl editable" id="stat1_lbl">Lotes vendidos</div></div>
  <div class="stat"><div class="num editable" id="stat2_num">6</div><div class="lbl editable" id="stat2_lbl">Zonas disponibles</div></div>
  <div class="stat"><div class="num editable" id="stat3_num">100%</div><div class="lbl editable" id="stat3_lbl">Títulos garantizados</div></div>
  <div class="stat"><div class="num editable" id="stat4_num">10+</div><div class="lbl editable" id="stat4_lbl">Años de experiencia</div></div>
</div>

<!-- NOSOTROS / SOBRE NOSOTROS -->
<section class="section" id="nosotros" style="background: white;">
  <div style="max-width:1200px;margin:0 auto; display: flex; gap: 60px; align-items: center; flex-wrap: wrap;">
    <div style="flex: 1; min-width: 300px;">
      <div class="section-label editable" id="about_label">🏗️ Nuestra Empresa</div>
      <h2 class="section-title editable" id="about_title">Líderes en venta de terrenos en Junín</h2>
      <p class="section-sub editable" id="about_desc" style="margin-bottom: 24px;">Somos una inmobiliaria dedicada a democratizar el acceso a la propiedad privada en el Valle del Mantaro. Contamos con un equipo de profesionales legales y técnicos que aseguran que cada lote entregado sea una inversión segura para tu familia.</p>
      <ul style="list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
        <li class="editable" id="about_feat1">✅ Escritura Inmediata</li>
        <li class="editable" id="about_feat2">✅ Servicios Básicos</li>
        <li class="editable" id="about_feat3">✅ Ubicación Estratégica</li>
        <li class="editable" id="about_feat4">✅ Precios de Remate</li>
      </ul>
    </div>
    <div style="flex: 1; min-width: 300px; position: relative;">
      <img src="https://media.istockphoto.com/id/1141443652/es/foto/familia-feliz-en-el-frente-de-la-casa-de-nueva-casa-concepto-de-bienes-ra%C3%ADces.jpg?s=1024x1024&w=is&k=20&c=6h8Y6x7p_8r8uW7F-uLwJv4Y9g8y-w9qG_Yn7_y7y7Y=" style="width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
    </div>
  </div>
</section>

<!-- CATÁLOGO -->
<section class="section zones-wrap" id="catalogo">
  <div style="max-width:1200px;margin:0 auto">
    <div class="section-label editable" id="cat_label">🗺️ Catálogo de Lotes</div>
    <h2 class="section-title editable" id="cat_title">Encuentra tu lote perfecto</h2>
    <p class="section-sub editable" id="cat_sub">Explora nuestro inventario en tiempo real. Selecciona una zona para ver los terrenos disponibles.</p>

    <div class="tabs" id="dynamicTabs">
      <!-- Tabs generados por JS -->
    </div>

    <div class="zone-panel active">
      <div class="cards-grid" id="dynamicCardsGrid">
        <!-- Tarjetas generadas por JS -->
      </div>
    </div>
  </div>
</section>


<!-- POR QUÉ ELEGIRNOS -->
<section class="section why" id="section_why">
  <div style="max-width:1200px;margin:0 auto">
    <div class="section-label editable" id="why_label">⭐ ¿Por qué elegirnos?</div>
    <h2 class="section-title editable" id="why_title">Tu inversión en buenas manos</h2>
    <p class="section-sub editable" id="why_sub">Más de 10 años acompañando a familias a encontrar el terreno de sus sueños en el Valle del Mantaro.</p>
    <div class="why-grid">
      <div class="why-card">
        <div class="why-icon editable" id="why_icon_1">📋</div>
        <h3 id="why_1" class="editable">Títulos Garantizados</h3>
        <p id="why1_desc" class="editable">Todos nuestros lotes cuentan con escritura pública y registro en SUNARP. Sin sorpresas legales.</p>
      </div>
      <div class="why-card">
        <div class="why-icon editable" id="why_icon_2">💳</div>
        <h3 id="why_2" class="editable">Facilidades de Pago</h3>
        <p id="why2_desc" class="editable">Cuota inicial mínima y financiamiento directo sin banco. Adaptamos el plan a tus posibilidades.</p>
      </div>
      <div class="why-card">
        <div class="why-icon editable" id="why_icon_3">🗺️</div>
        <h3 id="why_3" class="editable">Visita Guiada</h3>
        <p id="why3_desc" class="editable">Te llevamos al terreno sin costo. Conoce tu futuro lote antes de decidir. Sin compromisos.</p>
      </div>
      <div class="why-card">
        <div class="why-icon editable" id="why_icon_4">🤝</div>
        <h3 id="why_4" class="editable">Asesoría Personalizada</h3>
        <p id="why4_desc" class="editable">Un asesor dedicado te guía en todo el proceso de compra hasta la firma de escrituras.</p>
      </div>
    </div>
  </div>
</section>

<!-- CONTACTO -->
<section class="section" id="contacto" style="background: var(--white);">
  <div style="max-width:1200px;margin:0 auto">
    <div class="section-label editable" id="contact_label">📞 Contáctanos</div>
    <h2 class="section-title editable" id="contact_title">Estamos listos para ayudarte</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; margin-top: 40px;">
      <div style="background: var(--light); padding: 40px; border-radius: 20px;">
        <h3 style="margin-bottom: 20px; font-family: 'Playfair Display', serif;">Información de Contacto</h3>
        <p style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
          <span style="font-size: 24px;">📞</span>
          <span>
            <strong style="display: block; font-size: 14px; color: var(--green);">Llámanos o escríbenos</strong>
            <span id="contact_phone" class="editable sync-phone" style="font-size: 18px; font-weight: 700;">+51 919 451 715</span>
          </span>
        </p>
        <p style="margin-bottom: 20px; display: flex; align-items: center; gap: 15px;">
          <span style="font-size: 24px;">📍</span>
          <span>
            <strong style="display: block; font-size: 14px; color: var(--green);">Nuestra Oficina</strong>
            <span id="contact_address" class="editable sync-address" style="font-size: 16px; font-weight: 500;">Jr. Guido 509 Oficina 201 "Frente al Colegio Andino"</span>
          </span>
        </p>
        <p style="display: flex; align-items: center; gap: 15px;">
          <span style="font-size: 24px;">🕘</span>
          <span>
            <strong style="display: block; font-size: 14px; color: var(--green);">Horario de Atención</strong>
            <span id="contact_hours" class="editable">Lunes a Sábado: 9:00 AM - 7:00 PM</span>
          </span>
        </p>
      </div>
      <div style="border-radius: 20px; overflow: hidden; height: 300px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); background: #eee; display: flex; align-items: center; justify-content: center; color: var(--gray);">
        <p>🗺️ Vista del Mapa (Google Maps)</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<section class="cta-banner" id="section_cta">
  <h2 id="cta_title" class="editable">¿Listo para invertir en tu futuro?</h2>
  <p id="cta_desc" class="editable">Contáctanos hoy y recibe asesoría gratuita. Tenemos el lote perfecto para ti.</p>
  <div class="cta-actions">
    <a class="btn-white editable" id="cta_btn1" onclick="openModal()">📋 Solicitar Información</a>
  </div>
</section>

<!-- FOOTER -->
<footer id="section_footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="brand-name"><span id="foot_brand_name" class="editable">Lotes</span><span id="foot_brand_span" class="editable">enremate</span>.pe</div>
      <div class="tagline" id="foot_tagline" class="editable">Somos parte de Tus Sueños</div>
      <p id="foot_desc" class="editable">La empresa líder en venta de lotes y terrenos en el Valle del Mantaro. Más de 10 años haciendo realidad el sueño de tener tu propio terreno.</p>
    </div>
    <div class="footer-col">
      <h4 id="foot_col1_title" class="editable">Zonas</h4>
      <a href="#" class="editable" id="foot_z1">Huancayo</a>
      <a href="#" class="editable" id="foot_z2">Jauja</a>
      <a href="#" class="editable" id="foot_z3">Concepción</a>
      <a href="#" class="editable" id="foot_z4">Mito</a>
      <a href="#" class="editable" id="foot_z5">Chupaca</a>
      <a href="#" class="editable" id="foot_z6">Cajas</a>
    </div>
    <div class="footer-col">
      <h4 id="foot_col2_title" class="editable">Empresa</h4>
      <a href="#" class="editable" id="foot_e1">Nosotros</a>
      <a href="#" class="editable" id="foot_e2">Catálogo</a>
      <a href="#" class="editable" id="foot_e3">Financiamiento</a>
      <a href="#" class="editable" id="foot_e4">Testimonios</a>
      <a href="#" class="editable" id="foot_e5">Blog</a>
    </div>
    <div class="footer-col footer-contact">
      <h4 id="foot_col3_title" class="editable">Contacto</h4>
      <p><strong class="editable" id="foot_phone_label">📞 Teléfono</strong><br><span id="foot_phone" class="editable sync-phone">+51 919 451 715</span></p>
      <p><strong class="editable" id="foot_office_label">📍 Oficina</strong><br><span id="foot_address" class="editable sync-address">Jr. Guido 509 Of. 201<br>"Frente al Colegio Andino"<br>Huancayo, Junín</span></p>
      <p><strong class="editable" id="foot_hours_label">🕘 Horario</strong><br><span id="foot_hours" class="editable">Lun–Sáb: 9am – 7pm</span></p>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <span id="foot_year" class="editable">2025</span> <span id="foot_link" class="editable">LotesenRemate.pe</span> — <span id="foot_rights" class="editable">Todos los derechos reservados</span></span>
    <span id="foot_made_with" class="editable">Hecho con ❤️ en Huancayo, Perú 🇵🇪</span>
  </div>
</footer>

<!-- MODAL -->
<div class="modal-overlay" id="modal" onclick="closeModalOutside(event)">
  <div class="modal">
    <div class="modal-header">
      <h3>Solicitar Información</h3>
      <p>Te contactamos en menos de 24 horas ✅</p>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <label>Nombre completo</label>
        <input type="text" id="consult_name" placeholder="Tu nombre">
      </div>
      <div class="form-row">
        <label>Teléfono / WhatsApp</label>
        <input type="tel" id="consult_phone" placeholder="+51 9XX XXX XXX">
      </div>
      <div class="form-row">
        <label>Zona de interés</label>
        <select id="consult_zone">
          <option>Seleccionar zona...</option>
          <option>Huancayo</option>
          <option>Jauja</option>
          <option>Concepción</option>
          <option>Mito</option>
          <option>Chupaca</option>
          <option>Cajas</option>
        </select>
      </div>
      <div class="form-row">
        <label>Mensaje (opcional)</label>
        <textarea id="consult_message" placeholder="¿Tienes alguna pregunta especial?"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
      <button class="btn-cta btn-sm btn-full" onclick="sendForm()">Enviar Consulta 🚀</button>
    </div>
  </div>
</div>

<!-- WHATSAPP FLOTANTE -->
<a class="wa-float" id="wa_float_link" href="https://wa.me/51919451715?text=Hola,%20me%20interesa%20información%20sobre%20lotes" target="_blank">
  <div id="wa_float_icon" class="editable" style="display:flex; align-items:center; justify-content:center; width:100%; height:100%;">
    <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.563 4.14 1.545 5.875L.057 23.57a.75.75 0 00.918.919l5.733-1.489A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.73 9.73 0 01-4.952-1.35l-.355-.212-3.682.957.98-3.584-.232-.368A9.724 9.724 0 012.25 12C2.25 6.59 6.59 2.25 12 2.25S21.75 6.59 21.75 12 17.41 21.75 12 21.75z"/></svg>
  </div>
</a>

<!-- INPUTS DE ARCHIVOS OCULTOS PARA CARGA DESDE PC -->
<input type="file" id="upload-logo" style="display:none" accept="image/*">
<input type="file" id="upload-hero" style="display:none" accept="image/*">
<input type="file" id="upload-wa" style="display:none" accept="image/*">
<input type="file" id="upload-why1" style="display:none" accept="image/*">
<input type="file" id="upload-why2" style="display:none" accept="image/*">
<input type="file" id="upload-why3" style="display:none" accept="image/*">
<input type="file" id="upload-why4" style="display:none" accept="image/*">


<script>
  let publicLotes = [];

  document.addEventListener('DOMContentLoaded', () => {
    applySiteConfig();
    renderPublicCatalogue();
    setupFileUploads();
  });

  function setupFileUploads() {
    const isEditMode = new URLSearchParams(window.location.search).get('edit') === 'true';
    if (!isEditMode) return;

    // Lógica para el Logo
    document.getElementById('upload-logo').addEventListener('change', function(e) {
      handleFileSelect(e, (base64) => {
        let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
        cfg.logo_url = base64;
        localStorage.setItem('siteConfig', JSON.stringify(cfg));
        applySiteConfig();
      });
    });

    // Lógica para el Hero BG
    document.getElementById('upload-hero').addEventListener('change', function(e) {
      handleFileSelect(e, (base64) => {
        let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
        cfg.hero_bg = `url('${base64}')`;
        localStorage.setItem('siteConfig', JSON.stringify(cfg));
        applySiteConfig();
      });
    });

    // Lógica para el WhatsApp Icon
    document.getElementById('upload-wa').addEventListener('change', function(e) {
      handleFileSelect(e, (base64) => {
        let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
        cfg.wa_icon_custom = base64;
        localStorage.setItem('siteConfig', JSON.stringify(cfg));
        applySiteConfig();
      });
    });

    // Lógica para Iconos de Beneficios
    ['1','2','3','4'].forEach(num => {
      document.getElementById(`upload-why${num}`).addEventListener('change', function(e) {
        handleFileSelect(e, (base64) => {
          let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
          cfg[`why_icon_custom_${num}`] = base64;
          localStorage.setItem('siteConfig', JSON.stringify(cfg));
          applySiteConfig();
        });
      });
    });
  }


  function handleFileSelect(event, callback) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        callback(e.target.result);
      };
      reader.readAsDataURL(file);
    }
  }


  function applySiteConfig() {
    const cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
    
    // Aplicar textos dinámicamente basándonos en los IDs presentes que tienen clase 'editable'
    document.querySelectorAll('.editable').forEach(el => {
      if (cfg[el.id]) {
        el.innerHTML = cfg[el.id];
      }
    });

    // Aplicar logo (SVG o IMG)
    const logoImg = document.getElementById('logo_img');
    const logoSvg = document.getElementById('logo_svg');
    if (cfg.logo_url) {
      logoImg.src = cfg.logo_url;
      logoImg.style.display = 'block';
      logoSvg.style.display = 'none';
    } else {
      logoImg.style.display = 'none';
      logoSvg.style.display = 'block';
    }

    if(cfg.hero_bg) {
      document.getElementById('hero_bg').style.backgroundImage = cfg.hero_bg;
    }

    if (cfg.wa_link) {
      document.getElementById('wa_float_link').href = cfg.wa_link;
    }

    if (cfg.wa_icon_custom) {
      document.getElementById('wa_float_icon').innerHTML = `<img src="${cfg.wa_icon_custom}" style="width:70%; height:70%; object-fit:contain;">`;
    }

    // Aplicar iconos custom de beneficios
    ['1','2','3','4'].forEach(num => {
      if (cfg[`why_icon_custom_${num}`]) {
        document.getElementById(`why_icon_${num}`).innerHTML = `<img src="${cfg[`why_icon_custom_${num}`]}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">`;
      }
    });



    // Aplicar visibilidad de secciones
    if (cfg.visibility) {
      for (const [id, visible] of Object.entries(cfg.visibility)) {
        const el = document.getElementById(id);
        if (el) {
          el.style.display = visible ? '' : 'none';
          // Sincronizar checkbox si existe
          const cb = document.querySelector(`input[onchange*="${id}"]`);
          if (cb) cb.checked = visible;
        }
      }
    }
  }

  function toggleSection(id, cb) {
    const el = document.getElementById(id);
    if (el) {
      el.style.display = cb.checked ? '' : 'none';
      let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
      if (!cfg.visibility) cfg.visibility = {};
      cfg.visibility[id] = cb.checked;
      localStorage.setItem('siteConfig', JSON.stringify(cfg));
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const isEditMode = new URLSearchParams(window.location.search).get('edit') === 'true';
    if (isEditMode) {
      document.body.classList.add('edit-mode');
      initVisualEditor();
    }
  });

  function initVisualEditor() {
    // Hacer todos los elementos con clase 'editable' realmente editables
    document.querySelectorAll('.editable').forEach(el => {
      el.contentEditable = "true";
      
      // Evitar que saltos de línea rompan el diseño en elementos cortos
      el.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !el.tagName.match(/P|DIV/)) e.preventDefault();
      });

      // Autoguardado al teclear
      el.addEventListener('input', () => {
        saveCurrentStateToStorage();
      });
    });

    // Hacer imagen de fondo editable (Carga desde PC)
    const bg = document.getElementById('hero_bg');
    if(bg) {
      bg.addEventListener('click', () => {
        document.getElementById('upload-hero').click();
      });
    }

    // Hacer logo editable (Carga desde PC)
    const logoCont = document.getElementById('main_logo_container');
    if(logoCont) {
      logoCont.addEventListener('click', () => {
        document.getElementById('upload-logo').click();
      });
    }


    // Hacer WhatsApp editable (Carga desde PC)
    const waIcon = document.getElementById('wa_float_icon');
    if(waIcon) {
      waIcon.addEventListener('click', (e) => {
        e.preventDefault();
        if (confirm("¿Quieres cambiar el ICONO de WhatsApp? (Cancelar para cambiar el ENLACE)")) {
          document.getElementById('upload-wa').click();
        } else {
          let newWa = prompt("Ingresa el enlace de WhatsApp (ej: https://wa.me/519...):");
          if(newWa) {
            let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
            cfg.wa_link = newWa.trim();
            localStorage.setItem('siteConfig', JSON.stringify(cfg));
            applySiteConfig();
          }
        }
      });
    }

    // Hacer iconos de beneficios editables (Carga desde PC)
    ['1','2','3','4'].forEach(num => {
      const icon = document.getElementById(`why_icon_${num}`);
      if(icon) {
        icon.addEventListener('click', () => {
          document.getElementById(`upload-why${num}`).click();
        });
      }
    });


    // Desactivar links para no salir de la página al hacer clic
    document.querySelectorAll('nav a, footer a, .btn-cta, .btn-outline, .btn-white').forEach(a => {
      a.addEventListener('click', (e) => {
        if (a.id !== 'nav_menu4' && a.id !== 'wa_float_link') e.preventDefault(); // Permitir entrar al login
      });
    });
  }

  function saveCurrentStateToStorage() {
    let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
    
    document.querySelectorAll('.editable').forEach(el => {
      cfg[el.id] = el.innerHTML;
      
      // Sincronización de campos repetidos (teléfono/dirección)
      if (el.classList.contains('sync-phone')) {
        document.querySelectorAll('.sync-phone').forEach(p => { if(p !== el) p.innerHTML = el.innerHTML; cfg[p.id] = el.innerHTML; });
      }
      if (el.classList.contains('sync-address')) {
        document.querySelectorAll('.sync-address').forEach(a => { if(a !== el) a.innerHTML = el.innerHTML; cfg[a.id] = el.innerHTML; });
      }
    });
    
    const bgEl = document.getElementById('hero_bg');
    if (bgEl && bgEl.style.backgroundImage) {
      cfg.hero_bg = bgEl.style.backgroundImage;
    }

    localStorage.setItem('siteConfig', JSON.stringify(cfg));
  }


  function renderPublicCatalogue() {
    // Leer lotes del CRM local
    publicLotes = JSON.parse(localStorage.getItem('lotes')) || [];
    const grid = document.getElementById('dynamicCardsGrid');
    const tabsContainer = document.getElementById('dynamicTabs');
    
    if (publicLotes.length === 0) {
      grid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--gray);">Aún no hay lotes registrados en el catálogo. Agrega lotes desde tu panel de administrador.</div>';
      return;
    }

    // Extraer zonas únicas dinámicamente
    const zonas = [...new Set(publicLotes.map(l => l.zona))];
    
    // Generar Tabs
    let tabsHtml = `<button class="tab active" onclick="filterByZone('Todos', this)">📍 Todos</button>`;
    zonas.forEach(z => {
      tabsHtml += `<button class="tab" onclick="filterByZone('${z}', this)">📍 ${z}</button>`;
    });
    tabsContainer.innerHTML = tabsHtml;

    // Renderizar todos inicialmente
    renderCards(publicLotes);
  }

  function filterByZone(zona, btnElement) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    btnElement.classList.add('active');

    if (zona === 'Todos') {
      renderCards(publicLotes);
    } else {
      renderCards(publicLotes.filter(l => l.zona === zona));
    }
  }

  function renderCards(lotes) {
    const grid = document.getElementById('dynamicCardsGrid');
    grid.innerHTML = '';
    
    if (lotes.length === 0) {
      grid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--gray);">No hay lotes en esta zona.</div>';
      return;
    }

    lotes.forEach(l => {
      let badgeHtml = '';
      if (l.estado === 'Vendido') {
        badgeHtml = `<span class="card-badge" style="background:#dc2626;">VENDIDO</span>`;
      } else if (l.estado === 'Separado') {
        badgeHtml = `<span class="card-badge" style="background:#d97706;">SEPARADO</span>`;
      } else {
        badgeHtml = `<span class="card-badge new" style="background:var(--green);">DISPONIBLE</span>`;
      }

      let btnDisabled = l.estado === 'Vendido' ? 'disabled style="background:#ccc; cursor:not-allowed;"' : '';
      let btnText = l.estado === 'Vendido' ? 'No disponible' : 'Consultar';

      let imgUrl = l.foto || 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg';

      grid.innerHTML += `
        <div class="card">
          <div class="card-img" style="height: 220px; overflow: hidden; position: relative;">
            <img src="${imgUrl}" alt="${l.nombre}" style="width: 100%; height: 100%; object-fit: cover;">
            ${badgeHtml}
          </div>
          <div class="card-body">
            <div class="card-zone">📍 ${l.zona}</div>
            <div class="card-name" style="font-size: 18px; font-weight: 700; color: var(--dark); margin-bottom: 8px;">${l.nombre}</div>
            <div class="card-desc" style="font-size: 14px; color: var(--gray); margin-bottom: 15px; line-height: 1.5; min-height: 42px;">${l.descripcion || 'Lote exclusivo listo para transferencia notarial y servicios básicos cercanos.'}</div>
            <div class="card-specs" style="display: flex; gap: 10px; margin-bottom: 15px; font-size: 12px; font-weight: 600;">
              <span class="spec" style="background: #f3f4f6; padding: 4px 8px; border-radius: 4px;"><span class="si">📐</span> ${l.area} m²</span>
              <span class="spec" style="background: #f3f4f6; padding: 4px 8px; border-radius: 4px;"><span class="si">🏗️</span> ${l.tipo}</span>
              <span class="spec" style="background: #f3f4f6; padding: 4px 8px; border-radius: 4px;"><span class="si">✅</span> Titulado</span>
            </div>
            <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 15px;">
              <div>
                <div class="price" style="font-size: 20px; font-weight: 900; color: var(--green);">$${Number(l.precio).toLocaleString()}</div>
                <div class="price-label" style="font-size: 11px; color: var(--gray); text-transform: uppercase;">Precio contado</div>
              </div>
              <button class="btn-sm" onclick="openModal()" ${btnDisabled}>${btnText}</button>
            </div>
          </div>
        </div>
      `;

    });
  }

  function openModal() {
    document.getElementById('modal').classList.add('open');
  }
  function closeModal() {
    document.getElementById('modal').classList.remove('open');
  }
  function closeModalOutside(e) {
    if (e.target.id === 'modal') closeModal();
  }
  function sendForm() {
    const inquiry = {
      id: 'inq_' + Date.now(),
      name: document.getElementById('consult_name').value,
      phone: document.getElementById('consult_phone').value,
      zone: document.getElementById('consult_zone').value,
      message: document.getElementById('consult_message').value,
      date: new Date().toLocaleString()
    };

    if (!inquiry.name || !inquiry.phone) {
      alert('⚠️ Por favor ingresa tu nombre y teléfono.');
      return;
    }

    let inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    inquiries.unshift(inquiry); // Añadir al inicio
    localStorage.setItem('inquiries', JSON.stringify(inquiries));

    closeModal();
    alert('✅ ¡Gracias! Tu consulta fue recibida. Te contactaremos pronto por WhatsApp.');
    
    // Limpiar campos
    document.getElementById('consult_name').value = '';
    document.getElementById('consult_phone').value = '';
    document.getElementById('consult_message').value = '';
  }
</script>
</body>
</html>