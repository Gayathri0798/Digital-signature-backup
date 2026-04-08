<?php

Route::group(['middleware' => 'admin'], function() {
  
// Only Admin users will be able to access these routes 
// Custom check applied in \app\Http\Middleware\Admin.php handle() function

Route::get('/admin', function()
{
   return View::make('admin.index');
});

Route::get('/users/{type}', 'UserController@index');
Route::get('/users/{type}/create', 'UserController@create');
Route::post('/user/store', 'UserController@store');
Route::get('/users/{type}/edit/{id}', 'UserController@edit');
Route::post('/user/update', 'UserController@update');
Route::get('/users/{type}/delete/{id}', 'UserController@destroy');
Route::post('/users/user-status/{id}', 'UserController@changeStatus');

Route::get('/admin/activity-logs', 'AdminController@activityLogs');
Route::get('/admin/error-logs', 'AdminController@errorLogs');

/** Admin Dashboard  routes **/
Route::get('/admin/users', 'AdminController@users');
Route::get('/admin/active-users', 'AdminController@activeUsers');
Route::get('/admin/inactive-users', 'AdminController@inactiveUsers');
Route::get('/admin/deleted-users', 'AdminController@deletedUsers');
Route::get('/admin/online-users', 'AdminController@onlineUsers');
Route::get('/admin/offline-users', 'AdminController@offlineUsers');
Route::get('/admin/admin-users', 'AdminController@adminUsers');
Route::get('/admin/locked-users', 'AdminController@lockedUsers');

Route::get('/admin/upload-signature', function()
{
	$signatures = DB::table('signatures')->get();
	return view('admin.upload-signature', ['signatures' => $signatures]);
});

Route::post('/admin/upload-signature', 'AdminController@uploadSignature')->name('upload.signature');
Route::get('/admin/delete-signature/{id}', 'AdminController@deleteSignature');

Route::get('/admin/users', 'AdminController@users');

/** Settings route **/
Route::get('/settings', function()
{
   return View::make('admin.settings');
});
Route::post('/settings/update', 'AdminController@updateSettings');

}); // End - Admin routes 
	
?>