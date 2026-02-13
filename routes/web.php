<?php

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

Auth::routes();

Route::get('/', 'AuthController@showLogin');
Route::post('/login', 'AuthController@login');
Route::get('/logout', 'AuthController@logout');

Route::group(['middleware' => 'App\Http\Middleware\AuthCheck'], function () {
    Route::get('/movies', 'MovieController@index');
    Route::get('/movie/{id}', 'MovieController@detail');

    Route::get('/favorites', 'FavoriteController@index');
    Route::post('/favorite/add', 'FavoriteController@add');
    Route::post('/favorite/remove', 'FavoriteController@destroy');
    // Route::delete('/favorite', 'FavoriteController@destroy')->name('favorite.destroy');
});

Route::get('locale/{locale}', 'LocaleController@setLocale');
