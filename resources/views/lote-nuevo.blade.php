<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro de Lote - Lotes en Remate</title>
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
  .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 14px; transition: border-color .2s; outline: none; }
  .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--green); }
  
  .btn-submit { background: var(--green); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s; }
  .btn-submit:hover { background: var(--green-light); }
  .btn-cancel { background: #f3f4f6; color: var(--gray); border: none; padding: 12px 24px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .2s; text-decoration: none; }
  .btn-cancel:hover { background: #e5e7eb; }
  
  .form-actions { display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #eee; padding-top: 20px; margin-top: 10px; }

  .photo-preview { width: 100%; height: 200px; background: #f3f4f6; border-radius: 8px; border: 2px dashed #d1d5db; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-top: 10px; }
  .photo-preview img { width: 100%; height: 100%; object-fit: cover; display: none; }
  .photo-preview span { color: var(--gray); font-size: 14px; font-weight: 500; }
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
    <h1>Agregar Nuevo Lote</h1>
  </div>

  <div class="form-container">
    <form id="loteForm">
      
      <div class="form-section">
        <h2>Información General</h2>
        <div class="form-grid">
          <div class="form-group full">
            <label>Nombre del Proyecto / Título del Lote</label>
            <input type="text" id="nombre" placeholder="Ej. Lote Residencial El Tambo" required>
          </div>
          <div class="form-group">
            <label>Zona</label>
            <select id="zona" required>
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
            <input type="number" id="area" placeholder="Ej. 200" required>
          </div>
          <div class="form-group">
            <label>Precio de Remate (USD)</label>
            <input type="number" id="precio" placeholder="Ej. 20000" required>
          </div>
          <div class="form-group">
            <label>Tipo de Terreno</label>
            <select id="tipo">
              <option value="Urbano">Urbano</option>
              <option value="Residencial">Residencial</option>
              <option value="Agrícola">Agrícola</option>
              <option value="Comercial">Comercial</option>
              <option value="Industrial">Industrial</option>
              <option value="Semirural">Semirural</option>
            </select>
          </div>
          <div class="form-group full">
            <label>Descripción Corta</label>
            <textarea id="descripcion" rows="2" placeholder="Terreno plano en zona residencial, cerca al centro comercial..." required></textarea>
          </div>
        </div>
      </div>

      <div class="form-section">
        <h2>Fotografía del Terreno</h2>
        <div class="form-grid" style="display: block;">
          <div class="form-group">
            <label>Fotografía del Terreno (Cargar desde PC o URL)</label>
            <div style="display: flex; gap: 10px; margin-bottom: 10px;">
              <input type="url" id="fotoUrl" placeholder="https://ejemplo.com/foto.jpg" style="flex:1;" onchange="previewImage()">
              <button type="button" class="btn-primary" style="background:var(--gold);" onclick="document.getElementById('fotoFile').click()">📂 Subir de PC</button>
              <input type="file" id="fotoFile" style="display:none" accept="image/*" onchange="handleFileSelect(this)">
            </div>
            <p style="font-size: 12px; color: var(--gray);">Pega un enlace o sube una foto desde tu ordenador.</p>
          </div>
          <div class="photo-preview" id="photoPreview">
            <span>Vista previa de la imagen</span>
            <img id="imgPreview" src="" alt="Vista previa">
          </div>
        </div>
      </div>

      <div class="form-actions">
        <a href="/lotes" class="btn-cancel">Cancelar</a>
        <button type="submit" class="btn-submit">Guardar Lote</button>
      </div>

    </form>
  </div>
</div>

<script>
  function handleFileSelect(input) {
    const file = input.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('fotoUrl').value = e.target.result;
        previewImage();
      };
      reader.readAsDataURL(file);
    }
  }

  function previewImage() {
    const url = document.getElementById('fotoUrl').value;
    const img = document.getElementById('imgPreview');
    const span = document.querySelector('#photoPreview span');
    
    if(url) {
      img.src = url;
      img.style.display = 'block';
      span.style.display = 'none';
      
      // Handle image error
      img.onerror = function() {
        img.style.display = 'none';
        span.style.display = 'block';
        span.innerText = 'Error al cargar la imagen.';
        span.style.color = '#dc2626';
      };
    } else {
      img.style.display = 'none';
      span.style.display = 'block';
      span.innerText = 'Vista previa de la imagen';
    }
  }


  document.getElementById('loteForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const lote = {
      id: 'lote_' + Date.now(),
      nombre: document.getElementById('nombre').value,
      zona: document.getElementById('zona').value,
      area: document.getElementById('area').value,
      precio: document.getElementById('precio').value,
      tipo: document.getElementById('tipo').value,
      descripcion: document.getElementById('descripcion').value,
      foto: document.getElementById('fotoUrl').value
    };

    let lotes = JSON.parse(localStorage.getItem('lotes')) || [];
    lotes.push(lote);
    localStorage.setItem('lotes', JSON.stringify(lotes));
    
    alert('Lote guardado exitosamente.');
    window.location.href = '/lotes';
  });
</script>

</body>
</html>
