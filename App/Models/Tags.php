<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;

class Tags extends Model
{
    protected $table='tags'; 
    protected $fillable=[
        'name',
        'color',
        'display_order'
    ]; 
    public function tasks(){ 
        return $this->belongsToMany(Tasks::class,'tasks_tags','tags_id','tasks_id')
                    ->withTimestamps(); 
    } 
}

