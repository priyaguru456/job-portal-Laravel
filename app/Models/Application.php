<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'job_id',
        'resume',
        'status',
    ];

    // Application belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Application belongs to a job
    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
