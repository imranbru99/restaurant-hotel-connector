<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHotelConnectorRecord extends Model
{
    protected $table = 'b0600_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'tax_amount', 'balance_due', 'source_name'];

    protected $casts = ['checked_in' => 'boolean', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
