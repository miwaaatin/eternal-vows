<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable {
    use Notifiable;

        protected $fillable = [
            'name',
            'email',
            'password',
            'bride_name', 
            'groom_name', 
            'wedding_date',
            'saving_goal',
            'role',
        ];
    public function tasks() { return $this->hasMany(Task::class); }
    public function guests() { return $this->hasMany(Guest::class); }
    public function savings() { return $this->hasMany(Saving::class); }
    public function wedding_budgets() { return $this->hasMany(WeddingBudget::class); }
    public function vendors()
    {
        return $this->hasMany(Vendor::class);
    }
    public function vendorListings()
    {
        return $this->hasMany(VendorListing::class);
    }
}