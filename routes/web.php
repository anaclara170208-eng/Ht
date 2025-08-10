<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;

// Rotas do Carrinho
Route::prefix("cart")->name("cart.")->group(function () {
    Route::get("/", [CartController::class, "index"])->name("index");
    Route::post("/add", [CartController::class, "add"])->name("add");
    Route::post("/remove/{index}", [CartController::class, "remove"])->name("remove");
    Route::post("/update-quantity/{index}", [CartController::class, "updateQuantity"])->name("updateQuantity");
    Route::post("/clear", [CartController::class, "clear"])->name("clear");
    Route::post("/checkout", [CartController::class, "checkout"])->name("checkout");
});

// Rotas de Pagamento
Route::prefix("payment")->name("payment.")->group(function () {
    Route::get("/checkout/{booking}", [PaymentController::class, "checkout"])->name("checkout");
    Route::get("/confirmation/{payment}", [PaymentController::class, "confirmation"])->name("confirmation");
    Route::post("/generate-pix/{booking}", [PaymentController::class, "generatePix"])->name("generatePix");
    Route::get("/check-status/{payment}", [PaymentController::class, "checkStatus"])->name("checkStatus");
});

// Rotas de Webhook (sem autenticação)
Route::prefix("webhook")->name("webhook.")->group(function () {
    Route::post("/digitopay", [PaymentController::class, "digitoPayWebhook"])->name("digitopay");
    Route::post("/bspay", [PaymentController::class, "bsPayWebhook"])->name("bspay");
    Route::post("/pixup", [PaymentController::class, "pixupWebhook"])->name("pixup");
});


