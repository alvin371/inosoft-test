<?php

use App\Http\Controllers\Api\V1\InspectionController;
use App\Http\Controllers\Api\V1\InspectionItemResultController;
use App\Http\Controllers\Api\V1\InspectionOptionController;
use App\Http\Controllers\Api\V1\Master\AllocationController;
use App\Http\Controllers\Api\V1\Master\ConditionController;
use App\Http\Controllers\Api\V1\Master\CustomerController;
use App\Http\Controllers\Api\V1\Master\InspectionParameterController;
use App\Http\Controllers\Api\V1\Master\InventoryItemController;
use App\Http\Controllers\Api\V1\Master\LocationController;
use App\Http\Controllers\Api\V1\Master\OwnerController;
use App\Http\Controllers\Api\V1\Master\ScopeOfWorkController;
use App\Http\Controllers\Api\V1\Master\ServiceTypeController;
use App\Http\Controllers\Api\V1\MasterDataController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Master Data
    Route::prefix('master')->group(function () {
        // Dropdown (read-only) endpoints — must stay backward compatible
        Route::get('service-types', [MasterDataController::class, 'serviceTypes']);
        Route::get('locations', [MasterDataController::class, 'locations']);
        Route::get('scope-of-works', [MasterDataController::class, 'scopeOfWorks']);
        Route::get('customers', [MasterDataController::class, 'customers']);
        Route::get('conditions', [MasterDataController::class, 'conditions']);
        Route::get('owners', [MasterDataController::class, 'owners']);
        Route::get('allocations', [MasterDataController::class, 'allocations']);
        Route::get('inventory-items', [MasterDataController::class, 'inventoryItems']);
        Route::get('inspection-parameters', [MasterDataController::class, 'inspectionParameters']);
        Route::get('lots', [MasterDataController::class, 'lots']);

        // ServiceType CRUD
        Route::get('service-types/{id}', [ServiceTypeController::class, 'show']);
        Route::post('service-types', [ServiceTypeController::class, 'store']);
        Route::put('service-types/{id}', [ServiceTypeController::class, 'update']);
        Route::delete('service-types/{id}', [ServiceTypeController::class, 'destroy']);

        // Location CRUD
        Route::get('locations/{id}', [LocationController::class, 'show']);
        Route::post('locations', [LocationController::class, 'store']);
        Route::put('locations/{id}', [LocationController::class, 'update']);
        Route::delete('locations/{id}', [LocationController::class, 'destroy']);

        // Customer CRUD
        Route::get('customers/{id}', [CustomerController::class, 'show']);
        Route::post('customers', [CustomerController::class, 'store']);
        Route::put('customers/{id}', [CustomerController::class, 'update']);
        Route::delete('customers/{id}', [CustomerController::class, 'destroy']);

        // Condition CRUD
        Route::get('conditions/{id}', [ConditionController::class, 'show']);
        Route::post('conditions', [ConditionController::class, 'store']);
        Route::put('conditions/{id}', [ConditionController::class, 'update']);
        Route::delete('conditions/{id}', [ConditionController::class, 'destroy']);

        // Owner CRUD
        Route::get('owners/{id}', [OwnerController::class, 'show']);
        Route::post('owners', [OwnerController::class, 'store']);
        Route::put('owners/{id}', [OwnerController::class, 'update']);
        Route::delete('owners/{id}', [OwnerController::class, 'destroy']);

        // Allocation CRUD
        Route::get('allocations/{id}', [AllocationController::class, 'show']);
        Route::post('allocations', [AllocationController::class, 'store']);
        Route::put('allocations/{id}', [AllocationController::class, 'update']);
        Route::delete('allocations/{id}', [AllocationController::class, 'destroy']);

        // InventoryItem CRUD
        Route::get('inventory-items/{id}', [InventoryItemController::class, 'show']);
        Route::post('inventory-items', [InventoryItemController::class, 'store']);
        Route::put('inventory-items/{id}', [InventoryItemController::class, 'update']);
        Route::delete('inventory-items/{id}', [InventoryItemController::class, 'destroy']);

        // ScopeOfWork CRUD + nested items
        Route::get('scope-of-works/{id}/items', [ScopeOfWorkController::class, 'listItems']);
        Route::post('scope-of-works/{id}/items', [ScopeOfWorkController::class, 'storeItem']);
        Route::put('scope-of-works/{id}/items/{itemId}', [ScopeOfWorkController::class, 'updateItem']);
        Route::delete('scope-of-works/{id}/items/{itemId}', [ScopeOfWorkController::class, 'destroyItem']);
        Route::get('scope-of-works/{id}', [ScopeOfWorkController::class, 'show']);
        Route::post('scope-of-works', [ScopeOfWorkController::class, 'store']);
        Route::put('scope-of-works/{id}', [ScopeOfWorkController::class, 'update']);
        Route::delete('scope-of-works/{id}', [ScopeOfWorkController::class, 'destroy']);

        // InspectionParameter CRUD
        Route::get('inspection-parameters/{id}', [InspectionParameterController::class, 'show']);
        Route::post('inspection-parameters', [InspectionParameterController::class, 'store']);
        Route::put('inspection-parameters/{id}', [InspectionParameterController::class, 'update']);
        Route::delete('inspection-parameters/{id}', [InspectionParameterController::class, 'destroy']);
    });

    // Inspections
    Route::prefix('inspections')->group(function () {
        Route::patch('delete', [InspectionController::class, 'bulkDelete']);
        Route::get('/', [InspectionController::class, 'index']);
        Route::post('/', [InspectionController::class, 'store']);
        Route::get('related-to-options', [InspectionOptionController::class, 'relatedToOptions']);
        Route::get('order-information/options', [InspectionOptionController::class, 'orderInformationOptions']);
        Route::get('{id}', [InspectionController::class, 'show']);
        Route::put('{id}', [InspectionController::class, 'update']);
        Route::patch('{id}/submit', [InspectionController::class, 'submit']);
        Route::patch('{id}/approve', [InspectionController::class, 'approve']);
        Route::patch('{id}/return', [InspectionController::class, 'returnToOpen']);
        Route::patch('{id}/complete', [InspectionController::class, 'complete']);

        // Item Results
        Route::post('{inspectionId}/items/{itemId}/results', [InspectionItemResultController::class, 'store']);
    });
});
