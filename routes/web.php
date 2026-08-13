<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

// ============================================================================
// CONTROLLERS
// ============================================================================

// Authentication
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SocialiteController;

// Main Controllers
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CallController;

// Public Controllers
use App\Http\Controllers\Public as PublicCtrl;

// Role-based Controllers
use App\Http\Controllers\Admin;
use App\Http\Controllers\Instructor;
use App\Http\Controllers\Student;


// ============================================================================
// BROADCASTING / PUSHER
// ============================================================================

// Laravel broadcasting authentication routes
Broadcast::routes();


// ============================================================================
// MAINTENANCE
// ============================================================================

Route::get('/maintenance', function () {
    return view('maintenance');
})->name('maintenance');


// ============================================================================
// PUBLIC WEBSITE ROUTES
// ============================================================================

// --------------------------------------------------------------------------
// Home / Static Pages
// --------------------------------------------------------------------------

Route::get('/', [PublicCtrl\HomeController::class, 'index'])
    ->name('home');

Route::get('/about', [PublicCtrl\HomeController::class, 'about'])
    ->name('about');

Route::get('/contact', [PublicCtrl\HomeController::class, 'contact'])
    ->name('contact');

Route::post('/contact', [PublicCtrl\HomeController::class, 'contactSubmit'])
    ->name('contact.submit');

Route::get('/features', [PublicCtrl\HomeController::class, 'features'])
    ->name('features');

Route::get('/pricing', [PublicCtrl\HomeController::class, 'pricing'])
    ->name('pricing');


// --------------------------------------------------------------------------
// Courses
// --------------------------------------------------------------------------

Route::get('/courses', [PublicCtrl\CourseController::class, 'index'])
    ->name('courses.index');

Route::get('/courses/{slug}', [PublicCtrl\CourseController::class, 'show'])
    ->name('courses.show');

// Enroll in a course - Authentication required
Route::post('/courses/{id}/enroll', [PublicCtrl\CourseController::class, 'enroll'])
    ->name('courses.enroll')
    ->middleware('auth');

// Submit a course review
Route::post('/courses/{course}/review', [PublicCtrl\CourseController::class, 'addReview'])
    ->name('courses.review');


// --------------------------------------------------------------------------
// Categories
// --------------------------------------------------------------------------

Route::get('/categories', [PublicCtrl\HomeController::class, 'categories'])
    ->name('categories.index');

Route::get('/category/{slug}', [PublicCtrl\HomeController::class, 'categoryShow'])
    ->name('category.show');


// --------------------------------------------------------------------------
// Public Instructor Profiles
// --------------------------------------------------------------------------

Route::get('/instructors', [PublicCtrl\HomeController::class, 'instructor_profile'])
    ->name('instructors.index');

Route::get('/instructor-profile/{id}/{slug?}', [Instructor\ProfileController::class, 'show'])
    ->name('instructor.public.profile');


// --------------------------------------------------------------------------
// Legal Pages
// --------------------------------------------------------------------------

Route::get('/privacy', function () {
    return view('public.privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('public.terms');
})->name('terms');


// ============================================================================
// SOCIAL LOGIN
// ============================================================================

// Google OAuth login
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])
    ->name('auth.google');

Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);


// ============================================================================
// AUTHENTICATION ROUTES
// ============================================================================

// Guest-only routes
Route::middleware('guest')->group(function () {

    // ----------------------------------------------------------------------
    // User Login
    // ----------------------------------------------------------------------

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');


    // ----------------------------------------------------------------------
    // Admin Login
    // ----------------------------------------------------------------------

    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'adminLogin'])
        ->name('admin.login.post');


    // ----------------------------------------------------------------------
    // Registration
    // ----------------------------------------------------------------------

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');


    // ----------------------------------------------------------------------
    // Password Reset
    // ----------------------------------------------------------------------

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendReset'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});


