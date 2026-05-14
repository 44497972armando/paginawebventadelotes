np<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Historial del Cliente - Lotes en Remate</title>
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
    --blue: #2563eb;
    --blue-pale: #dbeafe;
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
  
  .back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--gray); text-decoration: none; font-size: 14px; font-weight: 600; margin-bottom: 20px; transition: color .2s; }
  .back-link:hover { color: var(--green); }
  
  .header-profile { background: var(--white); border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
  .profile-info { display: flex; gap: 20px; align-items: center; }
  .avatar { width: 70px; height: 70px; background: var(--green-pale); color: var(--green); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; }
  .info h1 { font-family: 'Playfair Display', serif; font-size: 26px; color: var(--dark); margin-bottom: 4px; }
  .info p { color: var(--gray); font-size: 14px; }
  .info .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: var(--green-pale); color: var(--green); margin-top: 8px; }
  
  .details-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; background: #fafafa; padding: 20px; border-radius: 12px; margin-top: 20px; border: 1px solid #eee; }
  .detail-item .lbl { display: block; font-size: 12px; color: var(--gray); font-weight: 600; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
  .detail-item .val { font-size: 14px; color: var(--dark); font-weight: 500; }

  .section-title { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--dark); margin-bottom: 16px; margin-top: 40px; }

  .table-container { background: var(--white); border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; margin-bottom: 30px; }
  table { width: 100%; border-collapse: collapse; text-align: left; }
  th { padding: 16px 20px; font-weight: 600; color: var(--dark); font-size: 13px; background: #fafafa; border-bottom: 2px solid #eee; }
  td { padding: 16px 20px; border-bottom: 1px solid #eee; font-size: 14px; color: var(--gray); }
  tr:hover { background: #fdfdfd; }
  
  .lote-name { font-weight: 600; color: var(--dark); display: block; }
  .price { font-weight: 700; color: var(--green); }
  .status-pagado { color: var(--green); font-weight: 600; background: var(--green-pale); padding: 4px 8px; border-radius: 4px; font-size: 12px; }
  .status-pendiente { color: #d97706; font-weight: 600; background: #fef3c7; padding: 4px 8px; border-radius: 4px; font-size: 12px; }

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
    <a href="/ejemplo" class="nav-item">📊 Panel Principal</a>
    <a href="/clientes" class="nav-item active">👥 Gestión de Clientes</a>
    <a href="#" class="nav-item">🗺️ Mis Lotes</a>
    <a href="#" class="nav-item">💳 Pagos</a>
    <a href="#" class="nav-item">⚙️ Configuración</a>
  </div>
</div>

<div class="main-content">
  <a href="/clientes" class="back-link">← Volver al directorio</a>
  
  <div class="header-profile">
    <div style="width: 100%;">
      <div class="profile-info">
        <div class="avatar">RS</div>
        <div class="info">
          <h1>Roberto Sánchez Pérez</h1>
          <p>Cliente Comprador • Ingresado el 15 Mar 2026</p>
          <span class="badge">Separado</span>
        </div>
      </div>
      
      <div class="details-grid">
        <div class="detail-item">
          <span class="lbl">DNI</span>
          <span class="val">72345678</span>
        </div>
        <div class="detail-item">
          <span class="lbl">Teléfono</span>
          <span class="val">+51 987 654 321</span>
        </div>
        <div class="detail-item">
          <span class="lbl">Correo Electrónico</span>
          <span class="val">roberto@email.com</span>
        </div>
        <div class="detail-item">
          <span class="lbl">Dirección</span>
          <span class="val">Av. Principal 123, Huancayo</span>
        </div>
      </div>
    </div>
  </div>

  <h2 class="section-title">📦 Historial de Compras (Lotes)</h2>
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Lote / Proyecto</th>
          <th>Fecha de Contrato</th>
          <th>Valor Total</th>
          <th>Saldo Pendiente</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <span class="lote-name">Lote A-15 - Urb. Los Jardines</span>
            <span style="font-size: 12px;">Concepción • 200 m²</span>
          </td>
          <td>20 Mar 2026</td>
          <td class="price">$20,000.00</td>
          <td style="color: #dc2626; font-weight: 600;">$18,000.00</td>
          <td><span class="status-pendiente">Con saldo</span></td>
        </tr>
      </tbody>
    </table>
  </div>

  <h2 class="section-title">💳 Historial de Pagos</h2>
  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>N° de Recibo</th>
          <th>Fecha de Pago</th>
          <th>Concepto</th>
          <th>Monto Abonado</th>
          <th>Método de Pago</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>REC-2026-0045</td>
          <td>10 Abr 2026</td>
          <td>Cuota N° 1 - Lote A-15</td>
          <td class="price">$1,000.00</td>
          <td>Transferencia BCP</td>
          <td><span class="status-pagado">Verificado</span></td>
        </tr>
        <tr>
          <td>REC-2026-0012</td>
          <td>20 Mar 2026</td>
          <td>Adelanto / Separación - Lote A-15</td>
          <td class="price">$1,000.00</td>
          <td>Efectivo (Caja)</td>
          <td><span class="status-pagado">Verificado</span></td>
        </tr>
      </tbody>
    </table>
  </div>

</div>

</body>
</html>
