<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recuperar Contraseña - Lotes en Remate</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --green-pale: #e8f5e8;
    --gold: #c8962a;
    --dark: #1a1a1a;
    --gray: #6b7280;
    --light: #f9fafb;
    --white: #ffffff;
  }
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--dark); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
  
  .login-container { display: flex; width: 500px; max-width: 90%; background: var(--white); border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); overflow: hidden; }

  .login-form-wrapper { flex: 1; padding: 50px 40px; display: flex; flex-direction: column; justify-content: center; text-align: center; }
  .logo-wrap { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 30px; }
  .logo-icon { width: 40px; height: 40px; }
  .logo-text .brand { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 900; color: var(--green); }
  .logo-text .brand span { color: var(--gold); }
  
  body.edit-mode .editable:hover { outline: 2px dashed var(--green); cursor: text; }
  body.edit-mode .editable-img:hover { opacity: 0.8; cursor: pointer; }


  h1 { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 8px; color: var(--dark); }
  .subtitle { color: var(--gray); font-size: 14px; margin-bottom: 30px; line-height: 1.5; }

  .form-group { margin-bottom: 24px; text-align: left; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--dark); }
  .form-group input { width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-group input:focus { border-color: var(--green); }
  
  .btn-submit { width: 100%; background: var(--green); color: white; border: none; padding: 14px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s, transform .15s; }
  .btn-submit:hover { background: var(--green-light); transform: translateY(-1px); }

  .back-link { display: inline-block; margin-top: 24px; font-size: 14px; color: var(--gray); text-decoration: none; transition: color .2s; }
  .back-link:hover { color: var(--green); }
</style>
</head>
<body>

<div class="login-container">
  <div class="login-form-wrapper">
    <div class="logo-wrap">
      <div id="main_logo_container" class="editable-img">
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
        <div class="brand"><span id="logo_brand_name" class="editable">Lotes</span><span id="logo_brand_span" class="editable">enremate</span></div>
      </div>
    </div>
    
    <h1 id="recup_title" class="editable">Recuperar Contraseña</h1>
    <p id="recup_sub" class="editable" class="subtitle">Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p>


    <form action="/ingreso" method="GET">
      <div class="form-group">
        <label for="email">Correo Electrónico</label>
        <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>
      </div>
      <button type="submit" id="recup_btn" class="btn-submit editable" onclick="alert('Enlace de recuperación enviado al correo (Simulación)')">Enviar Enlace</button>
    </form>
    
    <a href="/ingreso" id="recup_back" class="back-link editable">← Volver al inicio de sesión</a>
  </div>
</div>

<input type="file" id="upload-logo" style="display:none" accept="image/*">

<script>
  document.addEventListener('DOMContentLoaded', () => {
    applySiteConfig();
    const isEditMode = new URLSearchParams(window.location.search).get('edit') === 'true';
    if (isEditMode) {
      document.body.classList.add('edit-mode');
      initVisualEditor();
    }
  });

  function applySiteConfig() {
    const cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
    document.querySelectorAll('.editable').forEach(el => {
      if (cfg[el.id]) el.innerHTML = cfg[el.id];
    });

    const logoImg = document.getElementById('logo_img');
    const logoSvg = document.getElementById('logo_svg');
    if (cfg.logo_url) {
      logoImg.src = cfg.logo_url;
      logoImg.style.display = 'block';
      logoSvg.style.display = 'none';
    }
  }

  function initVisualEditor() {
    document.querySelectorAll('.editable').forEach(el => {
      el.contentEditable = "true";
      el.addEventListener('input', () => {
        let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
        cfg[el.id] = el.innerHTML;
        localStorage.setItem('siteConfig', JSON.stringify(cfg));
      });
    });

    document.getElementById('main_logo_container').addEventListener('click', () => {
      document.getElementById('upload-logo').click();
    });

    document.getElementById('upload-logo').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (event) => {
          let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
          cfg.logo_url = event.target.result;
          localStorage.setItem('siteConfig', JSON.stringify(cfg));
          applySiteConfig();
        };
        reader.readAsDataURL(file);
      }
    });

    document.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', (e) => { if(a.id !== 'recup_back') e.preventDefault(); });
    });
  }
</script>


</body>
</html>
