<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RealEstateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Tipos de Proyecto
        $resType = \App\Models\ProjectType::firstOrCreate(['code' => 'RES'], ['name' => 'Lotes residenciales']);
        $campType = \App\Models\ProjectType::firstOrCreate(['code' => 'CAM'], ['name' => 'Casas de Campo']);

        // 2. Estados de Lote
        $libre = \App\Models\LotStatus::firstOrCreate(['code' => 'LIBRE'], ['name' => 'Disponible']);
        $vendido = \App\Models\LotStatus::firstOrCreate(['code' => 'VENDIDO'], ['name' => 'Vendido']);

        // 3. Proyecto 1 (Existente/Actualizado)
        $p1 = \App\Models\Project::updateOrCreate(
            ['name' => 'Proyecto Inmopro Huancayo'],
            ['location' => 'Huancayo', 'project_type_id' => $resType->id]
        );

        // 4. Proyecto 2 (Nuevo)
        $p2 = \App\Models\Project::create([
            'name' => 'Nuevo Proyecto (Editar nombre)',
            'location' => 'Jauja',
            'project_type_id' => $resType->id
        ]);

        // 5. Proyecto 3 (Nuevo)
        $p3 = \App\Models\Project::create([
            'name' => 'Proyecto por definir 3',
            'location' => 'Concepción',
            'project_type_id' => $campType->id
        ]);

        // 6. Lotes, Imágenes y Videos para todos los proyectos
        $images = ['p1.jpg', 'p2.jpg', 'p3.jpg'];
        $idx = 0;

        foreach ([$p1, $p2, $p3] as $proj) {
            // Lotes
            for ($i = 1; $i <= 5; $i++) {
                \App\Models\Lot::create([
                    'name' => "Lote $i",
                    'project_id' => $proj->id,
                    'status_id' => $i <= 3 ? $libre->id : $vendido->id
                ]);
            }
            
            // Múltiples imágenes para probar galería
            for ($j = 0; $j < 2; $j++) {
                $imgName = $images[($idx + $j) % 3];
                \App\Models\Asset::create([
                    'project_id' => $proj->id,
                    'kind' => 'image',
                    'title' => "Imagen ".($j+1),
                    'file_name' => $imgName,
                    'mime_type' => 'image/jpeg',
                    'file_size' => 50000,
                    'is_active' => true
                ]);
            }

            // Video (solo para el primer proyecto para probar)
            if ($idx === 0) {
                \App\Models\Asset::create([
                    'project_id' => $proj->id,
                    'kind' => 'video',
                    'title' => 'Video Presentación',
                    'file_name' => 'v1.mp4',
                    'mime_type' => 'video/mp4',
                    'file_size' => 1000000,
                    'is_active' => true
                ]);
            }
            
            $idx++;
        }
    }
}


