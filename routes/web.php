<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


// This function checks if the current route matches the given route(s) and returns 'active' if it does, or an empty string otherwise.
if (!function_exists('set_active')) {
    function set_active($routes, $active = 'active')
    {
        $currentRoute = Route::currentRouteName();

        if (is_array($routes)) {
            return in_array($currentRoute, $routes) ? $active : '';
        }

        return $currentRoute === $routes ? $active : '';
    }
}


Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::resource('users', UserController::class);
    Route::resource('leave-requests', LeaveRequestController::class);
    Route::post('leave-requests/approve/{leave}', [LeaveRequestController::class,'approve'])->name('leave-requests.approve');
    Route::post('leave-requests/reject/{leave}', [LeaveRequestController::class,'reject'])->name('leave-requests.reject');
    Route::post('/notifications/mark-all-read', [LeaveRequestController::class, 'markAllRead'])->name('notifications.markAllRead');

});


require __DIR__.'/auth.php';
