<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
     /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'taskName',     // title of the task
        'description',  // detailed description (nullable)
        'status',       // pending, in_progress, done
        'priority',     // priority level
        'due_date',     // optional due date
        //'user_id',      // foreign key to users table
    ];
    

}
