<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHotelConnectorCrew extends Model
{
    protected $table = 'b0600_crew';

    protected $fillable = ['crew_name', 'hired_on', 'hours_week', 'active_crew', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
