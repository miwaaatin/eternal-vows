<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saving extends Model
{
    protected $fillable = ['user_id', 'date', 'financed_by', 'bank_in', 'withdraw', 'remark'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}