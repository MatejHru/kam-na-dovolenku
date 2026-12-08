<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinationView extends Model
{
    public $timestamps = false;
    protected $fillable = ['destination_id', 'search_id', 'viewed_at'];
    protected $dates = ['viewed_at'];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function search()
    {
        return $this->belongsTo(Search::class);
    }
}
