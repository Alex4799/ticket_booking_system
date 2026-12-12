<?php

use App\Http\Controllers\ConJobController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\MoviePlanController;
use App\Http\Controllers\MovieSeatController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\WebsiteInfoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('change/status',[MovieSeatController::class,'changeStatus'])->name('changeStatus');
Route::get('check/promotion',[PromotionController::class,'checkPromotion'])->name('checkPromotion');
Route::get('customer/verify',[CustomerOrderController::class,'vreify'])->name('customer#verify');

Route::prefix('conjob/check')->group(function () {
    Route::get('movie',[ConJobController::class,'chackMovie']);
    Route::get('movie_plan',[ConJobController::class,'checkMoviePlan']);
    Route::get('movie_seat',[ConJobController::class,'checkMovieSeat']);
    Route::get('order',[ConJobController::class,'checkOrder']);
    Route::get('promotion',[ConJobController::class,'checkPromotion']);
});

Route::get('cart/filter/product',[SellerController::class,'filterProduct'])->name('filterProduct');

Route::get('get/website',[WebsiteInfoController::class,'getWebsite'])->name('getWebsiteInfo');
Route::get('get/contact',[ContactController::class,'getContact'])->name('getContact');

Route::get('home/movie',[CustomerController::class,'getHomeMovie']);
Route::get('home/filter',[CustomerController::class,'getHomeFilter']);
Route::post('home/filter',[CustomerController::class,'homeFilter_api']);

Route::get('get/cinema',[CustomerController::class,'getActiveCinema']);

Route::get('get/movie',[CustomerController::class,'getActiveMovie']);

Route::get('get/genre',[CustomerController::class,'getGenre']);

Route::get('get/movie/{id}',[CustomerController::class,'getMovie']);

Route::get('get/time/table/{id}',[MoviePlanController::class,'getIimeTable_api']);

Route::get('get/promotion',[PromotionController::class,'getPromotion_api']);

Route::get('get/promotion/{id}',[PromotionController::class,'getPromotionItem_api']);

Route::post('send/message',[ContactController::class,'send_api']);

Route::get('get/review/{id}',[ContactController::class,'getReview']);

Route::post('send/review',[ContactController::class,'sendReview_api']);

Route::get('get/book/ticket/{id}',[CustomerController::class,'getBookTicket_api']);

Route::get('get/select/seat/{id}',[CustomerController::class,'getSelectSeat_api']);

Route::get('get/payment/info',[CustomerOrderController::class,'getPaymentInfo_api']);

Route::post('customer/order',[CustomerOrderController::class,'order_api']);

Route::post('customer/order/manural',[CustomerOrderController::class,'manual_order_api']);

Route::post('customer/order/booking',[CustomerOrderController::class,'book_api']);

Route::get('get/order/{id}',[CustomerOrderController::class,'getOrder']);

Route::post('search/order',[CustomerOrderController::class,'searchOrder']);
