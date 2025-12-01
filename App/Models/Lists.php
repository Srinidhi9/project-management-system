<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lists extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'projects_id',
        'display_order', 
    ];

    // Each list belongs to project
    public function projects()
    {
        return $this->belongsTo(Projects::class, 'projects_id');
    }

}
