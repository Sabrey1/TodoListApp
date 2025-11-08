<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'start_date', 'priority', 'due_date', 'Budget', 'description', 'image', 'file', 'status'];

public function user() {
    return $this->belongsTo(User::class);
}
}
