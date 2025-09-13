<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'expiry_date',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function isValid()
    {
        return $this->expiry_date->isFuture();
    }

    public function applyDiscount($total)
    {
        if (!$this->isValid()) {
            return $total;
        }

        if ($this->discount_type === 'percentage') {
            return $total * (1 - $this->discount_value / 100);
        } else {
            return max(0, $total - $this->discount_value);
        }
    }
}
