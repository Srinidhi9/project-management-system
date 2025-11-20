<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;

class priorities extends Model
{
    protected $table = 'priorities';

    protected $fillable = [
        'name',
        'color',
        'display_order',
    ];

    public function tasks()
    {
        return $this->hasMany(Tasks::class, 'priority_id');
    }
}
