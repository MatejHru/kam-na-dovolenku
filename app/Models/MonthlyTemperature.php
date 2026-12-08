<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyTemperature extends Model
{
    protected $fillable = ['destination_id', 'month', 'avg_temp', 'min_temp', 'max_temp'];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
