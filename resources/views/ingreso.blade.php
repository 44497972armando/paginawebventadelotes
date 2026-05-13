@php use App\Models\SiteSetting; @endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ingresar - Lotes en Remate</title>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--dark); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
  
  /* MODO EDICIÓN VISUAL */
  body.edit-mode .editable { transition: all .2s; border-radius: 4px; }
  body.edit-mode .editable:hover { outline: 2px dashed var(--green); cursor: text; background: rgba(45, 106, 45, 0.05); }
  body.edit-mode .editable:focus { outline: 2px solid var(--green); background: rgba(45, 106, 45, 0.1); }
  body.edit-mode .editable-bg { cursor: pointer; position: relative; }
  body.edit-mode .editable-bg:hover::before { content: '📸 Cambiar Imagen'; position: absolute; top: 10px; right: 10px; background: var(--green); color: white; padding: 5px 10px; font-size: 12px; border-radius: 4px; z-index: 10; }
  body.edit-mode .editable-img:hover { outline: 2px dashed var(--gold); }


  
  .login-container { display: flex; width: 900px; max-width: 90%; background: var(--white); border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); overflow: hidden; }
  .login-image { flex: 1; background: url('{{ SiteSetting::get('login_bg_url', 'https://media.istockphoto.com/id/1205274326/es/foto/exhibici%C3%B3n-de-la-mano-masculina-ofreciendo-una-nueva-casa-de-ensue%C3%B1o-en-el-campo-vac%C3%ADo-con.jpg?s=1024x1024&w=is&k=20&c=sMxq9_MXgNZ-3wCR4YtqnJvhUewKPaeiovs8fi278Rc=') }}') center/cover no-repeat; position: relative; }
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
  <div class="login-image" id="login_bg" style="cursor:pointer; background: url('{{ SiteSetting::get('login_bg_url', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80&w=2000') }}') center/cover no-repeat;">
    <div class="login-image-content">
      <h2 id="login_img_title" class="editable">{{ SiteSetting::get('login_img_title', 'Invierte en tu futuro') }}</h2>
      <p id="login_img_desc" class="editable">{{ SiteSetting::get('login_img_desc', 'Accede a tu panel para gestionar tus consultas, pagos y revisar el estado de tus lotes.') }}</p>
    </div>
  </div>
  <div class="login-form-wrapper">
    <div class="logo-wrap" id="logo_container" style="cursor:pointer;">
      @if(SiteSetting::get('site_logo_url'))
        <img src="{{ SiteSetting::get('site_logo_url') }}" class="logo-icon" style="object-fit:contain;">
      @else
        <svg class="logo-icon" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="52" height="52" rx="8" fill="#2d6a2d"/>
          <path d="M10 38 L10 22 L26 10 L42 22 L42 38 Z" fill="none" stroke="#7fca7f" stroke-width="2.5" stroke-linejoin="round"/>
        </svg>
      @endif
      <div class="logo-text">
        <div class="brand editable" id="site_name">{{ SiteSetting::get('site_name', 'Lotes en remate') }}</div>
      </div>
    </div>
    
    <h1 id="login_title" class="editable">{{ SiteSetting::get('login_title', 'Bienvenido de nuevo') }}</h1>
    <p id="login_subtitle" class="subtitle editable">{{ SiteSetting::get('login_subtitle', 'Ingresa tus credenciales para acceder a tu cuenta.') }}</p>

    <form action="/ingreso" method="POST">
      @csrf
      <div class="form-group">
        <label id="lbl_user" class="editable">{{ SiteSetting::get('lbl_user', 'Usuario o Correo Electrónico') }}</label>
        <input type="text" id="username" name="username" placeholder="ejemplo@correo.com" required>
      </div>
      <div class="form-group">
        <label id="lbl_pass" class="editable">{{ SiteSetting::get('lbl_pass', 'Contraseña') }}</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <div class="form-options">
        <label><input type="checkbox" name="remember"> <span id="lbl_remember" class="editable">{{ SiteSetting::get('lbl_remember', 'Recordarme') }}</span></label>
        <a href="/recuperar" id="link_forgot" class="editable">{{ SiteSetting::get('link_forgot', '¿Olvidaste tu contraseña?') }}</a>
      </div>
      <button type="submit" class="btn-submit editable" id="btn_login_submit">{{ SiteSetting::get('btn_login_submit', 'Ingresar') }}</button>
    </form>
    
    <div style="text-align:center; margin-top:20px; font-size:13px; color:var(--gray);">
      <span id="lbl_staff" class="editable">{{ SiteSetting::get('lbl_staff', '¿Gestión de personal?') }}</span> <a href="/registro" id="link_register" class="editable" style="color:var(--green); font-weight:600; text-decoration:none; transition: color .2s;">{{ SiteSetting::get('link_register', 'Registrar Usuario') }}</a>
    </div>
    
    <a href="{{ url('/') }}" class="back-link editable" id="link_back">{{ SiteSetting::get('link_back', '← Volver al inicio') }}</a>
  </div>
</div>

<!-- INPUTS PARA CARGA DE IMÁGENES -->
<input type="file" id="input_logo" style="display:none" accept="image/*">
<input type="file" id="input_bg" style="display:none" accept="image/*">

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const isEditMode = new URLSearchParams(window.location.search).get('edit') === 'true';
    if (isEditMode) {
      document.body.classList.add('edit-mode');
      const notice = document.createElement('div');
      notice.innerHTML = '🛠️ MODO EDICIÓN ACTIVO - Clic en textos para editar. Clic en logo o fondo para cambiar imagen.';
      notice.style = 'position:fixed; top:0; left:0; right:0; background:var(--gold); color:white; padding:8px; text-align:center; font-size:12px; font-weight:bold; z-index:9999;';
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
    document.getElementById('logo_container').addEventListener('click', () => {
      document.getElementById('input_logo').click();
    });

    document.getElementById('input_logo').addEventListener('change', function(e) {
      handleImage(e, 'site_logo_url');
    });

    // Carga de Fondo
    document.getElementById('login_bg').addEventListener('click', (e) => {
      if(e.target === document.getElementById('login_bg')) {
        document.getElementById('input_bg').click();
      }
    });

    document.getElementById('input_bg').addEventListener('change', function(e) {
      handleImage(e, 'login_bg_url');
    });
  }

  function handleImage(event, key) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const base64 = e.target.result;
        saveToServer(key, base64);
        // Actualizar vista previa
        if (key === 'site_logo_url') location.reload(); // Recargar para ver logo nuevo
        if (key === 'login_bg_url') {
          document.getElementById('login_bg').style.backgroundImage = `url('${base64}')`;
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
        el.style.color = 'var(--green)';
        setTimeout(() => el.style.color = '', 500);
      }
    });
  }
</script>




</body>
</html>
