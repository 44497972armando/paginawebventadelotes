m<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ingresar - Lotes en Remate</title>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--dark); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
  
  /* MODO EDICIÓN VISUAL */
  body.edit-mode .editable { transition: all .2s; border-radius: 4px; }
  body.edit-mode .editable:hover { outline: 2px dashed var(--green); cursor: text; background: rgba(45, 106, 45, 0.05); }
  body.edit-mode .editable:focus { outline: 2px solid var(--green); background: rgba(45, 106, 45, 0.1); }
  body.edit-mode .editable-bg { cursor: pointer; position: relative; }
  body.edit-mode .editable-bg:hover::before { content: '📸 Cambiar Imagen'; position: absolute; top: 10px; right: 10px; background: var(--green); color: white; padding: 5px 10px; font-size: 12px; border-radius: 4px; z-index: 10; }
  body.edit-mode .editable-img:hover { outline: 2px dashed var(--gold); }


  
  .login-container { display: flex; width: 900px; max-width: 90%; background: var(--white); border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); overflow: hidden; }
  .login-image { flex: 1; background: url('https://media.istockphoto.com/id/1205274326/es/foto/exhibici%C3%B3n-de-la-mano-masculina-ofreciendo-una-nueva-casa-de-ensue%C3%B1o-en-el-campo-vac%C3%ADo-con.jpg?s=1024x1024&w=is&k=20&c=sMxq9_MXgNZ-3wCR4YtqnJvhUewKPaeiovs8fi278Rc=') center/cover no-repeat; position: relative; }
  .login-image::after { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(45,106,45,0.8), rgba(200,150,42,0.6)); pointer-events: none; }
  .login-image-content { position: absolute; bottom: 40px; left: 40px; right: 40px; z-index: 2; color: white; }
  .login-image-content h2 { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; margin-bottom: 10px; }
  .login-image-content p { font-size: 15px; line-height: 1.5; opacity: 0.9; }

  .login-form-wrapper { flex: 1; padding: 60px 50px; display: flex; flex-direction: column; justify-content: center; }
  .logo-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 40px; }
  .logo-icon { width: 40px; height: 40px; }
  h1 { font-family: 'Playfair Display', serif; font-size: 28px; margin-bottom: 8px; color: var(--dark); }
  .subtitle { color: var(--gray); font-size: 14px; margin-bottom: 30px; }
  .logo-text .brand { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 900; color: var(--green); }
  .logo-text .brand span { color: var(--gold); }


  .form-group { margin-bottom: 20px; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--dark); }
  .form-group input { width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-group input:focus { border-color: var(--green); }
  
  .form-options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; font-size: 13px; }
  .form-options label { display: flex; align-items: center; gap: 6px; cursor: pointer; color: var(--gray); }
  .form-options a { color: var(--green); text-decoration: none; font-weight: 600; transition: color .2s; }
  .form-options a:hover { color: var(--green-light); }

  .btn-submit { width: 100%; background: var(--green); color: white; border: none; padding: 14px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s, transform .15s; }
  .btn-submit:hover { background: var(--green-light); transform: translateY(-1px); }

  .back-link { display: inline-block; margin-top: 24px; font-size: 14px; color: var(--gray); text-decoration: none; transition: color .2s; }
  .back-link:hover { color: var(--green); }
  
  @media (max-width: 768px) {
    .login-container { flex-direction: column; }
    .login-image { display: none; }
    .login-form-wrapper { padding: 40px 30px; }
  }
</style>
</head>
<div id="edit-notice" style="display:none; position: fixed; top: 0; left: 0; right: 0; background: var(--gold); color: white; text-align: center; padding: 5px; font-size: 12px; font-weight: bold; z-index: 9999;">🛠️ MODO EDICIÓN ACTIVO - Haz clic en textos o imágenes para cambiar</div>


