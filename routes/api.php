<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FinanceController;
use App\Http\Controllers\Api\LoyaltyController;
use App\Http\Controllers\Api\PricingController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas Públicas (sem autenticação)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Rotas Protegidas (JWT + RBAC)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:api', 'audit'])->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // Dashboard (todos os autenticados)
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Produtos (admin, gerente, estoquista podem editar; caixa só visualiza)
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/barcode', [ProductController::class, 'searchByBarcode']);
    Route::get('products/{product}', [ProductController::class, 'show']);
    Route::middleware('role:admin,gerente,estoquista')->group(function () {
        Route::post('products', [ProductController::class, 'store']);
        Route::put('products/{product}', [ProductController::class, 'update']);
        Route::delete('products/{product}', [ProductController::class, 'destroy']);
    });

    // Categorias
    Route::get('categories', [CategoryController::class, 'index']);
    Route::middleware('role:admin,gerente')->group(function () {
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{category}', [CategoryController::class, 'update']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy']);
    });

    // Fornecedores
    Route::get('suppliers', [SupplierController::class, 'index']);
    Route::get('suppliers/{supplier}', [SupplierController::class, 'show']);
    Route::middleware('role:admin,gerente,estoquista')->group(function () {
        Route::post('suppliers', [SupplierController::class, 'store']);
        Route::put('suppliers/{supplier}', [SupplierController::class, 'update']);
        Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy']);
    });

    // Clientes
    Route::get('customers', [CustomerController::class, 'index']);
    Route::get('customers/{customer}', [CustomerController::class, 'show']);
    Route::post('customers', [CustomerController::class, 'store']);
    Route::middleware('role:admin,gerente')->group(function () {
        Route::put('customers/{customer}', [CustomerController::class, 'update']);
    });

    // Vendas / PDV (caixa, gerente, admin)
    Route::middleware('role:admin,gerente,caixa')->group(function () {
        Route::get('sales', [SaleController::class, 'index']);
        Route::post('sales', [SaleController::class, 'store']);
        Route::get('sales/{sale}', [SaleController::class, 'show']);
        Route::post('sales/{sale}/cancel', [SaleController::class, 'cancel']);
    });

    // Estoque
    Route::get('stock/movements', [StockController::class, 'movements']);
    Route::get('stock/low', [StockController::class, 'lowStock']);
    Route::middleware('role:admin,gerente,estoquista')->group(function () {
        Route::post('stock/adjust', [StockController::class, 'adjust']);
        Route::post('stock/recalculate-abc', [StockController::class, 'recalculateAbc']);
    });

    // Ordens de Compra
    Route::middleware('role:admin,gerente,estoquista')->group(function () {
        Route::get('purchase-orders', [PurchaseOrderController::class, 'index']);
        Route::post('purchase-orders', [PurchaseOrderController::class, 'store']);
        Route::get('purchase-orders/{order}', [PurchaseOrderController::class, 'show']);
        Route::post('purchase-orders/{order}/receive', [PurchaseOrderController::class, 'receive']);
    });

    // Financeiro (admin, gerente)
    Route::middleware('role:admin,gerente')->group(function () {
        Route::get('finance/payable', [FinanceController::class, 'payableIndex']);
        Route::post('finance/payable', [FinanceController::class, 'payableStore']);
        Route::post('finance/payable/{account}/pay', [FinanceController::class, 'payablePay']);

        Route::get('finance/receivable', [FinanceController::class, 'receivableIndex']);
        Route::post('finance/receivable', [FinanceController::class, 'receivableStore']);
        Route::post('finance/receivable/{account}/receive', [FinanceController::class, 'receivableReceive']);

        Route::get('finance/cash-flow', [FinanceController::class, 'cashFlow']);
    });

    // Relatórios (admin, gerente)
    Route::middleware('role:admin,gerente')->group(function () {
        Route::get('reports/dre', [ReportController::class, 'dre']);
        Route::get('reports/kpis', [ReportController::class, 'kpis']);
    });

    // Precificação (admin, gerente)
    Route::middleware('role:admin,gerente')->group(function () {
        Route::post('pricing/simulate', [PricingController::class, 'simulate']);
        Route::post('pricing/apply/{product}', [PricingController::class, 'applyToProduct']);
        Route::post('pricing/recalculate-all', [PricingController::class, 'recalculateAll']);
    });

    // Fidelidade
    Route::get('loyalty/{customer}/balance', [LoyaltyController::class, 'balance']);
    Route::get('loyalty/{customer}/history', [LoyaltyController::class, 'history']);
    Route::middleware('role:admin,gerente,caixa')->group(function () {
        Route::post('loyalty/{customer}/redeem', [LoyaltyController::class, 'redeem']);
    });

    // Usuários / RH (admin apenas)
    Route::middleware('role:admin')->group(function () {
        Route::get('users', [UserController::class, 'index']);
        Route::post('users', [UserController::class, 'store']);
        Route::put('users/{user}', [UserController::class, 'update']);
    });
    Route::get('users/commissions', [UserController::class, 'commissions'])
        ->middleware('role:admin,gerente');
});
