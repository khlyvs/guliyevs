<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\BackEnd\AdminController;
use App\Http\Controllers\BackEnd\ProjectController;
use App\Http\Controllers\BackEnd\BackPageController;
use App\Http\Controllers\BackEnd\CommentsController;
use App\Http\Controllers\BackEnd\DashboardController;
use App\Http\Controllers\BackEnd\FormController;
use App\Http\Controllers\FrontEnd\HomePagecontroller;
use App\Http\Controllers\FrontEnd\ServicePagecontroller;
use App\Http\Controllers\FrontEnd\CommentsPagecontroller;
use App\Http\Controllers\FrontEnd\ProjectsPagecontroller;



// =========================
// 🌐 Lang Side
// =========================
        Route::get('/lang/{locale}', function ($locale) {

                $availableLocales = ['en', 'az', 'ru']; // Icaze  verilen diller
                $currentLocale = Session::get('locale', config('app.locale')); // Son istifade olunan dilimiz

                        if(!in_array($locale, $availableLocales)) {
                            $locale = $currentLocale;
                        }

                Session::put('locale', $locale);
                App::setLocale($locale);
                return redirect()->back();
                })->name('lang.switch');


// =========================
// 🌐 Front Side
// =========================
Route::get('/'                                   ,          [HomePagecontroller::class, 'home'])->name('home');
Route::get('/services'                           ,          [ServicePagecontroller::class, 'services'])->name('services');
Route::get('/comments'                           ,          [CommentsPagecontroller::class, 'comments'])->name('comments');
Route::get('/projects'                           ,          [ProjectsPagecontroller::class, 'projects'])->name('projects');

Route::post('/sendmessage', [FormController::class, 'sendmessage'])->name("sendmessage");





// =========================
// 🛠️ Back Side (Admin Panel)
// =========================




    Route::get('/manager/login'                    ,    [AdminController::class,'index'])->name('back-loginpage');
    Route::post('/manager/login'                   ,    [AdminController::class,'login'])->name('back-login');


Route::get('/admin/create-user', [AdminController::class, 'createUser']);


Route::middleware('admin')->group(function () {


Route::get('/manager'                              ,    [DashboardController::class,'dashboardpage'])->name('back-dashboard');

Route::get('/manager/projects'                     ,    [ProjectController::class, 'projectspage'])->name('back-projects');
Route::get('manager/projects/delete/{id}'          ,    [ProjectController::class,'delete'])->name('back-project-delete');
Route::post('/manager/projects/insert'             ,    [ProjectController::class, 'insert'])->name('insert');

Route::get('/manager/comments'                     ,    [Commentscontroller::class, 'commentspage'])->name('back-comments');
Route::post('/manager/comments/insert'             ,    [Commentscontroller::class, 'commentinsert'])->name('back-comments-insert');
Route::get('/manager/comments/delete/{id}'         ,    [Commentscontroller::class, 'commentdelete'])->name('back-comments-delete');
Route::get("/manager/logout" ,                           [AdminController::class , 'logout'])->name("logout");
});
Route::middleware('auth:sanctum')->group(function () {

});
Route::get('/debug-auth', function () {
    return response()->json([
        'is_logged_in' => Auth::check(),
        'user' => Auth::user(),
        'session_id' => session()->getId(),
        'all_session_data' => session()->all(),
    ]);
});
