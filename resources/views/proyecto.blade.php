@php use App\Models\SiteSetting; @endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $project->name }} - Lotes en Remate</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
  
  nav { display: flex; gap: 32px; align-items: center; }
  nav a { text-decoration: none; color: var(--dark); font-weight: 500; font-size: 14px; position: relative; transition: color .2s; }
  nav a:hover { color: var(--green); }
  
  .btn-cta { background: var(--green); color: white; border: none; padding: 10px 22px; border-radius: 6px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .2s, transform .15s; text-decoration: none; }
  .btn-cta:hover { background: var(--green-light); transform: translateY(-1px); }
  .btn-outline { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.6); padding: 11px 24px; border-radius: 6px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: border-color .2s, background .2s; text-decoration: none; }

  body { background-color: #f6f6f6; color: #111; font-family: 'DM Sans', sans-serif; margin: 0; }

  .ecommerce-container { max-width: 1200px; margin: 20px auto 40px; padding: 0 15px; }
  .product-wrapper { display: grid; grid-template-columns: 1fr 480px; gap: 20px; background: #fff; border-radius: 8px; padding: 20px; }

  /* Breadcrumbs */
  .temu-breadcrumb { font-size: 12px; color: #666; margin-bottom: 15px; display: flex; gap: 5px; align-items: center; }
  .temu-breadcrumb a { color: #666; text-decoration: none; }
  .temu-breadcrumb span { color: #ccc; }

  /* Galería Estilo Temu Exacto */
  .gallery-layout { display: flex; gap: 10px; height: 500px; }
  
  .thumbnails-sidebar { 
    display: flex; 
    flex-direction: column; 
    gap: 8px; 
    width: 60px; 
    overflow-y: auto; 
    scrollbar-width: none; 
  }
  .thumbnails-sidebar::-webkit-scrollbar { display: none; }
  
  .thumb-item { 
    width: 60px; 
    height: 60px; 
    border-radius: 4px; 
    overflow: hidden; 
    border: 1px solid #ddd; 
    cursor: pointer; 
    flex-shrink: 0; 
    background: #fff; 
    position: relative; 
  }
  .thumb-item.active { border: 2px solid #333; }
  .thumb-item img, .thumb-item video { width: 100%; height: 100%; object-fit: cover; }

  .main-visual-container { 
    flex: 1; 
    background: #f8f8f8; 
    border-radius: 4px; 
    overflow: hidden; 
    position: relative; 
  }
  .main-visual-inner { width: 100%; height: 100%; cursor: zoom-in; }
  .main-visual-inner img, .main-visual-inner video { width: 100%; height: 100%; object-fit: contain; }

  /* Info Derecha */
  .product-info { padding-left: 10px; }
  .project-title { font-size: 18px; font-weight: 500; color: #222; line-height: 1.4; margin-bottom: 10px; }
  
  .vendor-info { font-size: 13px; color: #666; margin-bottom: 12px; display: flex; align-items: center; gap: 5px; }
  
  .stats-row { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; font-size: 13px; }
  .best-seller { color: #16a34a; font-weight: 700; display: flex; align-items: center; gap: 4px; }
  .sales-count { color: #666; }
  .rating-box { margin-left: auto; display: flex; align-items: center; gap: 4px; font-weight: 700; }

  .price-section { margin-bottom: 20px; }
  .price-row { display: flex; align-items: center; gap: 8px; }
  .price-currency { font-size: 16px; font-weight: 700; margin-top: 5px; }
  .price-value { font-size: 32px; font-weight: 700; color: #111; }
  .price-old { color: #999; text-decoration: line-through; font-size: 14px; }
  .discount-badge { border: 1px solid #fa6400; color: #fa6400; font-size: 11px; font-weight: 700; padding: 1px 6px; border-radius: 2px; }
  .urgency-badge { background: #fff5ed; color: #fa6400; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 2px; border: 1px solid #ffd8bf; }

  .trust-banner { background: #fff8f5; border-radius: 4px; padding: 10px; margin-bottom: 20px; font-size: 13px; display: flex; align-items: center; gap: 15px; }
  .trust-item { display: flex; align-items: center; gap: 5px; color: #111; font-weight: 500; }
  .trust-item svg { color: #16a34a; }

  .selector-label { font-size: 14px; font-weight: 700; color: #222; margin-bottom: 10px; display: block; }
  .variant-grid { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 25px; }
  .variant-card { 
    width: 65px; 
    border: 1px solid #ddd; 
    border-radius: 4px; 
    padding: 2px; 
    cursor: pointer; 
    transition: all 0.2s; 
    background: #fff;
  }
  .variant-card.selected { border: 2px solid #333; }
  .variant-card img { width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 2px; }
  .variant-card .v-num { font-size: 10px; text-align: center; color: #666; margin-top: 2px; overflow: hidden; white-space: nowrap; }

  .btn-temu { 
    background: #fa6400; 
    color: white; 
    text-decoration: none; 
    padding: 15px; 
    border-radius: 50px; 
    font-weight: 700; 
    font-size: 18px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 10px; 
    width: 100%;
    box-sizing: border-box;
  }

  .tech-specs-temu { margin: 25px 0; }
  .tech-specs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .tech-card-premium { 
    background: #fff; 
    border-radius: 12px; 
    padding: 12px; 
    display: flex; 
    align-items: center; 
    gap: 12px; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
    border: 1px solid #f1f5f9;
  }
  .tech-icon-box { 
    width: 40px; 
    height: 40px; 
    border-radius: 10px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    flex-shrink: 0;
    color: white;
  }
  .tech-info-box { display: flex; flex-direction: column; }
  .tech-label-p { font-size: 9px; color: #8e8e8e; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
  .tech-value-p { font-size: 14px; color: #111; font-weight: 800; }

  .variant-grid { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 25px; }
  .variant-card { 
    width: 48px; 
    border: 1px solid #ddd; 
    border-radius: 6px; 
    padding: 2px; 
    cursor: pointer; 
    transition: all 0.2s; 
    background: #fff;
  }
  .variant-card.selected { border: 2px solid #333; }
  .variant-card img { width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 4px; }

  .main-visual-inner { 
    width: 100%; 
    height: 100%; 
    background: #fff; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    cursor: zoom-in; 
    overflow: hidden;
    position: relative;
    border-radius: 12px;
  }
  .main-visual-inner img { 
    width: 100%; 
    height: 100%; 
    object-fit: cover; 
    transition: transform 0.5s ease;
  }
  .main-visual-inner:hover img { transform: scale(1.2); }

  .btn-wa-temu { 
    background: #25d366; 
    color: white; 
    text-decoration: none; 
    padding: 22px; 
    border-radius: 50px; 
    font-weight: 900; 
    font-size: 20px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 12px; 
    width: 100%;
    box-sizing: border-box;
    margin-top: 20px;
    box-shadow: 0 10px 25px rgba(37,211,102,0.3);
    text-transform: uppercase;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    animation: pulse-wa 2s infinite;
  }
  .btn-wa-temu:hover { background: #1eb956; transform: scale(1.02); box-shadow: 0 15px 35px rgba(37,211,102,0.4); }

  @keyframes pulse-wa {
    0% { box-shadow: 0 0 0 0 rgba(37,211,102,0.4); }
    70% { box-shadow: 0 0 0 15px rgba(37,211,102,0); }
    100% { box-shadow: 0 0 0 0 rgba(37,211,102,0); }
  }

  nav { 
    display: flex; 
    align-items: center; 
    padding: 10px 0; 
    background: #fff; 
  }

  .back-btn { 
    background: #25d366; 
    padding: 8px 24px; 
    border-radius: 50px; 
    color: white; 
    font-weight: 800; 
    font-size: 13px; 
    text-decoration: none; 
    display: inline-flex; 
    align-items: center; 
    gap: 8px; 
    border: none;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-transform: uppercase;
    box-shadow: 0 4px 12px rgba(37,211,102,0.2);
    margin-left: 20px;
    margin-top: 20px;
  }
  .back-btn:hover { 
    background: #1eb956; 
    transform: scale(1.05); 
    box-shadow: 0 6px 20px rgba(37,211,102,0.3);
  }

  @media (max-width: 900px) {
    .product-wrapper { grid-template-columns: 1fr; }
    .gallery-layout { height: 400px; }
  }
</style>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <span><span class="icon">📞</span> <span id="top_phone">{{ SiteSetting::get('top_phone', '+51 919 451 715') }}</span></span>
  <span><span class="icon">📍</span> <span id="top_address">{{ SiteSetting::get('top_address', 'Jr. Guido 509 Oficina 201 "Frente al Colegio Andino"') }}</span></span>
</div>

<!-- HEADER CORPORATIVO -->
<header>
    <div class="logo-wrap">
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
      <div class="brand">{{ SiteSetting::get('site_name', 'Lotes en remate.pe') }}</div>
      <div class="tagline">{{ SiteSetting::get('logo_tagline', 'Somos parte de Tus Sueños') }}</div>
    </div>
  <nav>
    <a href="/">Catálogo</a>
    <a href="/#nosotros">Nosotros</a>
    <a href="/#contacto">Contacto</a>
    <a href="/ingreso" class="btn-outline" style="color: var(--green); border-color: var(--green); padding: 8px 20px;">Ingresar</a>
  </nav>
  <a href="/#contacto" class="btn-cta">Consultar Ahora</a>
</header>

<header style="text-align: center; padding: 40px 20px 10px; background: #fff;">
  <h1 style="color: #2d6a2d; font-family: 'Playfair Display', serif; font-size: 48px; font-weight: 900; margin: 0; line-height: 1.1; letter-spacing: -1px;">
    {{ $project->name }}
  </h1>
  <div style="width: 80px; height: 4px; background: #2d6a2d; margin: 15px auto; border-radius: 2px;"></div>
</header>

<div class="ecommerce-container">
  <div class="temu-breadcrumb">
    <a href="/">Inicio</a> <span>></span>
    <a href="/">Lotes</a> <span>></span>
    <a href="/">{{ $project->location }}</a> <span>></span>
    {{ $project->name }}
  </div>

  <div class="product-wrapper">
    <!-- Columna Izquierda: Galería -->
    <div class="gallery-column">
      <div class="gallery-layout">
        <div class="thumbnails-sidebar" id="thumbnailsSidebar">
          <!-- JS -->
        </div>
        <div class="main-visual-container">
          <div class="main-visual-inner" id="mainVisualBox" onclick="openFullscreenVisual()">
            <img id="mainDisplayImg" src="">
            <video id="mainDisplayVideo" controls style="display:none; width:100%; height:100%; object-fit:contain;"></video>
          </div>
        </div>
      </div>
      <!-- Enlace a ubicación (Google Maps) -->
      <div style="margin-top: 16px; display: flex; justify-content: center;">
        <div onclick="window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('{{ $project->location }}'), '_blank')" 
             style="display:inline-flex; align-items:center; gap:8px; color:var(--green); font-size:14px; font-weight:700; cursor:pointer; background: var(--green-pale); padding: 10px 24px; border-radius: 50px; transition: all 0.2s; box-shadow: 0 4px 10px rgba(45, 106, 45, 0.1);"
             onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          Ver en Mapa: {{ $project->location }}
        </div>
      </div>
    </div>

    <!-- Columna Derecha: Información -->
    <div class="product-info">
      <h2 class="project-title">
        {{ $project->name }} {{ $project->subtitle_suffix }}
      </h2>

      <div class="vendor-info">
        Vendido por <strong>Lotes en Remate</strong>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 18 15 12 9 6"></polyline></svg>
      </div>

      <div class="stats-row">
        @if($project->badge_top)
        <div class="best-seller">
           <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
           {{ $project->badge_top }}
        </div>
        @endif
        @if($project->interested_count_text)
        <div class="sales-count">{{ $project->interested_count_text }}</div>
        @endif
      </div>


      <div class="trust-banner">
        @if($project->benefit_1)
        <div class="trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          {{ $project->benefit_1 }}
        </div>
        @endif
        @if($project->benefit_2)
        <div class="trust-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          {{ $project->benefit_2 }}
        </div>
        @endif
      </div>

      <!-- Selector de Unidad oculto por solicitud -->

      <div class="tech-specs-temu">
        <div class="tech-specs-grid">
          <!-- Tipo Proyecto -->
          <div class="tech-card-premium">
            <div class="tech-icon-box" style="background: #f1f5f9; color: #64748b;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
            </div>
            <div class="tech-info-box">
              <span class="tech-label-p">Tipo de Proyecto</span>
              <span class="tech-value-p">{{ $project->projectType?->name ?? 'Lotes' }}</span>
            </div>
          </div>
          <!-- Tipo Lote -->
          <div class="tech-card-premium">
            <div class="tech-icon-box" style="background: #f8fafc; color: #94a3b8;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><path d="M12 8v8M8 12h8"></path></svg>
            </div>
            <div class="tech-info-box">
              <span class="tech-label-p">Tipo de Lote</span>
              <span class="tech-value-p">Normal</span>
            </div>
          </div>
          <!-- Estado -->
          <div class="tech-card-premium">
            <div class="tech-icon-box" style="background: #0d9488;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            </div>
            <div class="tech-info-box">
              <span class="tech-label-p">Estado</span>
              <span class="tech-value-p">{{ $project->project_status ?? 'Venta activa' }}</span>
            </div>
          </div>
          <!-- Estado Legal -->
          <div class="tech-card-premium">
            <div class="tech-icon-box" style="background: #64748b;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
            </div>
            <div class="tech-info-box">
              <span class="tech-label-p">Estado Legal</span>
              <span class="tech-value-p">{{ $project->legal_status ?? 'Habilitado' }}</span>
            </div>
          </div>
          <!-- Entrega -->
          <div class="tech-card-premium">
            <div class="tech-icon-box" style="background: #f59e0b;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <div class="tech-info-box">
              <span class="tech-label-p">Entrega</span>
              <span class="tech-value-p">{{ $project->delivery_date ? \Carbon\Carbon::parse($project->delivery_date)->format('d/m/Y') : '12/12/2026' }}</span>
            </div>
          </div>
          <!-- Totales -->
          <div class="tech-card-premium">
            <div class="tech-icon-box" style="background: #16a34a;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </div>
            <div class="tech-info-box">
              <span class="tech-label-p">Totales</span>
              <span class="tech-value-p">{{ $project->total_units ?: $project->lots?->count() }}</span>
            </div>
          </div>
          <!-- Disponibles -->
          <div class="tech-card-premium" style="grid-column: span 2; background: #f0fdf4; border-color: #bbf7d0;">
            <div class="tech-icon-box" style="background: #22c55e;">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <div class="tech-info-box">
              <span class="tech-label-p">Unidades Disponibles</span>
              <span class="tech-value-p" style="color: #16a34a;">{{ $project->lots->where('status.code', 'LIBRE')->count() }}</span>
            </div>
          </div>
        </div>
      </div>

      <a href="#" id="mainWhatsappBtn" target="_blank" class="btn-wa-temu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        CONSULTAR CON UN ASESOR
      </a>
    </div>
  </div>
</div>

</div>

<div class="ecommerce-container">
  <!-- Sección Sobre el Proyecto oculta por solicitud -->

  <!-- Sección: Proyectos Similares -->
  @if($allProjects->count() > 1)
  <div class="similar-projects" style="margin-top: 60px;">
    <h2 style="font-family:'Playfair Display', serif; font-size:36px; margin-bottom:30px; text-align: center; color: var(--dark);">PROYECTOS SIMILARES</h2>
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:16px;" id="similarGrid">
      @foreach($allProjects->where('id', '!=', $project->id)->take(4) as $p)
        @php
            $pCover = $p->assets->where('kind', 'image')->first();
            $pCoverUrl = $pCover ? route('api.v1.web.projects.assets.show', [$p->id, $pCover->id]) : 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=1000&auto=format&fit=crop';
            $pFreeLots = $p->lots?->where('status.code', 'LIBRE')->count() ?? 0;
            $pSoldPercentage = ($p->lots?->count() ?? 0) > 0 ? round(($p->lots->where('status.code', '!=', 'LIBRE')->count() / $p->lots->count()) * 100) : 0;
        @endphp
        <div class="temu-card" onclick="window.location.href='/proyecto/{{ $p->id }}'" style="background:white; border-radius:12px; overflow:hidden; display:flex; flex-direction:column; cursor:pointer; transition:all 0.2s; box-shadow:0 2px 8px rgba(0,0,0,0.06); position:relative; border:1px solid #f1f5f9;">
          <div style="aspect-ratio:1/1; position:relative; overflow:hidden; background:#f8fafc;">
            <img src="{{ $pCoverUrl }}" style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            @if($pFreeLots > 0)
              <div style="position:absolute; bottom:8px; left:8px; background:rgba(255,255,255,0.9); padding:2px 8px; border-radius:4px; font-size:10px; font-weight:800; color:#fb923c; box-shadow:0 2px 4px rgba(0,0,0,0.1);">🔥 {{ $pFreeLots }} Disponibles</div>
            @else
              <div style="position:absolute; top:8px; right:8px; background:#000; color:white; padding:2px 8px; border-radius:4px; font-size:10px; font-weight:800;">AGOTADO</div>
            @endif
          </div>
          <div style="padding:12px; flex:1; display:flex; flex-direction:column; gap:6px;">
            <div onclick="event.stopPropagation(); window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('{{ $p->location }}'), '_blank')" 
                 style="display:flex; align-items:center; gap:4px; color:var(--green); font-size:12px; font-weight:700; cursor:pointer; hover:text-decoration:underline;">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              {{ $p->location }}
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @endif

  <style>
    @media (max-width: 600px) {
      #similarGrid {
        grid-template-columns: 1fr 1fr !important;
        gap: 10px !important;
      }
    }
  </style>
</div>

<!-- Lógica de Datos Dinámicos -->
<script>
  const projectData = {
    name: "{{ $project->name }}",
    location: "{{ $project->location }}",
    basePrice: "{{ $project->lots->min('price') }}",
    assets: @json($project->assets),
    lots: @json($project->lots->load(['status', 'assets'])),
    projectId: {{ $project->id }}
  };

  let selectedLotId = null;
  let currentVisualIndex = 0;
  let currentVisuals = [];

  function initEcommerce() {
    renderLots();
    selectLot(null); // Empezar con el proyecto general
  }

  function renderLots() {
    // Selector oculto por diseño
  }

  function getProjectCover() {
    const img = projectData.assets.find(a => a.kind === 'image');
    return img ? `/api/v1/web/projects/${projectData.projectId}/assets/${img.id}` : 'https://via.placeholder.com/100x60';
  }

  function selectLot(lot) {
    document.querySelectorAll('.variant-card').forEach(el => el.classList.remove('selected'));
    if (lot) {
      const vEl = document.getElementById(`variant-${lot.id}`);
      if (vEl) vEl.classList.add('selected');
      currentVisuals = lot.assets && lot.assets.length > 0 ? lot.assets : projectData.assets;
    } else {
      const allEl = document.getElementById('variant-all');
      if (allEl) allEl.classList.add('selected');
      currentVisuals = projectData.assets;
    }

    renderThumbnails();
    changeMainVisual(0);
    updateWhatsAppLink(lot);
  }

  function renderThumbnails() {
    const sidebar = document.getElementById('thumbnailsSidebar');
    sidebar.innerHTML = '';
    
    currentVisuals.forEach((asset, idx) => {
      const isVideo = asset.kind === 'video' || (asset.mime_type && asset.mime_type.startsWith('video/'));
      const url = asset.url || `/api/v1/web/projects/${projectData.projectId}/assets/${asset.id}`;
      
      const thumb = document.createElement('div');
      thumb.className = `thumb-item ${idx === 0 ? 'active' : ''}`;
      thumb.onmouseenter = () => changeMainVisual(idx);
      thumb.onclick = () => changeMainVisual(idx);
      
      if (isVideo) {
        thumb.innerHTML = `
          <video src="${url}#t=0.1" muted></video>
          <div class="thumb-video-badge">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
          </div>
        `;
      } else {
        thumb.innerHTML = `<img src="${url}" alt="Thumb">`;
      }
      sidebar.appendChild(thumb);
    });

  }

  function changeMainVisual(idx) {
    const imgEl = document.getElementById('mainDisplayImg');
    const vidEl = document.getElementById('mainDisplayVideo');
    
    if (!currentVisuals || currentVisuals.length === 0) {
      vidEl.style.display = 'none';
      imgEl.style.display = 'block';
      imgEl.src = 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=1000&auto=format&fit=crop';
      return;
    }

    currentVisualIndex = idx;
    const asset = currentVisuals[idx];
    if (!asset) return;

    const url = asset.url || `/api/v1/web/projects/${projectData.projectId}/assets/${asset.id}`;

    // Highlight thumb
    document.querySelectorAll('.thumb-item').forEach((el, i) => {
      if (i === idx) el.classList.add('active');
      else el.classList.remove('active');
    });

    if (asset.kind === 'video' || (asset.mime_type && asset.mime_type.startsWith('video/'))) {
      imgEl.style.display = 'none';
      vidEl.style.display = 'block';
      vidEl.src = url;
      vidEl.play().catch(() => {});
    } else {
      vidEl.style.display = 'none';
      vidEl.pause();
      imgEl.style.display = 'block';
      imgEl.src = url;
    }
  }

  function updateWhatsAppLink(lot) {
    const name = lot ? `Lote ${lot.name}` : 'el Proyecto';
    const msg = `Hola! Vengo de la web y me interesa ${name} de ${projectData.name}. ¿Sigue disponible?`;
    document.getElementById('mainWhatsappBtn').href = `https://wa.me/1234567890?text=${encodeURIComponent(msg)}`;
  }

  function handleSepara() {
    alert('Redirigiendo a pasarela de pagos para reserva segura...');
  }

  function openFullscreenVisual() {
    const asset = currentVisuals[currentVisualIndex];
    const url = `/api/v1/web/projects/${projectData.projectId}/assets/${asset.id}`;
    if (asset.kind === 'video') {
      openAssetVideoViewer(url, asset.title || 'Video');
    } else {
      openAssetImageViewer(url, asset.title || 'Imagen');
    }
  }

  document.addEventListener('DOMContentLoaded', initEcommerce);
</script>

<!-- Visores Multimedia -->
<div id="videoPlayerModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.92); z-index:10000; align-items:center; justify-content:center; padding:20px;">
  <div style="position:relative; width:100%; max-width:1000px; max-height:90vh; display:flex; flex-direction:column; gap:16px;">
    <button onclick="closeVideoViewer()" style="position:absolute; top:-10px; right:-10px; background:#fff; border:none; border-radius:50%; width:38px; height:38px; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center; font-weight:700; color:#334155; box-shadow:0 10px 30px rgba(0,0,0,0.25); z-index:11000;">✕</button>
    <video id="videoPlayer" controls playsinline style="width:100%; max-height:80vh; border-radius:24px; background:#000;"></video>
    <div id="videoPlayerTitle" style="color:white; font-size:16px; font-weight:700; text-align:center;"></div>
  </div>
</div>

<div id="assetImageViewerModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.92); z-index:20000; align-items:center; justify-content:center; padding:20px; flex-direction:column;">
  <div style="position:relative; display:flex; flex-direction:column; align-items:center; gap:20px; max-width:95vw;">
    <button onclick="closeAssetImageViewer()" style="position:fixed; top:30px; right:30px; background:#fff; border:none; border-radius:50%; width:44px; height:44px; font-size:22px; cursor:pointer; display:flex; align-items:center; justify-content:center; font-weight:700; color:#1a1a1a; box-shadow:0 10px 30px rgba(0,0,0,0.5); z-index:20001;">✕</button>
    <img id="assetImageViewerImg" src="" style="max-width:100%; max-height:82vh; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,0.6); display:block;">
    <div id="assetImageViewerTitle" style="color:white; font-size:20px; font-weight:700; text-align:center; font-family:'Playfair Display', serif;"></div>
  </div>
</div>

<script>
  function openAssetVideoViewer(url, title) {
    const player = document.getElementById('videoPlayer');
    player.src = url;
    player.play().catch(() => {});
    document.getElementById('videoPlayerTitle').innerText = title;
    document.getElementById('videoPlayerModal').style.display = 'flex';
  }
  
  function closeVideoViewer() {
    const player = document.getElementById('videoPlayer');
    player.pause();
    player.src = "";
    document.getElementById('videoPlayerModal').style.display = 'none';
  }

  function openAssetImageViewer(url, title) {
    document.getElementById('assetImageViewerImg').src = url;
    document.getElementById('assetImageViewerTitle').innerText = title;
    document.getElementById('assetImageViewerModal').style.display = 'flex';
  }
  
  function closeAssetImageViewer() {
    document.getElementById('assetImageViewerModal').style.display = 'none';
  }
</script>

</body>
</html>
