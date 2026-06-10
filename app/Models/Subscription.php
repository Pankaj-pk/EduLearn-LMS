<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Subscription extends Model {
    protected $fillable = ['user_id','plan_id','payment_id','starts_at','expires_at','is_active'];
    protected $casts = ['is_active' => 'boolean','starts_at' => 'datetime','expires_at' => 'datetime'];
    public function user()    { return $this->belongsTo(User::class); }
    public function plan()    { return $this->belongsTo(SubscriptionPlan::class,'plan_id'); }
    public function payment() { return $this->belongsTo(Payment::class); }
    // public function isActive(): bool {
    //     return $this->is_active && (is_null($this->expires_at) || $this->expires_at->isFuture());
    // }
    // app/Models/Subscription.php mein yeh method add karo / replace karo

public function isActive(): bool
{
    if (!$this->is_active) return false;
    // Agar plan ki duration_days 0 hai (lifetime) toh hamesha active
    if ($this->plan && $this->plan->duration_days === 0) return true;
    return $this->expires_at && $this->expires_at->isFuture();
}
}
