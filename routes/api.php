<?php

use App\Http\Controllers\Enrollments\EnrollmentFormController;
use App\Http\Controllers\Evaluation\AssistControlController;
use App\Http\Controllers\Inscription\Api\InscriptionController;
use App\Http\Controllers\Inscription\Api\InscriptionSimulacrumController;
use App\Http\Controllers\Opening\ConvocatoryController;
use App\Http\Controllers\Opening\ConvocatoryModalityVacancyController;
use App\Http\Controllers\Opening\PhotoController;
use App\Http\Controllers\Opening\ProcessController;
use App\Http\Controllers\Queries\Api\EnrollmentQueryController;
use App\Http\Controllers\Registers\CountryController;
use App\Http\Controllers\Registers\DisabilityController;
use App\Http\Controllers\Registers\DocumentTypeController;
use App\Http\Controllers\Registers\ForeignLanguageController;
use App\Http\Controllers\Registers\NationalityController;
use App\Http\Controllers\Registers\NativeLanguageController;
use App\Http\Controllers\Registers\QuestionController;
use App\Http\Controllers\Registers\SchoolController;
use App\Http\Controllers\Registers\SchoolTypeController;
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

Route::get('/school-types/getDataEnable', [SchoolTypeController::class, 'allData']);
Route::post('/schools/search', [SchoolController::class, 'searchApi']);

Route::get('/ubigeos/{typeubigeo}/relations', [UbigeoController::class, 'relations']);
Route::get('/ubigeos/{typeubigeo}/alldata', [UbigeoController::class, 'getAllDataUbigeos']);
Route::get('/ubigeos/{typeubigeo}/{code}/getDataByCode', [UbigeoController::class, 'getDataByCode']);

Route::post('/inscriptions/store', [InscriptionController::class, 'store']);
Route::post('/inscriptions/opening', [InscriptionController::class, 'opening']);
Route::post('/inscriptions/modalities', [InscriptionController::class, 'getModalities']);
Route::post('/inscriptions/verify/payments', [InscriptionController::class, 'verifyPayments']);
Route::post('/inscriptions/getAllModeInscription', [InscriptionController::class, 'getAllModeInscription']);

Route::post('/inscriptions/getExamPlaceSimulacrum', [InscriptionSimulacrumController::class, 'getExamPlaceSimulacrum']);
Route::post('/inscriptions/verify/payment-simulacrum', [InscriptionSimulacrumController::class, 'verifyPayments']);
Route::post('/inscriptions/store-simulacrums', [InscriptionSimulacrumController::class, 'store']);

Route::get('/careers/{process}/get-all-data-enabled', [ProcessController::class, 'getCareerForSimulacrum']);

Route::get('/native-languages/getDataEnable', [NativeLanguageController::class, 'getDataEnable']);
Route::get('/foreign-languages/getDataEnable', [ForeignLanguageController::class, 'getDataEnable']);

Route::get('/disabilities/getDataEnable', [DisabilityController::class, 'getDataEnable']);

Route::get('/modality/vacancies/{cm_id}/getalldata', [ConvocatoryModalityVacancyController::class, 'vacanciesByModalityForInscription']);

Route::get('/questions/all-data-for-production', [QuestionController::class, 'getAllDataforProduction']);
Route::get('/questions/{mode}/{inscription_type}/all-data-question-with-alternatives', [QuestionController::class, 'getAllQuestionWithAlternatives']);

//ASISTENCIA
Route::post('/assists/getData', [AssistControlController::class, 'getData']);
Route::post('/assists/store', [AssistControlController::class, 'store']);

// CONSULTAS
Route::post('/consulta/verify/enrollments', [EnrollmentQueryController::class, 'verifyEnrollments']);

// ENROLLMENT FORM
Route::get('/enrollments/forms/{code}', [EnrollmentFormController::class, 'enrollment']);
// PROSPECT
Route::get('/enrollments/{convocatory}/pdf/{type}', [ConvocatoryController::class, 'getPdf']);

Route::get('/photos/{person}/show', [PhotoController::class, 'show']);