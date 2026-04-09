<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\AdminAnimalController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VeteranController as AdminVeteranController;
use App\Http\Controllers\VeteranController;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;

Route::get('/gallery/album-moose', function() {
    return view('gallery.album-moose');
})->name('gallery.album-moose');

Route::get('/gallery/album-zurnata', function() {
    return view('gallery.album-zurnata');
})->name('gallery.album-zurnata');

Route::get('/gallery/album-skylarks', function() {
    return view('gallery.album-skylarks');
})->name('gallery.album-skylarks');

Route::get('/gallery/album-marsh', function() {
    return view('gallery.album-marsh');
})->name('gallery.album-marsh');

Route::get('/gallery/album-routes', function() {
    return view('gallery.album-routes');
})->name('gallery.album-routes');

Route::get('/gallery/album-archive', function() {
    return view('gallery.album-archive');
})->name('gallery.album-archive');

Route::get('/gallery/album-steppe', function() {
    return view('gallery.album-steppe');
})->name('gallery.album-steppe');

Route::get('/gallery/album-water', function() {
    return view('gallery.album-water');
})->name('gallery.album-water');

Route::get('/gallery/album-forest', function() {
    return view('gallery.album-forest');
})->name('gallery.album-forest');

Route::get('/gallery/album-events', function() {
    return view('gallery.album-events');
})->name('gallery.album-events');

Route::get('/nature', function() { return view('nature.index'); })->name('nature.index');
Route::get('/nature/climate', function() { return view('nature.climate'); })->name('nature.climate');
Route::get('/nature/relief', function() { return view('nature.relief'); })->name('nature.relief');
Route::get('/nature/geology', function() { return view('nature.geology'); })->name('nature.geology');
Route::get('/nature/hydrography', function() { return view('nature.hydrography'); })->name('nature.hydrography');
Route::get('/nature/zoning', function() { return view('nature.zoning'); })->name('nature.zoning');
Route::get('/nature/soils', function() { return view('nature.soils'); })->name('nature.soils');
Route::get('/nature/flora', function() { return view('nature.flora'); })->name('nature.flora');
Route::get('/nature/fauna', function() { return view('nature.fauna'); })->name('nature.fauna');

Route::get('/about/achievements', function() {
    return view('about.achievements');
})->name('about.achievements');

Route::get('/about/protection', function() {
    return view('about.protection');
})->name('about.protection');

Route::get('/about/science', function() {
    return view('about.science');
})->name('about.science');

Route::get('/about/history', function() {
    return view('about.history');
})->name('about.history');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/tourism/routes/naurzum-bor', function() { return view('tourism.route-naurzum-bor'); })->name('tourism.routes.naurzum-bor');
Route::get('/tourism/routes/sypsyn', function() { return view('tourism.route-sypsyn'); })->name('tourism.routes.sypsyn');
Route::get('/tourism/routes/rodnik', function() { return view('tourism.route-rodnik'); })->name('tourism.routes.rodnik');
Route::get('/tourism/routes/lebedinka', function() { return view('tourism.route-lebedinka'); })->name('tourism.routes.lebedinka');
Route::get('/tourism/routes/landshafty', function() { return view('tourism.route-landshafty'); })->name('tourism.routes.landshafty');
Route::get('/tourism/routes/drevnie-sary', function() { return view('tourism.route-drevnie-sary'); })->name('tourism.routes.drevnie-sary');

Route::get('/tourism/camp', function() { return view('tourism.camp'); })->name('tourism.camp');
Route::get('/tourism/houses', function() { return view('tourism.houses'); })->name('tourism.houses');
Route::get('/tourism/rules', function() { return view('tourism.rules'); })->name('tourism.rules');
Route::get('/tourism/routes', function() { return view('tourism.routes'); })->name('tourism.routes');
Route::get('/tourism', function() { return view('tourism.index'); })->name('tourism.index');


Route::get('/events/marsh-parkov', function() {
    return view('events.marsh-parkov');
})->name('events.marsh-parkov');

Route::get('/events/den-zhuravlya', function() {
    return view('events.den-zhuravlya');
})->name('events.den-zhuravlya');

Route::get('/faq', function() {
    return view('faq');
})->name('faq');

Route::get('/contacts', function() {
    return view('contacts');
})->name('contacts');

Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');

Route::prefix('admin')->name('admin.')->group(function () {
    // уже есть другие маршруты...
    Route::resource('documents', AdminDocumentController::class)->except(['show']);
});

Route::post('/admin/veterans/{veteran}/photos', [AdminVeteranController::class, 'addPhoto'])->name('admin.veterans.photos.add');
Route::delete('/admin/veterans/photos/{photo}', [AdminVeteranController::class, 'deletePhoto'])->name('admin.veterans.photos.delete');


Route::get('/veterans/{veteran}', [App\Http\Controllers\VeteranController::class, 'show'])->name('veterans.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('veterans', AdminVeteranController::class);
});


Route::get('/veterans', [VeteranController::class, 'index']);

// Главная
Route::get('/', function () {
    $latestNews     = \App\Models\News::latest()->take(3)->get();
    $popularAnimals = \App\Models\Animal::latest()->take(4)->get();
    return view('home', compact('latestNews', 'popularAnimals'));
});

// Публичные
Route::get('/gallery', function () { return view('gallery'); });
Route::resource('animals', AnimalController::class)->only(['index', 'show']);
Route::resource('news', NewsController::class)->only(['index', 'show']);

// Смена языка
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['ru', 'kz', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// Авторизованные пользователи
Route::middleware('auth')->group(function () {
    Route::post('/favorites/{animal}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/news/{news}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/newsletter/toggle', function() {
        $user = auth()->user();
        $user->update(['newsletter' => !$user->newsletter]);
        return back()->with('success', $user->newsletter ? 'Вы подписаны!' : 'Вы отписались');
    })->name('newsletter.toggle');
});

// Админка
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('animals', AdminAnimalController::class)->names('admin.animals');
    Route::resource('news', AdminNewsController::class)->names('admin.news');
    Route::get('users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('users/{user}/toggle-role', [AdminUserController::class, 'toggleRole'])->name('admin.users.toggle');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::resource('articles', AdminArticleController::class)->except(['show'])->names('admin.articles');
    Route::get('logs', function() {
        $logs = \App\Models\LoginLog::with('user')->latest()->paginate(20);
        return view('admin.logs', compact('logs'));
    })->name('admin.logs');
});

require __DIR__.'/auth.php';
