<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mis Lotes - Lotes en Remate</title>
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
  
  .btn-primary { background: var(--green); color: white; border: none; padding: 10px 20px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: background .2s; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
  .btn-primary:hover { background: var(--green-light); }

  .tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 30px; }
  .tab { padding: 10px 22px; border-radius: 50px; border: 2px solid #e0e0e0; background: var(--white); font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; color: var(--gray); }
  .tab.active, .tab:hover { background: var(--green); border-color: var(--green); color: white; }

  .zone-panel { display: none; }
  .zone-panel.active { display: block; animation: fadeIn .3s ease forwards; }

  @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

  .cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; }
  .card { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: relative; display: flex; flex-direction: column; }
  
  .card-img { position: relative; height: 180px; overflow: hidden; background: #f3f4f6; }
  .card-img img { width: 100%; height: 100%; object-fit: cover; }
  
  .btn-delete, .btn-edit { position: absolute; top: 12px; background: rgba(255, 255, 255, 0.9); border: none; width: 32px; height: 32px; border-radius: 50%; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10; transition: transform .2s, background .2s; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
  .btn-delete { right: 12px; color: #dc2626; }
  .btn-edit { right: 50px; color: var(--green); }
  .btn-delete:hover { background: #fee2e2; transform: scale(1.1); }
  .btn-edit:hover { background: var(--green-pale); transform: scale(1.1); }

  .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
  .modal-content { background: white; width: 100%; max-width: 700px; border-radius: 20px; padding: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.2); max-height: 90vh; overflow-y: auto; }
  .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
  .modal-close { cursor: pointer; font-size: 24px; color: var(--gray); }
  
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .form-group.full { grid-column: span 2; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--dark); }
  .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-group input:focus { border-color: var(--green); }


  .card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
  .card-zone { font-size: 11px; font-weight: 700; color: var(--green); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px; }
  .card-name { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; margin-bottom: 8px; color: var(--dark); line-height: 1.2; }
  .card-desc { font-size: 13px; color: var(--gray); line-height: 1.5; margin-bottom: 16px; flex: 1; }
  
  .card-specs { display: flex; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
  .spec { display: flex; align-items: center; gap: 4px; font-size: 12px; color: var(--gray); font-weight: 500; background: var(--light); padding: 4px 8px; border-radius: 4px; }
  
  .price { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 900; color: var(--dark); }
  
  .card .editable-item:hover { background: rgba(45, 106, 45, 0.05); outline: 1px dashed var(--green); border-radius: 4px; cursor: text; }
  .card-img.editable-bg:hover::after { content: '📸 Cambiar Foto'; position: absolute; inset: 0; background: rgba(0,0,0,0.4); color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; cursor: pointer; }

  
  .empty-state { text-align: center; padding: 60px 20px; color: var(--gray); background: white; border-radius: 16px; border: 2px dashed #e5e7eb; }
  .empty-state span { font-size: 40px; display: block; margin-bottom: 16px; }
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
    <a href="/lotes" class="nav-item">🗺️ Agregar lotes e imagenes</a>
  </div>
</div>

<div class="main-content">
  <div class="header">
    <h1>Inventario de Lotes por Zonas</h1>
    <div style="display: flex; gap: 10px; align-items: center;">
      <input type="text" id="districtFilter" placeholder="🔍 Filtrar por distrito..." oninput="renderLotes()" style="padding: 10px 15px; border: 2px solid #e5e7eb; border-radius: 50px; font-size: 14px; outline: none; width: 250px;">
      <a href="/lote-nuevo" class="btn-primary">+ Nuevo Lote</a>
    </div>

  </div>

  <div class="tabs" id="zoneTabs">
    <button class="tab active" onclick="showZone('Huancayo', this)">📍 Huancayo</button>
    <button class="tab" onclick="showZone('Jauja', this)">📍 Jauja</button>
    <button class="tab" onclick="showZone('Concepción', this)">📍 Concepción</button>
    <button class="tab" onclick="showZone('Mito', this)">📍 Mito</button>
    <button class="tab" onclick="showZone('Chupaca', this)">📍 Chupaca</button>
    <button class="tab" onclick="showZone('Cajas', this)">📍 Cajas</button>
  </div>

  <div id="lotsContainer">
    <!-- Renderizado por JS -->
  </div>

  <input type="file" id="editLotePhoto" style="display:none" accept="image/*">
  <input type="file" id="modalLotePhoto" style="display:none" accept="image/*">
</div>

<!-- MODAL DE EDICIÓN -->
<div class="modal-overlay" id="editModal">
  <div class="modal-content">
    <div class="modal-header">
      <h2 style="font-family: 'Playfair Display', serif;">Editar Detalles del Terreno</h2>
      <span class="modal-close" onclick="closeModal()">×</span>
    </div>
    <form id="editForm">
      <input type="hidden" id="editId">
      <div class="form-grid">
        <div class="form-group full">
          <label>Nombre del Proyecto</label>
          <input type="text" id="editNombre" required>
        </div>
        <div class="form-group">
          <label>Zona</label>
          <select id="editZona" required>
            <option value="Huancayo">Huancayo</option>
            <option value="Jauja">Jauja</option>
            <option value="Concepción">Concepción</option>
            <option value="Mito">Mito</option>
            <option value="Chupaca">Chupaca</option>
            <option value="Cajas">Cajas</option>
          </select>
        </div>
        <div class="form-group">
          <label>Área (m²)</label>
          <input type="number" id="editArea" required>
        </div>
        <div class="form-group">
          <label>Precio (USD)</label>
          <input type="number" id="editPrecio" required>
        </div>
        <div class="form-group">
          <label>Distrito</label>
          <input type="text" id="editDistrito" placeholder="Ej: El Tambo, Chilca, etc.">
        </div>
        <div class="form-group">
          <label>Tipo</label>
          <input type="text" id="editTipo" required>
        </div>

        <div class="form-group full">
          <label>Descripción</label>
          <textarea id="editDesc" rows="3" required></textarea>
        </div>
        <div class="form-group full">
          <label>Foto del Terreno</label>
          <div style="display: flex; gap: 10px; align-items: center;">
            <img id="editPreview" src="" style="width: 100px; height: 60px; object-fit: cover; border-radius: 8px;">
            <button type="button" class="btn-primary" style="background:var(--gold); font-size: 12px; padding: 8px 15px;" onclick="document.getElementById('modalLotePhoto').click()">Cambiar Imagen</button>
            <input type="hidden" id="editFotoBase64">
          </div>
        </div>
      </div>
      <div style="margin-top: 30px; display: flex; gap: 12px; justify-content: flex-end;">
        <button type="button" class="btn-cancel" onclick="closeModal()">Cancelar</button>
        <button type="submit" class="btn-primary">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>


<script>
  // Datos por defecto si el localStorage está vacío (Tomados del catálogo público)
  const defaultLotes = [
    { id: 'l1', nombre: 'Lote Residencial El Tambo', zona: 'Huancayo', distrito: 'El Tambo', area: '200', precio: '20000', tipo: 'Urbano', descripcion: 'Terreno plano en zona residencial, cerca al centro comercial. Servicios básicos disponibles.', foto: 'https://media.istockphoto.com/id/1324257674/es/foto/parcela-de-terreno-en-vista-a%C3%A9rea.jpg?s=1024x1024&w=is&k=20&c=7VeGkTeN80NJwv3_0ttAFZ2Bd_GD1BQiNoLqca5ISgQ=' },
    { id: 'l2', nombre: 'Lote Campo Ferial', zona: 'Huancayo', distrito: 'Huancayo', area: '250', precio: '20000', tipo: 'Comercial', descripcion: 'A pasos del Campo Ferial de Huancayo. Excelente ubicación para comercio o vivienda.', foto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg' },
    { id: 'l3', nombre: 'Lote Vista al Lago de Paca', zona: 'Jauja', distrito: 'Paca', area: '300', precio: '20000', tipo: 'Semirural', descripcion: 'Espectacular lote con vista al lago de Paca. Clima inigualable, entorno natural privilegiado.', foto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6d/Laguna_de_Paca_Jauja.jpg/640px-Laguna_de_Paca_Jauja.jpg' },
    { id: 'l4', nombre: 'Lote Urb. Los Jardines', zona: 'Concepción', distrito: 'Concepción', area: '200', precio: '20000', tipo: 'Urbano', descripcion: 'Urbanización nueva con todos los servicios. Tranquila, segura y con buenas vías de acceso.', foto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Valle_del_Mantaro.jpg/640px-Valle_del_Mantaro.jpg' },
    { id: 'l5', nombre: 'Lote Ecológico Mito', zona: 'Mito', distrito: 'Mito', area: '400', precio: '20000', tipo: 'Agrícola', descripcion: 'Zona ecológica privilegiada, aire puro y vegetación abundante. Perfecto para ecoturismo o descanso.', foto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4e/Junin_landscape_%28Peru%29.jpg/640px-Junin_landscape_%28Peru%29.jpg' }

  ];

  if (!localStorage.getItem('lotes')) {
    localStorage.setItem('lotes', JSON.stringify(defaultLotes));
  }

  let currentZone = 'Huancayo';

  function showZone(zone, btnElement) {
    currentZone = zone;
    
    // Actualizar tabs
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    if (btnElement) {
      btnElement.classList.add('active');
    } else {
      // Si se llama por primera vez sin click
      Array.from(document.querySelectorAll('.tab')).find(el => el.innerText.includes(zone))?.classList.add('active');
    }

    renderLotes();
  }

  function renderLotes() {
    const lotes = JSON.parse(localStorage.getItem('lotes')) || [];
    const container = document.getElementById('lotsContainer');
    const districtFilter = document.getElementById('districtFilter').value.toLowerCase();
    
    // Filtrar por zona y distrito
    const lotesFiltrados = lotes.filter(l => {
      const matchZone = l.zona === currentZone;
      const matchDistrict = (l.distrito || '').toLowerCase().includes(districtFilter);
      return matchZone && matchDistrict;
    });

    if (lotesFiltrados.length === 0) {

      container.innerHTML = `
        <div class="empty-state">
          <span>🍃</span>
          <h3>No hay terrenos en ${currentZone}</h3>
          <p style="margin-top:8px;">Haz clic en "Nuevo Lote" para agregar inventario a esta zona.</p>
        </div>
      `;
      return;
    }

    let html = `<div class="zone-panel active"><div class="cards-grid">`;

    lotesFiltrados.forEach(l => {
      const fotoUrl = l.foto ? l.foto : 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80';
      
      html += `
        <div class="card" data-id="${l.id}">
          <div class="card-actions">
            <button class="btn-edit" onclick="openEditModal('${l.id}')" title="Editar detalles">✏️</button>
            <button class="btn-delete" onclick="eliminarLote('${l.id}')" title="Eliminar terreno">🗑️</button>
          </div>
          <div class="card-img editable-bg" onclick="changeLotePhoto('${l.id}')">
            <img src="${fotoUrl}" id="img-${l.id}" alt="${l.nombre}" onerror="this.src='https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'">
          </div>
          <div class="card-body">
            <div class="card-zone">📍 ${l.zona} <span style="color:var(--gray); font-weight:400;">— ${l.distrito || 'Sin distrito'}</span></div>
            <div class="card-name editable-item" contenteditable="true" oninput="updateLoteField('${l.id}', 'nombre', this.innerText)">${l.nombre}</div>
            <div class="card-desc editable-item" contenteditable="true" oninput="updateLoteField('${l.id}', 'descripcion', this.innerText)">${l.descripcion}</div>

            <div class="card-specs">
              <span class="spec">📐 <span contenteditable="true" oninput="updateLoteField('${l.id}', 'area', this.innerText)">${l.area}</span> m²</span>
              <span class="spec">🏷️ <span contenteditable="true" oninput="updateLoteField('${l.id}', 'tipo', this.innerText)">${l.tipo}</span></span>
            </div>
            <div class="card-footer">
              <div class="price">$<span contenteditable="true" oninput="updateLoteField('${l.id}', 'precio', this.innerText.replace(/[^0-9]/g, ''))">${Number(l.precio).toLocaleString()}</span> USD</div>
            </div>
          </div>
        </div>
      `;
    });

    html += `</div></div>`;
    container.innerHTML = html;
  }

  function updateLoteField(id, field, value) {
    let lotes = JSON.parse(localStorage.getItem('lotes')) || [];
    const index = lotes.findIndex(l => l.id === id);
    if (index !== -1) {
      lotes[index][field] = value;
      localStorage.setItem('lotes', JSON.stringify(lotes));
    }
  }

  let editingLoteId = null;
  function changeLotePhoto(id) {
    editingLoteId = id;
    document.getElementById('editLotePhoto').click();
  }

  document.getElementById('editLotePhoto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file && editingLoteId) {
      const reader = new FileReader();
      reader.onload = function(event) {
        const base64 = event.target.result;
        updateLoteField(editingLoteId, 'foto', base64);
        document.getElementById(`img-${editingLoteId}`).src = base64;
      };
      reader.readAsDataURL(file);
    }
  });

  // Lógica de Modal
  function openEditModal(id) {
    const lotes = JSON.parse(localStorage.getItem('lotes')) || [];
    const lote = lotes.find(l => l.id === id);
    if (!lote) return;

    document.getElementById('editId').value = lote.id;
    document.getElementById('editNombre').value = lote.nombre;
    document.getElementById('editZona').value = lote.zona;
    document.getElementById('editDistrito').value = lote.distrito || '';
    document.getElementById('editArea').value = lote.area;

    document.getElementById('editPrecio').value = lote.precio;
    document.getElementById('editTipo').value = lote.tipo;
    document.getElementById('editDesc').value = lote.descripcion;
    document.getElementById('editPreview').src = lote.foto || '';
    document.getElementById('editFotoBase64').value = lote.foto || '';

    document.getElementById('editModal').style.display = 'flex';
  }

  function closeModal() {
    document.getElementById('editModal').style.display = 'none';
  }

  document.getElementById('modalLotePhoto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        document.getElementById('editPreview').src = event.target.result;
        document.getElementById('editFotoBase64').value = event.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('editId').value;
    let lotes = JSON.parse(localStorage.getItem('lotes')) || [];
    const idx = lotes.findIndex(l => l.id === id);
    
    if (idx !== -1) {
      lotes[idx].nombre = document.getElementById('editNombre').value;
      lotes[idx].zona = document.getElementById('editZona').value;
      lotes[idx].distrito = document.getElementById('editDistrito').value;
      lotes[idx].area = document.getElementById('editArea').value;

      lotes[idx].precio = document.getElementById('editPrecio').value;
      lotes[idx].tipo = document.getElementById('editTipo').value;
      lotes[idx].descripcion = document.getElementById('editDesc').value;
      lotes[idx].foto = document.getElementById('editFotoBase64').value;
      
      localStorage.setItem('lotes', JSON.stringify(lotes));
      closeModal();
      renderLotes();
    }
  });

  function eliminarLote(id) {
    if(confirm('¿Estás seguro de que deseas eliminar este terreno del inventario?')) {
      let lotes = JSON.parse(localStorage.getItem('lotes')) || [];
      lotes = lotes.filter(l => l.id !== id);
      localStorage.setItem('lotes', JSON.stringify(lotes));
      renderLotes(); // re-render la zona actual
    }
  }



  // Render inicial
  showZone('Huancayo', document.querySelector('.tab'));
</script>

</body>
</html>
