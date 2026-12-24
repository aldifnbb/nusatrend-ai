<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiLog extends Model
{
    protected $fillable = ['user_id', 'task', 'model', 'status', 'duration_ms'];
}
