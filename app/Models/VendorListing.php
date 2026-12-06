<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorListing extends Model
{
    protected $fillable = [
        'user_id',
        'category',
        'company_name',
        'price_from',
        'price_to',
        'contact',
        'social_media',
        'description',
        'images',
        'state',
    ];

    protected $casts = [
        'images' => 'array',
        'state' => 'array',
    ];

    public function getPriceRangeAttribute(): ?string
    {
        if ($this->price_from && $this->price_to) {
            if ($this->price_from === $this->price_to) {
                return 'RM' . number_format($this->price_from, 0);
            }
            return 'RM' . number_format($this->price_from, 0) . ' - RM' . number_format($this->price_to, 0);
        }

        if ($this->price_from) {
            return 'From RM' . number_format($this->price_from, 0);
        }

        if ($this->price_to) {
            return 'Up to RM' . number_format($this->price_to, 0);
        }

        return null;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->contact) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->contact);

        if (str_starts_with($digits, '0')) {
            $digits = '60' . substr($digits, 1);
        } elseif (! str_starts_with($digits, '60') && strlen($digits) >= 9) {
            $digits = '60' . $digits;
        }

        return 'https://wa.me/' . $digits;
    }

    public function getSocialMediaLinkAttribute(): ?string
    {
        if (! $this->social_media) {
            return null;
        }

        $candidate = trim($this->social_media);

        if (str_starts_with($candidate, '@')) {
            return null;
        }

        if (preg_match('/\s/', $candidate)) {
            return null;
        }

        if (! preg_match('/^https?:\/\//i', $candidate)) {
            if (! str_contains($candidate, '.')) {
                return null;
            }
            $candidate = 'https://' . $candidate;
        }

        return filter_var($candidate, FILTER_VALIDATE_URL) ? $candidate : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
