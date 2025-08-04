<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['owner_id', 'plantation_id', 'worker_id', 'task_description', 'task_category', 'task_area', 'task_status', 'task_dueDate'];



    public function owner()
    {
        return $this->belongsTo(User::class);
    }

    public function plantation()
    {
        return $this->belongsTo(Plantation::class, 'plantation_id');
    }
    

    public function worker()
    {
        return $this->belongsTo(Worker::class, 'worker_id');
    }


}
