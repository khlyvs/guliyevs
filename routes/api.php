<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Burada API için rotalarınızı tanımlayabilirsiniz. Bu rotalar
| RouteServiceProvider tarafından "api" middleware grubu içinde
| yüklenecektir. Bu rotalar genellikle stateless çalışır.
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
