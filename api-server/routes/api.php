<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ItemDedicationController;
use App\Http\Controllers\ItemIssueController;
use App\Http\Controllers\ItemReceiveController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function(){
    Route::resource('users', UserController::class)->except(['show','edit','create']);

    Route::resource('employee',EmployeeController::class);
    Route::resource('items',InventoryController::class);
    Route::resource('items_receive',ItemReceiveController::class);
    Route::resource('items_dedication',ItemDedicationController::class);
    Route::resource('items_issue',ItemIssueController::class);

    Route::post('/upload_emp_docs', function(Request $request){
        return $request;
    });
});

Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
});


Route::get('/logout', [AuthController::class, 'logout']);
