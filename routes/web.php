<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/categories/search', [App\Http\Controllers\CategoriesController::class, 'search'])->name('categories.search');
    Route::get('/categories/{category}/pdf',[App\Http\Controllers\CategoriesController::class, 'pdf'])->name('categories.pdf');
    Route::resource('categories', App\Http\Controllers\CategoriesController::class);

    // Digits only, and short enough to always fit in an integer.
    $idPattern = '[0-9]{1,18}';

    Route::get('/master-items', [App\Http\Controllers\MasterItemsController::class, 'index']);
    Route::get('/master-items/export', [App\Http\Controllers\MasterItemsController::class, 'export'])->name('master-items.export');
    Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
    Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView'])->where(['method' => 'new|edit', 'id' => $idPattern]);
    Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit'])->where(['method' => 'new|edit', 'id' => $idPattern]);

    Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
    Route::delete('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete'])->where('id', $idPattern);

    Route::get('/master-items/update-random-data', [App\Http\Controllers\MasterItemsController::class, 'updateRandomData']);
});
