<?php

use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostImageController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('guest')->group( function() {

    Route::get("/" , [AuthController::class , 'showLoginForm'])->name("login");
    Route::post("/" , [AuthController::class , 'login']);
    Route::get("/register" , [AuthController::class , 'showRegisterationForm'])->name("register");
    Route::post("/register" , [AuthController::class , 'register']);

});

Route::middleware("auth")->group( function(){

    Route::get("/posts" , [PostController::class , 'index'])->name("posts.index");
    Route::get("/posts/create" , [PostController::class , 'create'])->name("posts.create");
    Route::get("/posts/{post}" , [PostController::class , 'show'])->name("posts.show");
    Route::get("/posts/{post}/edit" , [PostController::class , 'edit'])->name("posts.edit");
    Route::put("/posts/{post}" , [PostController::class , 'update'])->name("posts.update");
    Route::delete("/posts/{post}" , [PostController::class , 'destroy'])->name("posts.destroy");
    Route::post("/posts" , [PostController::class , 'store'])->name("posts.store");
    Route::delete('/post-images/{id}', [PostImageController::class, 'destroy']) ->name('post-images.destroy');
    Route::post("/logout" , [AuthController::class , 'logout'])->name("logout");
});

    Route::prefix('admin')->group(function () {
    Route::resource('users', AdminUserController::class);
});

Route::delete('/admin/posts/delete-all', [AdminPostController::class, 'deleteAll'])
->middleware('can:deleteAny,App\Models\Post')
->name('admin.posts.deleteAll');
