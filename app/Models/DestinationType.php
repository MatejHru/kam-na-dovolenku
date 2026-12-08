<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinationType extends Model
{
    protected $fillable = ['name', 'slug'];

    public function destinations()
    {
        return $this->belongsToMany(Destination::class, 'destination_destination_type');
    }
}
