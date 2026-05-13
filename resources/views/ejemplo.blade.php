<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Usuario - Lotes en Remate</title>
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
  body { font-family: 'DM Sans', sans-serif; background: var(--light); color: var(--dark); display: flex; min-height: 100vh; }
  
  .sidebar { width: 260px; background: var(--white); border-right: 1px solid #eee; display: flex; flex-direction: column; padding: 24px; }
  .logo-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 40px; }
  .logo-icon { width: 36px; height: 36px; }
  .logo-text .brand { font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 900; color: var(--green); }
  .logo-text .brand span { color: var(--gold); }
  
  .nav-menu { display: flex; flex-direction: column; gap: 8px; flex: 1; }
  .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: var(--gray); text-decoration: none; border-radius: 8px; font-weight: 500; transition: all .2s; }
  .nav-item:hover, .nav-item.active { background: var(--green-pale); color: var(--green); }
  .nav-item.active { font-weight: 600; }
  
  @keyframes bounce-msg {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
  }
  .moving-msg { animation: bounce-msg 0.6s infinite ease-in-out; display: inline-block; }

  
  .logout-btn { padding: 12px 16px; color: #dc2626; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 12px; transition: background .2s; border-radius: 8px; }
  .logout-btn:hover { background: #fef2f2; }

  .main-content { flex: 1; padding: 40px; overflow-y: auto; }
  .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
  h1 { font-family: 'Playfair Display', serif; font-size: 32px; color: var(--dark); }
  .user-profile { display: flex; align-items: center; gap: 12px; }
  .user-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--green); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; }
  
  .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
  .card { background: var(--white); border-radius: 16px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
  .card h3 { font-size: 16px; color: var(--gray); margin-bottom: 8px; font-weight: 500; }
  .card .value { font-family: 'Playfair Display', serif; font-size: 36px; color: var(--dark); font-weight: 700; margin-bottom: 16px; }
  .card .status { display: inline-block; padding: 6px 12px; background: var(--green-pale); color: var(--green); font-size: 13px; font-weight: 600; border-radius: 20px; }
  
  .recent-section { margin-top: 40px; background: var(--white); border-radius: 16px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
  .recent-section h2 { font-family: 'Playfair Display', serif; font-size: 20px; margin-bottom: 20px; }
  .empty-state { text-align: center; padding: 40px; color: var(--gray); }
  .empty-state span { font-size: 40px; display: block; margin-bottom: 16px; }
  
  @media (max-width: 768px) {
    body { flex-direction: column; }
    .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #eee; padding: 16px; }
    .nav-menu { display: none; }
    .main-content { padding: 20px; }
  }
</style>
</head>
<body>

<div class="sidebar">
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
  <div class="nav-menu">
    <a href="#" class="nav-item active" id="btn-visual-home">🏠 Página Principal</a>
    <a href="#" class="nav-item" id="btn-visual-login">🔐 Editar Login</a>
    <a href="/admin/inventory" class="nav-item">🗺️ Inventario de Lotes</a>
    <a href="#" class="nav-item" id="btn-inquiries" style="position: relative; display: flex; align-items: center; justify-content: space-between;">
      <span>📨 Consultas de Clientes</span>
      <div id="inq-msg-icon" style="display: none;" class="moving-msg">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#dc2626">
          <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
        </svg>
      </div>
    </a>
  </div>
  <a href="{{ url('/') }}" class="logout-btn" style="margin-top: auto;">Cerrar Sesión</a>
</div>

<div class="main-content" style="padding: 20px; display: flex; flex-direction: column; overflow: hidden; height: 100vh;">
  <div class="header" style="margin-bottom: 20px;">
    <div>
      <h1 style="margin-bottom: 5px;">Editor Visual 🎨</h1>
      <p style="color: var(--gray); font-size: 14px;">Haz clic sobre cualquier texto o imagen para editar. Los cambios se sincronizan automáticamente.</p>
    </div>
    <div class="user-profile">
      <span>usuario@ejemplo.com</span>
      <div class="user-avatar">U</div>
    </div>
  </div>
  
  <div id="visual-editor-container" style="display: block; flex: 1; position: relative; height: calc(100vh - 100px); margin-top: 10px;">
      <div style="margin-bottom: 10px; display: flex; gap: 10px; align-items: center;">
        <button onclick="reloadEditor()" style="padding: 6px 12px; background: #eee; border: 1px solid #ddd; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">🔄 Recargar Editor</button>
      </div>
      <iframe id="site-iframe" src="{{ url('/') }}?edit=true" style="width: 100%; height: 100%; border: none; border-radius: 12px; background: white; box-shadow: 0 5px 20px rgba(0,0,0,0.05);"></iframe>
    </div>


  <div id="inquiries-container" style="display: none; flex: 1; background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-y: auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2 id="inq_title_heading" class="editable-dash" contenteditable="true" style="font-family: 'Playfair Display', serif; margin: 0;">📨 Consultas Recibidas</h2>
      <div style="display: flex; gap: 15px; align-items: center;">
        <button onclick="exportToExcel()" style="padding: 8px 15px; background: #1a73e8; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
          📊 Descargar Excel
        </button>
        <div style="display: flex; gap: 8px; align-items: center; border-left: 1px solid #ddd; padding-left: 15px;">


          <span id="inq_filter_lbl" class="editable-dash" contenteditable="true" style="font-size: 13px; color: var(--gray);">Zona:</span>
          <select id="filter-inq-zone" onchange="renderInquiries()" style="padding: 8px 12px; border-radius: 8px; border: 1px solid #ddd; font-size: 13px;">
            <option value="Todos">Todas</option>
            <option value="Huancayo">Huancayo</option>
            <option value="Jauja">Jauja</option>
            <option value="Concepción">Concepción</option>
            <option value="Mito">Mito</option>
            <option value="Chupaca">Chupaca</option>
            <option value="Cajas">Cajas</option>
          </select>
        </div>


      </div>
    </div>

    <div id="inquiries-list">
      <!-- Tabla de consultas -->
    </div>
  </div>
</div>

<!-- MODAL EDICIÓN CONSULTA -->
<div id="edit-inq-modal" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 2000;">
  <div style="background: white; padding: 30px; border-radius: 16px; width: 400px; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
    <h3 style="margin-bottom: 20px; font-family: 'Playfair Display', serif;">Editar Datos del Lead</h3>
    <input type="hidden" id="edit-inq-id">
    <div style="margin-bottom: 15px;">
      <label style="display: block; font-size: 13px; margin-bottom: 5px;">Nombre del Cliente</label>
      <input type="text" id="edit-inq-name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
      <label style="display: block; font-size: 13px; margin-bottom: 5px;">Teléfono / WhatsApp</label>
      <input type="text" id="edit-inq-phone" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
      <label style="display: block; font-size: 13px; margin-bottom: 5px;">Zona de Interés</label>
      <input type="text" id="edit-inq-zone" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    <div id="modal-inventory-content"></div>
    <div style="display: flex; gap: 10px; margin-top: 20px;">
      <button onclick="closeInqModal()" style="flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer;">Cerrar</button>
      <button id="save-inq-btn" onclick="saveInqEdit()" style="flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer; background: var(--green); color: white;">Guardar Cambios</button>
    </div>



  </div>
</div>

<!-- MODAL VER DETALLES CONSULTA -->
<div id="view-inq-modal" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 2000;">
  <div style="background: white; padding: 35px; border-radius: 20px; width: 450px; box-shadow: 0 10px 50px rgba(0,0,0,0.3);">
    <h3 style="margin-bottom: 25px; font-family: 'Playfair Display', serif; font-size: 24px; color: var(--green);">Detalles de la Consulta</h3>
    <div id="inq-details-content" style="line-height: 1.6;">
      <!-- Contenido dinámico -->
    </div>
    <button onclick="closeViewModal()" style="width: 100%; margin-top: 25px; padding: 12px; background: var(--green); color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 600;">Cerrar</button>
  </div>
</div>




<script>
  const iframe = document.getElementById('site-iframe');
  const btnHome = document.getElementById('btn-visual-home');
  const btnLogin = document.getElementById('btn-visual-login');
  const btnInq = document.getElementById('btn-inquiries');
  const headerTitle = document.querySelector('h1');
  const visualContainer = document.getElementById('visual-editor-container');
  const inqContainer = document.getElementById('inquiries-container');



  btnHome.addEventListener('click', (e) => {
    e.preventDefault();
    showView('visual');
    iframe.src = "/?edit=true";
    setActive(btnHome, "Página Principal 🏠");
  });

  btnLogin.addEventListener('click', (e) => {
    e.preventDefault();
    showView('visual');
    iframe.src = "{{ url('/ingreso') }}?edit=true&t=" + new Date().getTime();
    setActive(btnLogin, "Editor Login 🔐");
  });


  btnInq.addEventListener('click', (e) => {
    e.preventDefault();
    showView('inq');
    markInquiriesAsRead();
    renderInquiries();
    setActive(btnInq, "Consultas de Clientes 📨");
  });

  document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const view = params.get('view');
    
    if (view === 'login') {
      btnLogin.click();
    } else if (view === 'inq') {
      btnInq.click();
    } else {
      // Solo hacer click en home si no hay un parámetro explícito de inventario (aunque aquí estamos en dashboard)
      btnHome.click();
    }

    checkNewInquiries();
  });

  // Detectar cambios en localStorage desde el iframe
  window.addEventListener('storage', (e) => {
    if (e.key === 'inquiries') {
      checkNewInquiries();
      if (inqContainer.style.display === 'block') {
        renderInquiries();
      }
    }
  });

  function checkNewInquiries() {
    const inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    const hasUnread = inquiries.some(inq => !inq.read);
    document.getElementById('inq-msg-icon').style.display = hasUnread ? 'block' : 'none';
  }


  function markInquiriesAsRead() {
    let inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    inquiries.forEach(inq => inq.read = true);
    localStorage.setItem('inquiries', JSON.stringify(inquiries));
    checkNewInquiries();
  }

  function showView(view) {
    if (view === 'visual') {
      visualContainer.style.display = 'block';
      inqContainer.style.display = 'none';
    } else {
      visualContainer.style.display = 'none';
      inqContainer.style.display = 'block';
    }
  }

  function setActive(btn, title) {
    [btnHome, btnLogin, btnInq].forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    headerTitle.innerText = title;
  }

  function renderInquiries() {
    let inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    const zoneFilter = document.getElementById('filter-inq-zone').value;
    const container = document.getElementById('inquiries-list');

    if (zoneFilter !== 'Todos') {
      inquiries = inquiries.filter(inq => inq.zone === zoneFilter);
    }



    if (inquiries.length === 0) {
      container.innerHTML = `<div style="text-align:center; padding: 40px; color: var(--gray);">No hay consultas para la zona: ${zoneFilter}.</div>`;
      return;
    }


    let html = `
      <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
          <tr style="background: var(--green-pale); text-align: left;">
            <th style="padding: 12px; font-size: 14px; color: var(--green);">Nombre</th>
            <th style="padding: 12px; font-size: 14px; color: var(--green);">Teléfono</th>
            <th style="padding: 12px; font-size: 14px; color: var(--green);">Zona</th>
            <th style="padding: 12px; font-size: 14px; color: var(--green);">Mensaje</th>
            <th style="padding: 12px; font-size: 14px; color: var(--green);">Fecha</th>
            <th style="padding: 12px; font-size: 14px; color: var(--green); text-align: center;">Acciones</th>
          </tr>
        </thead>

        <tbody>
    `;

    inquiries.forEach(inq => {
      const rowStyle = !inq.read ? 'background: #fff9f9; border-left: 4px solid #dc2626;' : '';
      html += `
        <tr style="border-bottom: 1px solid #eee; ${rowStyle}">
          <td style="padding: 12px; font-size: 14px;">
            <strong>${inq.name}</strong>
            ${!inq.read ? '<span style="background:#dc2626; color:white; font-size:9px; padding:2px 5px; border-radius:4px; margin-left:5px;">NUEVO</span>' : ''}
          </td>



          <td style="padding: 12px; font-size: 14px;"><a href="https://wa.me/${inq.phone.replace(/\D/g, '')}" target="_blank" style="color: var(--green); text-decoration:none;">📱 ${inq.phone}</a></td>
          <td style="padding: 12px; font-size: 14px;">
            <button onclick="showQuickInventory('${inq.zone}')" style="background:none; border:none; cursor:pointer; color: var(--dark); padding:0; font-size:14px; font-family:inherit; display:flex; align-items:center; gap:4px; hover:text-decoration:underline;">
              📍 <span style="border-bottom: 1px dashed var(--gray);">${inq.zone}</span>
            </button>
          </td>
          <td style="padding: 12px; font-size: 14px; color: var(--gray);">${inq.message || '-'}</td>

          <td style="padding: 12px; font-size: 14px; color: var(--gray); font-size: 12px;">${inq.date}</td>
          <td style="padding: 12px; text-align: center; display: flex; gap: 8px; justify-content: center;">
            <button onclick="viewInquiry('${inq.id}')" style="background: var(--green-pale); color: var(--green); border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600;">👁️ Ver Detalle</button>
            <button onclick="deleteInquiry('${inq.id}')" style="background: #fee2e2; color: #dc2626; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600;">🗑️ Eliminar</button>
          </td>

        </tr>
      `;

    });

    html += '</tbody></table>';
    container.innerHTML = html;
  }


  function viewInquiry(id) {
    const inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    const inq = inquiries.find(i => i.id === id);
    if (!inq) return;

    const content = `
      <p style="margin-bottom: 12px;"><strong>👤 Cliente:</strong> ${inq.name}</p>
      <p style="margin-bottom: 12px;"><strong>📱 Teléfono:</strong> <a href="https://wa.me/${inq.phone.replace(/\D/g, '')}" target="_blank" style="color:var(--green); text-decoration:none;">${inq.phone} (WhatsApp)</a></p>
      <p style="margin-bottom: 12px;"><strong>📍 Zona de Interés:</strong> ${inq.zone}</p>
      <p style="margin-bottom: 12px;"><strong>📅 Fecha:</strong> ${inq.date}</p>
      <div style="margin-top: 20px; padding: 15px; background: #f9f9f9; border-radius: 10px; border-left: 4px solid var(--green);">
        <strong style="display:block; margin-bottom: 8px;">💬 Mensaje:</strong>
        <p style="color: var(--gray); font-style: italic;">"${inq.message || 'Sin mensaje adicional.'}"</p>
      </div>
    `;
    
    document.getElementById('inq-details-content').innerHTML = content;
    document.getElementById('view-inq-modal').style.display = 'flex';
  }

  function closeViewModal() {
    document.getElementById('view-inq-modal').style.display = 'none';
  }

  function exportToExcel() {
    const inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    if (inquiries.length === 0) {
      alert("No hay consultas para exportar.");
      return;
    }

    // Cabeceras simplificadas
    let csvContent = "Nombre Completo;Telefono / WhatsApp;Zona de Interes;Mensaje del Cliente;Fecha y Hora\n";
    
    inquiries.forEach(inq => {
      const clean = (text) => (text || '').replace(/;/g, ',').replace(/\n/g, ' ').trim();
      
      const name = clean(inq.name);
      const phone = clean(inq.phone);
      const zone = clean(inq.zone);
      const msg = clean(inq.message);
      const fullDate = clean(inq.date);
      
      csvContent += `${name};${phone};${zone};${msg};${fullDate}\n`;
    });


    const BOM = "\uFEFF";
    const blob = new Blob([BOM + csvContent], { type: 'text/csv;charset=utf-8;' });
    
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);
    link.setAttribute("href", url);
    link.setAttribute("download", `Reporte_Detallado_Consultas_${new Date().toLocaleDateString().replace(/\//g,'-')}.csv`);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  }




  function deleteInquiry(id) {
    if (confirm('¿Estás seguro de que deseas eliminar esta consulta?')) {
      let inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
      inquiries = inquiries.filter(i => i.id !== id);
      localStorage.setItem('inquiries', JSON.stringify(inquiries));
      renderInquiries();
    }
  }

  function openEditInq(id) {

    const inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    const inq = inquiries.find(i => i.id === id);
    if (!inq) return;

    document.getElementById('edit-inq-id').value = inq.id;
    document.getElementById('edit-inq-name').value = inq.name;
    document.getElementById('edit-inq-phone').value = inq.phone;
    document.getElementById('edit-inq-zone').value = inq.zone;
    document.getElementById('edit-inq-modal').style.display = 'flex';
    document.getElementById('save-inq-btn').style.display = 'block';
    document.getElementById('modal-inventory-content').innerHTML = '';
    // Mostrar campos
    document.getElementById('edit-inq-modal').querySelectorAll('div[style*="margin-bottom: 15px"]').forEach(d => d.style.display = 'block');
  }

  function showQuickInventory(zone) {
    const lotes = JSON.parse(localStorage.getItem('lotes')) || [];
    const filtered = lotes.filter(l => l.zona === zone);
    
    let html = `
      <div style="padding: 10px;">
        <h4 style="margin-bottom:15px; color: var(--green); border-bottom:1px solid #eee; padding-bottom:10px;">Inventario en ${zone}</h4>
        <div style="max-height: 350px; overflow-y: auto;">
    `;
    
    if (filtered.length === 0) {
      html += `<p style="text-align:center; padding:20px; color:var(--gray);">No hay lotes en esta ciudad.</p>`;
    } else {
      filtered.forEach(l => {
        html += `
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #f5f5f5;">
            <div>
              <div style="font-weight:700; font-size:13px;">${l.nombre}</div>
              <div style="font-size:11px; color:var(--gray);">${l.area}m² — $${Number(l.precio).toLocaleString()}</div>
            </div>
            <span style="font-size: 10px; padding: 2px 6px; border-radius: 50px; background: ${l.estado === 'Vendido' ? '#fee2e2' : '#e8f5e8'}; color: ${l.estado === 'Vendido' ? '#dc2626' : '#2d6a2d'}; font-weight:700;">${l.estado || 'Disponible'}</span>
          </div>
        `;
      });
    }
    
    html += `</div></div>`;
    
    const modal = document.getElementById('edit-inq-modal');
    modal.querySelector('h3').innerText = "Consulta de Inventario";
    // Ocultar campos de edición
    modal.querySelectorAll('div[style*="margin-bottom: 15px"]').forEach(d => d.style.display = 'none');
    document.getElementById('save-inq-btn').style.display = 'none';
    document.getElementById('modal-inventory-content').innerHTML = html;
    modal.style.display = 'flex';
  }





  function closeInqModal() {
    document.getElementById('edit-inq-modal').style.display = 'none';
  }


  function saveInqEdit() {
    const id = document.getElementById('edit-inq-id').value;
    let inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    const idx = inquiries.findIndex(i => i.id === id);

    if (idx !== -1) {
      inquiries[idx].name = document.getElementById('edit-inq-name').value;
      inquiries[idx].phone = document.getElementById('edit-inq-phone').value;
      inquiries[idx].zone = document.getElementById('edit-inq-zone').value;
      localStorage.setItem('inquiries', JSON.stringify(inquiries));
      closeInqModal();
      renderInquiries();
    }
  }

  // Persistencia de textos del dashboard
  document.querySelectorAll('.editable-dash').forEach(el => {
    const cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
    if (cfg[el.id]) el.innerHTML = cfg[el.id];

    el.addEventListener('input', () => {
      let cfg = JSON.parse(localStorage.getItem('siteConfig')) || {};
      cfg[el.id] = el.innerHTML;
      localStorage.setItem('siteConfig', JSON.stringify(cfg));
    });
  });

  // Check inicial
  checkNewInquiries();

  function reloadEditor() {
    const currentSrc = iframe.src;
    iframe.src = 'about:blank';
    setTimeout(() => {
      iframe.src = currentSrc + (currentSrc.includes('?') ? '&' : '?') + 'refresh=' + new Date().getTime();
    }, 100);
  }
</script>








</body>
</html>
