    <?php

    use App\Http\Controllers\AccountController;
    use App\Http\Controllers\landingPageController;
    use App\Http\Controllers\CategoryController;
    use App\Http\Controllers\ItemController;
    use App\Http\Controllers\LendingController;
    use App\Http\Controllers\LoginController;

    use Illuminate\Support\Facades\Route;

    Route::get('/', [landingPageController::class, 'index']);
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'login'])->name('login');
        Route::post('/login', [LoginController::class, 'auth'])->name('login.auth');
    });

    Route::middleware('auth')->group(function () {

        // Halaman Dashboard
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // Tambahkan route lain di sini nanti, contoh:
        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.category');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.create');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('admin.update');
        Route::post('/categories/store/{id?}', [CategoryController::class, 'store'])->name('admin.store');
        Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.edit');
        Route::delete('/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('admin.delete');
        // Gunakan URL yang berbeda untuk update

        Route::get('/items', [ItemController::class, 'index'])->name('admin.item.index');
        Route::get('/items/create', [ItemController::class, 'create'])->name('admin.item.create');
        Route::post('/items/store/{id?}', [ItemController::class, 'store'])->name('admin.item.store');
        Route::get('/items/{id}/edit', [ItemController::class, 'edit'])->name('admin.item.edit');
        Route::put('/items/update/{id}', [ItemController::class, 'update'])->name('admin.item.update');
        Route::get('/items/{id}/lendings', [ItemController::class, 'lendings'])
    ->name('items.lendings');
    Route::get('/items/{id}/lendings', [LendingController::class, 'byItem'])
    ->name('items.lendings');
        Route::delete('/items/delete/{id}', [ItemController::class, 'destroy'])->name('admin.item.delete');

        Route::get('/accounts/create', [AccountController::class, 'create'])->name('admin.account.create');
        Route::post('/accounts/store/{id?}', [AccountController::class, 'store'])->name('admin.account.store');
         Route::get('/accounts/export', [AccountController::class, 'export'])
    ->name('admin.account.export');
        Route::get('/accounts/{type}', [AccountController::class, 'index'])->name('admin.account.index');
        Route::get('/accounts/edit/{id}', [AccountController::class, 'edit'])->name('admin.account.edit');
        Route::put('/accounts/update/{id}', [AccountController::class, 'update'])->name('admin.account.update');
        Route::post('/accounts/reset/{id}', [AccountController::class, 'resetPassword'])->name('admin.account.reset');

        Route::get('/items/export', [ItemController::class, 'export'])->name('admin.item.export');

        Route::get('/lendings', [LendingController::class, 'index'])->name('lending.index');
        Route::get('/lendings/create', [LendingController::class, 'create'])->name('lending.create');
        Route::put('/lendings/{id}', [LendingController::class, 'update'])->name('lending.update');
        Route::post('/lendings/store/{id?}', [LendingController::class, 'store'])->name('lending.store');
        Route::patch('/lendings/{id}/return', [LendingController::class, 'markAsReturnedx`'])
    ->name('lending.return');
        Route::delete('/accounts/delete/{id}', [AccountController::class, 'destroy'])
    ->name('admin.account.delete');
        Route::delete('/lendings/{id}', [LendingController::class, 'delete'])
    ->name('lending.delete');
        Route::get('/lendings/export', [LendingController::class, 'export'])
            ->name('lending.export');
            Route::get('/lending/{id}/show', [LendingController::class, 'show'])
    ->name('lending.show');

        // Jalur proses Logout
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    });
