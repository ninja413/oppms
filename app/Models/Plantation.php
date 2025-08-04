<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plantation extends Model
{
    use HasFactory;

    protected $fillable = ['owner_id', 'plantation_name', 'plantation_longitude', 'plantation_latitude', 'plantation_zoom', 'description', 'status'];

    // Relationships
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function workers()
    {
        return $this->belongsToMany(Worker::class, 'worker_plantation')->withPivot('status')->withTimestamps();
    }

    public function problemCategories()
    {
        return $this->hasMany(ProblemCategory::class);
    }
    
    public function problemTasks()
    {
        return $this->hasMany(ProblemTask::class);
    }
}

