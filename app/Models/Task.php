<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', // string, required, max length 150
        'description', // text, optional
        'status', // enum string (pending, in_progress, done; default: pending)
        'due_date', // date, optional
    ];

    protected function casts()
    {
        return [
            'due_date' => 'date',
        ];
    }

}
