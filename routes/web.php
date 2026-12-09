<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\RbacController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\TeamController;
use App\Http\Middleware\TrackPageView;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::middleware(TrackPageView::class)->group(function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/about', AboutController::class)->name('about');
    Route::get('/services', ServicesController::class)->name('services');
    Route::get('/team', TeamController::class)->name('team');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
});

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::get('/sitemap.xml', function (): Response {
    $urls = [
        route('home'),
        route('about'),
        route('services'),
        route('team'),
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

        Route::middleware('permission:leads.manage')->group(function (): void {
            Route::resource('leads', LeadController::class)->except(['show']);
            Route::post('/leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');
        });

        Route::resource('projects', ProjectController::class)
            ->middleware('permission:projects.manage');

        Route::middleware('permission:tasks.manage')->group(function (): void {
            Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
            Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
            Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
            Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
        });

        Route::middleware('permission:finance.manage')->group(function (): void {
            Route::resource('invoices', InvoiceController::class);
            Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
            Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
            Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        });

        Route::resource('team', TeamMemberController::class)
            ->except(['show'])
            ->middleware('permission:team.manage');

        Route::resource('services', ServiceController::class)
            ->except(['show'])
            ->middleware('permission:services.manage');

        Route::middleware('permission:dashboard.view')->group(function (): void {
            Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
            Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
            Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
            Route::get('/exports/{type}', ExportController::class)->name('exports.download');
        });

        Route::middleware('permission:rbac.manage')->group(function (): void {
            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
            Route::resource('users', UserController::class)->except(['show']);
        });

        Route::get('/roles', [RbacController::class, 'roles'])
            ->middleware('permission:rbac.manage')
            ->name('roles.index');

        Route::get('/audit-logs', [RbacController::class, 'auditLogs'])
            ->middleware('permission:audit.view')
            ->name('audit-logs.index');
    });
});
