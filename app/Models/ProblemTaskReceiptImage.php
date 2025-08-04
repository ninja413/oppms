<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProblemTaskReceiptImage extends Model
{
    use HasFactory;

    protected $fillable = ['problem_task_id', 'image_path'];

    public function problemTask()
    {
        return $this->belongsTo(ProblemTask::class);
    }
}