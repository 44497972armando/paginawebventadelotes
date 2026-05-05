<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Usuario - Lotes en Remate</title>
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
    <a href="#" class="nav-item active" id="btn-visual-home">🏠 Editar Principal</a>
    <a href="#" class="nav-item" id="btn-visual-login">🔐 Editar Login</a>
    <a href="#" class="nav-item" id="btn-inquiries">📨 Consultas de Clientes</a>
    <a href="/lotes" class="nav-item">🗺️ Agregar lotes e imagenes</a>
  </div>
  <a href="{{ url('/') }}" class="logout-btn" style="margin-top: auto;">Cerrar Sesión</a>
</div>

<div class="main-content" style="padding: 20px; display: flex; flex-direction: column; overflow: hidden; height: 100vh;">
  <div class="header" style="margin-bottom: 20px;">
    <div>
      <h1 style="margin-bottom: 5px;">Editor Visual 🎨</h1>
      <p style="color: var(--gray); font-size: 14px;">Haz clic sobre cualquier texto en la vista inferior para editarlo. Haz clic en la foto de portada para cambiarla. Los cambios se guardan automáticamente.</p>
    </div>
    <div class="user-profile">
      <span>usuario@ejemplo.com</span>
      <div class="user-avatar">U</div>
    </div>
  </div>
  
  <div id="visual-editor-container" style="flex: 1; border: 4px solid var(--green); border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
    <iframe id="site-iframe" src="/?edit=true" style="width: 100%; height: 100%; border: none;"></iframe>
  </div>

  <div id="inquiries-container" style="display: none; flex: 1; background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-y: auto;">
    <h2 style="margin-bottom: 20px; font-family: 'Playfair Display', serif;">📨 Consultas Recibidas</h2>
    <div id="inquiries-list">
      <!-- Tabla de consultas -->
    </div>
  </div>
</div>

<!-- MODAL EDICIÓN CONSULTA -->
<div id="edit-inq-modal" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 2000;">
  <div style="background: white; padding: 30px; border-radius: 16px; width: 400px; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
    <h3 style="margin-bottom: 20px; font-family: 'Playfair Display', serif;">Editar Consulta</h3>
    <input type="hidden" id="edit-inq-id">
    <div style="margin-bottom: 15px;">
      <label style="display: block; font-size: 13px; margin-bottom: 5px;">Nombre</label>
      <input type="text" id="edit-inq-name" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
      <label style="display: block; font-size: 13px; margin-bottom: 5px;">Teléfono</label>
      <input type="text" id="edit-inq-phone" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
      <label style="display: block; font-size: 13px; margin-bottom: 5px;">Zona</label>
      <input type="text" id="edit-inq-zone" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    <div style="display: flex; gap: 10px; margin-top: 20px;">
      <button onclick="closeInqModal()" style="flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer;">Cancelar</button>
      <button onclick="saveInqEdit()" style="flex: 1; padding: 10px; border: none; border-radius: 8px; cursor: pointer; background: var(--green); color: white;">Guardar</button>
    </div>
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
    setActive(btnHome, "Editor Principal 🏠");
  });

  btnLogin.addEventListener('click', (e) => {
    e.preventDefault();
    showView('visual');
    iframe.src = "/ingreso?edit=true";
    setActive(btnLogin, "Editor Login 🔐");
  });

  btnInq.addEventListener('click', (e) => {
    e.preventDefault();
    showView('inq');
    renderInquiries();
    setActive(btnInq, "Consultas de Clientes 📨");
  });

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
    const inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
    const container = document.getElementById('inquiries-list');

    if (inquiries.length === 0) {
      container.innerHTML = '<div style="text-align:center; padding: 40px; color: var(--gray);">Aún no hay consultas registradas.</div>';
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
      html += `
        <tr style="border-bottom: 1px solid #eee;">
          <td style="padding: 12px; font-size: 14px;"><strong>${inq.name}</strong></td>
          <td style="padding: 12px; font-size: 14px;"><a href="https://wa.me/${inq.phone.replace(/\D/g, '')}" target="_blank" style="color: var(--green); text-decoration:none;">📱 ${inq.phone}</a></td>
          <td style="padding: 12px; font-size: 14px;">📍 ${inq.zone}</td>
          <td style="padding: 12px; font-size: 14px; color: var(--gray);">${inq.message || '-'}</td>
          <td style="padding: 12px; font-size: 14px; color: var(--gray); font-size: 12px;">${inq.date}</td>
          <td style="padding: 12px; text-align: center; display: flex; gap: 8px; justify-content: center;">
            <button onclick="openEditInq('${inq.id}')" style="background: none; border: none; cursor: pointer; font-size: 16px;" title="Editar">✏️</button>
            <button onclick="deleteInquiry('${inq.id}')" style="background: none; border: none; cursor: pointer; font-size: 16px;" title="Eliminar">🗑️</button>
          </td>
        </tr>
      `;
    });

    html += '</tbody></table>';
    container.innerHTML = html;
  }

  function deleteInquiry(id) {
    if (confirm('¿Estás seguro de eliminar esta consulta?')) {
      let inquiries = JSON.parse(localStorage.getItem('inquiries')) || [];
      inquiries = inquiries.filter(inq => inq.id !== id);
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
</script>





</body>
</html>
