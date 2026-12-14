<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ClientReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ReviewsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\TeamController;
use App\Http\Middleware\TrackPageView;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::middleware(TrackPageView::class)->group(function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/about', AboutController::class)->name('about');
    Route::get('/services', ServicesController::class)->name('services');
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
    Route::get('/team', TeamController::class)->name('team');
    Route::get('/reviews', [ReviewsController::class, 'index'])->name('reviews');
    Route::get('/reviews/invite/{token}', [ReviewsController::class, 'invite'])->name('reviews.invite');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
});

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::post('/reviews', [ReviewsController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('reviews.store');

Route::post('/reviews/invite/{token}', [ReviewsController::class, 'storeInvite'])
    ->middleware('throttle:10,1')
    ->name('reviews.invite.store');

Route::get('/sitemap.xml', function (): Response {
    $urls = [
        route('home'),
        route('about'),
        route('services'),
        route('portfolio'),
        route('team'),
        route('reviews'),
        route('contact'),
        route('privacy'),
        route('terms'),
    ];

    $xml = view('seo.sitemap', ['urls' => $urls])->render();

    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::get('/analytics', AnalyticsController::class)
            ->middleware('permission:dashboard.view')
            ->name('analytics');

        Route::middleware('permission:inquiries.manage')->group(function (): void {
            Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
            Route::get('/inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
            Route::patch('/inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
            Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
        });

        Route::resource('clients', ClientController::class)
            ->middleware('permission:clients.manage');
        Route::post('/clients/{client}/review-link', [ClientController::class, 'generateReviewLink'])
            ->middleware('permission:clients.manage')
            ->name('clients.review-link');

        Route::resource('projects', ProjectController::class)
            ->middleware('permission:projects.manage');

        Route::resource('team', TeamMemberController::class)
            ->except(['show'])
            ->middleware('permission:team.manage');

        Route::resource('services', ServiceController::class)
            ->except(['show'])
            ->middleware('permission:services.manage');

        Route::resource('reviews', ClientReviewController::class)
            ->except(['show'])
            ->middleware('permission:services.manage');
        Route::post('/reviews/{review}/toggle', [ClientReviewController::class, 'toggle'])
            ->middleware('permission:services.manage')
            ->name('reviews.toggle');

        Route::resource('portfolio', AdminPortfolioController::class)
            ->except(['show'])
            ->middleware('permission:services.manage');
        Route::post('/portfolio/{portfolio}/toggle', [AdminPortfolioController::class, 'toggle'])
            ->middleware('permission:services.manage')
            ->name('portfolio.toggle');

        Route::middleware('permission:dashboard.view')->group(function (): void {
            Route::get('/exports/{type}', ExportController::class)->name('exports.download');
        });

        Route::middleware('permission:rbac.manage')->group(function (): void {
            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        });
    });
});
