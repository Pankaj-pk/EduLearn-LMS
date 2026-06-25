<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SocialiteController;

use App\Http\Controllers\Admin;
use App\Http\Controllers\Instructor;
use App\Http\Controllers\Student;
use App\Http\Controllers\Public as PublicCtrl;
use App\Http\Controllers\ChatController;

// ─── PUBLIC ────────────────────────────────────────────────────────────────
Route::get('/',          [PublicCtrl\HomeController::class, 'index'])->name('home');
Route::get('/about',     [PublicCtrl\HomeController::class, 'about'])->name('about');
Route::get('/contact',   [PublicCtrl\HomeController::class, 'contact'])->name('contact');
Route::post('/contact',  [PublicCtrl\HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/features',  [PublicCtrl\HomeController::class, 'features'])->name('features');
Route::get('/pricing',   [PublicCtrl\HomeController::class, 'pricing'])->name('pricing');

Route::get('/courses',             [PublicCtrl\CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}',      [PublicCtrl\CourseController::class, 'show'])->name('courses.show');
Route::post('/courses/{id}/enroll', [PublicCtrl\CourseController::class, 'enroll'])->name('courses.enroll')->middleware('auth');
Route::post('/courses/{course}/review',  [PublicCtrl\CourseController::class, 'addReview'])->name('courses.review');



Route::get('/privacy', function () {
    return view('public.privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('public.terms');
})->name('terms');


// Google Login Routes
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);


// ─── AUTH ──────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password',   [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password',  [AuthController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password',        [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// Chat routes
// Route::middleware(['auth'])->group(function () {
//     Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
//     Route::get('/chat/conversation/{id}', [ChatController::class, 'getConversation'])->name('chat.conversation');
//     Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
//     Route::put('/chat/message/{id}', [ChatController::class, 'editMessage'])->name('chat.message.edit');
//     Route::delete('/chat/message/{id}', [ChatController::class, 'deleteMessage'])->name('chat.message.delete');
//     Route::get('/chat/unread/count', [ChatController::class, 'getUnreadCount'])->name('chat.unread');
//     Route::post('/chat/online-status', [ChatController::class, 'updateOnlineStatus'])->name('chat.online.status');
//     Route::get('/chat/download/{id}', [ChatController::class, 'downloadFile'])->name('chat.download')->middleware('auth');
// });



Route::middleware(['auth'])->group(function () {
 
    // Student / Instructor
    Route::get('/chat',                   [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/conversation/{id}', [ChatController::class, 'getConversation'])->name('chat.conversation');
    Route::post('/chat/send',             [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::put('/chat/message/{id}',      [ChatController::class, 'editMessage'])->name('chat.message.edit');
    Route::delete('/chat/message/{id}',   [ChatController::class, 'deleteMessage'])->name('chat.message.delete');
    Route::get('/chat/unread/count',      [ChatController::class, 'getUnreadCount'])->name('chat.unread');
    Route::post('/chat/online-status',    [ChatController::class, 'updateOnlineStatus'])->name('chat.online.status');
    Route::get('/chat/download/{id}',     [ChatController::class, 'downloadFile'])->name('chat.download');
 
    // Admin-only routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/chat',                   [ChatController::class, 'adminIndex'])->name('chat.index');
        Route::get('/chat/conversation/{id}', [ChatController::class, 'adminGetConversation'])->name('chat.conversation');
        Route::post('/chat/toggle/{id}',      [ChatController::class, 'adminToggleStatus'])->name('chat.toggle');
    });
});












// ─── ADMIN ─────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/',           [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Courses
    Route::get('/courses',                [Admin\CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{id}/approve',   [Admin\CourseController::class, 'approve'])->name('courses.approve');
    Route::get('/courses/{id}/reject',    [Admin\CourseController::class, 'reject'])->name('courses.reject');
    Route::delete('/courses/{id}',        [Admin\CourseController::class, 'destroy'])->name('courses.destroy');

    // Users
    Route::get('/students',              [Admin\UserController::class, 'students'])->name('students.index');
    Route::get('/students/{id}',         [Admin\UserController::class, 'studentDetail'])->name('students.show');
    Route::get('/instructors',           [Admin\UserController::class, 'instructors'])->name('instructors.index');
    Route::get('/users/{id}/toggle',     [Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::delete('/users/{id}',         [Admin\UserController::class, 'destroy'])->name('users.destroy');


    Route::post('/students', [App\Http\Controllers\Admin\StudentController::class, 'storeStudent'])->name('students.store');
    Route::post('/instructors', [App\Http\Controllers\Admin\StudentController::class, 'storeInstructors'])->name('instructors.store');


    // Categories
    Route::resource('/categories', Admin\CategoryController::class)->except(['show']);

    // Plans
    Route::resource('/plans', Admin\PlanController::class)->except(['show']);


    // Finance
    Route::get('/payments',      [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/subscriptions', [Admin\PaymentController::class, 'subscriptions'])->name('subscriptions.index');
    Route::get('/reports',       [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/{type}', [Admin\ReportController::class, 'export'])->name('reports.export');

    // Certificates
    Route::get('/certificates',  [Admin\CertificateController::class, 'index'])->name('certificates.index');

    // Quizzes
    Route::get('/quizzes',       [Admin\QuizController::class, 'index'])->name('quizzes.index');
    Route::delete('/quizzes/{id}', [Admin\QuizController::class, 'destroy'])->name('quizzes.destroy');

    // Settings
    Route::get('/settings',      [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings',     [Admin\SettingController::class, 'update'])->name('settings.update');

    // Profile
    Route::get('/profile',       [Admin\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile',      [Admin\ProfileController::class, 'update'])->name('profile.update');


    // Review management
    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{id}/approve', [Admin\ReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('/reviews/{id}/reject', [Admin\ReviewController::class, 'reject'])->name('reviews.reject');

    Route::get('/payments/{id}', [Admin\PaymentController::class, 'show'])->name('payments.show');

    Route::get('/payments/export-csv', [Admin\PaymentController::class, 'exportCSV'])->name('payments.export');

    Route::get('/instructors/{id}/approve', [Admin\UserController::class, 'approveInstructor'])->name('instructors.approve');


    // Coupons
    Route::resource('/coupons', Admin\CouponController::class)->except(['show']);
    Route::get('/coupons/{id}/toggle', [Admin\CouponController::class, 'toggle'])->name('coupons.toggle');
});

// ─── INSTRUCTOR ────────────────────────────────────────────────────────────
Route::prefix('instructor')->name('instructor.')->middleware(['auth', 'instructor'])->group(function () {
    Route::get('/',             [Instructor\DashboardController::class, 'index'])->name('dashboard');

    // Courses
    Route::get('/courses',          [Instructor\CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create',   [Instructor\CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses',         [Instructor\CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}/edit', [Instructor\CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{id}',     [Instructor\CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{id}',  [Instructor\CourseController::class, 'destroy'])->name('courses.destroy');

    // Sections
    Route::post('/courses/{id}/sections',       [Instructor\SectionController::class, 'store'])->name('sections.store');
    Route::delete('/sections/{id}',             [Instructor\SectionController::class, 'destroy'])->name('sections.destroy');

    // Lessons
    Route::post('/sections/{id}/lessons',       [Instructor\LessonController::class, 'store'])->name('lessons.store');
    Route::delete('/lessons/{id}',              [Instructor\LessonController::class, 'destroy'])->name('lessons.destroy');

    // Quizzes
    Route::get('/quizzes',           [Instructor\QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/create',    [Instructor\QuizController::class, 'create'])->name('quizzes.create');
    Route::post('/quizzes',          [Instructor\QuizController::class, 'store'])->name('quizzes.store');
    Route::get('/quizzes/{id}/edit', [Instructor\QuizController::class, 'edit'])->name('quizzes.edit');
    Route::delete('/quizzes/{id}',   [Instructor\QuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('/quizzes/{id}/questions',    [Instructor\QuizController::class, 'addQuestion'])->name('quizzes.addQuestion');
    Route::delete('/questions/{id}',          [Instructor\QuizController::class, 'destroyQuestion'])->name('questions.destroy');

    // Students & Earnings
    Route::get('/students', [Instructor\StudentController::class, 'index'])->name('students.index');
    Route::get('/earnings', [Instructor\EarningsController::class, 'index'])->name('earnings.index');
    Route::get('/profile',  [Instructor\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [Instructor\ProfileController::class, 'update'])->name('profile.update');

    // Notifications
    Route::post('/notifications/read/{id}', [App\Http\Controllers\Instructor\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all',  [App\Http\Controllers\Instructor\NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

// ─── STUDENT ───────────────────────────────────────────────────────────────
Route::prefix('student')->name('student.')->middleware(['auth', 'student'])->group(function () {
    Route::get('/',[Student\DashboardController::class, 'index'])->name('dashboard');

    // Courses
    Route::get('/my-courses',      [Student\CourseController::class, 'index'])->name('courses.index');
    Route::get('/learn/{courseId}', [Student\CourseController::class, 'learn'])->name('learn');
    Route::get('/learn/{courseId}/lesson/{lessonId}', [Student\CourseController::class, 'lesson'])->name('lesson');

    // Progress
    Route::post('/progress/toggle', [Student\ProgressController::class, 'toggle'])->name('progress.toggle');

    // Quiz
    Route::get('/quizzes',          [Student\QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{id}',     [Student\QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{id}',    [Student\QuizController::class, 'submit'])->name('quizzes.submit');

    // Certificates
    Route::get('/certificates',     [Student\CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{id}/download', [Student\CertificateController::class, 'download'])->name('certificates.download');
    Route::get('/certificates/generate/{courseId}', [Student\CertificateController::class, 'generate'])->name('certificates.generate');

    // Subscription
    Route::get('/subscription',     [Student\SubscriptionController::class, 'index'])->name('subscription.index');
    Route::post('/subscription/buy', [Student\SubscriptionController::class, 'buy'])->name('subscription.buy');


    // 🆕 Stripe Checkout routes
    Route::post('/subscription/checkout', [Student\StripeCheckoutController::class, 'createCheckoutSession'])->name('subscription.checkout');
    Route::get('/subscription/success', [Student\StripeCheckoutController::class, 'handleSuccess'])->name('subscription.success');

    Route::post('/subscription/checkout', [Student\StripeCheckoutController::class, 'createCheckoutSession'])->name('subscription.checkout');
    Route::get('/subscription/success', [Student\StripeCheckoutController::class, 'handleSuccess'])->name('subscription.success');


    // Payment (course purchase)
    Route::post('/payment/course',  [Student\PaymentController::class, 'buyCourse'])->name('payment.course');

    // Wishlist
    Route::get('/wishlist',         [Student\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [Student\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{id}', [Student\WishlistController::class, 'remove'])->name('wishlist.remove');

    // Profile
    Route::get('/profile',          [Student\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile',         [Student\ProfileController::class, 'update'])->name('profile.update');

    // Notifications
    Route::post('/notifications/read/{id}', [Student\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all',  [Student\NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    Route::post('/enroll-subscription/{courseId}', [Student\CourseController::class, 'enrollWithSubscription'])->name('enroll.subscription');
    Route::post('/subscription/cancel', [Student\SubscriptionController::class, 'cancel'])->name('subscription.cancel');

    Route::get('/invoices', [Student\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{id}/pdf', [Student\InvoiceController::class, 'downloadPDF'])->name('invoices.pdf');
});


Route::post('/coupon/apply', [App\Http\Controllers\CouponController::class, 'apply'])->name('coupon.apply')->middleware('auth');

Route::post('/coupon/popup/close', function () {
    session(['coupon_popup_closed' => true]);
    return response()->json(['success' => true]);
})->name('coupon.popup.close')->middleware('auth');
