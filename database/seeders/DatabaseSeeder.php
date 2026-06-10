<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('payments')->truncate();
        DB::table('settings')->truncate();
        DB::table('reviews')->truncate();
        DB::table('enrollments')->truncate();
        DB::table('subscription_plans')->truncate();
        DB::table('question_options')->truncate();
        DB::table('questions')->truncate();
        DB::table('quizzes')->truncate();
        DB::table('lessons')->truncate();
        DB::table('sections')->truncate();
        DB::table('courses')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */

        DB::table('users')->insert([
            [
                'name' => 'Super Admin',
                'email' => 'admin@lms.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified' => true,
                'is_active' => true,
                'bio' => 'Main administrator account',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'John Instructor',
                'email' => 'instructor@lms.com',
                'password' => Hash::make('password'),
                'role' => 'instructor',
                'email_verified' => true,
                'is_active' => true,
                'bio' => 'Full Stack Developer with 10 years experience',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Instructor',
                'email' => 'jane@lms.com',
                'password' => Hash::make('password'),
                'role' => 'instructor',
                'email_verified' => true,
                'is_active' => true,
                'bio' => 'Data Scientist and ML Engineer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Demo Student',
                'email' => 'student@lms.com',
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified' => true,
                'is_active' => true,
                'bio' => 'Demo student account',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Alex Student',
                'email' => 'alex@lms.com',
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified' => true,
                'is_active' => true,
                'bio' => 'Learning web development',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        DB::table('categories')->insert([
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'icon' => 'fas fa-code',
                'description' => 'Learn HTML CSS JavaScript PHP and Laravel',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Data Science',
                'slug' => 'data-science',
                'icon' => 'fas fa-chart-bar',
                'description' => 'Python AI ML and analytics courses',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'icon' => 'fas fa-paint-brush',
                'description' => 'UI UX and graphic design courses',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Courses
        |--------------------------------------------------------------------------
        */

        DB::table('courses')->insert([
            [
                'user_id' => 2,
                'category_id' => 1,
                'title' => 'Complete Web Development Bootcamp',
                'slug' => 'complete-web-development-bootcamp',
                'short_description' => 'Master HTML CSS JavaScript and Laravel',
                'description' => 'Complete full stack web development course.',
                'thumbnail' => 'default_course.jpg',
                'price' => 2999,
                'discount_price' => 999,
                'level' => 'beginner',
                'language' => 'English',
                'duration' => 3600,
                'total_lessons' => 6,
                'requirements' => 'Basic computer knowledge',
                'what_you_learn' => 'HTML CSS JS Laravel',
                'is_free' => false,
                'is_featured' => true,
                'status' => 'published',
                'total_enrolled' => 120,
                'total_reviews' => 30,
                'average_rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'category_id' => 2,
                'title' => 'Python for Data Science',
                'slug' => 'python-for-data-science',
                'short_description' => 'Learn Python and Machine Learning',
                'description' => 'Beginner friendly Python data science course.',
                'thumbnail' => 'default_course.jpg',
                'price' => 0,
                'discount_price' => 0,
                'level' => 'beginner',
                'language' => 'English',
                'duration' => 2800,
                'total_lessons' => 2,
                'requirements' => 'No experience needed',
                'what_you_learn' => 'Python Pandas ML',
                'is_free' => true,
                'is_featured' => true,
                'status' => 'published',
                'total_enrolled' => 250,
                'total_reviews' => 40,
                'average_rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Sections
        |--------------------------------------------------------------------------
        */

        DB::table('sections')->insert([
            [
                'course_id' => 1,
                'title' => 'Introduction',
                'description' => 'Course introduction',
                'order_no' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => 1,
                'title' => 'Frontend Basics',
                'description' => 'HTML CSS JavaScript',
                'order_no' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'course_id' => 2,
                'title' => 'Python Basics',
                'description' => 'Introduction to Python',
                'order_no' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Lessons
        |--------------------------------------------------------------------------
        */

        DB::table('lessons')->insert([
            [
                'section_id' => 1,
                'course_id' => 1,
                'title' => 'Welcome to the Course',
                'description' => 'Course overview',
                'type' => 'video',
                'content' => 'Welcome to this course',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => 10,
                'order_no' => 1,
                'is_preview' => true,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section_id' => 2,
                'course_id' => 1,
                'title' => 'HTML Basics',
                'description' => 'Learn HTML',
                'type' => 'video',
                'content' => 'HTML lesson content',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => 25,
                'order_no' => 2,
                'is_preview' => false,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'section_id' => 3,
                'course_id' => 2,
                'title' => 'Introduction to Python',
                'description' => 'Python basics',
                'type' => 'video',
                'content' => 'Python intro',
                'video_url' => 'https://www.youtube.com/watch?v=rfscVS0vtbw',
                'duration' => 20,
                'order_no' => 1,
                'is_preview' => true,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Quizzes
        |--------------------------------------------------------------------------
        */

        DB::table('quizzes')->insert([
            [
                'course_id' => 1,
                'lesson_id' => 1,
                'title' => 'HTML Quiz',
                'description' => 'Basic HTML quiz',
                'time_limit' => 15,
                'passing_marks' => 60,
                'max_attempts' => 3,
                'shuffle_questions' => false,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('questions')->insert([
            [
                'quiz_id' => 1,
                'question_text' => 'What does HTML stand for?',
                'question_type' => 'single',
                'marks' => 1,
                'order_no' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('question_options')->insert([
            [
                'question_id' => 1,
                'option_text' => 'HyperText Markup Language',
                'is_correct' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => 1,
                'option_text' => 'HighText Language',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Subscription Plans
        |--------------------------------------------------------------------------
        */

        DB::table('subscription_plans')->insert([
            [
                'name' => 'Monthly',
                'slug' => 'monthly',
                'description' => 'Monthly access plan',
                'price' => 999,
                'duration_days' => 30,
                'features' => json_encode([
                    'Unlimited Courses',
                    'HD Videos',
                    'Certificates',
                ]),
                'is_popular' => false,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Yearly',
                'slug' => 'yearly',
                'description' => 'Best value yearly plan',
                'price' => 7999,
                'duration_days' => 365,
                'features' => json_encode([
                    'Unlimited Courses',
                    'HD Videos',
                    'Certificates',
                    'Priority Support',
                ]),
                'is_popular' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Enrollments
        |--------------------------------------------------------------------------
        */

        DB::table('enrollments')->insert([
            [
                'user_id' => 4,
                'course_id' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 5,
                'course_id' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reviews
        |--------------------------------------------------------------------------
        */

        DB::table('reviews')->insert([
            [
                'user_id' => 4,
                'course_id' => 1,
                'rating' => 5,
                'review_text' => 'Excellent course!',
                'is_approved' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */

        DB::table('settings')->insert([
            [
                'key' => 'site_name',
                'value' => 'EduLearn LMS',
                'group' => 'general',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'currency',
                'value' => 'INR',
                'group' => 'payment',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */

        DB::table('payments')->insert([
            [
                'user_id' => 4,
                'type' => 'course',
                'item_id' => 1,
                'amount' => 999,
                'currency' => 'INR',
                'gateway' => 'stripe',
                'status' => 'completed',
                'invoice_no' => 'INV-0001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}