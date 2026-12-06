<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Vendor extends Model
{
    protected $fillable = [
        'user_id', 'category', 'company_name', 'quotation', 
        'deposit', 'included', 'contact', 'is_selected', 'connection_status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}