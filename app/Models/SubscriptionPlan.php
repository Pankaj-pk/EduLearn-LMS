<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SubscriptionPlan extends Model {
    protected $fillable = ['name','slug','description','price','duration_days','features','is_popular','is_active'];
    protected $casts = ['features' => 'array','is_popular' => 'boolean','is_active' => 'boolean','price' => 'decimal:2'];
    public function subscriptions() { return $this->hasMany(Subscription::class,'plan_id'); }
    public function getDurationLabelAttribute(): string {
        if ($this->duration_days === 0) return 'Lifetime';
        if ($this->duration_days <= 31) return 'per month';
        return 'per year';
    }
}
