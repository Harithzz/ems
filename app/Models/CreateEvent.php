<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreateEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'organizer_id',
        'location',
        'description',
        'start_datetime',
        'end_datetime',
        'activities',
        'image'
    ];

    protected $casts = [
        'activities' => 'array',
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    public function visitors(): HasMany
    {
        return $this->hasMany(Visitor::class, 'event_id');
    }
}