<div class="login-container">
  <div class="login-image editable-bg" id="login_bg">
    <div class="login-image-content">
      <h2 id="login_title" class="editable">Invierte en tu futuro</h2>
      <p id="login_desc" class="editable">Accede a tu panel para gestionar tus consultas, pagos y revisar el estado de tus lotes.</p>
    </div>
  </div>
  <div class="login-form-wrapper">
    <div class="logo-wrap" id="login_logo_container" style="cursor:pointer;">
      <svg id="login_logo_svg" class="logo-icon" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="52" height="52" rx="8" fill="#2d6a2d"/>
        <path d="M10 38 L10 22 L26 10 L42 22 L42 38 Z" fill="none" stroke="#7fca7f" stroke-width="2.5" stroke-linejoin="round"/>
        <path d="M8 24 L26 8 L44 24" fill="none" stroke="#c8962a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="20" y="28" width="12" height="10" rx="1" fill="#7fca7f"/>
        <path d="M14 38 L14 26 L20 26 L20 38" fill="#5aaa5a"/>
      </svg>
      <img id="login_logo_img" class="logo-icon" style="display:none; object-fit:contain;">
      <div class="logo-text">
        <div class="brand"><span id="login_brand_name" class="editable">Lotes</span><span id="login_brand_span" class="editable">enremate</span></div>
      </div>
    </div>
    
    <h1 id="login_h1" class="editable">Bienvenido de nuevo</h1>
    <p id="login_subtitle" class="subtitle editable">Ingresa tus credenciales para acceder a tu cuenta.</p>

    <form action="/ingreso" method="POST">
      @csrf
      <div class="form-group">
        <label id="lbl_user" class="editable">Usuario o Correo Electrónico</label>
        <input type="text" id="username" name="username" placeholder="ejemplo@correo.com" required>
      </div>
      <div class="form-group">
        <label id="lbl_pass" class="editable">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <div class="form-options">
        <label><input type="checkbox" name="remember"> <span id="lbl_remember" class="editable">Recordarme</span></label>
        <a href="/recuperar" id="link_forgot" class="editable">¿Olvidaste tu contraseña?</a>
      </div>
      <button type="submit" class="btn-submit editable" id="btn_login_submit">Ingresar</button>
    </form>
    
    <div style="text-align:center; margin-top:20px; font-size:13px; color:var(--gray);">
      <span id="lbl_staff" class="editable">¿Gestión de personal?</span> <a href="/registro" id="link_register" class="editable" style="color:var(--green); font-weight:600; text-decoration:none; transition: color .2s;">Registrar Usuario</a>
    </div>
    
    <a href="{{ url('/') }}" class="back-link editable" id="link_back">← Volver al inicio</a>
  </div>
</div>

<!-- INPUTS OCULTOS -->
<input type="file" id="upload-login-logo" style="display:none" accept="image/*">
<input type="file" id="upload-login-bg" style="display:none" accept="image/*">

<script>
  document.addEventListener('DOMContentLoaded', () => {
    applySiteConfig();
    const isEditMode = new URLSearchParams(window.location.search).get('edit') === 'true';
    if (isEditMode) {
      document.body.classList.add('edit-mode');
      document.getElementById('edit-notice').style.display = 'block';
      initVisualEditor();
      setupFileUploads();
    }

  });

  function setupFileUploads() {
    document.getElementById('upload-login-logo').addEventListener('change', function(e) {
      handleFileSelect(e, (base64) => {
        let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
        cfg.logo_url = base64;
        localStorage.setItem('siteConfig', JSON.stringify(cfg));
        applySiteConfig();
      });
    });

    document.getElementById('upload-login-bg').addEventListener('change', function(e) {
      handleFileSelect(e, (base64) => {
        let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
        cfg.login_bg = `url('${base64}')`;
        localStorage.setItem('siteConfig', JSON.stringify(cfg));
        applySiteConfig();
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
    document.querySelectorAll('.editable').forEach(el => {
      if (cfg[el.id]) el.innerHTML = cfg[el.id];
    });

    const bg = document.getElementById('login_bg');
    if(cfg.login_bg) bg.style.backgroundImage = cfg.login_bg;

    const logoImg = document.getElementById('login_logo_img');
    const logoSvg = document.getElementById('login_logo_svg');
    if (cfg.logo_url) {
      logoImg.src = cfg.logo_url;
      logoImg.style.display = 'block';
      logoSvg.style.display = 'none';
    }
  }

  function initVisualEditor() {
    document.querySelectorAll('.editable').forEach(el => {
      el.contentEditable = "true";
      el.addEventListener('input', () => saveState());
    });

    const bg = document.getElementById('login_bg');
    bg.addEventListener('click', () => {
      document.getElementById('upload-login-bg').click();
    });

    document.getElementById('login_logo_container').addEventListener('click', () => {
      document.getElementById('upload-login-logo').click();
    });

    document.querySelectorAll('a, button').forEach(el => {
      el.addEventListener('click', e => {
        if(el.type !== 'submit') e.preventDefault();
      });
    });
  }

  function saveState() {
    let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
    document.querySelectorAll('.editable').forEach(el => {
      cfg[el.id] = el.innerHTML;
    });
    const bg = document.getElementById('login_bg');
    if(bg.style.backgroundImage) cfg.login_bg = bg.style.backgroundImage;
    localStorage.setItem('siteConfig', JSON.stringify(cfg));
  }

</script>



</body>
</html>
