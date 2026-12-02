<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'warna',
        'type',
        'plate_number',
        'year',
        'transmission',
        'fuel_type',
        'capacity',
        'price_per_day',
        'status',
        'description',
        'image_path',
        'video_path',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'capacity' => 'integer',
            'price_per_day' => 'decimal:2',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if the vehicle is available between two dates (inclusive).
     */
    public function isAvailableBetween(string $startDate, string $endDate, ?int $ignoreBookingId = null): bool
    {
        if ($this->status === 'maintenance') {
            return false;
        }

        $query = $this->bookings()
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($startDate, $endDate) {
                $q->where('start_date', '<=', $endDate)
                  ->where('end_date', '>=', $startDate);
            });

        if ($ignoreBookingId) {
            $query->where('id', '!=', $ignoreBookingId);
        }

        return !$query->exists();
    }

    public function getImageUrlAttribute(): string
    {
        if (!$this->image_path) {
            return asset('media/vehicles/avanza.jpg');
        }
        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }
        return asset($this->image_path);
    }

    public function getVideoUrlAttribute(): ?string
    {
        if (!$this->video_path) {
            return null;
        }
        if (str_starts_with($this->video_path, 'http')) {
            return $this->video_path;
        }
        return asset($this->video_path);
    }
}
