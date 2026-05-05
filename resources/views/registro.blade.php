<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro de Usuarios - Lotes en Remate</title>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--dark); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
  
  .login-container { display: flex; width: 600px; max-width: 100%; background: var(--white); border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); overflow: hidden; }

  .login-form-wrapper { flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
  .logo-wrap { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 30px; }
  .logo-icon { width: 40px; height: 40px; }
  .logo-text .brand { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 900; color: var(--green); }
  .logo-text .brand span { color: var(--gold); }

  h1 { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 8px; color: var(--dark); text-align: center; }
  .subtitle { color: var(--gray); font-size: 14px; margin-bottom: 30px; text-align: center; }

  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
  .form-group { margin-bottom: 16px; }
  .form-group.full { grid-column: span 2; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--dark); }
  .form-group input, .form-group select { width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-group input:focus, .form-group select:focus { border-color: var(--green); }
  
  .btn-submit { width: 100%; background: var(--green); color: white; border: none; padding: 14px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s, transform .15s; margin-top: 10px; }
  .btn-submit:hover { background: var(--green-light); transform: translateY(-1px); }

  .back-link { display: block; margin-top: 24px; font-size: 14px; color: var(--gray); text-decoration: none; transition: color .2s; text-align: center; }
  .back-link:hover { color: var(--green); }
  
  @media (max-width: 600px) {
    .form-row { grid-template-columns: 1fr; }
    .form-group.full { grid-column: span 1; }
  }
</style>
</head>
<body>

<div class="login-container">
  <div class="login-form-wrapper">
    <div class="logo-wrap">
      <svg class="logo-icon" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="52" height="52" rx="8" fill="#2d6a2d"/>
        <path d="M10 38 L10 22 L26 10 L42 22 L42 38 Z" fill="none" stroke="#7fca7f" stroke-width="2.5" stroke-linejoin="round"/>
        <path d="M8 24 L26 8 L44 24" fill="none" stroke="#c8962a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="20" y="28" width="12" height="10" rx="1" fill="#7fca7f"/>
        <path d="M14 38 L14 26 L20 26 L20 38" fill="#5aaa5a"/>
      </svg>
      <div class="logo-text">
        <div class="brand">Lotes<span>enremate</span></div>
      </div>
    </div>
    
    <h1>Registro de Personal Interno</h1>
    <p class="subtitle">Crea una nueva cuenta de usuario y asigna sus roles.</p>

    <form id="registroForm">
      <div class="form-row">
        <div class="form-group full">
          <label for="name">Nombre Completo</label>
          <input type="text" id="name" required>
        </div>
        
        <div class="form-group">
          <label for="email">Correo Electrónico</label>
          <input type="email" id="email" required>
        </div>
        
        <div class="form-group">
          <label for="dni">DNI</label>
          <input type="text" id="dni" required>
        </div>

        <div class="form-group">
          <label for="phone">Celular</label>
          <input type="tel" id="phone" required>
        </div>

        <div class="form-group full">
          <label for="address">Dirección</label>
          <input type="text" id="address" required>
        </div>
        
        <div class="form-group full">
          <label for="role">Cargo / Rol en el sistema</label>
          <select id="role" required>
            <option value="" disabled selected>Seleccione un rol...</option>
            <option value="Administrador">Administrador</option>
            <option value="Gerente">Gerente</option>
            <option value="Supervisor">Supervisor</option>
            <option value="Asesor">Asesor</option>
            <option value="Caja">Caja</option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="password">Contraseña</label>
          <input type="password" id="password" required>
        </div>
        
        <div class="form-group">
          <label for="password_confirmation">Confirmar Contraseña</label>
          <input type="password" id="password_confirmation" required>
        </div>
      </div>

      <button type="submit" class="btn-submit">Registrar Usuario</button>
    </form>
    
    <a href="/ejemplo" class="back-link">← Volver al panel</a>
  </div>
</div>

<script>
  document.getElementById('registroForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const user = {
      id: Date.now().toString(),
      name: document.getElementById('name').value,
      email: document.getElementById('email').value,
      dni: document.getElementById('dni').value,
      phone: document.getElementById('phone').value,
      address: document.getElementById('address').value,
      role: document.getElementById('role').options[document.getElementById('role').selectedIndex].text
    };

    let users = JSON.parse(localStorage.getItem('usuarios')) || [];
    users.push(user);
    localStorage.setItem('usuarios', JSON.stringify(users));
    
    alert('Usuario guardado exitosamente.');
    window.location.href = '/ejemplo';
  });
</script>

</body>
</html>
