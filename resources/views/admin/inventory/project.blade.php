<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $project->name }} - Gestión</title>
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
    --red: #dc2626;
    --red-pale: #fef2f2;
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
  .nav-item:hover { background: var(--green-pale); color: var(--green); }
  
  .main-content { flex: 1; padding: 40px; overflow-y: auto; }
  .breadcrumb { font-size: 13px; color: var(--gray); margin-bottom: 10px; }
  .breadcrumb a { color: var(--green); text-decoration: none; font-weight: 600; }
  
  .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
  h1 { font-family: 'Playfair Display', serif; font-size: 32px; color: var(--dark); }
  
  .project-info { background: var(--white); border-radius: 16px; padding: 24px; margin-bottom: 30px; display: flex; gap: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
  .info-block label { display: block; font-size: 11px; text-transform: uppercase; color: var(--gray); font-weight: 700; margin-bottom: 4px; }
  .info-block span { font-size: 16px; font-weight: 600; color: var(--dark); }

  .section-title { font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
  
  .lots-container { background: var(--white); border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; }
  table { width: 100%; border-collapse: collapse; }
  th { text-align: left; padding: 16px 20px; font-size: 13px; font-weight: 700; background: #fafafa; border-bottom: 2px solid #eee; }
  td { padding: 16px 20px; font-size: 14px; border-bottom: 1px solid #eee; }
  
  .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
  .badge-libre { background: var(--green-pale); color: var(--green); }
  .badge-vendido { background: var(--red-pale); color: var(--red); }

  .btn-action { background: var(--green); color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; }
  
  .assets-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-top: 20px; }
  .asset-item { position: relative; border-radius: 10px; overflow: hidden; height: 120px; border: 1px solid #eee; }
  .asset-item img { width: 100%; height: 100%; object-fit: cover; }
  
  /* Modal */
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
  <div class="breadcrumb">
    <a href="/admin/inventory">Inventario</a> / {{ $project->name }}
  </div>
  
  <div class="header">
    <h1>{{ $project->name }}</h1>
    <div style="display:flex; gap:10px;">
      <button class="btn-action" style="background:var(--green);" onclick="document.getElementById('modalEditProject').classList.add('open')">✏️ Editar Proyecto</button>
      <button class="btn-action" style="background:var(--dark);" onclick="document.getElementById('modalLot').classList.add('open')">+ Agregar Lote</button>
    </div>
  </div>

  @if(session('success'))
  <div style="background:#f0fdf4; border:1px solid #86efac; border-radius:10px; padding:14px 20px; margin-bottom:20px; color:#166534; font-weight:600; display:flex; align-items:center; gap:8px;">
    ✅ {{ session('success') }}
  </div>
  @endif

  <div class="project-info" style="flex-wrap:wrap; gap:20px;">
    <div class="info-block">
      <label>Ubicación</label>
      <span>{{ $project->location ?? '—' }}</span>
    </div>
    <div class="info-block">
      <label>Tipo</label>
      <span>{{ $project->projectType->name }}</span>
    </div>
    <div class="info-block">
      <label>Estado</label>
      <span>{{ $project->project_status ?? 'Venta activa' }}</span>
    </div>
    <div class="info-block">
      <label>Estado Legal</label>
      <span>{{ $project->legal_status ?? 'Habilitado' }}</span>
    </div>
    <div class="info-block">
      <label>Fecha de Entrega</label>
      <span>{{ $project->delivery_date ? \Carbon\Carbon::parse($project->delivery_date)->format('d/m/Y') : '—' }}</span>
    </div>
    <div class="info-block">
      <label>Unidades Totales</label>
      <span>{{ $project->total_units ?? 0 }}</span>
    </div>
    <div class="info-block">
      <label>Lotes Registrados</label>
      <span>{{ $project->lots->count() }}</span>
    </div>
  </div>

  <h2 class="section-title">📦 Lotes del Proyecto</h2>
  <div class="lots-container">
    <table>
      <thead>
        <tr>
          <th>Lote</th>
          <th>Manzana</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($project->lots as $lot)
        <tr>
          <td><strong>{{ $lot->name }}</strong></td>
          <td>{{ $lot->block ? $lot->block->name : '-' }}</td>
          <td>
            <span class="badge badge-{{ strtolower($lot->status->code) }}">
              {{ $lot->status->name }}
            </span>
          </td>
          <td>
            <div style="display:flex; gap:5px;">
              <button class="btn-action" style="background:none; color:var(--green); border:1px solid #eee;" onclick='openEditLotModal(@json($lot))'>Editar</button>
              <form action="{{ route('admin.inventory.project.lot.destroy', [$project->id, $lot->id]) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este lote? Se borrarán sus imágenes también.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action" style="background:none; color:var(--red); border:1px solid #eee;">🗑️</button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4" style="text-align:center; padding: 40px; color:var(--gray);">Este proyecto aún no tiene lotes.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Sección Multimedia Rediseñada -->
  <h2 class="section-title" style="margin-top:40px;">🎬 Multimedia del Proyecto</h2>
  <div style="background: var(--white); border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); overflow: hidden; margin-bottom: 30px; border: 1px solid #eee;">
    <!-- Grupo Imágenes (Colapsable) -->
    <div style="padding: 20px; border-bottom: 1px solid #f1f5f9;">
      <div onclick="toggleVideoGroup('projectImages')" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; cursor: pointer; user-select: none;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="width: 36px; height: 36px; border-radius: 8px; background: #fff1f2; display: flex; align-items: center; justify-content: center; color: #e11d48;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
          </div>
          <span style="font-weight: 700; color: var(--dark); font-size: 15px;">Galería de Imágenes</span>
          <span style="background: #f1f5f9; padding: 2px 8px; border-radius: 20px; font-size: 11px; color: #64748b; font-weight: 600;">{{ $project->assets->where('lot_id', null)->where('kind', 'image')->count() }}</span>
        </div>
          <button onclick="event.stopPropagation(); openProjectAssetModal('image')" class="btn-action" style="padding: 6px 14px; font-size: 12px; background: #fdf2f8; color: #db2777; border: none;">+ Añadir Foto</button>
        </div>
      </div>
      
      <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        @php
          $projectImages = $project->assets->where('lot_id', null)->where('kind', 'image');
          $firstImg = $projectImages->first();
          $otherImgs = $projectImages->skip(1);
        @endphp

        @if($firstImg)
        <div class="asset-item" onclick="toggleVideoGroup('projectImages')"
             style="position:relative; background:#f8fafc; border-radius:12px; overflow:hidden; width:120px; height:120px; border: 2px solid #db2777; cursor:pointer; box-shadow: 0 4px 10px rgba(219,39,119,0.15);">
            <img src="{{ route('api.v1.web.projects.assets.show', [$project->id, $firstImg->id]) }}" style="width:100%; height:100%; object-fit:cover;">
            <form action="{{ route('admin.inventory.asset.destroy', $firstImg->id) }}" method="POST" style="position:absolute; top:4px; right:4px;" onclick="event.stopPropagation();">
                @csrf @method('DELETE')
                <button type="submit" style="background:#ef4444; color:white; border:none; width:22px; height:22px; border-radius:50%; cursor:pointer; font-size:12px; display:flex; align-items:center; justify-content:center;" onclick="return confirm('¿Eliminar?')">×</button>
            </form>
            <div style="position:absolute; bottom:0; left:0; right:0; background:rgba(219,39,119,0.9); color:white; font-size:9px; text-align:center; padding:2px; font-weight:800;">VISTA PREVIA</div>
        </div>
        @endif
      </div>

      <div id="projectImages" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out;">
        <div class="assets-grid" style="display: flex; flex-wrap: wrap; gap: 10px; padding: 15px 0;">
          @foreach($otherImgs as $asset)
          <div class="asset-item" onclick="openAssetImageViewer('{{ route('api.v1.web.projects.assets.show', [$project->id, $asset->id]) }}', '{{ str_replace("'", "\\'", $asset->title ?: 'Imagen') }}')"
               style="position:relative; background:#f8fafc; border-radius:12px; overflow:hidden; width:120px; height:120px; border: 1px solid #e2e8f0; cursor:pointer;">
              <img src="{{ route('api.v1.web.projects.assets.show', [$project->id, $asset->id]) }}" style="width:100%; height:100%; object-fit:cover;">
              <form action="{{ route('admin.inventory.asset.destroy', $asset->id) }}" method="POST" style="position:absolute; top:4px; right:4px;" onclick="event.stopPropagation();">
                  @csrf @method('DELETE')
                  <button type="submit" style="background:#ef4444; color:white; border:none; width:22px; height:22px; border-radius:50%; cursor:pointer; font-size:12px; display:flex; align-items:center; justify-content:center;" onclick="return confirm('¿Eliminar?')">×</button>
              </form>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Grupo Videos (Colapsable) -->
    <div style="background: #f8fafc;">
      <div onclick="toggleVideoGroup('projectVideos')" style="padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; user-select: none;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div style="width: 36px; height: 36px; border-radius: 8px; background: #eef2ff; display: flex; align-items: center; justify-content: center; color: #4f46e5;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
          </div>
          <span style="font-weight: 700; color: var(--dark); font-size: 15px;">Contenido en Video</span>
          <span style="background: #e0e7ff; padding: 2px 8px; border-radius: 20px; font-size: 11px; color: #4338ca; font-weight: 600;">{{ $project->assets->where('lot_id', null)->where('kind', 'video')->count() }}</span>
        </div>
        <div style="display: flex; align-items: center; gap: 15px;">
           <button onclick="event.stopPropagation(); openProjectAssetModal('video')" class="btn-action" style="padding: 6px 14px; font-size: 12px; background: #e0e7ff; color: #4338ca; border: none;">+ Subir Video</button>
        </div>
      </div>
      
      <div style="padding: 0 20px 15px; display: flex; flex-wrap: wrap; gap: 10px;">
        @php
          $projectVideos = $project->assets->where('lot_id', null)->where('kind', 'video');
          $firstVideo = $projectVideos->first();
          $otherVideos = $projectVideos->skip(1);
        @endphp

        @if($firstVideo)
          <div class="asset-item" onclick="toggleVideoGroup('projectVideos')" 
               style="position:relative; background:#000; border-radius:12px; overflow:hidden; width:140px; height:100px; cursor:pointer; border: 2px solid #6366f1; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);">
            <video muted preload="metadata" style="width:100%; height:100%; object-fit:cover;">
              <source src="{{ route('api.v1.web.projects.assets.show', [$project->id, $firstVideo->id]) }}" type="video/mp4">
            </video>
            <div style="position:absolute; inset:0; background:rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center;">
              <div onclick="event.stopPropagation(); openAssetVideoViewer('{{ route('api.v1.web.projects.assets.show', [$project->id, $firstVideo->id]) }}', '{{ addslashes($firstVideo->title ?: 'Video Principal') }}')" 
                   style="width:36px; height:36px; border-radius:50%; background:white; display:flex; align-items:center; justify-content:center; color: #000; cursor:pointer; transition: transform 0.2s; box-shadow: 0 4px 12px rgba(0,0,0,0.3);" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
              </div>
            </div>
            <form action="{{ route('admin.inventory.asset.destroy', $firstVideo->id) }}" method="POST" style="position:absolute; top:4px; right:4px;" onclick="event.stopPropagation();">
                @csrf @method('DELETE')
                <button type="submit" style="background:#ef4444; color:white; border:none; width:22px; height:22px; border-radius:50%; cursor:pointer; font-size:12px; display:flex; align-items:center; justify-content:center;" onclick="return confirm('¿Eliminar?')">×</button>
            </form>
            <div style="position:absolute; bottom:0; left:0; right:0; background:rgba(99,102,241,0.9); color:white; font-size:9px; text-align:center; padding:2px; font-weight:800;">VISTA PREVIA</div>
          </div>
        @endif
      </div>
      
      <div id="projectVideos" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; padding: 0 20px;">
        <div class="assets-grid" style="display: flex; flex-wrap: wrap; gap: 10px; padding-bottom: 20px;">
          @foreach($otherVideos as $asset)
          <div class="asset-item" onclick="openAssetVideoViewer('{{ route('api.v1.web.projects.assets.show', [$project->id, $asset->id]) }}', '{{ addslashes($asset->title ?: 'Video') }}')" 
               style="position:relative; background:#000; border-radius:12px; overflow:hidden; width:140px; height:100px; cursor:pointer; border: 1px solid #334155;">
            <video muted preload="metadata" style="width:100%; height:100%; object-fit:cover;">
              <source src="{{ route('api.v1.web.projects.assets.show', [$project->id, $asset->id]) }}" type="video/mp4">
            </video>
            <div style="position:absolute; inset:0; background:rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center;">
              <div style="width:28px; height:28px; border-radius:50%; background:white; display:flex; align-items:center; justify-content:center; color: #000;">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
              </div>
            </div>
            <form action="{{ route('admin.inventory.asset.destroy', $asset->id) }}" method="POST" style="position:absolute; top:4px; right:4px;" onclick="event.stopPropagation();">
                @csrf @method('DELETE')
                <button type="submit" style="background:#ef4444; color:white; border:none; width:22px; height:22px; border-radius:50%; cursor:pointer; font-size:12px; display:flex; align-items:center; justify-content:center;" onclick="return confirm('¿Eliminar?')">×</button>
            </form>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

<!-- Modal Nuevo Lote -->
<div id="modalLot" class="modal">
  <div class="modal-content">
    <h2 style="margin-bottom:20px;">Agregar Nuevo Lote</h2>
    <form action="{{ route('admin.inventory.project.lot.store', $project->id) }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Nombre/Número del Lote</label>
        <input type="text" name="name" required placeholder="Ej. Lote 01">
      </div>
      <div class="form-group">
        <label>Manzana (Opcional)</label>
        <select name="block_id">
          <option value="">Sin manzana</option>
          @foreach($project->blocks as $b)
            <option value="{{ $b->id }}">{{ $b->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Estado Inicial</label>
        <select name="status_id" required>
          @foreach($statuses as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
          @endforeach
        </select>
      </div>
      <div style="display:flex; gap:10px; margin-top:24px;">
        <button type="button" class="btn-action" style="background:#eee; color:#333; flex:1;" onclick="document.getElementById('modalLot').classList.remove('open')">Cancelar</button>
        <button type="submit" class="btn-action" style="flex:1;">Guardar Lote</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Editar Lote -->
<div id="modalEditLot" class="modal" style="z-index: 105;">
  <div class="modal-content" style="max-height: 90vh; overflow-y: auto; width:500px;">
    <h2 style="margin-bottom:20px;">Editar Lote y Multimedia</h2>
    
    <form id="editLotForm" method="POST" style="margin-bottom:30px; padding-bottom:20px; border-bottom:1px solid #eee;">
      @csrf
      @method('PUT')
      <div style="display:flex; gap:10px;">
        <div class="form-group" style="flex:1;">
          <label>Nombre/Número</label>
          <input type="text" name="name" id="editLotName" required>
        </div>
        <div class="form-group" style="flex:1;">
          <label>Manzana</label>
          <select name="block_id" id="editLotBlock">
            <option value="">Sin manzana</option>
            @foreach($project->blocks as $b)
              <option value="{{ $b->id }}">{{ $b->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div style="display:flex; gap:10px;">
        <div class="form-group" style="flex:1;">
          <label>Área (m²)</label>
          <input type="number" step="0.01" name="area" id="editLotArea">
        </div>
        <div class="form-group" style="flex:1;">
          <label>Precio ($)</label>
          <input type="number" step="0.01" name="price" id="editLotPrice">
        </div>
      </div>
      <div class="form-group">
        <label>Estado</label>
        <select name="status_id" id="editLotStatus" required>
          @foreach($statuses as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
          @endforeach
        </select>
      </div>
      <div style="display:flex; gap:10px; margin-top:10px;">
        <button type="submit" class="btn-action" style="width:100%; background:var(--green);">Guardar Cambios del Lote</button>
      </div>
    </form>

    <div style="margin-bottom:20px;">
      <h3 style="font-size:18px; font-family: 'Playfair Display', serif; margin-bottom:15px; display:flex; align-items:center; gap:8px;">🎬 Multimedia del Lote</h3>
      
      <!-- Galería de Fotos Lote (Colapsable) -->
      <div style="background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 16px; overflow: hidden;">
        <div onclick="toggleVideoGroup('lotImagesContainer')" style="padding: 12px 15px; display: flex; justify-content: space-between; align-items: center; background: #fffbff; cursor: pointer;">
          <div style="display: flex; align-items: center; gap: 10px;">
            <div style="color: #db2777;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg></div>
            <span style="font-weight: 700; font-size: 14px; color: #9d174d;">Fotos del Inmueble</span>
          </div>
          <div style="display: flex; align-items: center; gap: 10px;">
            <button type="button" onclick="event.stopPropagation(); document.getElementById('lotImageFileInput').click()" class="btn-action" style="padding: 4px 12px; font-size: 11px; background: #db2777; color: #fff; border: none;">+ Añadir</button>
          </div>
          <form id="uploadLotImageForm" method="POST" enctype="multipart/form-data" style="display:none;">
            @csrf <input type="hidden" name="media_type" value="image">
            <input type="file" id="lotImageFileInput" name="file" accept="image/*" onchange="this.form.submit()">
          </form>
        </div>
        <div id="lotImagesContainer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; padding: 0 12px;">
           <div id="lotImagesGrid" style="display:flex; flex-wrap:wrap; gap:8px; padding-bottom: 12px; padding-top: 12px;"></div>
        </div>
      </div>

      <!-- Videos Lote (Colapsable) -->
      <div style="background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden;">
        <div onclick="toggleVideoGroup('lotVideosContainer')" style="padding: 12px 15px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; background: #f5f3ff;">
          <div style="display: flex; align-items: center; gap: 10px;">
            <div style="color: #6366f1;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg></div>
            <span style="font-weight: 700; font-size: 14px; color: #4338ca;">Videos del Inmueble</span>
          </div>
          <div style="display: flex; align-items: center; gap: 10px;">
            <button type="button" onclick="event.stopPropagation(); document.getElementById('lotVideoFileInput').click()" class="btn-action" style="padding: 4px 12px; font-size: 11px; background: #6366f1; color: #fff; border: none;">+ Añadir</button>
          </div>
          <form id="uploadLotVideoForm" method="POST" enctype="multipart/form-data" style="display:none;">
            @csrf <input type="hidden" name="media_type" value="video">
            <input type="file" id="lotVideoFileInput" name="file" accept="video/*" onchange="this.form.submit()">
          </form>
        </div>
        <div id="lotVideosContainer" style="max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out; padding: 0 12px;">
           <div id="lotVideosGrid" style="display:flex; flex-wrap:wrap; gap:8px; padding-bottom: 12px; padding-top: 12px;"></div>
        </div>
      </div>
    </div>

    <button type="button" class="btn-action" style="background:#eee; color:#333; width:100%;" onclick="document.getElementById('modalEditLot').classList.remove('open')">Cerrar</button>
  </div>
</div>

<!-- Modal Nuevo Media (Proyecto) -->
<div id="modalAssetImage" class="modal">
  <div class="modal-content">
    <h2 style="margin-bottom:20px;">Subir Imagen General</h2>
    <form action="{{ route('admin.inventory.project.asset.store', $project->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="media_type" value="image">
      <div class="form-group">
        <label>Título (Opcional)</label>
        <input type="text" name="title" placeholder="Ej. Vista Panorámica">
      </div>
      <div class="form-group">
        <label>Archivo de Imagen</label>
        <input type="file" name="file" required accept="image/*">
      </div>
      <div style="display:flex; gap:10px; margin-top:24px;">
        <button type="button" class="btn-action" style="background:#eee; color:#333; flex:1;" onclick="document.getElementById('modalAssetImage').classList.remove('open')">Cancelar</button>
        <button type="submit" class="btn-action" style="flex:1;">Subir Imagen</button>
      </div>
    </form>
  </div>
</div>

<div id="modalAssetVideo" class="modal">
  <div class="modal-content">
    <h2 style="margin-bottom:20px;">Subir Video General</h2>
    <form action="{{ route('admin.inventory.project.asset.store', $project->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="media_type" value="video">
      <div class="form-group">
        <label>Título (Opcional)</label>
        <input type="text" name="title" placeholder="Ej. Recorrido aéreo">
      </div>
      <div class="form-group">
        <label>Archivo de Video</label>
        <input type="file" name="file" required accept="video/*">
      </div>
      <div style="display:flex; gap:10px; margin-top:24px;">
        <button type="button" class="btn-action" style="background:#eee; color:#333; flex:1;" onclick="document.getElementById('modalAssetVideo').classList.remove('open')">Cancelar</button>
        <button type="submit" class="btn-action" style="flex:1;">Subir Video</button>
      </div>
    </form>
  </div>
</div>

<div id="assetVideoViewerModal" class="modal" style="align-items:center; justify-content:center; background:rgba(0,0,0,0.85);">
  <div class="modal-content" style="background:#000; border-radius:20px; width:100%; max-width:950px; position:relative; padding:0; overflow:hidden;">
    <button onclick="closeAssetVideoViewer()" style="position:absolute; top:16px; right:16px; z-index:10; background:#fff; border:none; border-radius:50%; width:38px; height:38px; cursor:pointer; font-size:18px; line-height:1;">✕</button>
    <video id="assetVideoPlayer" controls playsinline webkit-playsinline style="width:100%; height:auto; display:block; background:#000;"></video>
    <div id="assetVideoPlayerTitle" style="padding:16px 18px; color:#fff; font-size:16px; font-weight:700; background:rgba(0,0,0,0.65);"></div>
  </div>
</div>

<div id="assetImageViewerModal" class="modal" style="background:rgba(0,0,0,0.9); z-index: 200;">
  <div class="modal-content" style="background:transparent; border:none; width:auto; max-width:90vw; position:relative; padding:0; box-shadow:none; display: flex; flex-direction: column; align-items: center;">
    <button onclick="closeAssetImageViewer()" style="position:fixed; top:20px; right:20px; z-index:210; background:#fff; border:none; border-radius:50%; width:44px; height:44px; cursor:pointer; font-size:20px; display:flex; align-items:center; justify-content:center; box-shadow:0 5px 15px rgba(0,0,0,0.2);">✕</button>
    <img id="assetImageViewerImg" src="" style="max-width:100%; max-height:85vh; border-radius:12px; display:block; box-shadow: 0 0 50px rgba(0,0,0,0.5);">
    <div id="assetImageViewerTitle" style="margin-top:15px; text-align:center; color:#fff; font-size:18px; font-weight:600; font-family:'Playfair Display', serif;"></div>
  </div>
</div>

<script>
  const projectId = {{ $project->id }};
  const csrfToken = '{{ csrf_token() }}';

  function toggleVideoGroup(id) {
    const el = document.getElementById(id);
    const arrow = document.getElementById(id + 'Arrow');
    if (el.style.maxHeight === '0px' || el.style.maxHeight === '') {
      el.style.maxHeight = '1000px';
      if (arrow) arrow.style.transform = 'rotate(180deg)';
    } else {
      el.style.maxHeight = '0px';
      if (arrow) arrow.style.transform = 'rotate(0deg)';
    }
  }

  function createAssetCard(asset) {
    const url = `/api/v1/web/projects/${projectId}/assets/${asset.id}`;
    const isVideo = asset.kind === 'video' || (asset.mime_type && asset.mime_type.startsWith('video/')) || /\.(mp4|mov|webm|avi|mkv)$/i.test(asset.file_name || '');
    const title = asset.title || (isVideo ? 'Video' : 'Imagen');
    const safeTitle = title.replace(/'/g, "\\'");

    return `
      <div style="position:relative; border-radius:12px; overflow:hidden; background:#f8fafc; width:120px; height:100px; border:1px solid #e2e8f0; cursor:pointer;" onclick="${isVideo ? `openAssetVideoViewer('${url}', '${safeTitle}')` : `openAssetImageViewer('${url}', '${safeTitle}')`}">
        ${isVideo ? `
          <div style="position:relative; width:100%; height:100%; background:#000;">
            <video muted preload="metadata" style="width:100%; height:100%; object-fit:cover;">
              <source src="${url}" type="video/mp4">
            </video>
            <div style="position:absolute; inset:0; background:rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center;">
              <div onclick="event.stopPropagation(); openAssetVideoViewer('${url}', '${safeTitle}')"
                   style="width:28px; height:28px; border-radius:50%; background:white; display:flex; align-items:center; justify-content:center; color:#000; cursor:pointer; transition:transform 0.2s; box-shadow:0 4px 10px rgba(0,0,0,0.25);" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
              </div>
            </div>
          </div>
        ` : `
          <img src="${url}" style="width:100%; height:100%; object-fit:cover;">
        `}
        <form action="/admin/inventory/asset/${asset.id}" method="POST" style="position:absolute; top:4px; right:4px;" onclick="event.stopPropagation();">
          <input type="hidden" name="_token" value="${csrfToken}">
          <input type="hidden" name="_method" value="DELETE">
          <button type="submit" style="background:#ef4444; color:white; border:none; width:20px; height:20px; border-radius:50%; cursor:pointer; font-size:10px; display:flex; align-items:center; justify-content:center;" onclick="return confirm('¿Eliminar?')">×</button>
        </form>
      </div>
    `;
  }

  function openEditLotModal(lot) {
    document.getElementById('editLotForm').action = `/admin/inventory/projects/${projectId}/lots/${lot.id}`;
    document.getElementById('editLotName').value = lot.name || '';
    document.getElementById('editLotBlock').value = lot.block_id || '';
    document.getElementById('editLotArea').value = lot.area || '';
    document.getElementById('editLotPrice').value = lot.price || '';
    document.getElementById('editLotStatus').value = lot.status_id || '';
    document.getElementById('uploadLotImageForm').action = `/admin/inventory/projects/${projectId}/lots/${lot.id}/assets`;
    document.getElementById('uploadLotVideoForm').action = `/admin/inventory/projects/${projectId}/lots/${lot.id}/assets`;
    
    const imgGrid = document.getElementById('lotImagesGrid');
    const vidGrid = document.getElementById('lotVideosGrid');
    const vidContainer = document.getElementById('lotVideosContainer');
    imgGrid.innerHTML = '';
    vidGrid.innerHTML = '';
    vidContainer.style.maxHeight = '0px';

    // Eliminar previos para evitar duplicados
    const oldVPreview = document.getElementById('lotVideosPreviewArea');
    if(oldVPreview) oldVPreview.remove();
    const oldIPreview = document.getElementById('lotImagesPreviewArea');
    if(oldIPreview) oldIPreview.remove();

    // Crear contenedor para fotos (siempre visibles) para evitar conflictos con el grid oculto
    const imgContainer = document.getElementById('lotImagesContainer');
    if(imgContainer) imgContainer.style.maxHeight = '0px';

    const assets = lot.assets || [];
    const images = assets.filter(a => a.kind === 'image');
    const videos = assets.filter(a => a.kind === 'video');

    // Renderizar Imágenes con lógica de "Vista Previa"
    if (images.length > 0) {
      const iPreviewArea = document.createElement('div');
      iPreviewArea.id = 'lotImagesPreviewArea';
      iPreviewArea.style.cssText = "display:flex; flex-wrap:wrap; gap:8px; padding: 0 12px 10px;";
      
      const firstImg = images[0];
      const restImgs = images.slice(1);

      const firstICardHtml = createAssetCard(firstImg).replace('border:1px solid #e2e8f0', 'border:2px solid #db2777; box-shadow:0 4px 10px rgba(219,39,119,0.2)').replace(/onclick=".*?"/, 'onclick="toggleVideoGroup(\'lotImagesContainer\')"');
      iPreviewArea.innerHTML = firstICardHtml + '<div style="position:absolute; bottom:0; left:0; right:0; background:rgba(219,39,119,0.9); color:white; font-size:8px; text-align:center; padding:1px; font-weight:800; pointer-events:none;">VISTA PREVIA</div>';
      
      if (restImgs.length > 0) {
        restImgs.forEach(a => imgGrid.innerHTML += createAssetCard(a));
      }
      imgGrid.parentElement.parentElement.insertBefore(iPreviewArea, imgGrid.parentElement.parentElement.firstChild.nextSibling.nextSibling);
    }

    // Renderizar Videos con lógica de "Vista Previa"
    if (videos.length > 0) {
      const previewArea = document.createElement('div');
      previewArea.id = 'lotVideosPreviewArea';
      previewArea.style.cssText = "display:flex; flex-wrap:wrap; gap:8px; padding: 0 12px 10px;";
      
      const firstVid = videos[0];
      const restVids = videos.slice(1);

      // Primer video con marco especial y disparador de toggle, pero botón de play funcional
      let firstCardHtml = createAssetCard(firstVid);
      firstCardHtml = firstCardHtml.replace('border:1px solid #e2e8f0', 'border:2px solid #6366f1; box-shadow:0 4px 10px rgba(99,102,241,0.2)');
      
      // Envolver para que el toggle funcione en la tarjeta pero no en el botón
      const wrapper = document.createElement('div');
      wrapper.innerHTML = firstCardHtml;
      const card = wrapper.firstElementChild;
      card.onclick = () => toggleVideoGroup('lotVideosContainer');
      
      previewArea.appendChild(card);
      
      // Renderizar el resto en el contenedor oculto
      if (restVids.length > 0) {
        restVids.forEach(a => vidGrid.innerHTML += createAssetCard(a));
      }
      
      vidContainer.parentElement.insertBefore(previewArea, vidContainer);
    }

    document.getElementById('modalEditLot').classList.add('open');
  }

  function openProjectAssetModal(type) {
    const modalId = type === 'video' ? 'modalAssetVideo' : 'modalAssetImage';
    document.getElementById(modalId).classList.add('open');
  }

  function openAssetVideoViewer(url, title) {
    console.log('Opening video:', url);
    const modal = document.getElementById('assetVideoViewerModal');
    const player = document.getElementById('assetVideoPlayer');
    const titleEl = document.getElementById('assetVideoPlayerTitle');
    
    player.src = url;
    titleEl.innerText = title;
    modal.classList.add('open');
    player.play();
  }

  function closeAssetVideoViewer() {
    const modal = document.getElementById('assetVideoViewerModal');
    const player = document.getElementById('assetVideoPlayer');
    
    player.pause();
    player.src = "";
    modal.classList.remove('open');
  }

  function openAssetImageViewer(url, title) {
    console.log('Opening image:', url);
    const modal = document.getElementById('assetImageViewerModal');
    const img = document.getElementById('assetImageViewerImg');
    const titleEl = document.getElementById('assetImageViewerTitle');
    
    img.src = url;
    titleEl.innerText = title;
    modal.classList.add('open');
  }

  function closeAssetImageViewer() {
    const modal = document.getElementById('assetImageViewerModal');
    const img = document.getElementById('assetImageViewerImg');
    
    img.src = "";
    modal.classList.remove('open');
  }
</script>

<!-- Modal Editar Proyecto -->
<div id="modalEditProject" class="modal">
  <div class="modal-content" style="width:560px; max-height:90vh; overflow-y:auto;">
    <h2 style="margin-bottom:20px;">✏️ Editar Datos del Proyecto</h2>
    <form action="{{ route('admin.inventory.project.update', $project->id) }}" method="POST">
      @csrf
      @method('PUT')
      
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
        <div class="form-group" style="grid-column:span 2;">
          <label>Nombre del Proyecto</label>
          <input type="text" name="name" value="{{ $project->name }}" required>
        </div>
        <div class="form-group">
          <label>Ubicación</label>
          <input type="text" name="location" value="{{ $project->location }}">
        </div>
        <div class="form-group">
          <label>Tipo de Proyecto</label>
          <select name="project_type_id" required>
            @foreach(\App\Models\ProjectType::all() as $type)
              <option value="{{ $type->id }}" {{ $project->project_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Estado del Proyecto</label>
          <select name="project_status">
            <option value="Venta activa" {{ $project->project_status == 'Venta activa' ? 'selected' : '' }}>Venta activa</option>
            <option value="Lanzamiento" {{ $project->project_status == 'Lanzamiento' ? 'selected' : '' }}>Lanzamiento</option>
            <option value="En construcción" {{ $project->project_status == 'En construcción' ? 'selected' : '' }}>En construcción</option>
            <option value="Entregado" {{ $project->project_status == 'Entregado' ? 'selected' : '' }}>Entregado</option>
            <option value="Agotado" {{ $project->project_status == 'Agotado' ? 'selected' : '' }}>Agotado</option>
          </select>
        </div>
        <div class="form-group">
          <label>Estado Legal</label>
          <select name="legal_status">
            <option value="Habilitado" {{ $project->legal_status == 'Habilitado' ? 'selected' : '' }}>Habilitado</option>
            <option value="En trámite" {{ $project->legal_status == 'En trámite' ? 'selected' : '' }}>En trámite</option>
            <option value="Inscrito" {{ $project->legal_status == 'Inscrito' ? 'selected' : '' }}>Inscrito</option>
            <option value="Saneado" {{ $project->legal_status == 'Saneado' ? 'selected' : '' }}>Saneado</option>
          </select>
        </div>
        <div class="form-group">
          <label>Fecha de Entrega</label>
          <input type="date" name="delivery_date" value="{{ $project->delivery_date }}">
        </div>
        <div class="form-group">
          <label>Unidades Totales</label>
          <input type="number" name="total_units" value="{{ $project->total_units ?? 0 }}" min="0">
        </div>

      </div>

      <div style="display:flex; gap:10px; margin-top:20px;">
        <button type="button" class="btn-action" style="background:#eee; color:#333; flex:1;" onclick="document.getElementById('modalEditProject').classList.remove('open')">Cancelar</button>
        <button type="submit" class="btn-action" style="flex:2; background:var(--green);">💾 Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>

