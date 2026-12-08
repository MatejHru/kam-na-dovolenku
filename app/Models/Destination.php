<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name', 'country', 'country_code', 'capital',
        'currency_code', 'latitude', 'longitude',
        'flight_hours', 'description',
    ];

    public function types()
    {
        return $this->belongsToMany(DestinationType::class, 'destination_destination_type');
    }

    public function monthlyTemperatures()
    {
        return $this->hasMany(MonthlyTemperature::class);
    }

    public function temperatureForMonth(int $month)
    {
        return $this->monthlyTemperatures()->where('month', $month)->first();
    }

    public function views()
    {
        return $this->hasMany(DestinationView::class);
    }
}
