<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model {
    protected $fillable = ['user_id','type','item_id','amount','currency','gateway','gateway_payment_id','gateway_order_id','status','invoice_no','meta'];
    protected $casts = ['meta' => 'array','amount' => 'decimal:2'];
    public function user()   { return $this->belongsTo(User::class); }
    public function course() { return $this->belongsTo(Course::class,'item_id'); }
}
