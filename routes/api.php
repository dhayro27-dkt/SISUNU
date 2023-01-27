<?php

use App\Http\Controllers\Inscription\Api\InscriptionController;
use App\Http\Controllers\Registers\CountryController;
use App\Http\Controllers\Registers\DocumentTypeController;
use App\Http\Controllers\Registers\NationalityController;
use App\Http\Controllers\Registers\UbigeoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/document-types/getDataEnable', [DocumentTypeController::class, 'getDataEnable']);
Route::get('/countries/getDataEnable', [CountryController::class, 'getDataEnable']);
Route::get('/nationalities/getDataEnable', [NationalityController::class, 'getDataEnable']);
Route::get('/ubigeos/{typeubigeo}/relations', [UbigeoController::class, 'relations']);
Route::get('/ubigeos/{typeubigeo}/getDataByCode', [UbigeoController::class, 'getDataByCode']);
Route::get('/inscriptions/opening', [InscriptionController::class, 'opening']);
Route::get('/inscriptions/{mode}/modalities/{type}', [InscriptionController::class, 'getModalities']);
Route::get('/inscriptions/session', [InscriptionController::class, 'validate']);
Route::post('/inscriptions/verify/payments', [InscriptionController::class, 'verifyPayments']);
