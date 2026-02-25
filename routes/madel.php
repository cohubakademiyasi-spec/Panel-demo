
Route::prefix('/product')->group(function () {
    Route::get('/index', [\App\Http\Controllers\Api\ProductController::class, 'index']);
    Route::get('/actives', [\App\Http\Controllers\Api\ProductController::class, 'activeIndex']);
    Route::get('/paginate/{count}', [\App\Http\Controllers\Api\ProductController::class, 'getPaginate']);
    Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\ProductController::class, 'orderBy']);
    Route::get('/show/{id}', [\App\Http\Controllers\Api\ProductController::class, 'show']);
    Route::post('/create', [\App\Http\Controllers\Api\ProductController::class, 'create']);
    Route::post('/update/{id}', [\App\Http\Controllers\Api\ProductController::class, 'update']);
    Route::get('/search/{search}', [\App\Http\Controllers\Api\ProductController::class, 'search']);
    Route::get('/delete/{id}', [\App\Http\Controllers\Api\ProductController::class, 'destroy']);
});
