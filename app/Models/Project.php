<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'location', 'project_type_id', 'description', 'project_status', 'legal_status', 'delivery_date', 'total_units'];

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class);
    }

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    public function lots()
    {
        return $this->hasMany(Lot::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }
}
