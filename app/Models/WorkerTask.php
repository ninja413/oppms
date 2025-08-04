<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkerTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_description', 'task_category', 'task_area', 'task_status',
        'task_startDate', 'task_dueDate', 'start_lat', 'start_long', 'end_lat', 'end_long', 'task_picture'
    ];

    protected $table = 'tasks';


    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class, 'worker_id');
    }
}
