<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['title', 'location', 'starts_at', 'capacity', 'published'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'published' => 'boolean'];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->registrations()->count());
    }
}
