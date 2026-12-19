<?php

use App\Http\Controllers\Admin\AdminAdmissionController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFactController;
use App\Http\Controllers\Admin\AdminHeroSlideController;
use App\Http\Controllers\Admin\AdminMediaController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminProgramController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\EnsureActiveAdmin;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

// Front-Office
Route::get('/', HomeController::class)->name('home');
Route::get('/ecole', SchoolController::class)->name('school');

Route::get('/filieres', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/filieres/{slug}', [ProgramController::class, 'show'])->name('programs.show');

Route::get('/actualites', [PostController::class, 'index'])->name('posts.index');
Route::get('/actualites/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/admissions', [AdmissionController::class, 'create'])->name('admissions.create');
Route::post('/admissions', [AdmissionController::class, 'store'])->name('admissions.store');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/mentions-legales', [PageController::class, 'legal'])->name('legal');
Route::get('/politique-de-confidentialite', [PageController::class, 'privacy'])->name('privacy');

// SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Back-Office (exclusively via secret slug from config('app.admin_slug'))
$adminSlug = trim((string) config('app.admin_slug'), '/');

if ($adminSlug !== '') {
    Route::prefix($adminSlug)
        ->name('admin.')
        ->group(function () {
            Route::get('/connexion', [AdminAuthController::class, 'showLogin'])->name('login');
            Route::post('/connexion', [AdminAuthController::class, 'login'])->name('login.attempt');

            Route::middleware(EnsureActiveAdmin::class)->group(function () {
                Route::post('/deconnexion', [AdminAuthController::class, 'logout'])->name('logout');
                Route::get('/', AdminDashboardController::class)->name('dashboard');

                Route::get('/parametres', [AdminSettingController::class, 'edit'])->name('settings.edit');
                Route::put('/parametres', [AdminSettingController::class, 'update'])->name('settings.update');

                Route::patch('hero-slides/reorder', [AdminHeroSlideController::class, 'reorder'])->name('hero-slides.reorder');
                Route::patch('hero-slides/{heroSlide}/toggle', [AdminHeroSlideController::class, 'toggle'])->name('hero-slides.toggle');
                Route::resource('hero-slides', AdminHeroSlideController::class)
                    ->except(['show'])
                    ->names('hero-slides');

                Route::resource('filieres', AdminProgramController::class)
                    ->parameters(['filieres' => 'program'])
                    ->except(['show'])
                    ->names('programs');

                Route::resource('publications', AdminPostController::class)
                    ->parameters(['publications' => 'post'])
                    ->except(['show'])
                    ->names('posts');

                Route::get('/reperes-direction', [AdminFactController::class, 'index'])->name('facts.index');
                Route::post('/reperes', [AdminFactController::class, 'storeFigure'])->name('facts.figures.store');
                Route::delete('/reperes/{figure}', [AdminFactController::class, 'destroyFigure'])->name('facts.figures.destroy');
                Route::post('/direction', [AdminFactController::class, 'storeLeader'])->name('facts.leaders.store');
                Route::delete('/direction/{leader}', [AdminFactController::class, 'destroyLeader'])->name('facts.leaders.destroy');

                Route::get('/admissions', [AdminAdmissionController::class, 'index'])->name('admissions.index');
                Route::get('/admissions/{admission}', [AdminAdmissionController::class, 'show'])->name('admissions.show');
                Route::put('/admissions/{admission}', [AdminAdmissionController::class, 'update'])->name('admissions.update');
                Route::delete('/admissions/{admission}', [AdminAdmissionController::class, 'destroy'])->name('admissions.destroy');

                Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
                Route::get('/messages/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
                Route::put('/messages/{message}', [AdminMessageController::class, 'update'])->name('messages.update');
                Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

                Route::get('/medias', [AdminMediaController::class, 'index'])->name('media.index');
                Route::post('/medias', [AdminMediaController::class, 'store'])->name('media.store');
                Route::delete('/medias/{medium}', [AdminMediaController::class, 'destroy'])->name('media.destroy');

                Route::middleware(EnsureSuperAdmin::class)->group(function () {
                    Route::get('/equipe', [AdminUserController::class, 'index'])->name('users.index');
                    Route::post('/equipe', [AdminUserController::class, 'store'])->name('users.store');
                    Route::patch('/equipe/{user}/toggle', [AdminUserController::class, 'toggleActive'])->name('users.toggle');
                });
            });
        });
}
