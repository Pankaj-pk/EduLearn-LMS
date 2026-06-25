<?php

namespace App\Helpers;

use App\Models\Coupon;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\Log;

class CouponHelper
{
    /**
     * Get active coupons only (not expired, not inactive, not fully used)
     */
    public static function getActiveCoupons($limit = 10)
    {
        try {
            return Coupon::where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
                })
                ->where(function($q) {
                    $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
                })
                ->orderBy('discount_value', 'desc')
                ->limit($limit)
                ->get();
        } catch (\Exception $e) {
            Log::error('CouponHelper::getActiveCoupons error: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get welcome offers for guest users (no plan)
     */
    public static function getWelcomeOffers($limit = 3)
    {
        try {
            return Coupon::where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
                })
                ->where(function($q) {
                    $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
                })
                ->where(function($q) {
                    $q->where('applies_to', 'all')
                        ->orWhere('applies_to', 'subscription');
                })
                ->whereNull('plan_id')
                ->where('discount_value', '>=', 10)
                ->orderBy('discount_value', 'desc')
                ->limit($limit)
                ->get();
        } catch (\Exception $e) {
            Log::error('CouponHelper::getWelcomeOffers error: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get upgrade offers based on user's current plan
     */
    public static function getUpgradeOffers($user = null, $limit = 3)
    {
        try {
            if (!$user) {
                return self::getWelcomeOffers($limit);
            }
            
            $activeSub = $user->activeSubscription();
            $planSlug = $activeSub ? $activeSub->plan->slug : 'free';
            
            $query = Coupon::where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
                })
                ->where(function($q) {
                    $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
                });
            
            // Plan-based targeting
            if ($planSlug == 'free' || !$activeSub) {
                $query->where(function($q) {
                    $q->where('applies_to', 'all')
                        ->orWhere(function($q2) {
                            $q2->where('applies_to', 'subscription')
                                ->where(function($q3) {
                                    $q3->whereNull('plan_id')
                                        ->orWhereHas('plan', function($q4) {
                                            $q4->whereIn('slug', ['basic', 'pro']);
                                        });
                                });
                        });
                });
            } elseif ($planSlug == 'basic') {
                $query->where(function($q) {
                    $q->where('applies_to', 'all')
                        ->orWhere(function($q2) {
                            $q2->where('applies_to', 'subscription')
                                ->where(function($q3) {
                                    $q3->whereNull('plan_id')
                                        ->orWhereHas('plan', function($q4) {
                                            $q4->where('slug', 'pro');
                                        });
                                });
                        });
                });
            } elseif ($planSlug == 'pro') {
                $query->where(function($q) {
                    $q->where('applies_to', 'all')
                        ->orWhere(function($q2) {
                            $q2->where('applies_to', 'subscription')
                                ->where(function($q3) {
                                    $q3->whereNull('plan_id')
                                        ->orWhereHas('plan', function($q4) {
                                            $q4->where('slug', 'enterprise');
                                        });
                                });
                        });
                });
            } else {
                // Enterprise or other plans: Show renewal/loyalty offers
                $query->where('discount_type', 'percentage')
                    ->where('discount_value', '>=', 10);
            }
            
            $coupons = $query->orderBy('discount_value', 'desc')
                ->limit($limit)
                ->get();
            
            if ($coupons->isEmpty()) {
                $coupons = self::getActiveCoupons($limit);
            }
            
            return $coupons;
        } catch (\Exception $e) {
            Log::error('CouponHelper::getUpgradeOffers error: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get coupons specifically for dashboard based on user's plan
     */
    public static function getDashboardCoupons($limit = 3)
    {
        try {
            $user = auth()->user();
            
            if (!$user) {
                return self::getWelcomeOffers($limit);
            }
            
            $activeSub = $user->activeSubscription();
            $planSlug = $activeSub ? $activeSub->plan->slug : 'free';
            
            $query = Coupon::where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
                })
                ->where(function($q) {
                    $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
                });
            
            if ($planSlug == 'free' || !$activeSub) {
                $query->where(function($q) {
                    $q->where('applies_to', 'all')
                        ->orWhere(function($q2) {
                            $q2->where('applies_to', 'subscription')
                                ->where(function($q3) {
                                    $q3->whereNull('plan_id')
                                        ->orWhereHas('plan', function($q4) {
                                            $q4->whereIn('slug', ['basic', 'pro']);
                                        });
                                });
                        });
                });
            } elseif ($planSlug == 'basic') {
                $query->where(function($q) {
                    $q->where('applies_to', 'all')
                        ->orWhere(function($q2) {
                            $q2->where('applies_to', 'subscription')
                                ->where(function($q3) {
                                    $q3->whereNull('plan_id')
                                        ->orWhereHas('plan', function($q4) {
                                            $q4->where('slug', 'pro');
                                        });
                                });
                        });
                });
            } elseif ($planSlug == 'pro') {
                $query->where(function($q) {
                    $q->where('applies_to', 'all')
                        ->orWhere(function($q2) {
                            $q2->where('applies_to', 'subscription')
                                ->where(function($q3) {
                                    $q3->whereNull('plan_id')
                                        ->orWhereHas('plan', function($q4) {
                                            $q4->where('slug', 'enterprise');
                                        });
                                });
                        });
                });
            } else {
                $query->where('discount_type', 'percentage')
                    ->where('discount_value', '>=', 10);
            }
            
            $coupons = $query->orderBy('discount_value', 'desc')
                ->limit($limit)
                ->get();
            
            if ($coupons->isEmpty()) {
                $coupons = self::getActiveCoupons($limit);
            }
            
            return $coupons;
        } catch (\Exception $e) {
            Log::error('CouponHelper::getDashboardCoupons error: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get next plan slug based on current plan
     */
    public static function getNextPlan($currentSlug)
    {
        try {
            $planOrder = ['free' => 0, 'basic' => 1, 'pro' => 2, 'enterprise' => 3];
            $currentIndex = $planOrder[$currentSlug] ?? 0;
            
            $plans = SubscriptionPlan::where('is_active', true)
                ->orderBy('price')
                ->get();
            
            $nextIndex = $currentIndex + 1;
            return $plans->get($nextIndex)->slug ?? null;
        } catch (\Exception $e) {
            Log::error('CouponHelper::getNextPlan error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get plan-specific coupon for pricing page
     */
    public static function getCouponForPlan($planId)
    {
        try {
            return Coupon::where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
                })
                ->where(function($q) {
                    $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
                })
                ->where('applies_to', 'subscription')
                ->where(function($q) use ($planId) {
                    $q->whereNull('plan_id')->orWhere('plan_id', $planId);
                })
                ->orderBy('discount_value', 'desc')
                ->first();
        } catch (\Exception $e) {
            Log::error('CouponHelper::getCouponForPlan error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get upgrade feature description for popup
     */
    public static function getUpgradeMessage($user)
    {
        if (!$user) return 'Start your learning journey with these exclusive offers!';
        
        try {
            $activeSub = $user->activeSubscription();
            $planSlug = $activeSub ? $activeSub->plan->slug : 'free';
            
            $messages = [
                'free' => 'Start your learning journey with these exclusive offers!',
                'basic' => '🎯 Upgrade to Pro and unlock advanced features!',
                'pro' => '🏢 Go Enterprise and get team management features!',
                'enterprise' => '⭐ Renew your Enterprise plan and get exclusive discounts!'
            ];
            
            return $messages[$planSlug] ?? $messages['free'];
        } catch (\Exception $e) {
            return 'Check out these exclusive offers!';
        }
    }

    /**
     * Get upgrade features for popup
     */
    public static function getUpgradeFeatures($user)
    {
        if (!$user) {
            return ['Access to 100+ courses', 'Progress tracking', 'Certificate generation'];
        }
        
        try {
            $activeSub = $user->activeSubscription();
            $planSlug = $activeSub ? $activeSub->plan->slug : 'free';
            
            $features = [
                'free' => [
                    'Access to 100+ courses',
                    'Progress tracking',
                    'Basic quizzes',
                    'Community support'
                ],
                'basic' => [
                    'All courses access',
                    'Advanced quizzes',
                    'Certificates included',
                    'Priority support'
                ],
                'pro' => [
                    'All courses + new releases',
                    'All quizzes & assessments',
                    'Course downloads',
                    'Priority email support'
                ],
                'enterprise' => [
                    'Everything in Pro',
                    '1-on-1 live mentoring',
                    'Team management',
                    'Custom certificates',
                    'Dedicated account manager',
                    'API access'
                ]
            ];
            
            return $features[$planSlug] ?? $features['free'];
        } catch (\Exception $e) {
            return ['Access to premium features', 'Expert instructors', 'Verified certificates'];
        }
    }
}