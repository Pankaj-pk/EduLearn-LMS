<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'name', 'discount_type', 'discount_value', 'min_purchase',
        'max_discount', 'applies_to', 'plan_id', 'course_id', 'usage_limit',
        'used_count', 'per_user_limit', 'valid_from', 'valid_to', 'is_active'
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'is_active' => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function isExpired()
    {
        if (!$this->is_active) return true;
        if ($this->valid_to && $this->valid_to < now()) return true;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return true;
        return false;
    }

    public function isValid($user = null, $itemId = null, $itemType = null)
    {
        if ($this->isExpired()) return false;
        if ($this->valid_from && $this->valid_from > now()) return false;
        if ($this->applies_to == 'subscription' && $itemType != 'subscription') return false;
        if ($this->applies_to == 'course' && $itemType != 'course') return false;
        if ($this->plan_id && $itemType == 'subscription' && $this->plan_id != $itemId) return false;
        if ($this->course_id && $itemType == 'course' && $this->course_id != $itemId) return false;
        if ($user && $this->per_user_limit > 0) {
            $userUsage = $this->usages()->where('user_id', $user->id)->count();
            if ($userUsage >= $this->per_user_limit) return false;
        }
        return true;
    }

    public function calculateDiscount($amount)
    {
        if ($this->discount_type == 'percentage') {
            $discount = ($amount * $this->discount_value) / 100;
            if ($this->max_discount && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
        } else {
            $discount = $this->discount_value;
        }
        if ($discount > $amount) $discount = $amount;
        return $discount;
    }
}