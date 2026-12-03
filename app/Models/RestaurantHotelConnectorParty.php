<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHotelConnectorParty extends Model
{
    protected $table = 'b0600_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'window_start', 'balance_due', 'renewal_on'];

    protected $casts = ['window_start' => 'datetime', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
