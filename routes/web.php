<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EventsController;
use App\Http\Controllers\Admin\LoginAdmin;
use App\Http\Controllers\Admin\OrganizerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\OrganizerPageController;
use App\Http\Controllers\VenVisController;
use App\Http\Controllers\QrCodeController;

Route::get('/', function () {
    return view('mainpage.home');
})->name('mainpage.home');

Route::get('/about', function () {
    return view('mainpage.about');
})->name('mainpage.about');

Route::get('/contact', function () {
    return view('mainpage.contact');
})->name('mainpage.contact');

Route::get('/vendorvisitor', [VenVisController::class, 'index'])->name('vendorvisitor');
Route::get('/vendorvisitor/event_details/{id}', [VenVisController::class, 'eventDetails'])->name('vendorvisitor.eventdetails');
Route::get('/vendorvisitor/event_details/{id}/register', [VenVisController::class, 'create'])->name('visitor.register');

Route::post('/vendorvisitor/event_details/{id}/register', [VenVisController::class, 'store'])->name('visitor.store');
// Show confirmation form
Route::get('/visitor/confirm/{visitor}', [VenVisController::class, 'confirm'])->name('visitor.confirm');

// Handle "sahkan" form submission
Route::post('/visitor/confirm/{visitor}', [VenVisController::class, 'markPresent'])->name('visitor.markPresent');

//Routes for admin pages
Route::prefix('admin')->group(function(){
    //login process for admin
    Route::get('/login', [LoginAdmin::class, 'LoginForm'])->name('admin.login');
    Route::post('/login', [LoginAdmin::class, 'login']);
    Route::post('/logout', [LoginAdmin::class, 'logout'])->name('admin.logout');

    //authentication for admin page after login
    Route::middleware('auth:admin')->group(function () {

        //Admin panel dashboard
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

        //process after storing events
        Route::post('events', [EventsController::class, 'store'])->name('events.store');

        //Event lists page for admin
        Route::get('/eventlists', [EventsController::class, 'eventlists'])->name('eventlists');
        //Event form routes
        Route::get('/eventlists/event_register', [EventsController::class, 'EventForm'])->name('event.register');
        Route::post('/eventlists/store', [EventsController::class, 'store'])->name('event.store');
        // Event edit and update routes
        Route::get('/eventlists/edit/{id}', [EventsController::class, 'edit'])->name('event.edit');
        Route::put('/eventlists/update/{id}', [EventsController::class, 'update'])->name('event.update');
        // Event view route
        Route::get('/eventlists/view/{id}', [EventsController::class, 'show'])->name('event.view');
        // Event deletion
        Route::delete('/eventlists/delete/{id}', [EventsController::class, 'delete'])->name('event.delete');

        //Organizer lists page for admin
        Route::get('/organizerlists', [OrganizerController::class, 'index'])->name('organizerlists');
        //Organizer form routes
        Route::get('/organizerlists/register', [OrganizerController::class, 'OrganizerForm'])->name('organizer.register');
        Route::post('/organizerlists/store', [OrganizerController::class, 'store'])->name('organizer.store');
        //Organizer view route
        Route::get('/organizerlists/view/{id}', [OrganizerController::class, 'show'])->name('organizer.view');
        //Organizer edit route
        Route::get('/organizerlists/edit/{id}', [OrganizerController::class, 'edit'])->name('organizer.edit');
        Route::put('/organizerlists/update/{id}', [OrganizerController::class, 'update'])->name('organizer.update');
        Route::delete('/organizerlists/delete/{id}', [OrganizerController::class, 'delete'])->name('organizer.delete');

        /// In your routes file (web.php)
        Route::get('/report', [ReportController::class, 'index'])->name('report'); // Always lowercase
        Route::get('/report/{id}', [ReportController::class, 'show'])->name('report.show');
    });
});



// Organizer Login Routes
Route::get('/organizer/login', [OrganizerPageController::class, 'LoginForm'])->name('organizer.login');
Route::post('/organizer/login', [OrganizerPageController::class, 'login'])->name('organizer.login.submit');
Route::post('/organizer/logout', [OrganizerPageController::class, 'logout'])->name('organizer.logout');

Route::get('/organizer/dashboard/{id}', [OrganizerPageController::class, 'dashboard'])->name('organizer.dashboard');
Route::get('/organizer/events', [OrganizerPageController::class, 'events'])->name('organizer.event');


//QR Code
//Route::get('/generate-qrcode', [QrCodeController::class, 'generate']);









