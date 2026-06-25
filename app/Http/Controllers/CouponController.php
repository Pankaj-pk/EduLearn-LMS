<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'applies_to' => 'nullable|in:subscription,course,all',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid coupon code.']);
        }

        $user = auth()->user();
        $itemId = $request->item_id;
        $itemType = $request->applies_to ?? 'subscription';

        if (!$coupon->isValid($user, $itemId, $itemType)) {
            if ($coupon->isExpired()) {
                return response()->json(['success' => false, 'message' => 'Coupon has expired.']);
            }
            if ($coupon->valid_from && $coupon->valid_from > now()) {
                return response()->json(['success' => false, 'message' => 'Coupon is not yet active.']);
            }
            if ($coupon->per_user_limit > 0 && $coupon->usages()->where('user_id', $user->id)->count() >= $coupon->per_user_limit) {
                return response()->json(['success' => false, 'message' => 'You have already used this coupon.']);
            }
            if ($coupon->min_purchase > 0 && $request->amount < $coupon->min_purchase) {
                return response()->json(['success' => false, 'message' => 'Minimum purchase of ₹' . number_format($coupon->min_purchase, 0) . ' required.']);
            }
            return response()->json(['success' => false, 'message' => 'Coupon is not applicable.']);
        }

        $discountValue = $coupon->discount_value;
        $discountType = $coupon->discount_type;

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully! You got ' . ($discountType == 'percentage' ? $discountValue . '%' : '₹' . number_format($discountValue, 0)) . ' off.',
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
            ],
            'discount_type' => $discountType,
            'discount_value' => $discountValue,
        ]);
    }
}