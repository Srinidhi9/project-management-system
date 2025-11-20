<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TasksComments;
use App\Models\User;

class Mentions extends Model
{
    protected $table = 'mentions';

    protected $fillable = [
        'task_comments_id',
        'mentioned_by',
        'mentioned_to',
    ];

    public function comment()
    {
        return $this->belongsTo(TasksComments::class, 'task_comments_id');
    }

    public function from()
    {
        return $this->belongsTo(User::class, 'mentioned_by');
    }

    public function to()
    {
        return $this->belongsTo(User::class, 'mentioned_to');
    }
}
