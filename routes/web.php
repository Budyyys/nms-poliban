<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Management\DashboardController;
use App\Http\Controllers\Management\BuildingController;
use App\Http\Controllers\Management\DeviceController;
use App\Http\Controllers\Management\DeviceTypeController;
use App\Http\Controllers\Management\RecapController;

use App\Http\Controllers\SuperAdmin\UserController;

use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\Admin\ReportController;

use App\Http\Controllers\Technician\TechnicianBuildingController;
use App\Http\Controllers\Technician\TechnicianTicketController;

use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserBuildingController;
use App\Http\Controllers\User\UserTicketController;

use App\Http\Controllers\RealtimeTrafficController;

use App\Http\Controllers\Technician\DeviceReplacementRequestsController;

use App\Http\Controllers\HeadNetwork\HeadNetworkTicketController;
use App\Http\Controllers\HeadNetwork\HeadNetworkEscalationController;

use App\Http\Controllers\HeadUpa\ApprovalController;


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

// Tidak harus login
Route::get('/', [UserDashboardController::class, 'index'])
    ->name('user.dashboard');

Route::get('/peta', [UserBuildingController::class, 'index'])
    ->name('user-buildings.index');

    // Harus Login
Route::get('/laporan', [UserTicketController::class, 'index'])
    ->name('user.tickets.index');
 
// Harus Login — hanya untuk aksi yang benar-benar butuh autentikasi
Route::middleware(['auth', 'role:user'])->group(function () {
 
    Route::post('/laporan', [UserTicketController::class, 'store'])
        ->name('user.tickets.store');
 
    Route::get('/laporan/{ticket}', [UserTicketController::class, 'show'])
        ->name('user.tickets.show');
});

/*
|--------------------------------------------------------------------------
| Utility
|--------------------------------------------------------------------------
*/

