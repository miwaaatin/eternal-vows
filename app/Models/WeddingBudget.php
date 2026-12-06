<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WeddingBudget extends Model
{
    protected $fillable = [
        'user_id', 
        'date', 
        'item', 
        'budget_estimate', 
        'actual_cost', 
        'amount_paid', 
        'due_date', 
        'remark', 
        'attachments'
    ];

    // ADD THIS BLOCK:
    protected $casts = [
        'attachments' => 'array',
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}