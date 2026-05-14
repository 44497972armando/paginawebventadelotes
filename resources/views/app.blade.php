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
  .btn-edit { background: var(--gold); color: var(--dark); }
  .btn-edit:hover { background: #b98922; transform: translateY(-1px); }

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
  .why-icon { width: 58px; height: 58px; background: var(--green-pale); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; overflow: hidden; position: relative; cursor: pointer; user-select: none; }
  .why-icon img { width: 100%; height: 100%; object-fit: contain; pointer-events: none; }
  .why-icon .why-icon-fallback { font-size: 26px; pointer-events: none; }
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

  .wa-float { position: fixed; bottom: 30px; right: 30px; background: #25d366; width: 58px; height: 58px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 20px rgba(37,211,102,0.45); cursor: pointer; z-index: 500; transition: transform .2s; text-decoration: none; }
  .wa-float:hover { transform: scale(1.1); }
  .wa-float svg { width: 30px; height: 30px; fill: white; }
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <span><span class="icon">📞</span> +51 919 451 715</span>
  <span><span class="icon">📍</span> Jr. Guido 509 Oficina 201 "Frente al Colegio Andino"</span>
</div>

<!-- HEADER -->
<header>
  <div class="logo-wrap">
    <svg class="logo-icon" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect width="52" height="52" rx="8" fill="#2d6a2d"/>
      <path d="M10 38 L10 22 L26 10 L42 22 L42 38 Z" fill="none" stroke="#7fca7f" stroke-width="2.5" stroke-linejoin="round"/>
      <path d="M8 24 L26 8 L44 24" fill="none" stroke="#c8962a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
      <rect x="20" y="28" width="12" height="10" rx="1" fill="#7fca7f"/>
      <path d="M14 38 L14 26 L20 26 L20 38" fill="#5aaa5a"/>
    </svg>
    <div class="logo-text">
      <div class="brand" id="brand-name">Lotes<span>enremate</span>.pe</div>
      <div class="tagline" id="brand-tagline">Somos parte de Tus Sueños</div>
    </div>
  </div>
  <nav>
    <a href="#catalogo">Catálogo</a>
    <a href="#nosotros">Nosotros</a>
    <a href="#contacto">Contacto</a>
    <a href="/ingreso" style="color: var(--green); font-weight: 700;">Ingresar</a>
  </nav>
  <div style="display:flex;gap:12px;align-items:center;">
    <button class="btn-cta" onclick="openEditModal()">Editar textos</button>
    <a class="btn-cta" onclick="openModal()">Consultar Ahora</a>
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg" id="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-badge" id="hero-badge">🔥 Precios desde $20,000 USD</div>
    <h1 class="hero-title"><span id="hero-title-part1">Tu </span><em id="hero-title-highlight">terreno ideal</em><span id="hero-title-part2"> en el Valle del Mantaro</span></h1>
    <p id="hero-desc">Lotes en las mejores zonas de Junín: Huancayo, Jauja, Concepción, Mito y Chupaca. Inversión segura, escrituras garantizadas.</p>
    <div class="hero-btns">
      <a id="hero-btn-1" class="btn-cta" onclick="document.getElementById('catalogo').scrollIntoView({behavior:'smooth'})">Ver Catálogo</a>
      <a id="hero-btn-2" class="btn-outline" href="https://wa.me/51919451715" target="_blank">💬 WhatsApp</a>
    </div>
  </div>
</section>

<!-- STATS -->
<div class="stats">
  <div class="stat"><div class="num" id="stat-1-num">+200</div><div class="lbl" id="stat-1-label">Lotes vendidos</div></div>
  <div class="stat"><div class="num" id="stat-2-num">6</div><div class="lbl" id="stat-2-label">Zonas disponibles</div></div>
  <div class="stat"><div class="num" id="stat-3-num">100%</div><div class="lbl" id="stat-3-label">Títulos garantizados</div></div>
  <div class="stat"><div class="num" id="stat-4-num">10+</div><div class="lbl" id="stat-4-label">Años de experiencia</div></div>
  </div>

<!-- DYNAMIC CATALOG -->
<section class="section zones-wrap" id="catalogo">
  <div style="max-width:1200px;margin:0 auto">
    <div class="section-label" id="section-label">🗺️ Catálogo por Zona</div>
    <h2 class="section-title" id="section-title">Encuentra tu lote perfecto</h2>
    <p class="section-sub" id="section-sub">Selecciona la zona que más te interesa y descubre los mejores lotes disponibles.</p>
    <div id="catalogGrid" class="cards-grid"></div>
    <div id="catalogEmpty" style="padding: 40px 0; color: var(--gray); font-size: 16px; text-align:center; display:block;">Aún no hay lotes cargados para este proyecto.</div>
  </div>
</section>

<!-- CATÁLOGO ESTÁTICO -->
<section class="section zones-wrap" id="catalogo-static">
  <div style="max-width:1200px;margin:0 auto">
    <div class="section-label">🗺️ Catálogo por Zona</div>
    <h2 class="section-title">Encuentra tu lote perfecto</h2>
    <p class="section-sub">Selecciona la zona que más te interesa y descubre los mejores lotes disponibles.</p>

    <div class="tabs">
      <button class="tab active" onclick="showZone('huancayo',this)">📍 Huancayo</button>
      <button class="tab" onclick="showZone('jauja',this)">📍 Jauja</button>
      <button class="tab" onclick="showZone('concepcion',this)">📍 Concepción</button>
      <button class="tab" onclick="showZone('mito',this)">📍 Mito</button>
      <button class="tab" onclick="showZone('chupaca',this)">📍 Chupaca</button>
      <button class="tab" onclick="showZone('cajas',this)">📍 Cajas</button>
    </div>

    <!-- HUANCAYO -->
    <div class="zone-panel active" id="zone-huancayo">
      <div class="cards-grid">
        <div class="card">
          <div class="card-img">
            <img src="https://media.istockphoto.com/id/1324257674/es/foto/parcela-de-terreno-en-vista-a%C3%A9rea.jpg?s=1024x1024&w=is&k=20&c=7VeGkTeN80NJwv3_0ttAFZ2Bd_GD1BQiNoLqca5ISgQ=" alt="Lote Residencial El Tambo">
            <span class="card-badge new">NUEVO</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Huancayo</div>
            <div class="card-name">Lote Residencial El Tambo</div>
            <div class="card-desc">Terreno plano en zona residencial, cerca al centro comercial. Servicios básicos disponibles.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 200 m²</span>
              <span class="spec"><span class="si">🏙️</span> Urbano</span>
              <span class="spec"><span class="si">💧</span> Servicios</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Campo Ferial Huancayo">
            <span class="card-badge">OFERTA</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Huancayo</div>
            <div class="card-name">Lote Campo Ferial</div>
            <div class="card-desc">A pasos del Campo Ferial de Huancayo. Excelente ubicación para comercio o vivienda.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 250 m²</span>
              <span class="spec"><span class="si">🏙️</span> Urbano</span>
              <span class="spec"><span class="si">🛤️</span> Asfaltado</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote San Carlos Huancayo">
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Huancayo</div>
            <div class="card-name">Lote San Carlos</div>
            <div class="card-desc">Terreno en urbanización consolidada, tranquila y segura. Ideal para casa familiar.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 180 m²</span>
              <span class="spec"><span class="si">🏘️</span> Residencial</span>
              <span class="spec"><span class="si">💡</span> Luz/Agua</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- JAUJA -->
    <div class="zone-panel" id="zone-jauja">
      <div class="cards-grid">
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/6d/Laguna_de_Paca_Jauja.jpg/640px-Laguna_de_Paca_Jauja.jpg"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg'"
                 alt="Lote Vista Lago Jauja">
            <span class="card-badge new">NUEVO</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Jauja</div>
            <div class="card-name">Lote Vista al Lago de Paca</div>
            <div class="card-desc">Espectacular lote con vista al lago de Paca. Clima inigualable, entorno natural privilegiado.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 300 m²</span>
              <span class="spec"><span class="si">🏔️</span> Semirural</span>
              <span class="spec"><span class="si">🌿</span> Naturaleza</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/6d/Laguna_de_Paca_Jauja.jpg/640px-Laguna_de_Paca_Jauja.jpg"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg'"
                 alt="Lote Centro Historico Jauja">
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Jauja</div>
            <div class="card-name">Lote Centro Histórico</div>
            <div class="card-desc">A metros de la plaza de armas de Jauja, primera capital del Perú. Zona turística y comercial.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 220 m²</span>
              <span class="spec"><span class="si">🏙️</span> Urbano</span>
              <span class="spec"><span class="si">✅</span> Servicios</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Molinos Jauja">
            <span class="card-badge">OFERTA</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Jauja</div>
            <div class="card-name">Lote Molinos Recreo</div>
            <div class="card-desc">Zona recreativa y turística cerca al complejo de Molinos. Gran potencial de inversión.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 350 m²</span>
              <span class="spec"><span class="si">🌄</span> Rural</span>
              <span class="spec"><span class="si">💰</span> Inversión</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CONCEPCIÓN -->
    <div class="zone-panel" id="zone-concepcion">
      <div class="cards-grid">
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Los Jardines Concepcion">
            <span class="card-badge new">NUEVO</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Concepción</div>
            <div class="card-name">Lote Urb. Los Jardines</div>
            <div class="card-desc">Urbanización nueva con todos los servicios. Tranquila, segura y con buenas vías de acceso.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 200 m²</span>
              <span class="spec"><span class="si">🏘️</span> Urbano</span>
              <span class="spec"><span class="si">💧</span> Servicios</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b8/Rio_mantaro.jpg/640px-Rio_mantaro.jpg"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg'"
                 alt="Lote Agricola Concepcion">
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Concepción</div>
            <div class="card-name">Lote Agrícola Rio Mantaro</div>
            <div class="card-desc">Lote agrícola con riego natural del río Mantaro. Tierra fértil, ideal para cultivo o casa de campo.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 500 m²</span>
              <span class="spec"><span class="si">🌾</span> Agrícola</span>
              <span class="spec"><span class="si">💧</span> Riego</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Av Mariscal Castilla Concepcion">
            <span class="card-badge">OFERTA</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Concepción</div>
            <div class="card-name">Lote Av. Mariscal Castilla</div>
            <div class="card-desc">Sobre vía principal de Concepción. Excelente visibilidad y acceso. Apto para negocio o vivienda.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 240 m²</span>
              <span class="spec"><span class="si">🏙️</span> Comercial</span>
              <span class="spec"><span class="si">🛤️</span> Av. Principal</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- MITO -->
    <div class="zone-panel" id="zone-mito">
      <div class="cards-grid">
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4e/Junin_landscape_%28Peru%29.jpg/640px-Junin_landscape_%28Peru%29.jpg"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg'"
                 alt="Lote Panoramico Mito">
            <span class="card-badge new">NUEVO</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Mito</div>
            <div class="card-name">Lote Panorámico Mito</div>
            <div class="card-desc">Lote con vista panorámica al Valle del Mantaro. Clima fresco y paisaje único. Ideal para descanso.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 280 m²</span>
              <span class="spec"><span class="si">🏔️</span> Semirural</span>
              <span class="spec"><span class="si">🌄</span> Vista Valle</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Ecologico Mito">
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Mito</div>
            <div class="card-name">Lote Ecológico Mito</div>
            <div class="card-desc">Zona ecológica privilegiada, aire puro y vegetación abundante. Perfecto para ecoturismo o descanso.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 400 m²</span>
              <span class="spec"><span class="si">🌿</span> Ecológico</span>
              <span class="spec"><span class="si">💰</span> Inversión</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4e/Junin_landscape_%28Peru%29.jpg/640px-Junin_landscape_%28Peru%29.jpg"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg'"
                 alt="Lote Carretera Central Mito">
            <span class="card-badge">OFERTA</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Mito</div>
            <div class="card-name">Lote Cerca Carretera Central</div>
            <div class="card-desc">Acceso directo a la carretera central, conectado a Huancayo y Lima. Zona de alto potencial.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 320 m²</span>
              <span class="spec"><span class="si">🛣️</span> Carr. Central</span>
              <span class="spec"><span class="si">✅</span> Titulado</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CHUPACA -->
    <div class="zone-panel" id="zone-chupaca">
      <div class="cards-grid">
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Nueva Chupaca">
            <span class="card-badge new">NUEVO</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Chupaca</div>
            <div class="card-name">Lote Urb. Nueva Chupaca</div>
            <div class="card-desc">En nueva urbanización con pistas, vereda y todos los servicios. A 10 min de Huancayo.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 200 m²</span>
              <span class="spec"><span class="si">🏘️</span> Urbano</span>
              <span class="spec"><span class="si">💧</span> Servicios</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Industrial Chupaca">
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Chupaca</div>
            <div class="card-name">Lote Zona Industrial</div>
            <div class="card-desc">Lote en zona industrial de Chupaca. Grandes vías de acceso, para almacenes, talleres o fábrica.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 600 m²</span>
              <span class="spec"><span class="si">🏭</span> Industrial</span>
              <span class="spec"><span class="si">🛤️</span> Acceso amplio</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Laguna Nahuimpuquio Chupaca">
            <span class="card-badge">OFERTA</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Chupaca</div>
            <div class="card-name">Lote Laguna de Ñahuimpuquio</div>
            <div class="card-desc">Junto a la hermosa laguna de Ñahuimpuquio. Ideal para resort, camping o casa de retiro.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 450 m²</span>
              <span class="spec"><span class="si">💧</span> Vista Laguna</span>
              <span class="spec"><span class="si">🌿</span> Ecológico</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CAJAS -->
    <div class="zone-panel" id="zone-cajas">
      <div class="cards-grid">
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4e/Junin_landscape_%28Peru%29.jpg/640px-Junin_landscape_%28Peru%29.jpg"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg'"
                 alt="Lote Alta Montana Cajas">
            <span class="card-badge new">NUEVO</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Cajas</div>
            <div class="card-name">Lote Alta Montaña Cajas</div>
            <div class="card-desc">Terreno de altura con vistas únicas. Zona de ganadería y ecoturismo, naturaleza pura.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 1000 m²</span>
              <span class="spec"><span class="si">🏔️</span> Montaña</span>
              <span class="spec"><span class="si">🌿</span> Natural</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg"
                 alt="Lote Ganadero Cajas">
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Cajas</div>
            <div class="card-name">Lote Ganadero Cajas</div>
            <div class="card-desc">Amplia extensión para ganadería. Pastizales naturales, agua de manantial y camino carrozable.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 2000 m²</span>
              <span class="spec"><span class="si">🐄</span> Ganadero</span>
              <span class="spec"><span class="si">💧</span> Manantial</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-img">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4e/Junin_landscape_%28Peru%29.jpg/640px-Junin_landscape_%28Peru%29.jpg"
                 onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg'"
                 alt="Lote Turistico Cajas">
            <span class="card-badge">OFERTA</span>
          </div>
          <div class="card-body">
            <div class="card-zone">📍 Cajas</div>
            <div class="card-name">Lote Turístico Cajas</div>
            <div class="card-desc">Zona turística de altura, ideal para lodge o cabañas. Demanda creciente de visitantes nacionales.</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> 800 m²</span>
              <span class="spec"><span class="si">🏕️</span> Turístico</span>
              <span class="spec"><span class="si">💰</span> Alta renta</span>
            </div>
            <div class="card-footer">
              <div><div class="price">$20,000</div><div class="price-label">Precio de remate</div></div>
              <button class="btn-sm" onclick="openModal()">Consultar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- POR QUÉ ELEGIRNOS -->
<section class="section why" id="nosotros">
  <div style="max-width:1200px;margin:0 auto">
    <div class="section-label">⭐ ¿Por qué elegirnos?</div>
    <h2 class="section-title">Tu inversión en buenas manos</h2>
    <p class="section-sub">Más de 10 años acompañando a familias a encontrar el terreno de sus sueños en el Valle del Mantaro.</p>
    <div class="why-grid">
      <div class="why-card">
        <div class="why-icon" id="why-icon-1" onclick="openIconFilePicker(1)" title="Cambiar imagen de este icono">
        <img id="why-icon-img-1" src="" alt="Icono 1" style="display:none;">
        <span class="why-icon-fallback" id="why-icon-fallback-1">📋</span>
      </div>
        <h3 id="why-title-1">Títulos Garantizados</h3>
        <p id="why-desc-1">Todos nuestros lotes cuentan con escritura pública y registro en SUNARP. Sin sorpresas legales.</p>
      </div>
      <div class="why-card">
        <div class="why-icon" id="why-icon-2" onclick="openIconFilePicker(2)" title="Cambiar imagen de este icono">
          <img id="why-icon-img-2" src="" alt="Icono 2" style="display:none;">
          <span class="why-icon-fallback" id="why-icon-fallback-2">💳</span>
        </div>
        <h3 id="why-title-2">Facilidades de Pago</h3>
        <p id="why-desc-2">Cuota inicial mínima y financiamiento directo sin banco. Adaptamos el plan a tus posibilidades.</p>
      </div>
      <div class="why-card">
        <div class="why-icon" id="why-icon-3" onclick="openIconFilePicker(3)" title="Cambiar imagen de este icono">
          <img id="why-icon-img-3" src="" alt="Icono 3" style="display:none;">
          <span class="why-icon-fallback" id="why-icon-fallback-3">🗺️</span>
        </div>
        <h3 id="why-title-3">Visita Guiada</h3>
        <p id="why-desc-3">Te llevamos al terreno sin costo. Conoce tu futuro lote antes de decidir. Sin compromisos.</p>
      </div>
      <div class="why-card">
        <div class="why-icon" id="why-icon-4" onclick="openIconFilePicker(4)" title="Cambiar imagen de este icono">
          <img id="why-icon-img-4" src="" alt="Icono 4" style="display:none;">
          <span class="why-icon-fallback" id="why-icon-fallback-4">🤝</span>
        </div>
        <h3 id="why-title-4">Asesoría Personalizada</h3>
        <p id="why-desc-4">Un asesor dedicado te guía en todo el proceso de compra hasta la firma de escrituras.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<section class="cta-banner" id="contacto">
  <h2 id="cta-title">¿Listo para invertir en tu futuro?</h2>
  <p id="cta-desc">Contáctanos hoy y recibe asesoría gratuita. Tenemos el lote perfecto para ti.</p>
    <a class="btn-white" onclick="openModal()">📋 Solicitar Información</a>
    <a class="btn-woutline" href="https://wa.me/51919451715?text=Hola,%20me%20interesa%20un%20lote" target="_blank">💬 WhatsApp Directo</a>
  </div>
</section>

<!-- EDIT CONTENT MODAL -->
<div class="modal-overlay" id="edit-modal" onclick="closeEditModalOutside(event)">
  <div class="modal">
    <div class="modal-header">
      <h3>Editar contenidos</h3>
      <p>Cambia el texto de la landing y guarda para ver los cambios de inmediato.</p>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <label>Imagen de fondo (URL)</label>
        <input type="text" id="field-hero-image" placeholder="URL de la imagen" />
      </div>
      <div class="form-row">
        <label>Texto destacado del héroe</label>
        <input type="text" id="field-hero-badge" />
      </div>
      <div class="form-row">
        <label>Primer fragmento del título</label>
        <input type="text" id="field-hero-title-part1" />
      </div>
      <div class="form-row">
        <label>Texto destacado en el título</label>
        <input type="text" id="field-hero-title-highlight" />
      </div>
      <div class="form-row">
        <label>Último fragmento del título</label>
        <input type="text" id="field-hero-title-part2" />
      </div>
      <div class="form-row">
        <label>Descripción principal del héroe</label>
        <textarea id="field-hero-desc" rows="3"></textarea>
      </div>
      <div class="form-row">
        <label>Botón 1</label>
        <input type="text" id="field-hero-btn-1" />
      </div>
      <div class="form-row">
        <label>Botón 2</label>
        <input type="text" id="field-hero-btn-2" />
      </div>
      <div class="form-row">
        <label>Texto botón de lote</label>
        <input type="text" id="field-lot-action-label" placeholder="Consultar" />
      </div>
      <div class="form-row">
        <label>URL acción de lote</label>
        <input type="text" id="field-lot-action-url" placeholder="https://wa.me/51919451715?text=Hola" />
      </div>
      <div class="form-row">
        <label>Logo / Marca</label>
        <input type="text" id="field-brand-name" placeholder="LotesenRemate.pe" />
      </div>
      <div class="form-row">
        <label>Lema / Tagline</label>
        <input type="text" id="field-brand-tagline" placeholder="Somos parte de Tus Sueños" />
      </div>
      <div class="form-row">
        <label>Etiqueta de sección</label>
        <input type="text" id="field-section-label" />
      </div>
      <div class="form-row">
        <label>Título de sección</label>
        <input type="text" id="field-section-title" />
      </div>
      <div class="form-row">
        <label>Subtítulo de sección</label>
        <textarea id="field-section-sub" rows="2"></textarea>
      </div>
      <div class="form-row">
        <label>Título CTA</label>
        <input type="text" id="field-cta-title" />
      </div>
      <div class="form-row">
        <label>Descripción CTA</label>
        <textarea id="field-cta-desc" rows="2"></textarea>
      </div>
      <div class="form-row">
        <label>Estadística 1</label>
        <input type="text" id="field-stat-1-num" placeholder="+200" />
        <input type="text" id="field-stat-1-label" placeholder="Lotes vendidos" />
      </div>
      <div class="form-row">
        <label>Estadística 2</label>
        <input type="text" id="field-stat-2-num" placeholder="6" />
        <input type="text" id="field-stat-2-label" placeholder="Zonas disponibles" />
      </div>
      <div class="form-row">
        <label>Estadística 3</label>
        <input type="text" id="field-stat-3-num" placeholder="100%" />
        <input type="text" id="field-stat-3-label" placeholder="Títulos garantizados" />
      </div>
      <div class="form-row">
        <label>Estadística 4</label>
        <input type="text" id="field-stat-4-num" placeholder="10+" />
        <input type="text" id="field-stat-4-label" placeholder="Años de experiencia" />
      </div>
      <div class="form-row">
        <label>Por qué elegirnos - 1</label>
        <input type="text" id="field-why-title-1" placeholder="Títulos Garantizados" />
        <textarea id="field-why-desc-1" rows="2"></textarea>
      </div>
      <div class="form-row">
        <label>Por qué elegirnos - 2</label>
        <input type="text" id="field-why-title-2" placeholder="Facilidades de Pago" />
        <textarea id="field-why-desc-2" rows="2"></textarea>
      </div>
      <div class="form-row">
        <label>Por qué elegirnos - 3</label>
        <input type="text" id="field-why-title-3" placeholder="Visita Guiada" />
        <textarea id="field-why-desc-3" rows="2"></textarea>
      </div>
      <div class="form-row">
        <label>Por qué elegirnos - 4</label>
        <input type="text" id="field-why-title-4" placeholder="Asesoría Personalizada" />
        <textarea id="field-why-desc-4" rows="2"></textarea>
      </div>
      <div class="form-row">
        <label>Icono 1</label>
        <input type="file" id="field-why-icon-1-file" accept="image/*" onchange="handleIconUpload(event, 'field-why-icon-1', 'field-why-icon-1-preview', 1)" />
        <input type="hidden" id="field-why-icon-1" />
        <img id="field-why-icon-1-preview" src="" alt="Vista previa icono 1" style="display:none; width:40px; height:40px; margin-top:8px; object-fit:contain; border:1px solid #ddd; border-radius:8px;" />
      </div>
      <div class="form-row">
        <label>Icono 2</label>
        <input type="file" id="field-why-icon-2-file" accept="image/*" onchange="handleIconUpload(event, 'field-why-icon-2', 'field-why-icon-2-preview', 2)" />
        <input type="hidden" id="field-why-icon-2" />
        <img id="field-why-icon-2-preview" src="" alt="Vista previa icono 2" style="display:none; width:40px; height:40px; margin-top:8px; object-fit:contain; border:1px solid #ddd; border-radius:8px;" />
      </div>
      <div class="form-row">
        <label>Icono 3</label>
        <input type="file" id="field-why-icon-3-file" accept="image/*" onchange="handleIconUpload(event, 'field-why-icon-3', 'field-why-icon-3-preview', 3)" />
        <input type="hidden" id="field-why-icon-3" />
        <img id="field-why-icon-3-preview" src="" alt="Vista previa icono 3" style="display:none; width:40px; height:40px; margin-top:8px; object-fit:contain; border:1px solid #ddd; border-radius:8px;" />
      </div>
      <div class="form-row">
        <label>Icono 4</label>
        <input type="file" id="field-why-icon-4-file" accept="image/*" onchange="handleIconUpload(event, 'field-why-icon-4', 'field-why-icon-4-preview', 4)" />
        <input type="hidden" id="field-why-icon-4" />
        <img id="field-why-icon-4-preview" src="" alt="Vista previa icono 4" style="display:none; width:40px; height:40px; margin-top:8px; object-fit:contain; border:1px solid #ddd; border-radius:8px;" />
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancelar</button>
      <button type="button" class="btn-cta btn-sm btn-full" onclick="saveContent()">Guardar cambios</button>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="brand-name" id="footer-brand-name">Lotes<span>enremate</span>.pe</div>
      <div class="tagline" id="footer-brand-tagline">Somos parte de Tus Sueños</div>
      <p>La empresa líder en venta de lotes y terrenos en el Valle del Mantaro. Más de 10 años haciendo realidad el sueño de tener tu propio terreno.</p>
    </div>
    <div class="footer-col">
      <h4>Zonas</h4>
      <a href="#">Huancayo</a>
      <a href="#">Jauja</a>
      <a href="#">Concepción</a>
      <a href="#">Mito</a>
      <a href="#">Chupaca</a>
      <a href="#">Cajas</a>
    </div>
    <div class="footer-col">
      <h4>Empresa</h4>
      <a href="#">Nosotros</a>
      <a href="#">Catálogo</a>
      <a href="#">Financiamiento</a>
      <a href="#">Testimonios</a>
      <a href="#">Blog</a>
    </div>
    <div class="footer-col footer-contact">
      <h4>Contacto</h4>
      <p><strong>📞 Teléfono</strong><br>+51 919 451 715</p>
      <p><strong>📍 Oficina</strong><br>Jr. Guido 509 Of. 201<br>"Frente al Colegio Andino"<br>Huancayo, Junín</p>
      <p><strong>🕘 Horario</strong><br>Lun–Sáb: 9am – 7pm</p>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2025 LotesenRemate.pe — Todos los derechos reservados</span>
    <span>Hecho con ❤️ en Huancayo, Perú 🇵🇪</span>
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
        <input type="text" placeholder="Tu nombre">
      </div>
      <div class="form-row">
        <label>Teléfono / WhatsApp</label>
        <input type="tel" placeholder="+51 9XX XXX XXX">
      </div>
      <div class="form-row">
        <label>Zona de interés</label>
        <select>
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
        <textarea placeholder="¿Tienes alguna pregunta especial?"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeModal()">Cancelar</button>
      <button class="btn-cta btn-sm btn-full" onclick="sendForm()">Enviar Consulta 🚀</button>
    </div>
  </div>
</div>

<!-- WHATSAPP FLOTANTE -->
<a class="wa-float" href="https://wa.me/51919451715?text=Hola,%20me%20interesa%20información%20sobre%20lotes" target="_blank">
  <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.563 4.14 1.545 5.875L.057 23.57a.75.75 0 00.918.919l5.733-1.489A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.73 9.73 0 01-4.952-1.35l-.355-.212-3.682.957.98-3.584-.232-.368A9.724 9.724 0 012.25 12C2.25 6.59 6.59 2.25 12 2.25S21.75 6.59 21.75 12 17.41 21.75 12 21.75z"/></svg>
</a>

<script>
  function showZone(zone, btn) {
    document.querySelectorAll('.zone-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById('zone-' + zone).classList.add('active');
    btn.classList.add('active');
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
    closeModal();
    alert('✅ ¡Gracias! Tu consulta fue enviada. Te contactaremos pronto por WhatsApp.');
  }

  const landingContentKey = 'landingPageText';
  const defaultLandingContent = {
    heroImage: 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80',
    heroBadge: '🔥 Precios desde $20,000 USD',
    heroTitlePart1: 'Tu ',
    heroTitleHighlight: 'terreno ideal',
    heroTitlePart2: ' en el Valle del Mantaro',
    heroDesc: 'Lotes en las mejores zonas de Junín: Huancayo, Jauja, Concepción, Mito y Chupaca. Inversión segura, escrituras garantizadas.',
    heroBtn1: 'Ver Catálogo',
    heroBtn2: '💬 WhatsApp',
    lotActionLabel: 'Consultar',
    lotActionUrl: 'https://wa.me/51919451715?text=Hola%2C%20quiero%20consultar%20un%20lote',
    brandName: 'LotesenRemate.pe',
    brandTagline: 'Somos parte de Tus Sueños',
    sectionLabel: '🗺️ Catálogo por Zona',
    sectionTitle: 'Encuentra tu lote perfecto',
    sectionSub: 'Selecciona la zona que más te interesa y descubre los mejores lotes disponibles.',
    ctaTitle: '¿Listo para invertir en tu futuro?',
    ctaDesc: 'Contáctanos hoy y recibe asesoría gratuita. Tenemos el lote perfecto para ti.',
    stat1Num: '+200',
    stat1Label: 'Lotes vendidos',
    stat2Num: '6',
    stat2Label: 'Zonas disponibles',
    stat3Num: '100%',
    stat3Label: 'Títulos garantizados',
    stat4Num: '10+',
    stat4Label: 'Años de experiencia',
    whyTitle1: 'Títulos Garantizados',
    whyDesc1: 'Todos nuestros lotes cuentan con escritura pública y registro en SUNARP. Sin sorpresas legales.',
    whyTitle2: 'Facilidades de Pago',
    whyDesc2: 'Cuota inicial mínima y financiamiento directo sin banco. Adaptamos el plan a tus posibilidades.',
    whyTitle3: 'Visita Guiada',
    whyDesc3: 'Te llevamos al terreno sin costo. Conoce tu futuro lote antes de decidir. Sin compromisos.',
    whyTitle4: 'Asesoría Personalizada',
    whyDesc4: 'Un asesor dedicado te guía en todo el proceso de compra hasta la firma de escrituras.',
    whyIcon1: '',
    whyIcon2: '',
    whyIcon3: '',
    whyIcon4: ''
  };

  const iconUploads = {1: '', 2: '', 3: '', 4: ''};

  function openEditModal() {
    const content = loadContentFromStorage();
    populateEditForm(content);
    document.getElementById('edit-modal').classList.add('open');
  }

  function closeEditModal() {
    document.getElementById('edit-modal').classList.remove('open');
  }

  function closeEditModalOutside(e) {
    if (e.target.id === 'edit-modal') closeEditModal();
  }

  function saveContent() {
    const content = {
      heroImage: getField('field-hero-image') || defaultLandingContent.heroImage,
      heroBadge: getField('field-hero-badge') || defaultLandingContent.heroBadge,
      heroTitlePart1: getField('field-hero-title-part1') || defaultLandingContent.heroTitlePart1,
      heroTitleHighlight: getField('field-hero-title-highlight') || defaultLandingContent.heroTitleHighlight,
      heroTitlePart2: getField('field-hero-title-part2') || defaultLandingContent.heroTitlePart2,
      heroDesc: getField('field-hero-desc') || defaultLandingContent.heroDesc,
      heroBtn1: getField('field-hero-btn-1') || defaultLandingContent.heroBtn1,
      heroBtn2: getField('field-hero-btn-2') || defaultLandingContent.heroBtn2,
      lotActionLabel: getField('field-lot-action-label') || defaultLandingContent.lotActionLabel,
      lotActionUrl: getField('field-lot-action-url') || defaultLandingContent.lotActionUrl,
      brandName: getField('field-brand-name') || defaultLandingContent.brandName,
      brandTagline: getField('field-brand-tagline') || defaultLandingContent.brandTagline,
      sectionLabel: getField('field-section-label') || defaultLandingContent.sectionLabel,
      sectionTitle: getField('field-section-title') || defaultLandingContent.sectionTitle,
      sectionSub: getField('field-section-sub') || defaultLandingContent.sectionSub,
      ctaTitle: getField('field-cta-title') || defaultLandingContent.ctaTitle,
      ctaDesc: getField('field-cta-desc') || defaultLandingContent.ctaDesc,
      stat1Num: getField('field-stat-1-num') || defaultLandingContent.stat1Num,
      stat1Label: getField('field-stat-1-label') || defaultLandingContent.stat1Label,
      stat2Num: getField('field-stat-2-num') || defaultLandingContent.stat2Num,
      stat2Label: getField('field-stat-2-label') || defaultLandingContent.stat2Label,
      stat3Num: getField('field-stat-3-num') || defaultLandingContent.stat3Num,
      stat3Label: getField('field-stat-3-label') || defaultLandingContent.stat3Label,
      stat4Num: getField('field-stat-4-num') || defaultLandingContent.stat4Num,
      stat4Label: getField('field-stat-4-label') || defaultLandingContent.stat4Label,
      whyTitle1: getField('field-why-title-1') || defaultLandingContent.whyTitle1,
      whyDesc1: getField('field-why-desc-1') || defaultLandingContent.whyDesc1,
      whyTitle2: getField('field-why-title-2') || defaultLandingContent.whyTitle2,
      whyDesc2: getField('field-why-desc-2') || defaultLandingContent.whyDesc2,
      whyTitle3: getField('field-why-title-3') || defaultLandingContent.whyTitle3,
      whyDesc3: getField('field-why-desc-3') || defaultLandingContent.whyDesc3,
      whyTitle4: getField('field-why-title-4') || defaultLandingContent.whyTitle4,
      whyDesc4: getField('field-why-desc-4') || defaultLandingContent.whyDesc4,
      whyIcon1: getField('field-why-icon-1') || iconUploads[1] || defaultLandingContent.whyIcon1,
      whyIcon2: getField('field-why-icon-2') || iconUploads[2] || defaultLandingContent.whyIcon2,
      whyIcon3: getField('field-why-icon-3') || iconUploads[3] || defaultLandingContent.whyIcon3,
      whyIcon4: getField('field-why-icon-4') || iconUploads[4] || defaultLandingContent.whyIcon4
    };

    localStorage.setItem(landingContentKey, JSON.stringify(content));
    applyContent(content);
    closeEditModal();
    alert('✅ Cambios guardados. Recarga la página si no ves los cambios de inmediato.');
  }

  function getField(id) {
    return document.getElementById(id)?.value?.trim();
  }

  function handleIconUpload(event, hiddenFieldId, previewId, iconIndex) {
    const file = event.target.files && event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
      const dataUrl = e.target.result;
      const hiddenField = document.getElementById(hiddenFieldId);
      if (hiddenField) {
        hiddenField.value = dataUrl;
      }
      if (iconIndex) {
        iconUploads[iconIndex] = dataUrl;
      }
      const preview = document.getElementById(previewId);
      if (preview) {
        preview.src = dataUrl;
        preview.style.display = 'inline-block';
      }
    };
    reader.readAsDataURL(file);
  }

  function openIconFilePicker(iconIndex) {
    const fileInput = document.getElementById(`field-why-icon-${iconIndex}-file`);
    if (fileInput) {
      fileInput.click();
    }
  }

  function populateEditForm(content) {
    document.getElementById('field-hero-image').value = content.heroImage;
    document.getElementById('field-hero-badge').value = content.heroBadge;
    document.getElementById('field-hero-title-part1').value = content.heroTitlePart1;
    document.getElementById('field-hero-title-highlight').value = content.heroTitleHighlight;
    document.getElementById('field-hero-title-part2').value = content.heroTitlePart2;
    document.getElementById('field-hero-desc').value = content.heroDesc;
    document.getElementById('field-hero-btn-1').value = content.heroBtn1;
    document.getElementById('field-hero-btn-2').value = content.heroBtn2;
    document.getElementById('field-lot-action-label').value = content.lotActionLabel;
    document.getElementById('field-lot-action-url').value = content.lotActionUrl;
    document.getElementById('field-brand-name').value = content.brandName;
    document.getElementById('field-brand-tagline').value = content.brandTagline;
    document.getElementById('field-section-label').value = content.sectionLabel;
    document.getElementById('field-section-title').value = content.sectionTitle;
    document.getElementById('field-section-sub').value = content.sectionSub;
    document.getElementById('field-cta-title').value = content.ctaTitle;
    document.getElementById('field-cta-desc').value = content.ctaDesc;
    document.getElementById('field-stat-1-num').value = content.stat1Num;
    document.getElementById('field-stat-1-label').value = content.stat1Label;
    document.getElementById('field-stat-2-num').value = content.stat2Num;
    document.getElementById('field-stat-2-label').value = content.stat2Label;
    document.getElementById('field-stat-3-num').value = content.stat3Num;
    document.getElementById('field-stat-3-label').value = content.stat3Label;
    document.getElementById('field-stat-4-num').value = content.stat4Num;
    document.getElementById('field-stat-4-label').value = content.stat4Label;
    document.getElementById('field-why-title-1').value = content.whyTitle1;
    document.getElementById('field-why-desc-1').value = content.whyDesc1;
    document.getElementById('field-why-title-2').value = content.whyTitle2;
    document.getElementById('field-why-desc-2').value = content.whyDesc2;
    document.getElementById('field-why-title-3').value = content.whyTitle3;
    document.getElementById('field-why-desc-3').value = content.whyDesc3;
    document.getElementById('field-why-title-4').value = content.whyTitle4;
    document.getElementById('field-why-desc-4').value = content.whyDesc4;
    document.getElementById('field-why-icon-1').value = content.whyIcon1 || '';
    document.getElementById('field-why-icon-2').value = content.whyIcon2 || '';
    document.getElementById('field-why-icon-3').value = content.whyIcon3 || '';
    document.getElementById('field-why-icon-4').value = content.whyIcon4 || '';
    iconUploads[1] = content.whyIcon1 || '';
    iconUploads[2] = content.whyIcon2 || '';
    iconUploads[3] = content.whyIcon3 || '';
    iconUploads[4] = content.whyIcon4 || '';

    const previewMap = [
      { field: 'field-why-icon-1', preview: 'field-why-icon-1-preview' },
      { field: 'field-why-icon-2', preview: 'field-why-icon-2-preview' },
      { field: 'field-why-icon-3', preview: 'field-why-icon-3-preview' },
      { field: 'field-why-icon-4', preview: 'field-why-icon-4-preview' }
    ];

    previewMap.forEach(item => {
      const value = document.getElementById(item.field).value;
      const preview = document.getElementById(item.preview);
      if (preview) {
        if (value) {
          preview.src = value;
          preview.style.display = 'inline-block';
        } else {
          preview.style.display = 'none';
        }
      }
    });
  }

  function applyContent(content) {
    document.getElementById('hero-bg').style.backgroundImage = content.heroImage ? `url('${content.heroImage}')` : '';
    document.getElementById('hero-badge').innerText = content.heroBadge;
    document.getElementById('hero-title-part1').innerText = content.heroTitlePart1;
    document.getElementById('hero-title-highlight').innerText = content.heroTitleHighlight;
    document.getElementById('hero-title-part2').innerText = content.heroTitlePart2;
    document.getElementById('hero-desc').innerText = content.heroDesc;
    document.getElementById('hero-btn-1').innerText = content.heroBtn1;
    document.getElementById('hero-btn-2').innerText = content.heroBtn2;
    document.querySelectorAll('.zone-panel .btn-sm').forEach(btn => {
      btn.innerText = content.lotActionLabel;
      btn.onclick = function(e) {
        e.preventDefault();
        if (content.lotActionUrl) {
          window.open(content.lotActionUrl, '_blank');
        } else {
          openModal();
        }
      };
    });
    document.getElementById('brand-name').innerText = content.brandName;
    document.getElementById('brand-tagline').innerText = content.brandTagline;
    const footerBrand = document.getElementById('footer-brand-name');
    const footerTagline = document.getElementById('footer-brand-tagline');
    if (footerBrand) footerBrand.innerText = content.brandName;
    if (footerTagline) footerTagline.innerText = content.brandTagline;
    document.title = `${content.brandName} — ${content.brandTagline}`;
    document.getElementById('section-label').innerText = content.sectionLabel;
    document.getElementById('section-sub').innerText = content.sectionSub;
    document.getElementById('cta-title').innerText = content.ctaTitle;
    document.getElementById('cta-desc').innerText = content.ctaDesc;
    document.getElementById('stat-1-num').innerText = content.stat1Num;
    document.getElementById('stat-1-label').innerText = content.stat1Label;
    document.getElementById('stat-2-num').innerText = content.stat2Num;
    document.getElementById('stat-2-label').innerText = content.stat2Label;
    document.getElementById('stat-3-num').innerText = content.stat3Num;
    document.getElementById('stat-3-label').innerText = content.stat3Label;
    document.getElementById('stat-4-num').innerText = content.stat4Num;
    document.getElementById('stat-4-label').innerText = content.stat4Label;
    document.getElementById('why-title-1').innerText = content.whyTitle1;
    document.getElementById('why-desc-1').innerText = content.whyDesc1;
    document.getElementById('why-title-2').innerText = content.whyTitle2;
    document.getElementById('why-desc-2').innerText = content.whyDesc2;
    document.getElementById('why-title-3').innerText = content.whyTitle3;
    document.getElementById('why-desc-3').innerText = content.whyDesc3;
    document.getElementById('why-title-4').innerText = content.whyTitle4;
    document.getElementById('why-desc-4').innerText = content.whyDesc4;

    const iconData = [
      content.whyIcon1,
      content.whyIcon2,
      content.whyIcon3,
      content.whyIcon4
    ];

    iconData.forEach((icon, index) => {
      const num = index + 1;
      const img = document.getElementById(`why-icon-img-${num}`);
      const fallback = document.getElementById(`why-icon-fallback-${num}`);
      if (icon) {
        img.src = icon;
        img.style.display = 'block';
        fallback.style.display = 'none';
        img.onerror = function() {
          img.style.display = 'none';
          fallback.style.display = 'block';
        };
      } else {
        img.style.display = 'none';
        fallback.style.display = 'block';
      }
    });
  }

  function loadContentFromStorage() {
    try {
      const stored = localStorage.getItem(landingContentKey);
      return stored ? JSON.parse(stored) : defaultLandingContent;
    } catch (error) {
      return defaultLandingContent;
    }
  }

  function applyProjectData(project) {
    if (!project) {
      document.getElementById('catalogEmpty').style.display = 'block';
      return;
    }

    const heroImage = project.images && project.images.length > 0 ? project.images[0].url : null;
    if (heroImage) {
      document.getElementById('hero-bg').style.backgroundImage = `url('${heroImage}')`;
    }

    document.getElementById('hero-badge').innerText = project.project_type.name + ' • ' + (project.location || 'Ubicación disponible');
    document.getElementById('hero-title-part1').innerText = project.name || 'Lotes premium';
    document.getElementById('hero-title-highlight').innerText = project.location || 'Ubicación especial';
    document.getElementById('hero-title-part2').innerText = '';
    document.getElementById('hero-desc').innerText = project.description || 'Proyecto con inventario de lotes disponibles para venta inmediata.';

    document.getElementById('stat-1-num').innerText = project.lots_count || '0';
    document.getElementById('stat-1-label').innerText = 'Lotes registrados';
    document.getElementById('stat-2-num').innerText = project.blocks ? project.blocks.length : '0';
    document.getElementById('stat-2-label').innerText = 'Manzanas';
    document.getElementById('stat-3-num').innerText = project.free_lots_count || '0';
    document.getElementById('stat-3-label').innerText = 'Lotes libres';
    document.getElementById('stat-4-num').innerText = (project.images_count || 0) + (project.videos_count || 0);
    document.getElementById('stat-4-label').innerText = 'Medios disponibles';

    const catalogGrid = document.getElementById('catalogGrid');
    catalogGrid.innerHTML = '';

    const lots = project.lots || [];
    if (!lots.length) {
      document.getElementById('catalogEmpty').style.display = 'block';
      return;
    }

    document.getElementById('catalogEmpty').style.display = 'none';

    lots.slice(0, 8).forEach(lot => {
      const statusClass = lot.status_code && lot.status_code.toLowerCase() === 'vendido' ? 'card-badge' : 'card-badge new';
      const imageUrl = (lot.images && lot.images.length > 0) ? lot.images[0].url : 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=900&q=60';
      const priceLabel = lot.price && lot.price !== '0.00' ? `$${parseFloat(lot.price).toLocaleString('en-US')}` : 'Consultar precio';
      const lotName = lot.name || `Lote ${lot.id}`;
      const lotBlock = project.blocks && lot.block_id ? (project.blocks.find(b => b.id === lot.block_id)?.name || 'Sin manzana') : 'Sin manzana';

      catalogGrid.innerHTML += `
        <div class="card">
          <div class="card-img">
            <img src="${imageUrl}" alt="${lotName}">
            <span class="${statusClass}">${lot.status || 'Disponible'}</span>
          </div>
          <div class="card-body">
            <div class="card-zone">${lotBlock}</div>
            <div class="card-name">${lotName}</div>
            <div class="card-desc">Área: ${lot.area || 'N/D'} m² · Estado: ${lot.status || 'Disponible'}</div>
            <div class="card-specs">
              <span class="spec"><span class="si">📐</span> ${lot.area || 'N/D'} m²</span>
              <span class="spec"><span class="si">💰</span> ${priceLabel}</span>
              <span class="spec"><span class="si">🏷️</span> ${lot.status || 'Disponible'}</span>
            </div>
            <div class="card-footer">
              <div><div class="price">${priceLabel}</div><div class="price-label">Precio estimado</div></div>
              <button class="btn-sm" onclick="window.open('https://wa.me/51919451715?text=Estoy%20interesado%20en%20el%20lote%20${encodeURIComponent(lotName)}','_blank')">${document.getElementById('hero-btn-1')?.innerText || 'Consultar'}</button>
            </div>
          </div>
        </div>
      `;
    });
  }

  async function refreshInventory() {
    try {
      const response = await fetch('/api/v1/web/projects');
      if (!response.ok) {
        return;
      }
      const json = await response.json();
      if (json.data && json.data.length > 0) {
        const project = json.data[0];
        applyProjectData(project);
        document.getElementById('catalogo-static').style.display = 'none';
        document.getElementById('catalogo').style.display = 'block';
      }
    } catch (error) {
      console.error('Error cargando inventario:', error);
    }
  }

  function loadContent() {
    const content = loadContentFromStorage();
    applyContent(content);
  }

  document.addEventListener('DOMContentLoaded', function() {
    loadContent();
    refreshInventory();
    setInterval(refreshInventory, 12000);
  });
</script>
</body>
</html>