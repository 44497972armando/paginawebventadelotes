<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro de Usuarios - Lotes en Remate</title>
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
      <svg class="logo-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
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
