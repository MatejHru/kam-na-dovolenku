<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    public $timestamps = false;
    protected $fillable = ['ip_hash', 'visited_at'];
    protected $dates = ['visited_at'];
}
