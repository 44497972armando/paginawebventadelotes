<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'project_id', 'lot_id', 'kind', 'title', 'file_name', 
        'mime_type', 'file_size', 'is_active'
    ];

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }


    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
