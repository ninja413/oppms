<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProblemCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'plantation_id'];

    public function plantation()
    {
        return $this->belongsTo(Plantation::class);
    }

    public function problemTasks()
    {
        return $this->hasMany(ProblemTask::class, 'problem_category_id');
    }
}
