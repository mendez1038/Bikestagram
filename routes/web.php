<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
//use App\Models\Image;

Route::get('/', function () {

    /*
    $images = Image::all();
    foreach ($images as $image) {
        echo $image->image_path . '<br>';
        echo $image->description . '<br>';
        echo $image->user->name . ' ' . $image->user->surname . '<br>';

        if (count($image->comments) >= 1) {

            echo 'Comments:<br>';
            foreach ($image->comments as $comment) {
                echo $comment->user->name . ' ' . $comment->user->surname . ': ';
                echo $comment->content . '<br>';
            }
        }

        echo 'Likes ' . count($image->likes);
        echo '<hr>';
    }
    die();
    */
    return view('welcome');
});

// GENERAL
Auth::routes();
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// USER
Route::get('/configuracion', [App\Http\Controllers\UserController::class, 'config'])->name('config');
Route::get('/profile/{id}', [App\Http\Controllers\UserController::class, 'profile'])->name('profile');
Route::post('/user/update', [App\Http\Controllers\UserController::class, 'update'])->name('update');
Route::get('/user/avatar/{filename}', [App\Http\Controllers\UserController::class, 'getImage'])->name('avatar');
Route::get('/gente/{search?}', [App\Http\Controllers\UserController::class, 'users'])->name('users');

// IMAGE
Route::get('/image/create', [App\Http\Controllers\ImageController::class, 'create'])->name('create');
Route::post('/image/save', [App\Http\Controllers\ImageController::class, 'save'])->name('save');
Route::get('/image/file/{filename}', [App\Http\Controllers\ImageController::class, 'getImage'])->name('file');
Route::get('/image/{id}', [App\Http\Controllers\ImageController::class, 'detail'])->name('detail');
Route::get('/image/delete/{id}', [App\Http\Controllers\ImageController::class, 'delete'])->name('deleteImage');
Route::get('/image/editar/{id}', [App\Http\Controllers\ImageController::class, 'edit'])->name('edit');
Route::post('/image/update', [App\Http\Controllers\ImageController::class, 'update'])->name('updateImage');

// COMMENT
Route::post('/comment/save', [App\Http\Controllers\CommentController::class, 'save'])->name('saveComment');
Route::get('/comment/delete/{id}', [App\Http\Controllers\CommentController::class, 'delete'])->name('deleteComment');

// LIKE
Route::get('/like/{image_id}', [App\Http\Controllers\LikeController::class, 'like'])->name('saveLike');
Route::get('/dislike/{image_id}', [App\Http\Controllers\LikeController::class, 'dislike'])->name('deleteLike');
Route::get('/likes', [App\Http\Controllers\LikeController::class, 'likes'])->name('likes');
