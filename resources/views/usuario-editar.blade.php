<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Usuario - Lotes en Remate</title>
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
  .logo-text .brand span { color: var(--gold); }
  
  .nav-menu { display: flex; flex-direction: column; gap: 8px; flex: 1; }
  .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: var(--gray); text-decoration: none; border-radius: 8px; font-weight: 500; transition: all .2s; }
  .nav-item:hover, .nav-item.active { background: var(--green-pale); color: var(--green); }
  .nav-item.active { font-weight: 600; }
  
  .main-content { flex: 1; padding: 40px; overflow-y: auto; }
  .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
  h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: var(--dark); }
  
  .form-container { background: var(--white); border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); max-width: 800px; }
  
  .form-section { margin-bottom: 30px; }
  .form-section h2 { font-size: 18px; color: var(--dark); border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 20px; font-weight: 600; }
  
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .form-group.full { grid-column: span 2; }
  
  .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--dark); }
  .form-group input, .form-group select { width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-group input:focus, .form-group select:focus { border-color: var(--green); }
  
  .btn-submit { background: var(--green); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s; }
  .btn-submit:hover { background: var(--green-light); }
  .btn-cancel { background: #f3f4f6; color: var(--gray); border: none; padding: 12px 24px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s; text-decoration: none; }
  .btn-cancel:hover { background: #e5e7eb; }
  
  .form-actions { display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #eee; padding-top: 20px; margin-top: 10px; }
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


  </div>
</div>

<div class="main-content">
  <div class="header">
    <h1>Editar Perfil de Usuario</h1>
  </div>

  <div class="form-container">
    <form action="/ejemplo" method="GET">
      
      <div class="form-section">
        <h2>Datos del Personal</h2>
        <div class="form-grid">
          <div class="form-group full">
            <label>Nombre Completo</label>
            <input type="text" value="Juan Pérez">
          </div>
          <div class="form-group">
            <label>Correo Electrónico</label>
            <input type="email" value="juan.perez@lotes.com">
          </div>
          <div class="form-group">
            <label>DNI</label>
            <input type="text" value="76543210">
          </div>
          <div class="form-group">
            <label>Celular</label>
            <input type="tel" value="+51 987 654 321">
          </div>
          <div class="form-group">
            <label>Dirección</label>
            <input type="text" value="Av. Principal 123, Huancayo">
          </div>
          <div class="form-group full">
            <label>Cargo / Rol en el sistema</label>
            <select>
              <option value="admin" selected>Administrador</option>
              <option value="gerente">Gerente</option>
              <option value="supervisor">Supervisor</option>
              <option value="asesor">Asesor</option>
              <option value="caja">Caja</option>
            </select>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <a href="/ejemplo" class="btn-cancel">Cancelar</a>
        <button type="submit" class="btn-submit" onclick="alert('Datos de usuario actualizados exitosamente (Simulación)')">Guardar Cambios</button>
      </div>

    </form>
  </div>
</div>

</body>
</html>
