<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    

    protected $fillable = [
        'name', 'email', 'password', 'contact', 'profile_picture',
        'subscription_end_date' // 'status' removed from here
    ];

    protected $hidden = [
        'password', 'remember_token'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'subscription_end_date' => 'date' // 'status' removed from here
    ];

    // Relationships
    public function plantations()
    {
        return $this->hasMany(Plantation::class, 'owner_id');
    }

    public function workers()
    {
        return $this->hasMany(Worker::class, 'owner_id');
    }
    
    public function createdProblemTasks()
    {
        return $this->morphMany(ProblemTask::class, 'creator');
    }

    public function getSubscriptionDaysLeftAttribute()
    {
        return Carbon::now()->diffInDays($this->subscription_end_date, false);
    }


    
}