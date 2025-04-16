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
        'time',
        'date',
        'activities',
        'image'
    ];

    protected $casts = [
        'activities' => 'array'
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
