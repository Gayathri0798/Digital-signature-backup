<?php
use Illuminate\Support\Facades\DB;

Route::get('/db-test', function () {
    return DB::select('SHOW DATABASES');
});
require_once('web-admin.php');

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

Route::group(['middleware' => 'common'], function() {

//Common Routes

Route::get('/', 'HomeController@index');
Route::get('/create', 'DigiSignController@index');
Route::post('document/store', 'DigiSignController@store')->name('store.document');
Route::post('document/storeMultiple', 'DigiSignController@storeMultiple')->name('store.multiple');
Route::get('/success/{id?}', 'DigiSignController@show')->where('id', '(.*)');
Route::get('/download/{type}/{id?}', 'DigiSignController@downloadDocument')->where('id', '(.*)');
Route::get('/my-documents/', 'DigiSignController@ListDigitalDocuments');
Route::get('/document/edit/{id?}', 'DigiSignController@editDocument')->where('id', '(.*)');

// Static Pages

Route::get('/contact', function()
{
   return View::make('pages.contact');
});

Route::get('/help', function()
{
   return View::make('pages.help');
});

Route::get('/faq', function()
{
   return View::make('pages.faq');
});

Route::get('/profile', 'UserController@showProfile');
Route::post('/profile/update', 'UserController@updateUser');

Route::get('/reports', function()
{
   return View::make('pages.reports');
});

Route::post('report/export', 'DigiSignController@exportData')->name('export.report');

Route::get('/test', 'HomeController@testOutput');

}); // End - common routes

/** Public Routes **/

Route::get('/login', 'SessionsController@create')->name('login');
Route::get('/login/{id}', 'SessionsController@create'); //??
Route::post('/login', 'SessionsController@store');
Route::get('/logout', 'SessionsController@destroy');
//Route::get('/register', 'RegistrationController@create');

//Password
Route::get('/forgot-password', function () {                                
    return view('forgot_password');
});
Route::post('/forgot_password', [
    'uses'=>'UserController@forgot_password'
]);

Route::get('/passwordExpiration','Auth\ExpiredPasswordController@showPasswordExpirationForm');
Route::post('/passwordExpiration','Auth\ExpiredPasswordController@postPasswordExpiration')
->name('passwordExpiration');
Route::get('/set-password/{token}', 'UserController@setPassword');
Route::post('/updatesetPassword', [
    'uses'=>'UserController@updatesetPassword'
]);
/** End Public Routes **/