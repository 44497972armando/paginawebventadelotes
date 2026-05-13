<?php

namespace App\Http\Controllers\Api\v1\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Lot;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebController extends Controller
{
    /**
     * GET /api/v1/web/projects
     */
    public function index()
    {
        $projects = Project::with(['projectType', 'blocks', 'assets' => function($q) {
            $q->active();
        }])->orderBy('name')->get();

        $summary = [
            'projects_count' => $projects->count(),
            'zones_count' => Project::distinct()->count('location'),
            'lots_total' => Lot::count(),
            'lots_free' => Lot::whereHas('status', function($q) {
                $q->where('code', 'LIBRE');
            })->count(),
            'lots_sold' => Lot::whereHas('status', function($q) {
                $q->where('code', 'VENDIDO');
            })->count(),
            'images_total' => Asset::active()->where(function($q) {
                $q->where('kind', 'image')->orWhere('mime_type', 'like', 'image/%');
            })->count(),
            'videos_total' => Asset::active()->where(function($q) {
                $q->where('kind', 'video')->orWhere('mime_type', 'like', 'video/%');
            })->count(),
        ];


        $data = $projects->map(function ($project) {
            return $this->formatProject($project);
        });

        return response()->json([
            'summary' => $summary,
            'data' => $data
        ]);
    }

    /**
     * GET /api/v1/web/projects/{id}
     */
    public function show($id)
    {
        $project = Project::with(['projectType', 'blocks', 'assets' => function($q) {
            $q->active();
        }])->find($id);

        if (!$project) {
            return response()->json(['message' => 'Proyecto no encontrado'], 404);
        }

        return response()->json([
            'data' => $this->formatProject($project)
        ]);
    }

    /**
     * GET /api/v1/web/projects/{projectId}/assets/{assetId}
     */
    public function assetsShow($projectId, $assetId)
    {
        $asset = Asset::where('project_id', $projectId)
            ->where('id', $assetId)
            ->active()
            ->first();

        if (!$asset) {
            return response()->json(['message' => 'Archivo no encontrado'], 404);
        }

        $path = 'private/' . $asset->file_name;
        $fullPath = Storage::disk('local')->path($path);

        if (!file_exists($fullPath)) {
            return response()->json(['message' => 'El archivo físico no existe en el disco'], 404);
        }

        $mimeType = $asset->mime_type ?: 'application/octet-stream';
        $size = filesize($fullPath);
        $headers = [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
            'Access-Control-Allow-Origin' => '*',
            'Cache-Control' => 'public, max-age=31536000',
        ];

        $range = request()->header('Range');

        if ($range) {
            if (!preg_match('/bytes=(\d+)-(\d*)/', $range, $matches)) {
                return response()->json(['message' => 'Rango inválido'], 416);
            }

            $start = intval($matches[1]);
            $end = $matches[2] === '' ? $size - 1 : intval($matches[2]);
            $end = min($end, $size - 1);

            if ($start > $end || $start >= $size) {
                return response()->json(['message' => 'Rango fuera de límite'], 416);
            }

            $length = $end - $start + 1;

            $headers['Content-Range'] = "bytes {$start}-{$end}/{$size}";
            $headers['Content-Length'] = $length;

            return response()->stream(function () use ($fullPath, $start, $length) {
                $stream = fopen($fullPath, 'rb');
                fseek($stream, $start);
                $bufferSize = 1024 * 1024;
                $remaining = $length;

                while ($remaining > 0 && !feof($stream)) {
                    $read = min($bufferSize, $remaining);
                    echo fread($stream, $read);
                    flush();
                    $remaining -= $read;
                }

                fclose($stream);
            }, 206, $headers);
        }

        $headers['Content-Length'] = $size;
        return response()->stream(function () use ($fullPath) {
            readfile($fullPath);
        }, 200, $headers);
    }


    /**
     * Format a project model to the spec structure
     */
    private function formatProject($project)
    {
        $lotsCount = $project->lots()->count();
        $freeLotsCount = $project->lots()->whereHas('status', function($q) {
            $q->where('code', 'LIBRE');
        })->count();

        $images = $project->assets->filter(function($a) {
            return $a->kind === 'image' || str_starts_with($a->mime_type, 'image/');
        });

        $videos = $project->assets->filter(function($a) {
            return $a->kind === 'video' || str_starts_with($a->mime_type, 'video/');
        });

        return [
            'id' => $project->id,
            'name' => $project->name,
            'location' => $project->location,
            'description' => $project->description ?: 'Proyecto exclusivo con alta plusvalía.',
            'blocks' => $project->blocks->map(function($b) use ($project) {
                return [
                    'id' => $b->id,
                    'name' => $b->name,
                    'lots' => $b->lots()->with('status', 'assets')->get()->map(function($l) use ($project) {
                        return [
                            'id' => $l->id,
                            'name' => $l->name,
                            'area' => $l->area ?: 'N/D',
                            'price' => $l->price ?: '0.00',
                            'status' => $l->status->name,
                            'status_code' => $l->status->code,
                            'images' => $l->assets->map(function($a) use ($project) {
                                return [
                                    'id' => $a->id,
                                    'url' => route('api.v1.web.projects.assets.show', [$project->id, $a->id])
                                ];
                            })
                        ];
                    })
                ];
            }),
            'lots' => $project->lots()->with('status', 'assets')->get()->map(function($l) use ($project) {
                return [
                    'id' => $l->id,
                    'name' => $l->name,
                    'block_id' => $l->block_id,
                    'area' => $l->area ?: 'N/D',
                    'price' => $l->price ?: '0.00',
                    'status' => $l->status->name,
                    'status_code' => $l->status->code,
                    'images' => $l->assets->map(function($a) use ($project) {
                        return [
                            'id' => $a->id,
                            'url' => route('api.v1.web.projects.assets.show', [$project->id, $a->id])
                        ];
                    })
                ];
            }),

            'total_lots' => $lotsCount,
            'lots_count' => $lotsCount,
            'free_lots_count' => $freeLotsCount,
            'project_type' => [
                'id' => $project->projectType->id,
                'name' => $project->projectType->name,
                'code' => $project->projectType->code,
            ],
            'images_count' => $images->count(),
            'videos_count' => $videos->count(),
            'images' => $images->map(function($a) use ($project) {
                return [
                    'id' => $a->id,
                    'kind' => $a->kind,
                    'title' => $a->title,
                    'file_name' => $a->file_name,
                    'mime_type' => $a->mime_type,
                    'file_size' => $a->file_size,
                    'url' => route('api.v1.web.projects.assets.show', [$project->id, $a->id])
                ];
            })->values(),
            'videos' => $videos->map(function($a) use ($project) {
                return [
                    'id' => $a->id,
                    'kind' => $a->kind,
                    'title' => $a->title,
                    'file_name' => $a->file_name,
                    'mime_type' => $a->mime_type,
                    'file_size' => $a->file_size,
                    'url' => route('api.v1.web.projects.assets.show', [$project->id, $a->id])
                ];
            })->values()
        ];

    }
}
