<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantHotelConnectorDiary extends Model
{
    protected $table = 'b0600_diary';

    protected $fillable = ['entry_title', 'closed_flag', 'severity', 'attachment_ref', 'public_flag', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
