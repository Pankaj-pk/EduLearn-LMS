<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'item_id',
        'amount',
        'currency',
        'gateway',
        'gateway_payment_id',
        'gateway_order_id',
        'status',
        'invoice_no',
        'meta',
        'refund_amount',
        'refund_id',
        'refund_date',
        'refund_status',
        'net_amount'
    ];

    protected $casts = [
        'meta' => 'array',
        'amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'refund_date' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'item_id');
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    // Refund Helper Methods
    public function isRefunded()
    {
        return $this->status === 'refunded';
    }

    public function isPartiallyRefunded()
    {
        return $this->refund_amount > 0 && $this->refund_amount < $this->amount;
    }

    public function getNetAmountAttribute()
    {
        return $this->amount - ($this->refund_amount ?? 0);
    }

    public function getRefundPercentageAttribute()
    {
        if ($this->amount > 0 && $this->refund_amount > 0) {
            return round(($this->refund_amount / $this->amount) * 100, 2);
        }
        return 0;
    }

    // Formatted Amounts
    public function getFormattedAmountAttribute()
    {
        return '₹' . number_format($this->amount, 2);
    }

    public function getFormattedRefundAmountAttribute()
    {
        if ($this->refund_amount) {
            return '₹' . number_format($this->refund_amount, 2);
        }
        return '—';
    }

    public function getFormattedNetAmountAttribute()
    {
        return '₹' . number_format($this->net_amount ?? $this->getNetAmountAttribute(), 2);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'completed' => '<span class="badge bg-success">Completed</span>',
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'failed' => '<span class="badge bg-danger">Failed</span>',
            'refunded' => '<span class="badge bg-secondary">Refunded</span>',
        ];
        return $badges[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }

    // Scope Methods
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeRefunded($query)
    {
        return $query->where('status', 'refunded');
    }

    public function scopeSubscription($query)
    {
        return $query->where('type', 'subscription');
    }

    public function scopeCourse($query)
    {
        return $query->where('type', 'course');
    }
}