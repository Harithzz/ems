<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone_number',
        'address',
        'agency',
        'category',
        'is_present',
        'token',
    ];

    public function event()
    {
        return $this->belongsTo(CreateEvent::class, 'event_id');
    }
}
