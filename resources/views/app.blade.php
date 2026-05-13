@php use App\Models\SiteSetting; @endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lotes en Remate - Somos parte de Tus Sueños</title>
<link rel="icon" type="image/x-icon" href="https://www.google.com/favicon.ico">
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
  .hero-bg { position: absolute; inset: 0; background: url('{{ SiteSetting::get('home_hero_bg', 'https://media.istockphoto.com/id/1205274326/es/foto/exhibici%C3%B3n-de-la-mano-masculina-ofreciendo-una-nueva-casa-de-ensue%C3%B1o-en-el-campo-vac%C3%ADo-con.jpg?s=1024x1024&w=is&k=20&c=sMxq9_MXgNZ-3wCR4YtqnJvhUewKPaeiovs8fi278Rc=') }}') center/cover no-repeat; filter: brightness(0.45); }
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
  
  /* ESTILO TEMU CATALOGO */
  #dynamicCardsGrid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 16px;
    padding: 10px 0;
  }

  .temu-card {
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .temu-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
  }

  @media (max-width: 600px) {
    #dynamicCardsGrid {
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }
    .temu-card h3 {
      font-size: 12px !important;
      min-height: 34px !important;
    }
    .temu-card .price-val {
      font-size: 16px !important;
    }
  }

  .card { 
    background: var(--white); 
    border-radius: 24px; 
    overflow: hidden; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
    transition: all 0.4s ease;
    border: 1px solid #f1f5f9;
  }
  .card:hover { 
    transform: translateY(-10px); 
    box-shadow: 0 20px 40px rgba(0,0,0,0.1); 
  }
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

  /* TOAST NOTIFICATION */
  .toast {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%) translateY(-100px);
    background: #2d6a2d;
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    font-size: 14px;
    z-index: 10000;
    transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  .toast.show { transform: translateX(-50%) translateY(0); }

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
  /* Estilos Detalle Proyecto */
  .modal-project { max-width: 900px; width: 95%; height: 90vh; display: flex; flex-direction: column; }
  .modal-project-content { flex: 1; overflow-y: auto; padding: 0; }
  .project-gallery { position: relative; height: 400px; background: #000; }
  .project-gallery img { width: 100%; height: 100%; object-fit: cover; }
  .project-info-box { padding: 40px; }
  .lots-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 15px; margin-top: 30px; }
  .lot-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 15px; cursor: pointer; transition: all 0.2s; position: relative; }
  .lot-card:hover { transform: translateY(-3px); border-color: var(--green); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
  .lot-badge { font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; margin-bottom: 8px; display: inline-block; }
  .lot-badge.libre { background: #dcfce7; color: #166534; }
  .lot-badge.vendido { background: #fee2e2; color: #991b1b; }
  .lot-name { font-weight: 700; font-size: 16px; color: var(--dark); }
  .lot-meta { font-size: 12px; color: var(--gray); margin-top: 4px; }
  
  .btn-detail { background: #f1f5f9; color: var(--dark); padding: 8px 15px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; border: none; transition: background 0.2s; }
  .btn-detail:hover { background: #e2e8f0; }

  .project-video-container { margin-top: 30px; border-radius: 16px; overflow: hidden; background: #000; }
  
  /* Modal Lote Detalle */
  .modal-lot { max-width: 500px; }
  .lot-gallery { height: 250px; background: #eee; border-radius: 12px; overflow: hidden; margin-bottom: 20px; }
  .lot-card img { transition: transform 0.3s; }
  .lot-card:hover img { transform: scale(1.05); }
</style>
</head>
<body>



<!-- TOP BAR -->
<div class="topbar">
  <span><span class="icon">📞</span> <span id="top_phone" class="editable">{{ SiteSetting::get('top_phone', '+51 919 451 715') }}</span></span>
  <span><span class="icon">📍</span> <span id="top_address" class="editable">{{ SiteSetting::get('top_address', 'Jr. Guido 509 Oficina 201 "Frente al Colegio Andino"') }}</span></span>
</div>

<!-- HEADER -->
<header>
    <div id="main_logo_container" class="logo-wrap" style="cursor:pointer;">
      @if(SiteSetting::get('site_logo_url'))
        <img src="{{ SiteSetting::get('site_logo_url') }}" class="logo-icon" style="object-fit:contain;">
      @else
        <svg class="logo-icon" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="52" height="52" rx="8" fill="#2d6a2d"/>
          <path d="M10 38 L10 22 L26 10 L42 22 L42 38 Z" fill="none" stroke="#7fca7f" stroke-width="2.5" stroke-linejoin="round"/>
        </svg>
      @endif
    </div>
    <div class="logo-text">
      <div class="brand editable" id="site_name">{{ SiteSetting::get('site_name', 'Lotes en remate.pe') }}</div>
      <div class="tagline editable" id="logo_tagline">{{ SiteSetting::get('logo_tagline', 'Somos parte de Tus Sueños') }}</div>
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
  <div class="hero-bg" id="hero_bg" style="cursor:pointer; background-image: url('{{ SiteSetting::get('home_hero_bg', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80&w=2000') }}');"></div>
  <div class="hero-content">
    <div class="hero-badge editable" id="home_hero_badge">{{ SiteSetting::get('home_hero_badge', 'PROYECTOS EXCLUSIVOS') }}</div>
    <h1 class="editable" id="home_hero_title">{{ SiteSetting::get('home_hero_title', 'Encuentra el lugar ideal para construir tus sueños') }}</h1>
    <p class="editable" id="home_hero_desc">{{ SiteSetting::get('home_hero_desc', 'Ofrecemos los mejores lotes y terrenos con financiamiento directo, saneamiento legal y alta plusvalía en las mejores zonas.') }}</p>
    <div class="hero-btns">
      <a class="btn-cta editable" id="hero_btn1" onclick="document.getElementById('catalogo').scrollIntoView({behavior:'smooth'})">Ver Catálogo</a>
      <a class="btn-outline editable" id="hero_btn2" href="https://wa.me/51919451715" target="_blank">💬 WhatsApp</a>
    </div>
  </div>
</section>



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

    <div class="tabs" id="dynamicTabs" style="margin-bottom: 20px;">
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
        <div class="why-icon editable-bg" id="why_icon_1">
          @if(\Illuminate\Support\Str::startsWith(SiteSetting::get('why_icon_1'), ['http', 'data:image']))
            <img src="{{ SiteSetting::get('why_icon_1') }}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">
          @else
            {!! SiteSetting::get('why_icon_1', '📋') !!}
          @endif
        </div>
        <h3 id="why_1" class="editable">Títulos Garantizados</h3>
        <p id="why1_desc" class="editable">Todos nuestros lotes cuentan con escritura pública y registro en SUNARP. Sin sorpresas legales.</p>
      </div>
      <div class="why-card">
        <div class="why-icon editable-bg" id="why_icon_2">
          @if(\Illuminate\Support\Str::startsWith(SiteSetting::get('why_icon_2'), ['http', 'data:image']))
            <img src="{{ SiteSetting::get('why_icon_2') }}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">
          @else
            {!! SiteSetting::get('why_icon_2', '💳') !!}
          @endif
        </div>
        <h3 id="why_2" class="editable">Facilidades de Pago</h3>
        <p id="why2_desc" class="editable">Cuota inicial mínima y financiamiento directo sin banco. Adaptamos el plan a tus posibilidades.</p>
      </div>
      <div class="why-card">
        <div class="why-icon editable-bg" id="why_icon_3">
          @if(\Illuminate\Support\Str::startsWith(SiteSetting::get('why_icon_3'), ['http', 'data:image']))
            <img src="{{ SiteSetting::get('why_icon_3') }}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">
          @else
            {!! SiteSetting::get('why_icon_3', '🗺️') !!}
          @endif
        </div>
        <h3 id="why_3" class="editable">Visita Guiada</h3>
        <p id="why3_desc" class="editable">Te llevamos al terreno sin costo. Conoce tu futuro lote antes de decidir. Sin compromisos.</p>
      </div>
      <div class="why-card">
        <div class="why-icon editable-bg" id="why_icon_4">
          @if(\Illuminate\Support\Str::startsWith(SiteSetting::get('why_icon_4'), ['http', 'data:image']))
            <img src="{{ SiteSetting::get('why_icon_4') }}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">
          @else
            {!! SiteSetting::get('why_icon_4', '🤝') !!}
          @endif
        </div>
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
        <h3 id="contact_info_title" class="editable" style="margin-bottom: 20px; font-family: 'Playfair Display', serif;">Información de Contacto</h3>
        
        <div style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
          <div id="contact_icon_1" class="editable-bg" style="width: 48px; height: 48px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            @if(\Illuminate\Support\Str::startsWith(SiteSetting::get('contact_icon_1'), ['http', 'data:image']))
              <img src="{{ SiteSetting::get('contact_icon_1') }}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">
            @else
              {!! SiteSetting::get('contact_icon_1', '📞') !!}
            @endif
          </div>
          <div>
            <strong id="contact_lbl_1" class="editable" style="display: block; font-size: 13px; color: var(--green); text-transform: uppercase; letter-spacing: 0.5px;">Llámanos o escríbenos</strong>
            <span id="contact_phone" class="editable sync-phone" style="font-size: 18px; font-weight: 700;">+51 919 451 715</span>
          </div>
        </div>

        <div style="margin-bottom: 25px; display: flex; align-items: center; gap: 15px;">
          <div id="contact_icon_2" class="editable-bg" style="width: 48px; height: 48px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            @if(\Illuminate\Support\Str::startsWith(SiteSetting::get('contact_icon_2'), ['http', 'data:image']))
              <img src="{{ SiteSetting::get('contact_icon_2') }}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">
            @else
              {!! SiteSetting::get('contact_icon_2', '📍') !!}
            @endif
          </div>
          <div>
            <strong id="contact_lbl_2" class="editable" style="display: block; font-size: 13px; color: var(--green); text-transform: uppercase; letter-spacing: 0.5px;">Nuestra Oficina</strong>
            <span id="contact_address" class="editable sync-address" style="font-size: 15px; font-weight: 500;">Jr. Guido 509 Oficina 201 "Frente al Colegio Andino"</span>
          </div>
        </div>

        <div style="display: flex; align-items: center; gap: 15px;">
          <div id="contact_icon_3" class="editable-bg" style="width: 48px; height: 48px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            @if(\Illuminate\Support\Str::startsWith(SiteSetting::get('contact_icon_3'), ['http', 'data:image']))
              <img src="{{ SiteSetting::get('contact_icon_3') }}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">
            @else
              {!! SiteSetting::get('contact_icon_3', '🕘') !!}
            @endif
          </div>
          <div>
            <strong id="contact_lbl_3" class="editable" style="display: block; font-size: 13px; color: var(--green); text-transform: uppercase; letter-spacing: 0.5px;">Horario de Atención</strong>
            <span id="contact_hours" class="editable">Lunes a Sábado: 9:00 AM - 7:00 PM</span>
          </div>
        </div>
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
<div class="modal-overlay" id="modal" onclick="closeModalOutside(event)" style="z-index: 2000;">

  <div class="modal">
    <div class="modal-header">
      <h3>Solicitar Información</h3>
      <p>Te contactamos en menos de 24 horas ✅</p>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <label>Nombre completo</label>
        <div style="position: relative;">
          <input type="text" id="consult_name" placeholder="Tu nombre y apellido">
        </div>
        <small id="name_hint" style="display:none; color: #dc2626; font-size: 11px; margin-top: 5px; font-weight: 600;">* Por favor, ingrese nombres y apellidos completos</small>
      </div>




      <div class="form-row">
        <label>Teléfono / WhatsApp</label>
        <div style="position: relative;">
          <input type="tel" id="consult_phone" placeholder="9XX XXX XXX" maxlength="9">
        </div>
        <small id="phone_hint" style="display:none; color: #dc2626; font-size: 11px; margin-top: 5px; font-weight: 600;">* Ingrese los 9 dígitos</small>
      </div>


      <div class="form-row">
        <label>Zona de interés</label>
        <select id="consult_zone">
          <option value="">Seleccionar zona...</option>
          <option>Huancayo</option>
          <option>Jauja</option>
          <option>Concepción</option>
          <option>Mito</option>
          <option>Chupaca</option>
          <option>Cajas</option>
        </select>
        <small id="zone_hint" style="display:none; color: #dc2626; font-size: 11px; margin-top: 5px; font-weight: 600;">* Por favor, seleccione una zona</small>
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
<a class="wa-float" id="wa_float_link" href="https://wa.me/{{ SiteSetting::get('wa_phone', '51919451715') }}?text=Hola,%20me%20interesa%20información%20sobre%20lotes" target="_blank">
  <div id="wa_float_icon" style="display:flex; align-items:center; justify-content:center; width:100%; height:100%; cursor:pointer;">
    @if(SiteSetting::get('wa_icon_url'))
      <img src="{{ SiteSetting::get('wa_icon_url') }}" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
    @else
      <svg viewBox="0 0 24 24" style="width:30px; height:30px; fill:white;"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.136.563 4.14 1.545 5.875L.057 23.57a.75.75 0 00.918.919l5.733-1.489A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.75a9.73 9.73 0 01-4.952-1.35l-.355-.212-3.682.957.98-3.584-.232-.368A9.724 9.724 0 012.25 12C2.25 6.59 6.59 2.25 12 2.25S21.75 6.59 21.75 12 17.41 21.75 12 21.75z"/></svg>
    @endif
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
<input type="file" id="upload-contact1" style="display:none" accept="image/*">
<input type="file" id="upload-contact2" style="display:none" accept="image/*">
<input type="file" id="upload-contact3" style="display:none" accept="image/*">



<script>
  let publicLotes = [];

  document.addEventListener('DOMContentLoaded', () => {
    applySiteConfig();
    renderPublicCatalogue();
    setupFileUploads();
  });

  function setupFileUploads() {
    // La lógica de subida de archivos se unificó en el bloque al final del archivo.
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

    // Aplicar iconos custom de contacto
    ['1','2','3'].forEach(num => {
      if (cfg[`contact_icon_custom_${num}`]) {
        document.getElementById(`contact_icon_${num}`).innerHTML = `<img src="${cfg[`contact_icon_custom_${num}`]}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">`;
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
    // Aplicar configuración guardada (Favicon, Logo, Textos, etc.)
    applySiteConfig();

    const isEditMode = new URLSearchParams(window.location.search).get('edit') === 'true';
    if (isEditMode) {
      document.body.classList.add('edit-mode');
      initVisualEditor();
    }
  });


  function initVisualEditor() {
    // Hacer todos los elementos con clase 'editable' realmente editables
    document.querySelectorAll('.editable').forEach(el => {
      // Si es un teléfono, usaremos un prompt validado en lugar de edición directa
      if (el.classList.contains('sync-phone')) {
        el.contentEditable = "false";
        el.style.cursor = "pointer";
        el.title = "Haz clic para cambiar el número";
        el.addEventListener('click', (e) => {
          e.preventDefault();
          let current = el.innerText.replace(/\D/g, '');
          let newVal = prompt("Ingrese el nuevo número de celular (9 dígitos, empieza con 9):", current);
          if (newVal !== null) {
            const phoneRegex = /^9[0-9]{8}$/;
            if (phoneRegex.test(newVal)) {
              document.querySelectorAll('.sync-phone').forEach(p => p.innerText = newVal);
              saveCurrentStateToStorage();
            } else {
              alert("🚫 ERROR: El número debe empezar con 9 y tener exactamente 9 dígitos (ej: 919451715).");
            }
          }
        });
        return;
      }

      el.contentEditable = "true";
      
      // Evitar que saltos de línea rompan el diseño en elementos cortos
      el.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !el.tagName.match(/P|DIV/)) e.preventDefault();
      });

      // Autoguardado al teclear y al salir del campo
      el.addEventListener('input', () => {
        saveCurrentStateToStorage();
      });
      el.addEventListener('blur', () => {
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

    // Se removieron eventos duplicados que ahora están en el script final



    // Desactivar links para no salir de la página al hacer clic
    document.querySelectorAll('nav a, footer a, .btn-cta, .btn-outline, .btn-white').forEach(a => {
      a.addEventListener('click', (e) => {
        if (a.id !== 'nav_menu4' && a.id !== 'wa_float_link') e.preventDefault(); // Permitir entrar al login
      });
    });
  }

  function manualSave() {
    saveCurrentStateToStorage();
    const toast = document.getElementById('toast');
    const originalText = toast.innerHTML;
    toast.innerHTML = '<span>✅</span> ¡Todo se guardó correctamente!';
    toast.classList.add('show');
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => { toast.innerHTML = originalText; }, 400);
    }, 3000);
  }

  function saveCurrentStateToStorage() {
    // Si estamos en medio de la carga, no guardar para no sobreescribir con datos por defecto
    if (document.readyState !== 'complete') return;

    let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
    let changed = false;
    
    document.querySelectorAll('.editable').forEach(el => {
      if (el.id && cfg[el.id] !== el.innerHTML) {
        cfg[el.id] = el.innerHTML;
        changed = true;
      }

      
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


  let publicProjects = [];

  async function renderPublicCatalogue() {
    console.log("Iniciando carga del catálogo desde la API...");
    try {
      const response = await fetch('/api/v1/web/projects');
      if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
      
      const json = await response.json();
      console.log("Datos recibidos de la API:", json);
      
      const summary = json.summary;
      publicProjects = json.data;



      const grid = document.getElementById('dynamicCardsGrid');
      const tabsContainer = document.getElementById('dynamicTabs');
      
      if (!publicProjects || publicProjects.length === 0) {
        grid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 60px; color: var(--gray); background: white; border-radius: 20px;">No se encontraron proyectos en la base de datos.</div>';
        return;
      }

      // Filtros dinámicos por ubicación
      const ubicaciones = [...new Set(publicProjects.map(p => p.location))];
      let tabsHtml = `<button class="tab active" onclick="filterByLocation('Todos', this)">📍 Todos</button>`;
      ubicaciones.forEach(loc => {
        if (loc) tabsHtml += `<button class="tab" onclick="filterByLocation('${loc}', this)">📍 ${loc}</button>`;
      });
      tabsContainer.innerHTML = tabsHtml;

      renderCards(publicProjects);
    } catch (error) {
      console.error("ERROR CRÍTICO AL CONSUMIR LA API:", error);
      document.getElementById('dynamicCardsGrid').innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #dc2626; background: #fff1f2; border-radius: 12px; border: 1px solid #fecaca;"><strong>Error de conexión:</strong> No se pudo obtener la información de los proyectos. Revisa la consola para más detalles.</div>`;
    }
  }

  function renderCards(projects) {
    const grid = document.getElementById('dynamicCardsGrid');
    grid.innerHTML = '';
    
    const placeholderImg = 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=1000&auto=format&fit=crop';

    projects.forEach(p => {
      const totalLots = p.total_lots || 0;
      const freeLots = p.free_lots_count || 0;
      const soldLots = totalLots - freeLots;
      const soldPercentage = totalLots > 0 ? Math.round((soldLots / totalLots) * 100) : 0;
      
      const isSoldOut = freeLots === 0;
      const coverImg = (p.images && p.images.length > 0) ? p.images[0].url : placeholderImg;

      grid.innerHTML += `
        <div class="temu-card" onclick="window.location.href='/proyecto/${p.id}'" style="background:white; border-radius:12px; overflow:hidden; display:flex; flex-direction:column; cursor:pointer; transition:all 0.2s; box-shadow:0 2px 8px rgba(0,0,0,0.06); position:relative; border:1px solid #f1f5f9; height:100%;">
          <div style="aspect-ratio:1/1; position:relative; overflow:hidden; background:#f8fafc;">
            <img src="${coverImg}" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            ${!isSoldOut ? `<div style="position:absolute; bottom:8px; left:8px; background:rgba(255,255,255,0.9); padding:2px 8px; border-radius:4px; font-size:10px; font-weight:800; color:#fb923c; box-shadow:0 2px 4px rgba(0,0,0,0.1);">🔥 ${freeLots} Disponibles</div>` : `<div style="position:absolute; top:8px; right:8px; background:#000; color:white; padding:2px 8px; border-radius:4px; font-size:10px; font-weight:800;">AGOTADO</div>`}
          </div>
          <div style="padding:12px; flex:1; display:flex; flex-direction:column; gap:6px;">
            <div onclick="event.stopPropagation(); window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('${p.location}'), '_blank')" 
                 style="display:flex; align-items:center; gap:4px; color:var(--green); font-size:12px; font-weight:700; cursor:pointer; hover:text-decoration:underline;">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              ${p.location}
            </div>
          </div>
        </div>
      `;
    });
  }

  let currentSelectedLocation = 'Todos';
  function filterByLocation(loc, btnElement) {
    currentSelectedLocation = loc;
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    btnElement.classList.add('active');
    renderAppProjectsFiltered();
  }

  function renderAppProjectsFiltered() {
    let filtered = publicProjects;
    if (currentSelectedLocation !== 'Todos') {
      filtered = publicProjects.filter(p => p.location === currentSelectedLocation);
    }
    renderCards(filtered);
  }




  function openModal(projectName) {
    document.getElementById('modal').classList.add('open');
    if (projectName) {
      const zoneSelect = document.getElementById('consult_zone');
      // Intentar encontrar una opción que coincida o agregarla temporalmente
      let found = false;
      for (let i = 0; i < zoneSelect.options.length; i++) {
        if (zoneSelect.options[i].text.includes(projectName) || projectName.includes(zoneSelect.options[i].text)) {
          zoneSelect.selectedIndex = i;
          found = true;
          break;
        }
      }
      if (!found) {
        // Si no está, podemos poner el nombre en el mensaje o simplemente abrirlo
        document.getElementById('consult_message').value = "Me interesa el proyecto: " + projectName;
      }
    }
  }

  function closeModal() {
    document.getElementById('modal').classList.remove('open');
  }
  function closeModalOutside(e) {
    if (e.target.id === 'modal') closeModal();
  }
  function sendForm() {
    const nameInput = document.getElementById('consult_name');
    const phoneInput = document.getElementById('consult_phone');
    const zoneInput = document.getElementById('consult_zone');
    const messageInput = document.getElementById('consult_message');

    const name = nameInput.value.trim();
    const phone = phoneInput.value.trim();
    const zone = zoneInput.value;
    const message = messageInput.value.trim();

    // 1. Validación Nombre: Solo letras, mínimo 3 caracteres y al menos 2 palabras
    const nameRegex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
    const nameHint = document.getElementById('name_hint');
    const words = name.split(/\s+/).filter(w => w.length > 0);
    
    if (!name || !nameRegex.test(name) || name.length < 3 || words.length < 2) {
      nameHint.style.display = 'block';
      nameInput.style.borderColor = '#dc2626';
      nameInput.focus();
      return;
    } else {

      nameHint.style.display = 'none';
      nameInput.style.borderColor = '#e5e7eb';
    }




    // 2. Validación Teléfono: DEBE empezar con 9 y tener EXACTAMENTE 9 dígitos
    const phoneRegex = /^9[0-9]{8}$/;
    const phoneHint = document.getElementById('phone_hint');
    
    if (!phoneRegex.test(phone)) {
      phoneHint.style.display = 'block';
      phoneInput.style.borderColor = '#dc2626';
      phoneInput.focus();
      return;
    } else {

      phoneHint.style.display = 'none';
      phoneInput.style.borderColor = '#e5e7eb';
    }

    // 3. Validación Zona
    const zoneHint = document.getElementById('zone_hint');
    if (!zone) {
      zoneHint.style.display = 'block';
      zoneInput.style.borderColor = '#dc2626';
      zoneInput.focus();
      return;
    } else {

      zoneHint.style.display = 'none';
      zoneInput.style.borderColor = '#e5e7eb';
    }

    const inquiry = {
      id: 'inq_' + Date.now(),
      name: name,
      phone: phone,
      zone: zone,
      message: message,
      date: new Date().toLocaleString()
    };

    let inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    inquiries.unshift(inquiry);
    localStorage.setItem('inquiries', JSON.stringify(inquiries));

    closeModal();
    
    // Limpiar campos
    nameInput.value = '';
    phoneInput.value = '';
    messageInput.value = '';
    zoneInput.selectedIndex = 0;

    // 

    // Mostrar mensaje rápido
    const toast = document.getElementById('toast');
    if (toast) {
      toast.classList.add('show');
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);
    }
  }


  // Validación en tiempo real para el teléfono y nombre
  document.addEventListener('DOMContentLoaded', () => {
    const phoneInput = document.getElementById('consult_phone');
    const nameInput = document.getElementById('consult_name');

    if (nameInput) {
      nameInput.addEventListener('input', (e) => {
        const val = e.target.value;
        const nameErr = document.getElementById('name_error');
        const nameHint = document.getElementById('name_hint');
        const words = val.trim().split(/\s+/).filter(w => w.length > 0);
        const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]*$/;
        
        // Mostrar error si tiene números/símbolos O si solo hay una palabra
        if (!regex.test(val) || (val.length > 0 && words.length < 2)) {
          nameHint.style.display = val.length > 0 ? 'block' : 'none';
          nameInput.style.borderColor = '#dc2626';
        } else {
          nameHint.style.display = 'none';
          nameInput.style.borderColor = '#e5e7eb';
        }

      });
    }


    if (phoneInput) {
      phoneInput.addEventListener('input', (e) => {
        const val = e.target.value;
        const phoneErr = document.getElementById('phone_error');
        const phoneHint = document.getElementById('phone_hint');
        const regex = /^9[0-9]{8}$/;
        
        if (val.length > 0 && (val[0] !== '9' || val.length !== 9 || isNaN(val))) {
          phoneHint.style.display = 'block';
          phoneInput.style.borderColor = '#dc2626';
        } else {
          phoneHint.style.display = 'none';
          phoneInput.style.borderColor = '#e5e7eb';
        }

      });
    }

    const zoneInput = document.getElementById('consult_zone');
    if (zoneInput) {
      zoneInput.addEventListener('change', () => {
        const zoneHint = document.getElementById('zone_hint');
        if (!zoneInput.value) {
          zoneHint.style.display = 'block';
          zoneInput.style.borderColor = '#dc2626';
        } else {
          zoneHint.style.display = 'none';
          zoneInput.style.borderColor = '#e5e7eb';
        }
      });
    }
    renderPublicCatalogue();
  });

  /* LÓGICA VISTA DETALLE PROYECTO */
  async function openProjectDetail(id) {
    const overlay = document.getElementById('project-detail-overlay');
    const body = document.getElementById('project-detail-body');
    
    overlay.classList.add('open');
    body.innerHTML = '<div style="padding:100px; text-align:center;">Cargando detalles...</div>';
    
    try {
      const resp = await fetch(`/api/v1/web/projects/${id}`);
      const json = await resp.json();
      const p = json.data;
      
      // Galería con miniaturas
      let mainImg = p.images.length > 0 ? p.images[0].url : 'https://via.placeholder.com/800x400?text=Sin+Imagen';
      let thumbsHtml = p.images.map(img => `
        <img src="${img.url}" onclick="document.getElementById('project-main-view').src='${img.url}'" 
             style="width:80px; height:60px; object-fit:cover; border-radius:8px; cursor:pointer; border:2px solid transparent;" 
             onmouseover="this.style.borderColor='var(--green)'" onmouseout="this.style.borderColor='transparent'">
      `).join('');
      
      // Determinar cómo mostrar los lotes (agrupados por manzana o todos juntos)
      let lotsToRender = p.lots || [];
      let blocksHtml = '';

      if (lotsToRender.length > 0) {
        blocksHtml = `
          <div class="lots-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 25px;">
            ${lotsToRender.map(l => {
              const lotImg = l.images.length > 0 ? l.images[0].url : 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=500&auto=format&fit=crop';
              return `
              <div class="lot-card" onclick="openLotDetail(${JSON.stringify(l).replace(/"/g, '&quot;')})" style="padding:0; border-radius:20px; overflow:hidden; border:1px solid #eee; background:white; box-shadow:0 4px 15px rgba(0,0,0,0.03);">
                <div style="height:160px; position:relative; overflow:hidden;">
                   <img src="${lotImg}" style="width:100%; height:100%; object-fit:cover; transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                   <span class="lot-badge ${l.status_code.toLowerCase()}" style="position:absolute; top:12px; left:12px; margin:0; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding:5px 12px; font-size:11px;">${l.status}</span>
                </div>
                <div style="padding:20px;">
                   <div class="lot-name" style="font-family:'Playfair Display', serif; font-size:20px; margin-bottom:8px;">Lote ${l.name}</div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                       <div style="font-size:13px; color:var(--gray); font-weight:600;">📐 ${l.area} m²</div>
                    </div>
                   <button class="btn-detail" style="width:100%; background:var(--green); color:white; border:none; padding:10px; border-radius:10px; font-size:13px; font-weight:700;">Ver Ficha Técnica</button>
                </div>
              </div>
            `}).join('')}
          </div>
        `;
      } else {
        blocksHtml = '<div style="padding:40px; text-align:center; color:var(--gray); background:#f8fafc; border-radius:16px;">Aún no hay lotes registrados en este proyecto.</div>';
      }


      body.innerHTML = `
        <div class="project-gallery" style="height:auto; background:#f8fafc;">
          <div style="position:relative; height:450px;">
            <img id="project-main-view" src="${mainImg}" style="width:100%; height:100%; object-fit:cover;">
            <button onclick="closeProjectDetail()" style="position:absolute; top:20px; right:20px; background:rgba(0,0,0,0.6); color:white; border:none; width:45px; height:45px; border-radius:50%; cursor:pointer; font-size:24px; display:flex; align-items:center; justify-content:center; z-index:10;">✕</button>
          </div>
        </div>

        <div class="project-info-box">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:30px;">
            <div>
              <div style="color:var(--green); font-weight:800; font-size:13px; text-transform:uppercase; margin-bottom:5px;">${p.project_type.name} en ${p.location}</div>
              <h2 style="font-family:'Playfair Display', serif; font-size:48px; color:var(--dark); margin:0; line-height:1.1;">${p.name}</h2>
            </div>
            <div style="background:var(--green); color:white; padding:15px 25px; border-radius:16px; text-align:center;">
              <div style="font-size:11px; font-weight:700; opacity:0.9; text-transform:uppercase;">Disponibilidad</div>
              <div style="font-size:28px; font-weight:900;">${p.free_lots_count}</div>
              <div style="font-size:11px; font-weight:700;">LOTES LIBRES</div>
            </div>
          </div>
          

          <div id="lots-catalog" style="margin-top:50px;">

            <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:30px;">
              <div>
                <h3 style="font-family:'Playfair Display', serif; font-size:36px; color:var(--dark); margin:0;">📦 Catálogo de Lotes</h3>
                <p style="color:var(--gray); margin-top:5px;">Explora los terrenos disponibles y selecciona el tuyo.</p>
              </div>
            </div>
            ${blocksHtml}
          </div>
          
          <div style="margin-top:60px; padding:50px; background:linear-gradient(135deg, #2d6a2d 0%, #1a4a1a 100%); border-radius:30px; text-align:center; color:white; box-shadow:0 20px 40px rgba(45,106,45,0.2);">
             <h4 style="font-family:'Playfair Display', serif; font-size:32px; margin-bottom:10px;">¿Quieres asegurar tu inversión?</h4>
             <p style="opacity:0.9; margin-bottom:30px; font-size:18px;">Nuestros asesores te ayudarán a elegir el lote con mejor ubicación.</p>
             <button class="btn-cta" onclick="openModal('${p.name}')" style="background:var(--gold); color:white; padding:18px 50px; font-size:18px; border:none; box-shadow:0 10px 20px rgba(0,0,0,0.2);">Solicitar Información Ahora</button>
          </div>
        </div>
      `;
    } catch (e) {
      console.error(e);
      body.innerHTML = '<div style="padding:100px; text-align:center; color:red;">Error al conectar con la API de lotes.</div>';
    }
  }


  function closeProjectDetail() {
    document.getElementById('project-detail-overlay').classList.remove('open');
  }

  function openLotDetail(lot) {
    const overlay = document.getElementById('lot-detail-overlay');
    const body = document.getElementById('lot-detail-body');
    
    overlay.classList.add('open');
    document.getElementById('lot-detail-title').innerText = `Lote ${lot.name}`;
    
    // El stock se maneja dinámicamente en el visor, pero evitamos referencias a projectData si no existe
    const freeCountSpan = document.getElementById('stockBadge');
    if (freeCountSpan && window.projectData) {
       const freeCount = projectData.lots.filter(l => l.status && l.status.code && l.status.code.toLowerCase() === 'libre').length;
       freeCountSpan.innerText = `Stock: ${freeCount} disponibles`;
    }
    
    let imagesHtml = lot.images && lot.images.length > 0 
      ? lot.images.map(img => `<img src="${img.url}" style="width:100%; border-radius:8px; margin-bottom:10px;">`).join('')
      : '<div style="padding:40px; background:#f1f5f9; text-align:center; border-radius:8px; color:var(--gray);">Sin fotos disponibles</div>';
      
    body.innerHTML = `
      <div class="lot-gallery">${imagesHtml}</div>
      <div style="display:grid; grid-template-columns:1fr; gap:15px; margin-top:20px;">
        <div style="background:#f8fafc; padding:15px; border-radius:12px; text-align:center;">
          <div style="font-size:12px; color:var(--gray);">Área Total</div>
          <div style="font-size:20px; font-weight:700;">${lot.area} m²</div>
        </div>
      </div>
      <div style="margin-top:20px; padding:15px; border-radius:12px; background:${lot.status_code === 'LIBRE' ? '#dcfce7' : '#fee2e2'}; text-align:center; font-weight:700;">
        Estado: ${lot.status}
      </div>
    `;
    
    document.getElementById('lot-wa-btn').href = `https://wa.me/51919451715?text=Hola, estoy interesado en el Lote ${lot.name} de ${lot.area}m2.`;
  }

  function closeLotDetail() {
    document.getElementById('lot-detail-overlay').classList.remove('open');
  }

</script>


<!-- MODAL DETALLE PROYECTO -->
<div id="project-detail-overlay" class="modal-overlay" onclick="if(event.target===this) closeProjectDetail()">
  <div class="modal modal-project" id="project-detail-modal">
    <div class="modal-project-content" id="project-detail-body">
      <!-- Contenido dinámico del proyecto -->
    </div>
  </div>
</div>

<!-- MODAL DETALLE LOTE -->
<div id="lot-detail-overlay" class="modal-overlay" style="z-index: 1001;" onclick="if(event.target===this) closeLotDetail()">
  <div class="modal modal-lot" id="lot-detail-modal">
    <div class="modal-header">
      <h3 id="lot-detail-title">Detalle del Lote</h3>
    </div>
    <div class="modal-body" id="lot-detail-body">
      <!-- Contenido dinámico del lote -->
    </div>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeLotDetail()">Cerrar</button>
      <button class="btn-cancel editable" id="text_btn_close">{{ SiteSetting::get('text_btn_close', 'Cerrar') }}</button>
      <a id="lot-wa-btn" href="#" target="_blank" class="btn-cta editable" id="text_btn_wa" style="flex:1; text-align:center; text-decoration:none;">{{ SiteSetting::get('text_btn_wa', 'Consultar por WhatsApp') }}</a>
    </div>
  </div>
</div>

<!-- INPUTS PARA CARGA DE IMÁGENES (EDITOR) -->
<input type="file" id="input_logo" style="display:none" accept="image/*">
<input type="file" id="input_bg" style="display:none" accept="image/*">

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const isEditMode = new URLSearchParams(window.location.search).get('edit') === 'true';
    if (isEditMode) {
      document.body.classList.add('edit-mode');
      const notice = document.createElement('div');
      notice.innerHTML = '🛠️ MODO EDICIÓN ACTIVO - Clic en textos para editar. Clic en logo o fondo del hero para cambiar imagen.';
      notice.style = 'position:fixed; top:0; left:0; right:0; background:#c8962a; color:white; padding:8px; text-align:center; font-size:12px; font-weight:bold; z-index:9999; pointer-events:none;';
      document.body.appendChild(notice);
      
      initVisualEditor();
    }
  });

  function initVisualEditor() {
    // Edición de textos
    document.querySelectorAll('.editable').forEach(el => {
      el.contentEditable = "true";
      el.addEventListener('blur', () => {
        saveToServer(el.id, el.innerText);
      });
      el.addEventListener('click', (e) => {
        if(el.tagName === 'A' || el.tagName === 'BUTTON') e.preventDefault();
      });
    });

    // Carga de Logo
    const logoCont = document.getElementById('main_logo_container');
    if(logoCont) {
      logoCont.addEventListener('click', () => {
        document.getElementById('input_logo').click();
      });
    }

    document.getElementById('input_logo').addEventListener('change', function(e) {
      handleImage(e, 'site_logo_url');
    });

    // Carga de Fondo Hero
    const heroBg = document.getElementById('hero_bg');
    if(heroBg) {
      heroBg.addEventListener('click', () => {
        document.getElementById('input_bg').click();
      });
    }

    document.getElementById('input_bg').addEventListener('change', function(e) {
      handleImage(e, 'home_hero_bg');
    });

    // Carga de WhatsApp Icon
    const waIcon = document.getElementById('wa_float_icon');
    if(waIcon) {
      waIcon.addEventListener('click', (e) => {
        e.preventDefault();
        document.getElementById('upload-wa').click();
      });
    }

    document.getElementById('upload-wa').addEventListener('change', function(e) {
      handleImage(e, 'wa_icon_url');
    });

    // Carga de Iconos Why
    ['1','2','3','4'].forEach(num => {
      const icon = document.getElementById(`why_icon_${num}`);
      if(icon) {
        icon.addEventListener('click', () => {
          document.getElementById(`upload-why${num}`).click();
        });
      }
      const input = document.getElementById(`upload-why${num}`);
      if(input) {
        input.addEventListener('change', function(e) {
          handleImage(e, `why_icon_${num}`);
        });
      }
    });

    // Carga de Iconos Contact
    ['1','2','3'].forEach(num => {
      const icon = document.getElementById(`contact_icon_${num}`);
      if(icon) {
        icon.addEventListener('click', () => {
          document.getElementById(`upload-contact${num}`).click();
        });
      }
      const input = document.getElementById(`upload-contact${num}`);
      if(input) {
        input.addEventListener('change', function(e) {
          handleImage(e, `contact_icon_${num}`);
        });
      }
    });
  }

  function handleImage(event, key) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const base64 = e.target.result;
        saveToServer(key, base64);
        if (key === 'site_logo_url') location.reload();
        else if (key === 'home_hero_bg') {
          document.getElementById('hero_bg').style.backgroundImage = `url('${base64}')`;
        } else if (key.startsWith('why_icon_') || key.startsWith('contact_icon_')) {
          const el = document.getElementById(key);
          if(el) {
            el.innerHTML = `<img src="${base64}" style="width:100%; height:100%; object-fit:contain; border-radius:50%;">`;
          }
        }
      };
      reader.readAsDataURL(file);
    }
  }

  function saveToServer(key, value) {
    if (!key) return;
    fetch('{{ route("admin.settings.saveAjax") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ key, value })
    })
    .then(r => r.json())
    .then(data => {
      console.log('Guardado:', key);
      const el = document.getElementById(key);
      if (el) {
        el.style.transition = 'color 0.5s';
        el.style.color = '#2d6a2d';
        setTimeout(() => el.style.color = '', 1000);
      }
    });
  }
</script>
</body>
</html>