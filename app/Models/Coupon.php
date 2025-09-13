<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Coupon Model
 *
 * Represents discount coupons for the ecommerce system.
 * Supports both percentage and fixed amount discounts.
 */
class Coupon extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'expiry_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'expiry_date' => 'date',
    ];

    /**
     * Check if the coupon is valid (not expired).
     *
     * @return bool
     */
    public function isValid()
    {
        return $this->expiry_date->isFuture();
    }

    /**
     * Apply the coupon discount to a total amount.
     *
     * @param float $total The original total amount
     * @return float The discounted total amount
     */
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
