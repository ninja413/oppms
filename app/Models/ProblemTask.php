<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProblemTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'solution',
        'recording',
        'money_expected',
        'money_used',
        'important',
        'status',
        'plantation_id',
        'problem_category_id',
        'start_date',
        'end_date',
        'creator_id', 
        'creator_type',
    ];

    protected $dates = ['start_date', 'end_date'];

    protected $casts = [
        'start_date' => 'datetime:Y-m-d',
        'end_date' => 'datetime:Y-m-d',
    ];

    /**
     * Get the parent creator model (user or worker).
     */
    public function creator()
    {
        return $this->morphTo();
    }

    /**
     * Get the plantation that owns the problem task.
     */
    public function plantation()
    {
        return $this->belongsTo(Plantation::class);
    }

    /**
     * Get the category associated with the problem task.
     */
    public function problemCategory()
    {
        return $this->belongsTo(ProblemCategory::class);
    }

    /**
     * Workers assigned to the problem task.
     */
    public function assignedWorkers()
    {
        return $this->belongsToMany(Worker::class, 'problem_task_worker', 'problem_task_id', 'worker_id')
                    ->withTimestamps();
    }

    /**
     * Images associated with the problem task.
     */
    public function images()
    {
        return $this->hasMany(ProblemTaskImage::class);
    }

    /**
     * Receipt images associated with the problem task.
     */
    public function receiptImages()
    {
        return $this->hasMany(ProblemTaskReceiptImage::class);
    }

    public function problemTasks()
    {
        return $this->belongsToMany(ProblemTask::class, 'problem_task_worker');
    }

    public function workers()
    {
        return $this->belongsToMany(Worker::class, 'problem_task_worker');
    }

}
