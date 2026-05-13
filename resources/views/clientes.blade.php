<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestión de Clientes - Lotes en Remate</title>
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
    --orange: #ea580c;
    --orange-pale: #ffedd5;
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
  
  .btn-primary { background: var(--green); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .2s; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
  .btn-primary:hover { background: var(--green-light); }

  .filters { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; }
  .filter-tab { padding: 8px 16px; background: var(--white); border: 1px solid #e5e7eb; border-radius: 20px; font-size: 13px; font-weight: 600; color: var(--gray); cursor: pointer; transition: all .2s; }
  .filter-tab.active, .filter-tab:hover { background: var(--dark); color: white; border-color: var(--dark); }

  .table-container { background: var(--white); border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; }
  table { width: 100%; border-collapse: collapse; text-align: left; }
  th { padding: 16px 20px; font-weight: 600; color: var(--dark); font-size: 13px; background: #fafafa; border-bottom: 2px solid #eee; }
  td { padding: 16px 20px; border-bottom: 1px solid #eee; font-size: 14px; color: var(--gray); }
  tr:hover { background: #fdfdfd; }
  
  .client-name { font-weight: 600; color: var(--dark); display: block; margin-bottom: 2px; }
  
  .status-badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
  .status-interesado { background: var(--blue-pale); color: var(--blue); }
  .status-separado { background: var(--orange-pale); color: var(--orange); }
  .status-comprador { background: var(--green-pale); color: var(--green); }
  .status-inactivo { background: #f3f4f6; color: #6b7280; }

  .actions { display: flex; gap: 8px; }
  .btn-action { padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 6px; text-decoration: none; transition: background .2s; border: 1px solid #e5e7eb; color: var(--dark); }
  .btn-action:hover { background: #f3f4f6; }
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
    <h1>Directorio de Clientes</h1>
    <a href="/cliente-nuevo" class="btn-primary">+ Nuevo Cliente</a>
  </div>

  <div class="filters">
    <div class="filter-tab active">Todos</div>
    <div class="filter-tab">Potenciales (Interesados)</div>
    <div class="filter-tab">Con Separación</div>
    <div class="filter-tab">Compradores</div>
    <div class="filter-tab">Inactivos</div>
  </div>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Cliente / DNI</th>
          <th>Contacto</th>
          <th>Tipo</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="clientesTableBody">
        <!-- Rellenado por JS -->
      </tbody>
    </table>
  </div>
</div>

<script>
  // Inicializar clientes si no existen
  const defaultClientes = [
    { id: '1', nombre: 'Roberto Sánchez', dni: '72345678', telefono: '+51 987 654 321', correo: 'roberto@email.com', tipo: 'Potencial', estado: 'Interesado' },
    { id: '2', nombre: 'Ana Rodríguez', dni: '45123456', telefono: '+51 912 345 678', correo: 'ana.rod@email.com', tipo: 'Comprador', estado: 'Separado' },
    { id: '3', nombre: 'Miguel Torres', dni: '08976543', telefono: '+51 999 888 777', correo: 'miguel.torres@email.com', tipo: 'Comprador', estado: 'Comprador' },
    { id: '4', nombre: 'Lucía Gómez', dni: '76543210', telefono: '+51 933 444 555', correo: 'lucia.gomez@email.com', tipo: 'Potencial', estado: 'Inactivo' }
  ];

  if (!localStorage.getItem('clientes')) {
    localStorage.setItem('clientes', JSON.stringify(defaultClientes));
  }

  function renderClientes() {
    const clientes = JSON.parse(localStorage.getItem('clientes')) || [];
    const tbody = document.getElementById('clientesTableBody');
    tbody.innerHTML = '';

    if (clientes.length === 0) {
      tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding: 20px;">No hay clientes registrados.</td></tr>';
      return;
    }

    clientes.forEach(c => {
      let statusClass = 'status-inactivo';
      if(c.estado === 'Interesado') statusClass = 'status-interesado';
      if(c.estado === 'Separado') statusClass = 'status-separado';
      if(c.estado === 'Comprador') statusClass = 'status-comprador';

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>
          <span class="client-name">${c.nombre}</span>
          <span>${c.dni}</span>
        </td>
        <td>
          <div style="margin-bottom: 2px;">${c.telefono}</div>
          <div style="font-size: 12px;">${c.correo || '-'}</div>
        </td>
        <td>${c.tipo}</td>
        <td><span class="status-badge ${statusClass}">${c.estado}</span></td>
        <td class="actions">
          <a href="/cliente-nuevo" class="btn-action">Editar</a>
          <a href="/cliente-historial" class="btn-action">Historial</a>
          <button onclick="eliminarCliente('${c.id}')" class="btn-action" style="color: #dc2626; border-color: #fca5a5; background: #fef2f2; cursor: pointer;">Eliminar</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  function eliminarCliente(id) {
    if(confirm('¿Estás seguro de eliminar este cliente?')) {
      let clientes = JSON.parse(localStorage.getItem('clientes')) || [];
      clientes = clientes.filter(c => c.id !== id);
      localStorage.setItem('clientes', JSON.stringify(clientes));
      renderClientes();
    }
  }

  // Render inicial
  renderClientes();
</script>

</body>
</html>