Route::get('/buat-symlink', function () {
    Artisan::call('storage:link');

    return 'Jembatan Storage Berhasil Dibuat!';
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/google/register', [GoogleController::class, 'registerRedirect'])->name('google.register');
Route::get('/google/login', [GoogleController::class, 'loginRedirect'])->name('google.login');
Route::get('/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/profile/google/connect', [GoogleController::class, 'connect'])
        ->name('profile.google.connect');

    Route::delete('/profile/google', [ProfileController::class, 'disconnectGoogle'])
        ->name('profile.google.disconnect');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/realtime-traffic', RealtimeTrafficController::class)
        ->name('dashboard.realtime-traffic');

    /*
    |--------------------------------------------------------------------------
    | SUPERADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:superadmin')->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::put('/users/{id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{id}', [UserController::class, 'destroy'])
            ->name('users.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        // Building
        Route::get('/buildings', [BuildingController::class, 'index'])
            ->name('buildings.index');

        Route::post('/buildings', [BuildingController::class, 'store'])
            ->name('buildings.store');

        Route::put('/buildings/{id}', [BuildingController::class, 'update'])
            ->name('buildings.update');

        Route::delete('/buildings/{id}', [BuildingController::class, 'destroy'])
            ->name('buildings.destroy');

        // Device Type
        Route::post('/device-types', [DeviceTypeController::class, 'store'])
            ->name('device-types.store');

        Route::put('/device-types/{id}', [DeviceTypeController::class, 'update'])
            ->name('device-types.update');

        Route::delete('/device-types/{id}', [DeviceTypeController::class, 'destroy'])
            ->name('device-types.destroy');

        // Device
        Route::get('/devices', [DeviceController::class, 'index'])
            ->name('devices.index');

        Route::post('/devices', [DeviceController::class, 'store'])
            ->name('devices.store');

        Route::put('/devices/{device}', [DeviceController::class, 'update'])
            ->name('devices.update');

        Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])
            ->name('devices.destroy');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{report}', [ReportController::class, 'show'])
            ->name('reports.show');

        Route::post('/reports/{report}/assign', [ReportController::class, 'assign'])
            ->name('reports.assign');

        Route::post('/reports/{report}/reject', [ReportController::class, 'reject'])
            ->name('reports.reject');

        // Tickets
        Route::get('/tickets', [AdminTicketController::class, 'index'])
            ->name('tickets.index');

        Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])
            ->name('tickets.show');

        Route::post('/tickets/{ticket}/assign', [AdminTicketController::class, 'assign'])
            ->name('tickets.assign');

        Route::post('/tickets/{ticket}/approve', [AdminTicketController::class, 'approve'])
            ->name('tickets.approve');

        // Recap
        Route::prefix('recap')->name('recap.')->group(function () {
            Route::get('/', [RecapController::class, 'index'])
                ->name('index');

            Route::post('/generate', [RecapController::class, 'generate'])
                ->name('generate');

            Route::post('/export/pdf', [RecapController::class, 'exportPdf'])
                ->name('export.pdf');

            Route::get('/preview/pdf', [RecapController::class, 'previewPdf'])
                ->name('preview.pdf');

            Route::post('/export/excel', [RecapController::class, 'exportExcel'])
                ->name('export.excel');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | TECHNICIAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:technician')->group(function () {

        Route::get('/technician/buildings', [TechnicianBuildingController::class, 'BuildingView'])
            ->name('technician.buildings.index');

        Route::get('/technician/buildings/{id}', [TechnicianBuildingController::class, 'detail'])
            ->name('technician.buildings.detail');

        Route::get('/technician/tickets', [TechnicianTicketController::class, 'index'])
            ->name('technician.tickets.index');

        Route::get('/technician/tickets/{id}', [TechnicianTicketController::class, 'show'])
            ->name('technician.tickets.show');

        Route::post('/technician/tickets/{id}/start', [TechnicianTicketController::class, 'start'])
            ->name('technician.tickets.start');

        Route::post('/technician/tickets/{id}/finish', [TechnicianTicketController::class, 'finish'])
            ->name('technician.tickets.finish');

        Route::post('/technician/tickets/{ticket}/replacement-request', [DeviceReplacementRequestsController::class, 'store'])
            ->name('technician.replacement-requests.store');

        Route::delete('/technician/replacement-requests/{replacementRequest}', [DeviceReplacementRequestsController::class, 'destroy'])
            ->name('technician.replacement-requests.destroy');

        Route::post('/technician/replacement-requests/{replacementRequest}/complete', [DeviceReplacementRequestsController::class, 'complete'])
            ->name('technician.replacement-requests.complete');

        Route::post('/technician/replacement-requests/{replacementRequest}/replace', [DeviceReplacementController::class, 'replace'])
            ->name('technician.replacement-requests.replace');
    });


        /*
    |--------------------------------------------------------------------------
    | HEAD-NETWORK
    |--------------------------------------------------------------------------
    */

        Route::middleware('role:head-network')
            ->prefix('headnetwork')
            ->name('head-network.')
            ->group(function () {

                // Tiket
                Route::controller(HeadNetworkTicketController::class)
                    ->prefix('tickets')
                    ->name('tickets.')
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/{ticket}', 'show')->name('show');
                        Route::post('/{ticket}/approve', 'approve')->name('approve');
                        Route::post('/{ticket}/revision', 'revision')->name('revision');
                    });

                // Eskalasi
                Route::controller(HeadNetworkEscalationController::class)
                    ->prefix('escalations')
                    ->name('escalations.')
                    ->group(function () {
                        Route::get('/', 'index')->name('index');    
                        Route::get('/{ticket}', 'show')->name('show');
                        Route::post('/{ticket}/report', 'report')->name('report');
                    });
            });


        /*
    |--------------------------------------------------------------------------
    | HEAD-UPA
    |--------------------------------------------------------------------------
    */


            Route::middleware('role:head-upa')
            ->prefix('head-upa')
            ->name('head-upa.')
            ->group(function () {

                // Pengadaan Perangkat
                Route::controller(ApprovalController::class)
                    ->prefix('replacement')
                    ->name('replacement.')
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/{replacementRequest}', 'show')->name('show');
                        Route::post('/{replacementRequest}/approve', 'approve')->name('approve');
                        Route::post('/{replacementRequest}/reject', 'reject')->name('reject');
                    });

                // Eskalasi
                Route::controller(ApprovalController::class)
                    ->prefix('escalations')
                    ->name('escalations.')
                    ->group(function () {
                        Route::get('/{escalation}', 'escalationShow')->name('show');
                        Route::post('/{escalation}/review', 'reviewEscalation')->name('review');
                        Route::post('/{escalation}/follow-up', 'followUpEscalation')->name('follow-up');
                    });
            });
            

});