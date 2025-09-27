<?php

use App\Http\Controllers\API\Customer\AboutUsController;
use App\Http\Controllers\API\Customer\Auth\ForgotpasswordController;
use App\Http\Controllers\API\Customer\Auth\ProfileController;
use  App\Http\Controllers\API\Customer\Auth\RegisterAPIController;
use App\Http\Controllers\API\Customer\Auth\VerifyAccountController;
use App\Http\Controllers\API\Customer\BecomeProviderController;
use App\Http\Controllers\API\Customer\CategoryController;

//use App\Http\Controllers\API\Customer\GovernmentEntitiesController;
use  App\Http\Controllers\API\Customer\GovernmentEntitiesController;
use App\Http\Controllers\API\Customer\ServiceProviderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Customer\Auth\LoginAPIController;
use App\Http\Controllers\API\Customer\OfferController;
use App\Http\Controllers\API\Customer\NotificationsController;

//Auth
Route::post('/register', [RegisterAPIController::class, 'register']);
Route::post('/login', [LoginAPIController::class, 'login']);
Route::post('/forgotpassword', [ForgotpasswordController::class, 'forgotpassword']);
Route::post('/verifyAccount', [VerifyAccountController::class, 'verifyAccount']);
Route::post('/logout', [LoginAPIController::class, 'logout']);
Route::post('/verifyAccount', [VerifyAccountController::class, 'verifyAccount']);
//
// Category
Route::prefix('category')->middleware('auth:customer')->
group(function () {
    Route::get('/index', [CategoryController::class, 'index']);
    Route::get('/show/{id}', [CategoryController::class, 'show']);
});
Route::prefix('subcategory')->middleware('auth:customer')->
group(function () {
    Route::get('/index', [\App\Http\Controllers\API\Customer\SubcategoryController::class, 'index']);
    Route::get('/getprovider/{id}', [\App\Http\Controllers\API\Customer\SubcategoryController::class, 'getprovider']);
});
//Service_Provider
Route::prefix('provider')->middleware('auth:customer')->
group(function () {
    Route::get('/index', [ServiceProviderController::class, 'index']);
    Route::get('/show/{id}', [ServiceProviderController::class, 'show']);


});
//Offers:
Route::prefix('offers')->middleware('auth:customer')->
group(function () {
    Route::get('/index', [OfferController::class, 'index']);
    Route::get('/getprovider/{id}', [OfferController::class, 'getprovider']);


});
//:Government
Route::prefix('government')->middleware('auth:customer')->
group(function () {
    Route::get('/index', [GovernmentEntitiesController::class, 'index']);
});
Route::prefix('notifications')->middleware('auth:customer')->
group(function () {
    Route::get('/index', [NotificationsController::class, 'index']);
    Route::get('/show/{id}', [NotificationsController::class, 'show']);
});
Route::prefix('customer')->middleware('auth:customer')->group(function () {
    Route::post('/becomeprovider', [BecomeProviderController::class, 'becomeProvider']);

});
Route::group(['middleware' => 'auth:customer'], function () {
    Route::get('aboutus', [AboutUsController::class, 'aboutus']);
    Route::get('/privacy', [AboutUsController::class, 'privacy_policy']);
    Route::get('/contactus', [AboutUsController::class, 'contactus']);
});

Route::group(['middleware' => 'auth:customer'], function () {
    Route::post('/profile', [ProfileController::class, 'profile']);
    Route::post('/password', [\App\Http\Controllers\API\Customer\Auth\ChangePasswordController::class, 'password']);

});



