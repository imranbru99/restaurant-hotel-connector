<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHotelConnectorCash extends Model
{
    protected $table = 'b0600_cash';

    protected $fillable = ['money_title', 'net_amount', 'method_name', 'reference_code', 'chase_on', 'currency_code'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
