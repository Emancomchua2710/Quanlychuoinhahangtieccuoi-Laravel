<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\RestaurantController;
<<<<<<< HEAD
use App\Http\Controllers\HallController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PromotionController;
=======
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\ProfileController;


>>>>>>> hai/profileUser
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/login', [UserController::class, 'login']);



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/users', [UserController::class, 'index']);
Route::post('/users', [UserController::class, 'store']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

// Xác thực người dùng 
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Đặt lại mật khẩu
Route::prefix('password-reset')->group(function () {
    Route::post('/send-otp', [PasswordResetController::class, 'sendOtp']);
    Route::post('/verify-otp', [PasswordResetController::class, 'verifyOtp']);
    Route::post('/reset', [PasswordResetController::class, 'resetPassword']);
});

// Hồ sơ người dùng
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
    Route::put('/changePassword', [ProfileController::class, 'changePassword']);
});

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{id}', [ServiceController::class, 'show']);
Route::post('/services', [ServiceController::class, 'store']);
Route::put('/services/{id}', [ServiceController::class, 'update']);
Route::delete('/services/{id}', [ServiceController::class, 'destroy']);
Route::get('/top-restaurants', [RestaurantController::class, 'topRestaurants']);

//Food
Route::get('/foods', [FoodController::class, 'index']);
Route::get('/foods/{id}', [FoodController::class, 'show']);
Route::post('/foods', [FoodController::class, 'store']);
Route::put('/foods/{id}', [FoodController::class, 'update']);
Route::delete('/foods/{id}', [FoodController::class, 'destroy']);



//Nhà hàng
Route::get('/restaurants', [RestaurantController::class, 'index']);
Route::get('/restaurants/{id}', [RestaurantController::class, 'show']);
Route::post('/restaurants', [RestaurantController::class, 'store']);
Route::put('/restaurants/{id}', [RestaurantController::class, 'update']);
Route::delete('/restaurants/{id}', [RestaurantController::class, 'destroy']);
Route::get('/top-restaurants', [RestaurantController::class, 'topRestaurants']);

<<<<<<< HEAD
// 🏛️ Sảnh tiệc (Hall)
Route::get('/halls', [HallController::class, 'index']);
Route::get('/halls/{id}', [HallController::class, 'show']);
Route::post('/halls', [HallController::class, 'store']);
Route::put('/halls/{id}', [HallController::class, 'update']);
Route::delete('/halls/{id}', [HallController::class, 'destroy']);
// Lấy danh sách sảnh theo restaurant_id
Route::get('/restaurants/{id}/halls', [HallController::class, 'getHallsByRestaurant']);

// 📦 Kho hàng (Inventory)
Route::get('/inventories', [InventoryController::class, 'index']);
Route::get('/inventories/low-stock', [InventoryController::class, 'lowStock']);
Route::get('/inventories/{id}', [InventoryController::class, 'show']);
Route::post('/inventories', [InventoryController::class, 'store']);
Route::put('/inventories/{id}', [InventoryController::class, 'update']);
Route::post('/inventories/{id}/quantity', [InventoryController::class, 'updateQuantity']);
Route::delete('/inventories/{id}', [InventoryController::class, 'destroy']);

// 💰 Thanh toán (Payments)
Route::get('/payments', [PaymentController::class, 'index']);
Route::get('/payments/statistics', [PaymentController::class, 'statistics']);
Route::get('/payments/{id}', [PaymentController::class, 'show']);
Route::post('/payments', [PaymentController::class, 'store']);
Route::put('/payments/{id}', [PaymentController::class, 'update']);
Route::post('/payments/{id}/status', [PaymentController::class, 'updateStatus']);
Route::post('/payments/{id}/add-payment', [PaymentController::class, 'addPayment']);
Route::delete('/payments/{id}', [PaymentController::class, 'destroy']);


// Khuyến mãi
Route::get('/promotions/all', [PromotionController::class, 'getAll']);   // người dùng
Route::get('/promotions', [PromotionController::class, 'index']);
Route::get('/promotions/{id}', [PromotionController::class, 'show']);
Route::post('/promotions', [PromotionController::class, 'store']);
Route::post('/promotions/{id}', [PromotionController::class, 'update']); // POST thay vì PUT để upload ảnh dễ dàng
Route::delete('/promotions/{id}', [PromotionController::class, 'destroy']);

=======
>>>>>>> hai/profileUser
