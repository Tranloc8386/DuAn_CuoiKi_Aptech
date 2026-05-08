<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemStat extends Model
{
    protected $fillable = ['stat_key', 'stat_value'];
}
