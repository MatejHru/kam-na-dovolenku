<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Search extends Model
{
    public $timestamps = false;
    protected $fillable = ['month', 'days', 'temperature_pref', 'distance_pref', 'types', 'created_at'];
    protected $casts = ['types' => 'array'];

    public function destinationViews()
    {
        return $this->hasMany(DestinationView::class);
    }
}
