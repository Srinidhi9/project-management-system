<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;

class labels extends Model
{
    protected $table = 'labels';

    protected $fillable = [
        'name',
        'color',
        'display_order',
    ];

    public function tasks()
    {
        return $this->hasMany(Tasks::class, 'labels_id');
    }
}
