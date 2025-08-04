<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkerExpense extends Model
{
    use HasFactory;

    protected $table = 'worker_expenses';

    public function owner()
    {
        return $this->belongsTo(Worker::class, 'owner_id');
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class, 'worker_id');
    }
}
