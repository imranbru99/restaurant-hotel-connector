<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHotelConnectorSupply extends Model
{
    protected $table = 'b0600_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'contact_name', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