// --------------------------------------------------------------------------
// Logout
// --------------------------------------------------------------------------

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


// ============================================================================
// CALL / VIDEO CALL ROUTES
// ============================================================================

// All call functionality requires authentication.
Route::middleware('auth')->group(function () {

    // Call page
    Route::get('/call/{userId?}', [CallController::class, 'index'])
        ->name('call.index');

    // Audio call page
    Route::get('/audio-call/{userId?}', [CallController::class, 'audioCall'])
        ->name('call.audio');

    // Initiate a call
    Route::post('/call/initiate', [CallController::class, 'initiateCall'])
        ->name('call.initiate');

    // Accept incoming call
    Route::post('/call/accept', [CallController::class, 'acceptCall'])
        ->name('call.accept');

    // Reject incoming call
    Route::post('/call/reject', [CallController::class, 'rejectCall'])
        ->name('call.reject');

    // End active call
    Route::post('/call/end', [CallController::class, 'endCall'])
        ->name('call.end');
});


// ============================================================================
// ADMIN ROUTES
// ============================================================================

// Middleware:
// - auth  => User must be logged in
// - admin => User must have admin privileges
//
// URL example:
// /admin/courses
//
// Route name example:
// admin.courses.index

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // ----------------------------------------------------------------------
        // Dashboard
        // ----------------------------------------------------------------------

        Route::get('/', [Admin\DashboardController::class, 'index'])
            ->name('dashboard');


        // ----------------------------------------------------------------------
        // Course Management
        // ----------------------------------------------------------------------

        Route::get('/courses', [Admin\CourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/{id}/approve', [Admin\CourseController::class, 'approve'])
            ->name('courses.approve');

        Route::get('/courses/{id}/reject', [Admin\CourseController::class, 'reject'])
            ->name('courses.reject');

        Route::delete('/courses/{id}', [Admin\CourseController::class, 'destroy'])
            ->name('courses.destroy');


        // ----------------------------------------------------------------------
        // Student Management
        // ----------------------------------------------------------------------

        Route::get('/students', [Admin\UserController::class, 'students'])
            ->name('students.index');

        Route::get('/students/{id}', [Admin\UserController::class, 'studentDetail'])
            ->name('students.show');

        Route::post('/students', [Admin\StudentController::class, 'storeStudent'])
            ->name('students.store');


        // ----------------------------------------------------------------------
        // Instructor Management
        // ----------------------------------------------------------------------

        Route::get('/instructors', [Admin\UserController::class, 'instructors'])
            ->name('instructors.index');

        Route::get('/instructors/{id}', [Admin\UserController::class, 'instructorDetail'])
            ->name('instructors.show');

        Route::get('/instructors/{id}/approve', [Admin\UserController::class, 'approveInstructor'])
            ->name('instructors.approve');

        Route::post('/instructors', [Admin\StudentController::class, 'storeInstructors'])
            ->name('instructors.store');


        // ----------------------------------------------------------------------
        // General User Management
        // ----------------------------------------------------------------------

        Route::get('/users/{id}/toggle', [Admin\UserController::class, 'toggle'])
            ->name('users.toggle');

        Route::delete('/users/{id}', [Admin\UserController::class, 'destroy'])
            ->name('users.destroy');


        // ----------------------------------------------------------------------
        // Categories
        // ----------------------------------------------------------------------

        Route::resource('/categories', Admin\CategoryController::class)
            ->except(['show']);


        // ----------------------------------------------------------------------
        // Subscription Plans
        // ----------------------------------------------------------------------

        Route::resource('/plans', Admin\PlanController::class)
            ->except(['show']);


        // ----------------------------------------------------------------------
        // Payments & Finance
        // ----------------------------------------------------------------------

        Route::get('/payments', [Admin\PaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/{id}', [Admin\PaymentController::class, 'show'])
            ->name('payments.show');

        Route::get('/payments/export/csv', [Admin\PaymentController::class, 'exportCSV'])
            ->name('payments.export');

        Route::get('/subscriptions', [Admin\PaymentController::class, 'subscriptions'])
            ->name('subscriptions.index');

        Route::get('/reports', [Admin\ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/export/{type}', [Admin\ReportController::class, 'export'])
            ->name('reports.export');


        // ----------------------------------------------------------------------
        // Certificates
        // ----------------------------------------------------------------------

        Route::get('/certificates', [Admin\CertificateController::class, 'index'])
            ->name('certificates.index');


        // ----------------------------------------------------------------------
        // Quiz Management
        // ----------------------------------------------------------------------

        Route::get('/quizzes', [Admin\QuizController::class, 'index'])
            ->name('quizzes.index');

        Route::delete('/quizzes/{id}', [Admin\QuizController::class, 'destroy'])
            ->name('quizzes.destroy');


        // ----------------------------------------------------------------------
        // Settings
        // ----------------------------------------------------------------------

        Route::get('/settings', [Admin\SettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings', [Admin\SettingController::class, 'update'])
            ->name('settings.update');


        // ----------------------------------------------------------------------
        // Admin Profile
        // ----------------------------------------------------------------------

        Route::get('/profile', [Admin\ProfileController::class, 'index'])
            ->name('profile');

        Route::post('/profile', [Admin\ProfileController::class, 'update'])
            ->name('profile.update');


        // ----------------------------------------------------------------------
        // Course Review Management
        // ----------------------------------------------------------------------

        Route::get('/reviews', [Admin\ReviewController::class, 'index'])
            ->name('reviews.index');

        Route::post('/reviews/{id}/approve', [Admin\ReviewController::class, 'approve'])
            ->name('reviews.approve');

        Route::delete('/reviews/{id}/reject', [Admin\ReviewController::class, 'reject'])
            ->name('reviews.reject');


        // ----------------------------------------------------------------------
        // Coupons
        // ----------------------------------------------------------------------

        Route::resource('/coupons', Admin\CouponController::class)
            ->except(['show']);

        Route::get('/coupons/{id}/toggle', [Admin\CouponController::class, 'toggle'])
            ->name('coupons.toggle');


        // ----------------------------------------------------------------------
        // Instructor Withdrawals
        // ----------------------------------------------------------------------

        Route::get('/withdrawals', [Admin\WithdrawalController::class, 'index'])
            ->name('withdrawals.index');

        Route::post('/withdrawals/{id}/approve', [Admin\WithdrawalController::class, 'approve'])
            ->name('withdrawals.approve');

        Route::post('/withdrawals/{id}/reject', [Admin\WithdrawalController::class, 'reject'])
            ->name('withdrawals.reject');

        Route::post('/withdrawals/{id}/complete', [Admin\WithdrawalController::class, 'complete'])
            ->name('withdrawals.complete');


      // ----------------------------------------------------------------------
        // Admin Notifications
        // ----------------------------------------------------------------------

        Route::post('/notifications/read/{id}', [Admin\NotificationController::class, 'markRead'])
            ->name('notifications.read');

        Route::post('/notifications/read-all', [Admin\NotificationController::class, 'markAllRead'])
            ->name('notifications.readAll');
    });



// ============================================================================
// INSTRUCTOR ROUTES
// ============================================================================

// Middleware:
// - auth       => User must be logged in
// - instructor => User must have instructor role
//
// URL prefix:
// /instructor
//
// Route name prefix:
// instructor.*

Route::prefix('instructor')
    ->name('instructor.')
    ->middleware(['auth', 'instructor'])
    ->group(function () {

        // ----------------------------------------------------------------------
        // Dashboard
        // ----------------------------------------------------------------------

        Route::get('/', [Instructor\DashboardController::class, 'index'])
            ->name('dashboard');


        // ----------------------------------------------------------------------
        // Course Management
        // ----------------------------------------------------------------------

        Route::get('/courses', [Instructor\CourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/courses/create', [Instructor\CourseController::class, 'create'])
            ->name('courses.create');

        Route::post('/courses', [Instructor\CourseController::class, 'store'])
            ->name('courses.store');

        Route::get('/courses/{id}/edit', [Instructor\CourseController::class, 'edit'])
            ->name('courses.edit');

        Route::put('/courses/{id}', [Instructor\CourseController::class, 'update'])
            ->name('courses.update');

        Route::delete('/courses/{id}', [Instructor\CourseController::class, 'destroy'])
            ->name('courses.destroy');


        // ----------------------------------------------------------------------
        // Course Sections
        // ----------------------------------------------------------------------

        Route::post('/courses/{id}/sections', [Instructor\SectionController::class, 'store'])
            ->name('sections.store');

        Route::delete('/sections/{id}', [Instructor\SectionController::class, 'destroy'])
            ->name('sections.destroy');


        // ----------------------------------------------------------------------
        // Lessons
        // ----------------------------------------------------------------------

        Route::post('/sections/{id}/lessons', [Instructor\LessonController::class, 'store'])
            ->name('lessons.store');

        Route::delete('/lessons/{id}', [Instructor\LessonController::class, 'destroy'])
            ->name('lessons.destroy');


        // ----------------------------------------------------------------------
        // Quiz Management
        // ----------------------------------------------------------------------

        Route::get('/quizzes', [Instructor\QuizController::class, 'index'])
            ->name('quizzes.index');

        Route::get('/quizzes/create', [Instructor\QuizController::class, 'create'])
            ->name('quizzes.create');

        Route::post('/quizzes', [Instructor\QuizController::class, 'store'])
            ->name('quizzes.store');

        Route::get('/quizzes/{id}/edit', [Instructor\QuizController::class, 'edit'])
            ->name('quizzes.edit');

        Route::delete('/quizzes/{id}', [Instructor\QuizController::class, 'destroy'])
            ->name('quizzes.destroy');

        Route::post('/quizzes/{id}/questions', [Instructor\QuizController::class, 'addQuestion'])
            ->name('quizzes.addQuestion');

        Route::delete('/questions/{id}', [Instructor\QuizController::class, 'destroyQuestion'])
            ->name('questions.destroy');


        // ----------------------------------------------------------------------
        // Students & Earnings
        // ----------------------------------------------------------------------

        Route::get('/students', [Instructor\StudentController::class, 'index'])
            ->name('students.index');

        Route::get('/earnings', [Instructor\EarningsController::class, 'index'])
            ->name('earnings.index');

        Route::post('/earnings/withdraw', [Instructor\EarningsController::class, 'requestWithdrawal'])
            ->name('earnings.withdraw');


        // ----------------------------------------------------------------------
        // Instructor Profile
        // ----------------------------------------------------------------------

        Route::get('/profile', [Instructor\ProfileController::class, 'index'])
            ->name('profile');

        Route::post('/profile', [Instructor\ProfileController::class, 'update'])
            ->name('profile.update');


        // ----------------------------------------------------------------------
        // Notifications
        // ----------------------------------------------------------------------

        Route::post('/notifications/read/{id}', [Instructor\NotificationController::class, 'markRead'])
            ->name('notifications.read');

        Route::post('/notifications/read-all', [Instructor\NotificationController::class, 'markAllRead'])
            ->name('notifications.readAll');
    });


// ============================================================================
// STUDENT ROUTES
// ============================================================================

// Middleware:
// - auth    => User must be logged in
// - student => User must have student role
//
// URL prefix:
// /student
//
// Route name prefix:
// student.*

Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'student'])
    ->group(function () {

        // ----------------------------------------------------------------------
        // Dashboard
        // ----------------------------------------------------------------------

        Route::get('/', [Student\DashboardController::class, 'index'])
            ->name('dashboard');


        // ----------------------------------------------------------------------
        // My Courses / Learning
        // ----------------------------------------------------------------------

        Route::get('/my-courses', [Student\CourseController::class, 'index'])
            ->name('courses.index');

        Route::get('/learn/{courseId}', [Student\CourseController::class, 'learn'])
            ->name('learn');

        Route::get('/learn/{courseId}/lesson/{lessonId}', [Student\CourseController::class, 'lesson'])
            ->name('lesson');


        // ----------------------------------------------------------------------
        // Course Progress
        // ----------------------------------------------------------------------

        Route::post('/progress/toggle', [Student\ProgressController::class, 'toggle'])
            ->name('progress.toggle');


        // ----------------------------------------------------------------------
        // Quizzes
        // ----------------------------------------------------------------------

        Route::get('/quizzes', [Student\QuizController::class, 'index'])
            ->name('quizzes.index');

        Route::get('/quizzes/{id}', [Student\QuizController::class, 'show'])
            ->name('quizzes.show');

        Route::post('/quizzes/{id}', [Student\QuizController::class, 'submit'])
            ->name('quizzes.submit');


        // ----------------------------------------------------------------------
        // Certificates
        // ----------------------------------------------------------------------

        Route::get('/certificates', [Student\CertificateController::class, 'index'])
            ->name('certificates.index');

        Route::get('/certificates/{id}/download', [Student\CertificateController::class, 'download'])
            ->name('certificates.download');

        Route::get('/certificates/generate/{courseId}', [Student\CertificateController::class, 'generate'])
            ->name('certificates.generate');


        // ----------------------------------------------------------------------
        // Subscription
        // ----------------------------------------------------------------------

        Route::get('/subscription', [Student\SubscriptionController::class, 'index'])
            ->name('subscription.index');

        Route::post('/subscription/buy', [Student\SubscriptionController::class, 'buy'])
            ->name('subscription.buy');

        Route::post('/subscription/checkout', [Student\StripeCheckoutController::class, 'createCheckoutSession'])
            ->name('subscription.checkout');

        Route::get('/subscription/success', [Student\StripeCheckoutController::class, 'handleSuccess'])
            ->name('subscription.success');

        Route::post('/subscription/cancel', [Student\SubscriptionController::class, 'cancel'])
            ->name('subscription.cancel');

        // Stripe webhook
        Route::post('/stripe/webhook', [Student\SubscriptionController::class, 'handleWebhook'])
            ->name('stripe.webhook');


        // ----------------------------------------------------------------------
        // Course Payments
        // ----------------------------------------------------------------------

        Route::post('/payment/course/checkout', [Student\PaymentController::class, 'createCheckout'])
            ->name('payment.checkout');

        Route::get('/payment/success', [Student\PaymentController::class, 'handleSuccess'])
            ->name('payment.success');

        Route::post('/payment/course', [Student\PaymentController::class, 'buyCourse'])
            ->name('payment.course');


        // ----------------------------------------------------------------------
        // Wishlist
        // ----------------------------------------------------------------------

        Route::get('/wishlist', [Student\WishlistController::class, 'index'])
            ->name('wishlist.index');

        Route::post('/wishlist/toggle', [Student\WishlistController::class, 'toggle'])
            ->name('wishlist.toggle');

        Route::delete('/wishlist/{id}', [Student\WishlistController::class, 'remove'])
            ->name('wishlist.remove');


        // ----------------------------------------------------------------------
        // Student Profile
        // ----------------------------------------------------------------------

        Route::get('/profile', [Student\ProfileController::class, 'index'])
            ->name('profile');

        Route::post('/profile', [Student\ProfileController::class, 'update'])
            ->name('profile.update');


        // ----------------------------------------------------------------------
        // Notifications
        // ----------------------------------------------------------------------

        Route::post('/notifications/read/{id}', [Student\NotificationController::class, 'markRead'])
            ->name('notifications.read');

        Route::post('/notifications/read-all', [Student\NotificationController::class, 'markAllRead'])
            ->name('notifications.readAll');


        // ----------------------------------------------------------------------
        // Subscription Course Enrollment
        // ----------------------------------------------------------------------

        Route::post('/enroll-subscription/{courseId}', [Student\CourseController::class, 'enrollWithSubscription'])
            ->name('enroll.subscription');


        // ----------------------------------------------------------------------
        // Invoices
        // ----------------------------------------------------------------------

        Route::get('/invoices', [Student\InvoiceController::class, 'index'])
            ->name('invoices.index');

        Route::get('/invoices/{id}/pdf', [Student\InvoiceController::class, 'downloadPDF'])
            ->name('invoices.pdf');

        Route::get('/invoices/{id}/view', [Student\InvoiceController::class, 'view'])
            ->name('invoices.view');

        Route::get('/invoices/stripe/{id}', [Student\InvoiceController::class, 'getStripeInvoice'])
            ->name('invoices.stripe');
    });


// ============================================================================
// COUPON ROUTES
// ============================================================================

// Apply coupon code
Route::post('/coupon/apply', [App\Http\Controllers\CouponController::class, 'apply'])
    ->name('coupon.apply')
    ->middleware('auth');

// Close coupon popup
Route::post('/coupon/popup/close', function () {

    session([
        'coupon_popup_closed' => true
    ]);

    return response()->json([
        'success' => true
    ]);

})->name('coupon.popup.close')
  ->middleware('auth');


// ============================================================================
// CHAT ROUTES
// ============================================================================

// All chat functionality requires authentication.
Route::middleware('auth')->group(function () {

    // ----------------------------------------------------------------------
    // Chat Dashboard
    // ----------------------------------------------------------------------

    Route::get('/chat', [ChatController::class, 'index'])
        ->name('chat.index');


    // ----------------------------------------------------------------------
    // Conversations
    // ----------------------------------------------------------------------

    Route::get('/chat/conversation/{id}', [ChatController::class, 'getConversation'])
        ->name('chat.conversation');

    Route::post('/chat/conversation/start', [ChatController::class, 'startConversation'])
        ->name('chat.start');

    Route::delete('/chat/conversation/{id}/clear', [ChatController::class, 'clearConversation'])
        ->name('chat.clear');


    // ----------------------------------------------------------------------
    // Messages
    // ----------------------------------------------------------------------

    Route::post('/chat/send', [ChatController::class, 'sendMessage'])
        ->name('chat.send');

    Route::put('/chat/message/{id}', [ChatController::class, 'editMessage'])
        ->name('chat.message.edit');

    Route::delete('/chat/message/{id}', [ChatController::class, 'deleteMessage'])
        ->name('chat.message.delete');


    // ----------------------------------------------------------------------
    // Chat Features
    // ----------------------------------------------------------------------

    Route::post('/chat/typing', [ChatController::class, 'typing'])
        ->name('chat.typing');

    Route::post('/chat/mark-as-read', [ChatController::class, 'markAsRead'])
        ->name('chat.mark.read');

    Route::get('/chat/unread/count', [ChatController::class, 'getUnreadCount'])
        ->name('chat.unread');

    Route::post('/chat/online-status', [ChatController::class, 'updateOnlineStatus'])
        ->name('chat.online.status');

    Route::get('/chat/search', [ChatController::class, 'searchMessages'])
        ->name('chat.search');


    // ----------------------------------------------------------------------
    // Chat File Download
    // ----------------------------------------------------------------------

    Route::get('/chat/download/{id}', [ChatController::class, 'downloadFile'])
        ->name('chat.download');
});


// ============================================================================
// TEST ROUTE
// ============================================================================

// Simple route used to verify that the application is running.
Route::get('/test', function () {
    return 'Test route is working!';
});