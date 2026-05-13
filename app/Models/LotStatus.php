<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LotStatus extends Model
{
    protected $fillable = ['name', 'code'];

    public function lots()
    {
        return $this->hasMany(Lot::class, 'status_id');
    }
}
