<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Configuración General - Lotes en Remate</title>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--dark); display: flex; min-height: 100vh; }
  
  .sidebar { width: 260px; background: var(--white); border-right: 1px solid #eee; display: flex; flex-direction: column; padding: 24px; flex-shrink: 0; }
  .logo-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 40px; }
  .logo-icon { width: 36px; height: 36px; }
  .logo-text .brand { font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 900; color: var(--green); }
  
  .nav-menu { display: flex; flex-direction: column; gap: 8px; flex: 1; }
  .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: var(--gray); text-decoration: none; border-radius: 8px; font-weight: 500; transition: all .2s; }
  .nav-item:hover, .nav-item.active { background: var(--green-pale); color: var(--green); }
  .nav-item.active { font-weight: 600; }
  
  .main-content { flex: 1; padding: 40px; overflow-y: auto; }
  .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
  h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--dark); }
  
  .settings-card { background: var(--white); border-radius: 20px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #eee; margin-bottom: 30px; }
  .section-title { font-size: 14px; color: var(--green); margin-bottom: 24px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
  
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .form-group { margin-bottom: 20px; }
  .form-group.full { grid-column: span 2; }
  .form-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; color: var(--dark); }
  .form-group input, .form-group textarea { width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-group input:focus { border-color: var(--green); }
  
  .btn-save { background: var(--green); color: white; border: none; padding: 14px 30px; border-radius: 50px; font-family: 'DM Sans', sans-serif; font-weight: 700; font-size: 15px; cursor: pointer; transition: all .2s; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 10px 20px rgba(45,106,45,0.2); }
  .btn-save:hover { background: var(--green-light); transform: translateY(-2px); box-shadow: 0 15px 25px rgba(45,106,45,0.3); }

  .alert { background: #f0fdf4; border: 1px solid #86efac; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; }
</style>
</head>
<body>

<div class="sidebar">
  <div class="logo-wrap">
    <svg class="logo-icon" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect width="52" height="52" rx="8" fill="#2d6a2d"/>
      <path d="M10 38 L10 22 L26 10 L42 22 L42 38 Z" fill="none" stroke="#7fca7f" stroke-width="2.5" stroke-linejoin="round"/>
    </svg>
    <div class="logo-text">
      <div class="brand">Lotes<span>enremate</span></div>
    </div>
  </div>
  <div class="nav-menu">
    <a href="/ejemplo" class="nav-item">📊 Dashboard</a>
    <a href="/admin/inventory" class="nav-item">🗺️ Inventario de Lotes</a>
    <a href="/admin/settings" class="nav-item active">⚙️ Configuración Web</a>
  </div>
</div>

<div class="main-content">
  <div class="header">
    <h1>Configuración Visual del Sitio</h1>
  </div>

  @if(session('success'))
    <div class="alert">✅ {{ session('success') }}</div>
  @endif

  <form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    
    <!-- Sección Identidad -->
    <div class="settings-card">
      <h3 class="section-title">🏢 Identidad Visual</h3>
      <div class="form-grid">
        <div class="form-group">
          <label>Nombre de la Marca (Ej: Lotes en remate)</label>
          <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Lotes en remate' }}" placeholder="Nombre que aparece en el logo">
        </div>
        <div class="form-group">
          <label>URL del Logo (Imagen .png o .svg)</label>
          <input type="text" name="site_logo_url" value="{{ $settings['site_logo_url'] ?? '' }}" placeholder="https://...">
        </div>
      </div>
    </div>

    <!-- Sección Home -->
    <div class="settings-card">
      <h3 class="section-title">🏠 Página de Inicio (Home)</h3>
      <div class="form-grid">
        <div class="form-group full">
          <label>Título Principal del Hero</label>
          <input type="text" name="home_hero_title" value="{{ $settings['home_hero_title'] ?? '' }}" placeholder="Ej: Encuentra el terreno de tus sueños">
        </div>
        <div class="form-group full">
          <label>Descripción del Hero</label>
          <textarea name="home_hero_desc" rows="3" placeholder="Descripción corta debajo del título">{{ $settings['home_hero_desc'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
          <label>Texto Botón Primario</label>
          <input type="text" name="home_hero_btn_1" value="{{ $settings['home_hero_btn_1'] ?? '' }}" placeholder="Ej: Ver Proyectos">
        </div>
        <div class="form-group">
          <label>URL Imagen de Fondo (Fondo Hero)</label>
          <input type="text" name="home_hero_bg" value="{{ $settings['home_hero_bg'] ?? '' }}" placeholder="https://...">
        </div>
      </div>
    </div>

    <!-- Sección Login -->
    <div class="settings-card">
      <h3 class="section-title">🔐 Página de Ingreso (Login)</h3>
      <div class="form-grid">
        <div class="form-group">
          <label>Título de Bienvenida</label>
          <input type="text" name="login_title" value="{{ $settings['login_title'] ?? '' }}" placeholder="Ej: Bienvenido de nuevo">
        </div>
        <div class="form-group">
          <label>Subtítulo de Bienvenida</label>
          <input type="text" name="login_subtitle" value="{{ $settings['login_subtitle'] ?? '' }}" placeholder="Ingresa tus datos...">
        </div>
        <div class="form-group">
          <label>Título sobre Imagen</label>
          <input type="text" name="login_img_title" value="{{ $settings['login_img_title'] ?? '' }}" placeholder="Invierte en tu futuro">
        </div>
        <div class="form-group">
          <label>Texto sobre Imagen</label>
          <input type="text" name="login_img_desc" value="{{ $settings['login_img_desc'] ?? '' }}" placeholder="Accede a tu panel...">
        </div>
        <div class="form-group full">
          <label>URL Imagen Lateral Login</label>
          <input type="text" name="login_bg_url" value="{{ $settings['login_bg_url'] ?? '' }}" placeholder="https://...">
        </div>
      </div>
    </div>

    <div style="text-align: right;">
      <button type="submit" class="btn-save">💾 Guardar Configuración Global</button>
    </div>
  </form>
</div>

</body>
</html>
