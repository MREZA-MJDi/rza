<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\StudioPageController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\ShopController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/* ---------- زبان / Language ---------- */
Route::middleware(SetLocale::class)->group(function () {

// Saves the visitor's choice (en | fa) in the session and returns to the same page.
Route::get('/lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return redirect()->back(fallback: route('home'));
})->where('locale', 'en|fa')->name('lang.switch');

// Customer account (separate from the administrator area).
Route::middleware('guest')->group(function () {
    Route::get('/login', [\App\Http\Controllers\AccountController::class, 'loginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\AccountController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [\App\Http\Controllers\AccountController::class, 'registerForm'])->name('register');
    Route::post('/register', [\App\Http\Controllers\AccountController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});
Route::middleware('auth')->group(function () {
    Route::get('/invitations', [InvitationController::class, 'index'])->name('invitations.index');
    Route::get('/invitations/create', [InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->middleware('throttle:10,1')->name('invitations.store');
    Route::get('/account', [\App\Http\Controllers\AccountController::class, 'show'])->name('account');
    Route::post('/logout', [\App\Http\Controllers\AccountController::class, 'logout'])->name('logout');
});

/* ---------- سایت عمومی ---------- */
Route::get('/', [StudioPageController::class, 'home'])->name('home');

// Rooms without a controller (static front-end pages)
Route::redirect('/workshop', '/#services', 301)->name('workshop');
Route::redirect('/post-office', '/#contact', 301)->name('post');

// Old /projects URLs now live in the Library (kept so existing links do not break)
Route::redirect('/projects', '/solutions', 301)->name('projects.index');
Route::get('/projects/{project}', fn (\App\Models\Project $project) => redirect()->route('portfolio.show', $project, 301))->name('projects.show');

Route::redirect('/portfolio', '/shop', 301)->name('portfolio.storefront');
Route::get('/solutions', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/solutions/{project}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/invite/{slug}', [InvitationController::class, 'show'])->name('invitations.show');
Route::post('/invite/{slug}/rsvp', [InvitationController::class, 'respond'])->middleware('throttle:5,1')->name('invitations.respond');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{order}/receipt', [OrderController::class, 'receipt'])->middleware('throttle:10,1')->name('orders.receipt');
Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
Route::get('/pay/callback/{order}', [OrderController::class, 'callback'])->name('pay.callback');
Route::get('/download/{token}', DownloadController::class)->name('download');

Route::get('/academy', [CourseController::class, 'index'])->name('courses.index');
Route::get('/academy/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/academy/{course}/{lesson}', [CourseController::class, 'lesson'])->name('courses.lesson');

Route::get('/tricks', [PostController::class, 'index'])->name('posts.index');
Route::get('/tricks/{post}', [PostController::class, 'show'])->name('posts.show');

Route::post('/request', [ServiceRequestController::class, 'store'])->middleware('throttle:5,1')->name('request.store');

/* ---------- پنل ادمین ---------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'form'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:id}', [Admin\OrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order:id}/status', [Admin\OrderController::class, 'update'])->name('orders.update');
        Route::post('orders/{order:id}/items/{item}/note', [Admin\OrderController::class, 'note'])->name('orders.note');

        Route::get('portfolio', [Admin\PortfolioSettingsController::class, 'edit'])->name('portfolio.edit');
        Route::post('portfolio', [Admin\PortfolioSettingsController::class, 'update'])->name('portfolio.update');
        Route::get('projects/{project:id}/gallery', [Admin\ProjectGalleryController::class, 'edit'])->name('projects.gallery');
        Route::post('projects/{project:id}/gallery', [Admin\ProjectGalleryController::class, 'store'])->name('projects.gallery.store');
        Route::delete('gallery/{image}', [Admin\ProjectGalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::get('requests', [Admin\RequestController::class, 'index'])->name('requests.index');
        Route::get('requests/{serviceRequest}', [Admin\RequestController::class, 'show'])->name('requests.show');
        Route::post('requests/{serviceRequest}', [Admin\RequestController::class, 'update'])->name('requests.update');

        Route::get('studio-leads', [Admin\StudioLeadController::class, 'index'])->name('studio-leads.index');
        Route::get('studio-leads/{studioLead}', [Admin\StudioLeadController::class, 'show'])->name('studio-leads.show');
        Route::post('studio-leads/{studioLead}', [Admin\StudioLeadController::class, 'update'])->name('studio-leads.update');

        Route::prefix('r/{resource}')->name('resource.')->group(function () {
            Route::get('/', [Admin\ResourceController::class, 'index'])->name('index');
            Route::get('create', [Admin\ResourceController::class, 'create'])->name('create');
            Route::post('/', [Admin\ResourceController::class, 'store'])->name('store');
            Route::get('{id}/edit', [Admin\ResourceController::class, 'edit'])->name('edit');
            Route::post('{id}', [Admin\ResourceController::class, 'update'])->name('update');
            Route::delete('{id}', [Admin\ResourceController::class, 'destroy'])->name('destroy');
        });
    });
});

    require __DIR__.'/studio.php';

}); // end SetLocale group
