<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectType;
use App\Models\Lot;
use App\Models\LotStatus;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $projects = Project::withCount(['lots', 'assets'])->with(['projectType'])->get();
        $types = ProjectType::all();
        
        return view('admin.inventory.index', compact('projects', 'types'));
    }

    public function showProject($id)
    {
        $project = Project::with(['projectType', 'blocks.lots.status', 'assets', 'lots.status', 'lots.assets'])->findOrFail($id);
        $statuses = LotStatus::all();
        
        return view('admin.inventory.project', compact('project', 'statuses'));
    }

    public function storeProject(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'project_type_id' => 'required|exists:project_types,id',
        ]);

        Project::create($validated);

        return redirect()->back()->with('success', 'Proyecto creado exitosamente');
    }

    public function storeLot(Request $request, $projectId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'block_id' => 'nullable|exists:blocks,id',
            'status_id' => 'required|exists:lot_statuses,id',
        ]);

        $validated['project_id'] = $projectId;
        Lot::create($validated);

        return redirect()->back()->with('success', 'Lote agregado exitosamente');
    }

    public function uploadAsset(Request $request, $projectId)
    {
        $request->validate([
            'file' => 'required|file|mimetypes:image/*,video/*|max:262144', // Max 256MB
            'title' => 'nullable|string|max:255',
            'media_type' => 'nullable|in:image,video',
        ]);

        $project = Project::findOrFail($projectId);
        $file = $request->file('file');
        $mimeType = $file->getMimeType();
        $mediaType = $request->input('media_type');

        if ($mediaType === 'image' && !str_starts_with($mimeType, 'image/')) {
            return redirect()->back()->withErrors(['file' => 'El archivo debe ser una imagen.']);
        }

        if ($mediaType === 'video' && !str_starts_with($mimeType, 'video/')) {
            return redirect()->back()->withErrors(['file' => 'El archivo debe ser un video.']);
        }

        $path = $file->store('private');
        $fileName = basename($path);

        $project->assets()->create([
            'kind' => $mediaType ?: (str_contains($mimeType, 'video') ? 'video' : 'image'),
            'title' => $request->title ?? $file->getClientOriginalName(),
            'file_name' => $fileName,
            'mime_type' => $mimeType,
            'file_size' => $file->getSize(),
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Archivo subido correctamente');
    }

    public function updateProject(Request $request, $id)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'location'       => 'nullable|string|max:255',
            'project_type_id'=> 'required|exists:project_types,id',
            'description'    => 'nullable|string',
            'project_status' => 'nullable|string|max:100',
            'legal_status'   => 'nullable|string|max:100',
            'delivery_date'  => 'nullable|date',
            'total_units'    => 'nullable|integer|min:0',
            'subtitle_suffix' => 'nullable|string|max:255',
            'badge_top'       => 'nullable|string|max:255',
            'interested_count_text' => 'nullable|string|max:255',
            'discount_label'  => 'nullable|string|max:255',
            'stock_label'     => 'nullable|string|max:255',
            'benefit_1'       => 'nullable|string|max:255',
            'benefit_2'       => 'nullable|string|max:255',
        ]);

        $project = Project::findOrFail($id);
        $project->update($validated);

        return redirect()->back()->with('success', 'Proyecto actualizado exitosamente');
    }

    public function updateLot(Request $request, $projectId, $lotId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'block_id' => 'nullable|exists:blocks,id',
            'status_id' => 'required|exists:lot_statuses,id',
            'area' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
        ]);

        $lot = Lot::where('project_id', $projectId)->findOrFail($lotId);
        $lot->update($validated);

        return redirect()->back()->with('success', 'Lote actualizado exitosamente');
    }

    public function destroyLot($projectId, $lotId)
    {
        $lot = Lot::where('project_id', $projectId)->findOrFail($lotId);
        
        // Primero eliminar sus assets si existen
        foreach ($lot->assets as $asset) {
            \Illuminate\Support\Facades\Storage::delete('private/' . $asset->file_name);
            $asset->delete();
        }

        $lot->delete();

        return redirect()->back()->with('success', 'Lote eliminado exitosamente');
    }

    public function uploadLotAsset(Request $request, $projectId, $lotId)
    {
        $request->validate([
            'file' => 'required|file|mimetypes:image/*,video/*|max:262144', // Max 256MB
            'title' => 'nullable|string|max:255',
            'media_type' => 'required|in:image,video',
        ]);

        $project = Project::findOrFail($projectId);
        $lot = Lot::where('project_id', $projectId)->findOrFail($lotId);
        $file = $request->file('file');
        $mimeType = $file->getMimeType();
        $mediaType = $request->input('media_type');

        if ($mediaType === 'image' && !str_starts_with($mimeType, 'image/')) {
            return redirect()->back()->withErrors(['file' => 'El archivo debe ser una imagen.']);
        }

        if ($mediaType === 'video' && !str_starts_with($mimeType, 'video/')) {
            return redirect()->back()->withErrors(['file' => 'El archivo debe ser un video.']);
        }

        $path = $file->store('private');
        $fileName = basename($path);

        $project->assets()->create([
            'kind' => $mediaType,
            'title' => $request->title ?? $file->getClientOriginalName(),
            'file_name' => $fileName,
            'mime_type' => $mimeType,
            'file_size' => $file->getSize(),
            'is_active' => true,
            'lot_id' => $lot->id,
        ]);

        return redirect()->back()->with('success', 'Archivo de lote subido correctamente');
    }

    public function destroyAsset($assetId)
    {
        $asset = \App\Models\Asset::findOrFail($assetId);
        \Illuminate\Support\Facades\Storage::delete('private/' . $asset->file_name);
        $asset->delete();

        return redirect()->back()->with('success', 'Archivo eliminado exitosamente');
    }
}


