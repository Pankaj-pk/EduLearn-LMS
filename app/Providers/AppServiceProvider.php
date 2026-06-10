<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use App\Models\Category;
use App\Models\Setting;
use App\Models\AppNotification;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Share data with all views
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $user = auth()->user();
                $notifications = AppNotification::where('user_id', $user->id)
                    ->where('is_read', false)
                    ->latest()->limit(10)->get();
                $view->with('authNotifications', $notifications);
                $view->with('notifCount', $notifications->count());
            }
        });

        View::composer(['layouts.public', 'public.*'], function ($view) {
            $categories = Category::where('is_active', true)->withCount(['courses' => fn($q) => $q->where('status','published')])->get();
            $siteName = Setting::get('site_name', 'EduLearn LMS');
            $view->with(compact('categories', 'siteName'));
        });

        // Blade directives
        Blade::directive('rupee', function ($amount) {
            return "<?php echo '₹' . number_format($amount, 0); ?>";
        });

        Blade::directive('timeago', function ($datetime) {
            return "<?php echo \\Carbon\\Carbon::parse($datetime)->diffForHumans(); ?>";
        });
    }
}
