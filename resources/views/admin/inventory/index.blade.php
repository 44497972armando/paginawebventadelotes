<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestión de Inventario - Lotes en Remate</title>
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

  .project-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px; }
  .project-card { background: var(--white); border-radius: 16px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee; transition: transform .2s; }
  .project-card:hover { transform: translateY(-5px); }
  
  .project-type { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--gold); font-weight: 700; margin-bottom: 8px; }
  .project-name { font-family: 'Playfair Display', serif; font-size: 20px; margin-bottom: 12px; color: var(--dark); }
  .project-loc { font-size: 14px; color: var(--gray); margin-bottom: 20px; display: flex; align-items: center; gap: 6px; }
  
  .project-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px; }
  .stat-item { background: #f8fafc; padding: 12px; border-radius: 12px; text-align: center; }
  .stat-val { display: block; font-size: 18px; font-weight: 700; color: var(--green); }
  .stat-lbl { font-size: 11px; color: var(--gray); text-transform: uppercase; font-weight: 600; }

  .btn-view { display: block; width: 100%; text-align: center; padding: 12px; background: var(--dark); color: white; text-decoration: none; border-radius: 10px; font-weight: 600; font-size: 14px; }
  
  /* Modal Simple */
  .modal { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 100; }
  .modal.open { display: flex; }
  .modal-content { background: white; padding: 32px; border-radius: 20px; width: 400px; }
  .form-group { margin-bottom: 16px; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; }
  .form-group input, .form-group select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; }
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
    <a href="/ejemplo?view=home" class="nav-item">🏠 Página Principal</a>
    <a href="/ejemplo?view=login" class="nav-item">🔐 Editar Login</a>
    <a href="/admin/inventory" class="nav-item active">🗺️ Inventario de Lotes</a>
    <a href="/ejemplo?view=inq" class="nav-item">📨 Consultas de Clientes</a>
  </div>
</div>

<div class="main-content">
  <div class="header">
    <h1>Catálogo de Proyectos</h1>
    <button class="btn-primary" onclick="document.getElementById('modalProject').classList.add('open')">+ Nuevo Proyecto</button>
  </div>

  <div class="project-grid">
    @foreach($projects as $p)
    <div class="project-card">
      <div class="project-type">{{ $p->projectType->name }}</div>
      <h2 class="project-name">{{ $p->name }}</h2>
      <div class="project-loc">📍 {{ $p->location }}</div>
      
      <div class="project-stats">
        <div class="stat-item">
          <span class="stat-val">{{ $p->lots_count }}</span>
          <span class="stat-lbl">Lotes</span>
        </div>
        <div class="stat-item">
          <span class="stat-val">{{ $p->assets_count }}</span>
          <span class="stat-lbl">Fotos/Videos</span>
        </div>
      </div>

      <div style="display:flex; gap:10px;">
        <button class="btn-view" style="background:#eee; color:#333; flex:1;" onclick='openEditProjectModal(@json($p))'>✏️ Editar</button>
        <a href="{{ route('admin.inventory.project.show', $p->id) }}" class="btn-view" style="flex:2;">Ver Detalles y Lotes</a>
      </div>
    </div>
    @endforeach
  </div>
</div>

<!-- Modal Nuevo Proyecto -->
<div id="modalProject" class="modal">
  <div class="modal-content">
    <h2 style="margin-bottom:20px;">Nuevo Proyecto</h2>
    <form action="{{ route('admin.inventory.project.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Nombre del Proyecto</label>
        <input type="text" name="name" required placeholder="Ej. Lotes del Sol">
      </div>
      <div class="form-group">
        <label>Ubicación</label>
        <input type="text" name="location" required placeholder="Ej. Huancayo">
      </div>
      <div class="form-group">
        <label>Tipo de Proyecto</label>
        <select name="project_type_id" required>
          @foreach($types as $t)
            <option value="{{ $t->id }}">{{ $t->name }}</option>
          @endforeach
        </select>
      </div>
      <div style="display:flex; gap:10px; margin-top:24px;">
        <button type="button" class="btn-view" style="background:#eee; color:#333;" onclick="document.getElementById('modalProject').classList.remove('open')">Cancelar</button>
        <button type="submit" class="btn-primary" style="flex:1; justify-content:center;">Crear Proyecto</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editar Proyecto -->
<div id="modalEditProject" class="modal">
  <div class="modal-content">
    <h2 style="margin-bottom:20px;">Editar Proyecto</h2>
    <form id="editProjectForm" method="POST">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label>Nombre del Proyecto</label>
        <input type="text" name="name" id="editProjectName" required>
      </div>
      <div class="form-group">
        <label>Ubicación</label>
        <input type="text" name="location" id="editProjectLocation" required>
      </div>
      <div class="form-group">
        <label>Tipo de Proyecto</label>
        <select name="project_type_id" id="editProjectType" required>
          @foreach($types as $t)
            <option value="{{ $t->id }}">{{ $t->name }}</option>
          @endforeach
        </select>
      </div>
      <div style="display:flex; gap:10px; margin-top:24px;">
        <button type="button" class="btn-view" style="background:#eee; color:#333;" onclick="document.getElementById('modalEditProject').classList.remove('open')">Cancelar</button>
        <button type="submit" class="btn-primary" style="flex:1; justify-content:center;">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openEditProjectModal(project) {
    document.getElementById('editProjectName').value = project.name;
    document.getElementById('editProjectLocation').value = project.location || '';
    document.getElementById('editProjectType').value = project.project_type_id;
    document.getElementById('editProjectDescription').value = project.description || '';
    
    document.getElementById('editProjectForm').action = `/admin/inventory/project/${project.id}`;
    document.getElementById('modalEditProject').classList.add('open');
  }
</script>

</body>
</html>
