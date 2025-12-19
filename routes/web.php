<?php
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
// ==========================================================
// 🔴 إضافة الاستيرادات المفقودة هنا 🔴
use App\Http\Controllers\GuestController;
use App\Http\Controllers\DashboardController;
// ==========================================================


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Your routes file content...
|
*/

Route::get('/', [GuestController::class, 'welcome'])->name('welcome');

// Public route: list all courses (accessible by guests)
Route::get('courses', [CourseController::class, 'index'])->name('courses');


Route::controller(GuestController::class)->group(function () {
    Route::get('/about-us', 'about')->name('about');
    Route::get('/contact-us', 'contact')->name('contact');
    Route::get('/privacy-policy', 'privacy')->name('privacy');
    Route::get('/terms-and-conditions', 'terms')->name('terms');
    Route::get('/faq', 'faq')->name('faq');
});

require __DIR__.'/auth.php';


// Register form (VIEW)
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

// Register POST (CONTROLLER)
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

// مسارات المستخدمين المسجلين
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
});


Route::get('/courses', function () {
    $courses = Course::paginate(12); // fetch from DB
    return view('courses', compact('courses'));
})->name('courses');

Route::get('/course-selector', [App\Http\Controllers\GuestController::class, 'courseSelector'])->name('course-selector');
// Public courses list
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

// Public course details
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');