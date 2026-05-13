<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lot extends Model
{
    protected $fillable = ['name', 'project_id', 'block_id', 'status_id', 'area', 'price'];

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    public function status()
    {
        return $this->belongsTo(LotStatus::class, 'status_id');
    }
}
