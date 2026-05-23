<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ImagesController;
use App\Http\Controllers\VideosController;
use App\Http\Controllers\UploadsController;
use App\Http\Controllers\GuestVideoController;
use App\Http\Controllers\laravel_example\UserManagement;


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
  if (!Auth::check()) {
      return redirect('/home');
  } else {
      return redirect('/dashboard');
  }
});

Auth::routes();
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
Route::get('/home', [GuestController::class, 'guest_home'])->name('home');

  Route::group(
    [
      'prefix' => 'guest',
      'as' => 'guest.'
    ],
    function () {
      Route::post('/upload-image', [GuestController::class, 'upload'])->name('upload');
      Route::get('gallery', [GuestController::class, 'gallery'])->name('gallery');
      Route::get('/download/{id}', [GuestController::class, 'download'])->name('download');
      Route::post('/update', [GuestController::class, 'update'])->name('update');
      Route::post('/remove', [GuestController::class, 'remove'])->name('remove');
      Route::post('/delete', [GuestController::class, 'delete'])->name('delete');
      }
  );

  Route::group(
    [
      'prefix' => 'guest',
      'as' => 'guest.'
    ],
    function () {
      Route::get('video-convertor', [GuestVideoController::class, 'manage'])->name('video-convertor');
      Route::post('/upload-video', [GuestVideoController::class, 'upload'])->name('upload-video');
      Route::get('video-gallery', [GuestVideoController::class, 'gallery'])->name('video-gallery');
      Route::get('/download-video/{id}', [GuestVideoController::class, 'download'])->name('download-video');
      Route::post('/update', [GuestVideoController::class, 'update'])->name('update');
      Route::post('/remove', [GuestVideoController::class, 'remove'])->name('remove');
      Route::post('/delete', [GuestVideoController::class, 'delete'])->name('delete');
      }
  );



Route::group(
  [
      'middleware' => 'auth'
  ],
  function () {

      Route::group(
          [
              'prefix' => 'admin',
              'as' => 'admin.'
          ],
          function () {

              Route::group(
                  [
                      'prefix' => 'users',
                      'as' => 'users.'
                  ],
                  function () {
                      Route::get('/manage', [UsersController::class, 'manage'])->name('manage');
                      Route::post('/save', [UsersController::class, 'save'])->name('save');
                      Route::get('/create', [UsersController::class, 'create'])->name('create');
                      Route::get('/users', [UsersController::class, 'users'])->name('users');
                      Route::get('/edit/{id}', [UsersController::class, 'edit'])->name('edit');
                      Route::post('/update', [UsersController::class, 'update'])->name('update');
                      Route::post('/remove', [UsersController::class, 'remove'])->name('remove');
                      Route::post('/delete', [UsersController::class, 'delete'])->name('delete');
                  }
              );

              Route::group(
                [
                    'prefix' => 'uploads',
                    'as' => 'uploads.'
                ],
                function () {
                    Route::get('/manage', [MediaController::class, 'manage'])->name('manage');
                    Route::post('/save', [MediaController::class, 'save'])->name('save');
                    Route::get('/create', [MediaController::class, 'create'])->name('create');
                    Route::get('/media', [MediaController::class, 'media'])->name('media');
                    Route::get('/edit/{id}', [MediaController::class, 'edit'])->name('edit');
                    Route::post('/update', [MediaController::class, 'update'])->name('update');
                    Route::post('/remove', [MediaController::class, 'remove'])->name('remove');
                    Route::post('/delete', [MediaController::class, 'delete'])->name('delete');
                }
            );
          }
      );
  }
);





Route::group(
  [
      'middleware' => 'auth'
  ],
  function () {

      Route::group(
          [
              'prefix' => 'conversion',
              'as' => 'conversion.'
          ],
          function () {

            Route::group(
              [
                  'prefix' => 'images',
                  'as' => 'images.'
              ],
              function () {
                  Route::get('/', [ImagesController::class, 'manage'])->name('manage');
                  // Route::post('/save', [ImagesController::class, 'save'])->name('save');
                  Route::post('/upload-image', [ImagesController::class, 'upload'])->name('upload');
                  Route::get('gallery', [ImagesController::class, 'gallery'])->name('gallery');
                  Route::get('/download/{id}', [ImagesController::class, 'download'])->name('download');
                  // Route::get('/edit', [ImagesController::class, 'edit'])->name('edit');
                  Route::post('/update', [ImagesController::class, 'update'])->name('update');
                  Route::post('/remove', [ImagesController::class, 'remove'])->name('remove');
                  Route::post('/delete', [ImagesController::class, 'delete'])->name('delete');
              }
            );

            Route::group(
              [
                  'prefix' => 'videos',
                  'as' => 'videos.'
              ],
              function () {
                  Route::get('/', [VideosController::class, 'manage'])->name('manage');
                  // Route::post('/save', [VideosController::class, 'save'])->name('save');
                  Route::post('/upload-video', [VideosController::class, 'upload'])->name('upload');
                  Route::get('gallery', [VideosController::class, 'gallery'])->name('gallery');
                  Route::get('/download/{id}', [VideosController::class, 'download'])->name('download');
                  // Route::get('/edit', [VideosController::class, 'edit'])->name('edit');
                  Route::post('/update', [VideosController::class, 'update'])->name('update');
                  Route::post('/remove', [VideosController::class, 'remove'])->name('remove');
                  Route::post('/delete', [VideosController::class, 'delete'])->name('delete');
              }
            );



          }


      );
  }
);
