<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class WorkerPlantation extends Pivot
{
    protected $table = 'worker_plantation';

    // If you have additional attributes on the pivot you want to make fillable
    protected $fillable = ['worker_id', 'plantation_id', 'status'];
}