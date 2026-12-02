<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TodayItem extends Model
{
    protected $table = 'today_items';

    protected $fillable = ['task', 'must', 'order_no', 'carried', 'note'];

    protected $casts = ['must' => 'boolean', 'carried' => 'boolean'];
}
