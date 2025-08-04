<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Worker extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['owner_id', 'name', 'email', 'contact', 'worker_id', 'password', 'role', 'profile_picture', 'status'];

    protected $hidden = ['password', 'remember_token'];

    // Relationships
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function plantations()
    {
        return $this->belongsToMany(Plantation::class, 'worker_plantation')->withPivot('status')->withTimestamps();
    }

    public function createdProblemTasks()
    {
        return $this->morphMany(ProblemTask::class, 'creator');
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }

    public function managedPlantations()
    {
        return $this->belongsToMany(Plantation::class, 'worker_plantation', 'worker_id', 'plantation_id');
    }

    public function problemTasks()
    {
        return $this->belongsToMany(ProblemTask::class, 'problem_task_worker')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
