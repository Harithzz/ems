<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organizer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'type',
        'image',
        'jabatan'
    ];

    protected $hidden = [
        'password',
    ];

    public function event(): HasMany
    {
        return $this->hasMany(CreateEvent::class);
    }
}
