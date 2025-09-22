<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\LandingPage;
use App\Livewire\ChooseReportType;
use App\Livewire\AbuseTypeSelection;
use App\Livewire\ReportForm;
use App\Livewire\AdminLoginForm;
use App\Livewire\PasswordlessLogin;
use App\Livewire\AdminHome;
use App\Livewire\CheckStatus; // Add this line
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Main landing page
Route::get('/', LandingPage::class);

// Reporting flow routes
Route::get('/choose-report-type', ChooseReportType::class)->name('choose-report-type');
Route::get('/select-abuse-type/{isAnonymous}', AbuseTypeSelection::class)->name('select-abuse-type');
Route::get('/report-form/{abuseTypeID}/{isAnonymous}', ReportForm::class)->name('report-form');
Route::get('/check-status', CheckStatus::class)->name('check-status'); // Add this line

// Admin Login Flow
// Step 1: The initial username and password form
Route::get('/school-admin', AdminLoginForm::class)->name('school-admin');

// Step 2: The email and OTP verification form
Route::get('/email-verification', PasswordlessLogin::class)->name('email.verification')->middleware('auth');

// Step 3: The final dashboard page for admins
Route::get('/admin/dashboard', AdminHome::class)->name('admin.dashboard')->middleware('auth');

// Admin Reports Page
Route::get('/admin/reports', \App\Livewire\AdminReports::class)->name('admin.reports');

// Admin Settings Page
Route::get('/admin/settings', function () {
    return view('livewire.admin-settings');
})->name('admin.settings');

// Admin Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');