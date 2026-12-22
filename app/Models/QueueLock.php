<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueLock extends Model
{
    protected $fillable = ['lock_key'];
}
