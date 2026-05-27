<?php

use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\ScanController;

Route::middleware('web')->group(function () {

    // === GUEST ROUTES ===
    Route::get('/', fn(): View => view('landingPage'))->name('landingPage');
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
    Route::get('/register', fn() => view('auth.register'))->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

    // Forgot Password & OTP
    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForgotForm'])->name('password.forgot');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendOtp'])->name('password.otp.send');
    Route::get('/verify-otp', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showVerifyOtpForm'])->name('password.verify');
    Route::post('/verify-otp', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'verifyOtp'])->name('password.verify.submit');
    Route::get('/reset-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'resetPassword'])->name('password.reset.submit');

    // Google OAuth Routes
    Route::get('/auth/google/redirect', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback'])->name('google.redirect');
    Route::get('/auth/google/start', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToGoogle'])->name('google.start');
    Route::get('/auth/google/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleGoogleCallback'])->name('google.callback');

    Route::middleware('auth')->group(function () {
        
        // Face Verification (only active when enabled by operator)
        Route::get('/face-verification', [\App\Http\Controllers\FaceVerificationController::class, 'index'])->name('face-verification.index');
        Route::post('/face-verification/upload', [\App\Http\Controllers\FaceVerificationController::class, 'upload'])->name('face-verification.upload');
        
        Route::get('/home', [HomeController::class, 'index'])->name('home');

        Route::prefix('train')->name('train.')->group(function () {
            
            Route::get('/intercity', [\App\Http\Controllers\TrainController::class, 'intercity'])->name('intercity');
            Route::get('/local', [\App\Http\Controllers\TrainController::class, 'local'])->name('local');
            Route::get('/commuter', [\App\Http\Controllers\TrainController::class, 'commuter'])->name('commuter');
            Route::get('/search', [\App\Http\Controllers\TrainController::class, 'search'])->name('search');
            Route::get('/tickets', function () {return view('train.tickets'); })->name('tickets');
            Route::get('/seats', [\App\Http\Controllers\TrainController::class, 'seats'])->name('seats');
            Route::get('/checkout', function () { return view('train.checkout'); })->name('checkout');
            Route::get('/invoice', function () { return view('train.invoice'); })->name('invoice');
            Route::get('/commuterL', function () { return view('train.commuterL'); })->name('commuterL');
            Route::get('/schedule', function () { return view('train.schedule'); })->name('schedule');
            Route::get('/checkout2', function () { return view('train.checkout2'); })->name('checkout2');

        });

        Route::prefix('wallet')->name('wallet.')->group(function () {
            Route::get('/topup', [\App\Http\Controllers\TopUpController::class, 'index'])->name('topup');
            Route::get('/scan', fn() => view('wallet.scan'))->name('scan');
            Route::get('/topup/debit', [\App\Http\Controllers\TopUpController::class, 'showDebit'])->name('topup.debit'); 
            Route::post('/topup/process', [\App\Http\Controllers\TopUpController::class, 'processDebit'])->name('topup.process');
            Route::get('/history', fn() => view('wallet.history'))->name('history');
        });

        Route::get('/public-chat', fn() => view('chat.index'))->name('public-chat'); // Public Chat Route

        Route::post('/scan/process', [ScanController::class, 'process'])->name('scan.process');
        Route::post('/scan/upload', [ScanController::class, 'upload'])->name('scan.upload');

        Route::get('/top-up', fn() => redirect()->route('wallet.topup'))->name('topup.redirect');
      
        Route::get('/promotion', fn() => view('promotion.index'))->name('promotion');
        Route::get('/myticket', [\App\Http\Controllers\TicketController::class, 'index'])->name('myticket');
        Route::post('/ticket/purchase', [\App\Http\Controllers\TicketController::class, 'purchase'])->name('ticket.purchase');
        Route::get('/profile', fn() => view('profile.profile'))->name('profile');
        
        // Aliased for backward compatibility with home view
        Route::get('/cart', fn() => view('cart.cart'))->name('cart'); 
        Route::get('/spoor-track', fn() => view('spoor_track'))->name('spoor.track'); 

        // Duplicate URI in user snippet: /myticket.
        // I will keep the second one as 'profile.myticket' to differentiate if needed, or just let it override.
        // User snippet: Route::get('/myticket', fn() => view('profile.myticket'))->name('myticket');
        // It re-declares name 'myticket'. 
        // I will comment out the first one or merge them.
        // Actually, user likely means one for ticket list and one for profile ticket history? 
        // But they have same URI. I'll use the second one as it comes later.
        Route::get('/profile/tickets', fn() => view('profile.myticket'))->name('profile.tickets'); // Renamed to avoid collision

        Route::get('/purchase/review', fn() => view('train.checkout'))->name('purchase.review');
        Route::get('/invoice', fn() => view('train.invoice'))->name('invoice');
        
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
        
        // === MISSING ROUTES RE-ADDED TO PREVENT CRASH ===
        // These are used in profile.blade.php but missing in user snippet
        Route::get('/profile/member', fn() => view('profile.member'))->name('profile.member');
        Route::get('/profile/change-password', fn() => view('profile.change_password'))->name('profile.change-password');
        
        // Re-adding upgrade route for functionality
        Route::get('/profile/upgrade', [App\Http\Controllers\ProfileController::class, 'upgrade'])->name('profile.upgrade');
        Route::get('/profile/detail', [App\Http\Controllers\ProfileController::class, 'detail'])->name('profile.detail'); 
        Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile-dummy', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.dummy');

        // === OPERATOR DASHBOARD & MANAGEMENT ===
        Route::middleware(\App\Http\Middleware\OperatorAccess::class)->group(function () {
            Route::get('/operator/dashboard', [OperatorController::class, 'dashboard'])->name('operator.dashboard');
            Route::get('/operator/scan-logs', [OperatorController::class, 'scanLogs'])->name('operator.scanLogs');
            Route::post('/operator/toggle-face-verification', [OperatorController::class, 'toggleFaceVerification'])->name('operator.toggleFaceVerification');
            Route::delete('/operator/scan-logs/{id}', [OperatorController::class, 'destroyLog'])->name('operator.scan-logs.destroy');
            Route::delete('/operator/scan-logs-all', [OperatorController::class, 'destroyAllLogs'])->name('operator.scan-logs.destroyAll');
            Route::delete('/operator/user/{id}', [OperatorController::class, 'deleteUser'])->name('operator.deleteUser');

            // Schedule
            Route::post('/operator/schedule', [OperatorController::class, 'storeSchedule'])->name('operator.storeSchedule');
            Route::get('/operator/schedule/{id}/edit', [OperatorController::class, 'editSchedule'])->name('operator.editSchedule');
            Route::put('/operator/schedule/{id}', [OperatorController::class, 'updateSchedule'])->name('operator.updateSchedule');
            Route::delete('/operator/schedule/{id}', [OperatorController::class, 'deleteSchedule'])->name('operator.deleteSchedule');
            Route::get('/operator/schedule/{id}/seats', [OperatorController::class, 'manageSeats'])->name('operator.manageSeats');
            Route::post('/operator/schedule/seats/toggle', [OperatorController::class, 'toggleSeat'])->name('operator.toggleSeat');

            // Station
            Route::post('/operator/station', [OperatorController::class, 'storeStation'])->name('operator.storeStation');
            Route::get('/operator/station/{id}/edit', [OperatorController::class, 'editStation'])->name('operator.editStation');
            Route::put('/operator/station/{id}', [OperatorController::class, 'updateStation'])->name('operator.updateStation');

            // Master Station
            Route::post('/operator/master-station', [OperatorController::class, 'storeMasterStation'])->name('operator.storeMasterStation');
            Route::get('/operator/master-station/{id}/edit', [OperatorController::class, 'editMasterStation'])->name('operator.editMasterStation');
            Route::put('/operator/master-station/{id}', [OperatorController::class, 'updateMasterStation'])->name('operator.updateMasterStation');
            Route::delete('/operator/master-station/{id}', [OperatorController::class, 'deleteMasterStation'])->name('operator.deleteMasterStation');

            // User Balances
            Route::get('/operator/user-balances', [OperatorController::class, 'userBalances'])->name('operator.userBalances');

            // Train Management
            Route::post('/operator/train', [OperatorController::class, 'storeTrain'])->name('operator.storeTrain');
            Route::get('/operator/train/{id}/edit', [OperatorController::class, 'editTrain'])->name('operator.editTrain');
            Route::put('/operator/train/{id}', [OperatorController::class, 'updateTrain'])->name('operator.updateTrain');
            Route::delete('/operator/train/{id}', [OperatorController::class, 'deleteTrain'])->name('operator.deleteTrain');
        });

    });
    
});