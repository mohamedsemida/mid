<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'credit_balance',
    ];

    protected $attributes = [
        'role' => 'Customer',
        'credit_balance' => 0.00,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function purchases()
    {
        return $this->hasMany(\App\Models\Purchase::class);
    }

    // Helper methods
    public function hasEnoughCredit($amount)
    {
        return $this->credit_balance >= $amount;
    }

    public function deductCredit($amount)
    {
        if ($this->hasEnoughCredit($amount)) {
            $this->credit_balance -= $amount;
            $this->save();
            return true;
        }
        return false;
    }

    public function addCredit($amount)
    {
        $this->credit_balance += $amount;
        $this->save();
    }
}
