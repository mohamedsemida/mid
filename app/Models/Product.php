<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'description',
        'quantity_in_stock',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity_in_stock' => 'integer',
    ];

    // Relationships
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    // Helper methods
    public function isInStock($quantity = 1)
    {
        return $this->quantity_in_stock >= $quantity;
    }

    public function reduceStock($quantity)
    {
        if ($this->isInStock($quantity)) {
            $this->quantity_in_stock -= $quantity;
            $this->save();
            return true;
        }
        return false;
    }

    public function addStock($quantity)
    {
        $this->quantity_in_stock += $quantity;
        $this->save();
    }
}
