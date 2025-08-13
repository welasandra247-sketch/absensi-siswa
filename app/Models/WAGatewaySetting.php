<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WAGatewaySetting extends Model
{
    protected $fillable = [
        'api_url',
        'api_key',
        'sender_number'
    ];
}
