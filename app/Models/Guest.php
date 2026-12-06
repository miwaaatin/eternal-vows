<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'group', // Matches migration: Bride's Side / Groom's Side
        'pax',
        'invitation_status', // e.g., "Sent Whatsapp"
        'rsvp_status',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}