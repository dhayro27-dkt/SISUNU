<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Cepreunu\ApplicantController as CepreunuApplicantController;
use App\Http\Controllers\Cepreunu\BulkUploadController;
use App\Http\Controllers\Cepreunu\CepreunuStatisticController;
use App\Http\Controllers\Enrollments\EnrollmentFormController;
use App\Http\Controllers\Enrollments\ParticipantEnrollmentController;
use App\Http\Controllers\Enrollments\PostulantDocumentController;
use App\Http\Controllers\Enrollments\PostulantEnrollmentController;
use App\Http\Controllers\Enrollments\PostulantPreEnrollmentController;
use App\Http\Controllers\Enrollments\SanctionedPersonController;
use App\Http\Controllers\Enrollments\SimulacrumEnrollmentFormController;
use App\Http\Controllers\Entering\IncomingStudentController;
use App\Http\Controllers\Entering\InmediatelyBellowController;
use App\Http\Controllers\Evaluation\AutomaticEnrollmentController;
use App\Http\Controllers\Evaluation\CertificateModalityController;
use App\Http\Controllers\Evaluation\ClassroomLocationController;
use App\Http\Controllers\Evaluation\DifficultyIndexController;
use App\Http\Controllers\Evaluation\EvaluationCompetenceController;
use App\Http\Controllers\Evaluation\EvaluationEnrollmentController;
use App\Http\Controllers\Evaluation\EvaluationFileController;
use App\Http\Controllers\Evaluation\EvaluationModalityController;
use App\Http\Controllers\Evaluation\EvaluationModalityFactorController;
use App\Http\Controllers\Evaluation\EvaluationModalityVacancyController;
use App\Http\Controllers\Evaluation\EvaluationSimulacrumController;
use App\Http\Controllers\Evaluation\ExamController;
use App\Http\Controllers\Evaluation\ExamExcludeApplicantController;
use App\Http\Controllers\Evaluation\ExamWrongQuestionController;
use App\Http\Controllers\Evaluation\OpticSheetController;
use App\Http\Controllers\Historical\ApplicantController;
use App\Http\Controllers\Historical\EnteringController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Opening\ConvocatoryController;
use App\Http\Controllers\Opening\ConvocatoryModalityController;
use App\Http\Controllers\Opening\ConvocatoryModalityPetitionerController;
use App\Http\Controllers\Opening\ConvocatoryModalityPlaceController;
use App\Http\Controllers\Opening\ConvocatoryModalityVacancyController;
use App\Http\Controllers\Opening\ConvocatorySimulacrumPlaceController;
use App\Http\Controllers\Opening\ConvocatorySimulacrumRequirementController;
use App\Http\Controllers\Opening\ConvocatorySimulacrumVariableController;
use App\Http\Controllers\Opening\ConvocatoryModalityVariableController;
use App\Http\Controllers\Opening\ConvocatoryStatisticController;
use App\Http\Controllers\Opening\PhotoController;
use App\Http\Controllers\Opening\ProcessController;
use App\Http\Controllers\Opening\ProcessStatisticController;
use App\Http\Controllers\Opening\ProcessVacancyController;
use App\Http\Controllers\Opening\SimulacrumController;
use App\Http\Controllers\Payments\AccountController;
use App\Http\Controllers\Payments\AmountPaymentConceptController;
use App\Http\Controllers\Payments\CollectionController;
use App\Http\Controllers\Payments\CollectionDetailController;
use App\Http\Controllers\Payments\DepositController;
use App\Http\Controllers\Payments\PaymentConceptController;
use App\Http\Controllers\Payments\PaymentEntityController;
use App\Http\Controllers\Queries\EnrollmentQueryController;
use App\Http\Controllers\Registers\AlternativeController;
use App\Http\Controllers\Registers\AreaController;
use App\Http\Controllers\Registers\AreaCourseController;
use App\Http\Controllers\Registers\AuthorityController;
use App\Http\Controllers\Registers\CareerController;
use App\Http\Controllers\Registers\CareerHeadquarterController;
use App\Http\Controllers\Registers\CompetenceController;
use App\Http\Controllers\Registers\CompetenceModelController;
use App\Http\Controllers\Registers\CurricularAreaController;
use App\Http\Controllers\Registers\EntranceCertificateController;
use App\Http\Controllers\Registers\CountryController;
use App\Http\Controllers\Registers\CourseController;
use App\Http\Controllers\Registers\DisabilityController;
use App\Http\Controllers\Registers\DocumentTypeController;
use App\Http\Controllers\Registers\EvaluationFormulaController;
use App\Http\Controllers\Registers\ForeignLanguageController;
use App\Http\Controllers\Registers\HeadquarterController;
use App\Http\Controllers\Registers\ModalityController;
use App\Http\Controllers\Registers\ModalityPaymentTypeController;
use App\Http\Controllers\Registers\ModalityRequirementController;
use App\Http\Controllers\Registers\NationalityController;
use App\Http\Controllers\Registers\NativeLanguageController;
use App\Http\Controllers\Registers\PaymentTypeController;
use App\Http\Controllers\Registers\PlaceController;
use App\Http\Controllers\Registers\QuestionController;
use App\Http\Controllers\Registers\RequirementController;
use App\Http\Controllers\Registers\SchoolController;
use App\Http\Controllers\Registers\SchoolTypeController;
use App\Http\Controllers\Registers\UbigeoController;
use App\Http\Controllers\Reports\ReportEntranceCertificateController;
use App\Http\Controllers\Reports\ReportCepreunuController;
use App\Http\Controllers\Reports\ReportClassroomLocationController;
use App\Http\Controllers\Reports\ReportSimulacrumResultsController;
use App\Http\Controllers\Reports\ResultsController;
use App\Http\Controllers\Reports\ResultsEvaluationFileController;
use App\Http\Controllers\Reports\ResultsMoreVariablesController;
use App\Http\Controllers\Reports\StatisticsController;
use App\Http\Controllers\Service\PersonController;
use App\Http\Controllers\Settings\BackupController;
use App\Http\Controllers\Settings\PermissionController;
use App\Http\Controllers\Settings\RoleController;
use App\Http\Controllers\Settings\UserController;
use App\Http\Controllers\Settings\UserStatisticController;
use App\Http\Controllers\Statistics\StatisticGeneralController;
use App\Http\Controllers\Statistics\StatisticCompetenceController;
use App\Http\Controllers\Statistics\StatisticConvocatoriesForAgeController;
use App\Http\Controllers\Statistics\StatisticConvocatoriesForCountryController;
use App\Http\Controllers\Statistics\StatisticConvocatoriesForSexController;
use App\Http\Controllers\Statistics\StatisticConvocatoriesForSTController;
use App\Http\Controllers\Statistics\StatisticModalitiesForAgeController;
use App\Http\Controllers\Statistics\StatisticModalitiesForCountryController;
use App\Http\Controllers\Statistics\StatisticModalitiesForSexController;
use App\Http\Controllers\Statistics\StatisticModalitiesForSTController;
use App\Http\Controllers\Statistics\StatisticProcessesForAgeController;
use App\Http\Controllers\Statistics\StatisticProcessesForCountryController;
use App\Http\Controllers\Statistics\StatisticProcessesForSexController;
use App\Http\Controllers\Statistics\StatisticProcessesForSTController;
use App\Http\Controllers\Task\JobController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Auth::routes();


Route::group(['middleware' => ['auth']], function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home.index')->middleware('role:superadmin|admin|visualizacion');

    Route::get('/admin', function () {
        return view('layouts.admin');
    });

    Route::get('/registers/places/get-data-enable', [PlaceController::class, 'getDataEnable']);
    Route::get('/registers/places/alldata', [PlaceController::class, 'getAllData']);
    Route::get('/registers/places/search', [PlaceController::class, 'search']);
    Route::resource('/registers/places', PlaceController::class);

    Route::get('/registers/countries/alldata', [CountryController::class, 'getAllData']);
    Route::get('/registers/countries/allDataEnable', [CountryController::class, 'getDataEnable']);
    Route::get('/registers/countries/search', [CountryController::class, 'search']);
    Route::resource('/registers/countries', CountryController::class);

    Route::get('/registers/competence-models/alldata', [CompetenceModelController::class, 'getAllData']);
    Route::get('/registers/competence-models/allDataEnable', [CompetenceModelController::class, 'getDataEnable']);
    Route::get('/registers/competence-models/search', [CompetenceModelController::class, 'search']);
    Route::resource('/registers/competence-models', CompetenceModelController::class);

    Route::get('/registers/competence-models/{competence_model}/competences', [CompetenceController::class, 'index'])->name('competence-models.competences.index');
    Route::get('/registers/competence-models/{competence_model_id}/competences/alldata', [CompetenceController::class, 'getAllData']);
    Route::post('/registers/competence-models/competences/search', [CompetenceController::class, 'search']);
    Route::post('/registers/competence-models/competences/store', [CompetenceController::class, 'store']);
    Route::put('/registers/competence-models/competences/{competence}/update', [CompetenceController::class, 'update']);
    Route::delete('/registers/competence-models/competences/{competence}/delete', [CompetenceController::class, 'destroy']);

    Route::get('/registers/curricular-areas/courses', [CourseController::class, 'getAllDataOnlyCourses']);
    
    Route::get('/registers/curricular-areas/alldata', [CurricularAreaController::class, 'getAllData']);
    Route::get('/registers/curricular-areas/allDataEnable', [CurricularAreaController::class, 'getDataEnable']);
    Route::get('/registers/curricular-areas/search', [CurricularAreaController::class, 'search']);
    Route::resource('/registers/curricular-areas', CurricularAreaController::class);

    Route::get('/registers/curricular-areas/{curricular_area}/courses', [CourseController::class, 'index'])->name('curricular-areas.courses.index');
    Route::get('/registers/curricular-areas/{curricular_area_id}/courses/alldata', [CourseController::class, 'getAllData']);
    Route::post('/registers/curricular-areas/courses/search', [CourseController::class, 'search']);
    Route::post('/registers/curricular-areas/courses/store', [CourseController::class, 'store']);
    Route::put('/registers/curricular-areas/courses/{course}/update', [CourseController::class, 'update']);
    Route::delete('/registers/curricular-areas/courses/{course}/delete', [CourseController::class, 'destroy']);

    Route::get('/registers/nationalities/alldata', [NationalityController::class, 'getAllData']);
    Route::get('/registers/nationalities/allDataEnable', [NationalityController::class, 'getDataEnable']);
    Route::get('/registers/nationalities/search', [NationalityController::class, 'search']);
    Route::resource('/registers/nationalities', NationalityController::class);

    Route::get('/registers/foreign-languages/alldata', [ForeignLanguageController::class, 'getAllData']);
    Route::get('/registers/foreign-languages/getDataEnable', [ForeignLanguageController::class, 'getDataEnable']);
    Route::get('/registers/foreign-languages/search', [ForeignLanguageController::class, 'search']);
    Route::resource('/registers/foreign-languages', ForeignLanguageController::class);

    Route::get('/registers/native-languages/alldata', [NativeLanguageController::class, 'getAllData']);
    Route::get('/registers/native-languages/getDataEnable', [NativeLanguageController::class, 'getDataEnable']);
    Route::get('/registers/native-languages/search', [NativeLanguageController::class, 'search']);
    Route::resource('/registers/native-languages', NativeLanguageController::class);

    Route::get('/ubigeos/{typeubigeo}/relations', [UbigeoController::class, 'relations']);
    Route::get('/registers/{typeubigeo}/ubigeos/alldata', [UbigeoController::class, 'getAllData']);
    Route::post('/registers/{typeubigeo}/ubigeos/search', [UbigeoController::class, 'search']);
    Route::resource('/registers/{typeubigeo}/ubigeos', UbigeoController::class);

    Route::get('/registers/school-types/alldata', [SchoolTypeController::class, 'allData']);

    Route::get('/registers/schools/alldata', [SchoolController::class, 'getAllData']);
    Route::get('/registers/schools/allDataEnable', [SchoolController::class, 'getAllDataEnable']);
    Route::post('/registers/schools/search', [SchoolController::class, 'search']);
    Route::resource('/registers/schools', SchoolController::class);

    Route::get('/registers/{mode}/questions/alldata', [QuestionController::class, 'getAllData']);
    Route::get('/registers/{mode}/questions/{inscription_type}/all-data-question-with-alternatives', [QuestionController::class, 'getAllQuestionWithAlternatives']);
    Route::get('/registers/{mode}/questions/all-data-for-production', [QuestionController::class, 'getAllDataforProduction']);
    Route::get('/registers/{mode}/questions/{question_id}/all-data-not-published', [QuestionController::class, 'getAllDataNotPublished']);
    Route::post('/registers/{mode}/questions/search', [QuestionController::class, 'search']);
    Route::resource('/registers/{mode}/questions', QuestionController::class);

    Route::get('/registers/{mode}/questions/{question}/alternatives', [AlternativeController::class, 'index'])->name('questions.alternatives.index');
    Route::get('/registers/{mode}/questions/{question_id}/alternatives/alldata', [AlternativeController::class, 'getAllData']);
    Route::post('/registers/{mode}/questions/alternatives/search', [AlternativeController::class, 'search']);
    Route::post('/registers/questions/alternatives/store', [AlternativeController::class, 'store']);
    Route::put('/registers/questions/alternatives/{alternative}/update', [AlternativeController::class, 'update']);
    Route::delete('/registers/questions/alternatives/{alternative}/delete', [AlternativeController::class, 'destroy']);

    Route::get('/registers/requirements/alldata', [RequirementController::class, 'getAllData']);
    Route::get('/registers/requirements/search', [RequirementController::class, 'search']);
    Route::resource('/registers/requirements', RequirementController::class);

    Route::get('/registers/payment-types/alldata', [PaymentTypeController::class, 'getAllData']);
    Route::get('/registers/payment-types/search', [PaymentTypeController::class, 'search']);
    Route::resource('/registers/payment-types', PaymentTypeController::class);

    Route::get('/registers/modalities/alldata', [ModalityController::class, 'getAllData']);
    Route::post('/registers/modalities/search', [ModalityController::class, 'search']);
    Route::resource('/registers/modalities', ModalityController::class);

    Route::get('/registers/modalities/{modality}/requirements', [ModalityRequirementController::class, 'index'])->name('modalities.requirements.index');
    Route::post('/registers/modalities/{modality}/requirements/store', [ModalityRequirementController::class, 'store']);
    Route::put('/registers/modalities/{modality}/requirements/{requirement}/update', [ModalityRequirementController::class, 'update']);
    Route::delete('/registers/modalities/{modality}/requirements/{requirement}/delete', [ModalityRequirementController::class, 'destroy']);
    Route::get('/registers/modalities/{modality}/requirements/alldata', [ModalityRequirementController::class, 'getAllData']);
    Route::get('/registers/modalities/{modality}/requirements/get-activated-requirements', [ModalityRequirementController::class, 'getActivedRequirements']);
    Route::post('/registers/modalities/{modality}/requirements/search', [ModalityRequirementController::class, 'search']);

    Route::get('/registers/modalities/{modality}/payment-types', [ModalityPaymentTypeController::class, 'index'])->name('modalities.payment-types.index');
    Route::post('/registers/modalities/{modality}/payment-types/store', [ModalityPaymentTypeController::class, 'store']);
    Route::put('/registers/modalities/{modality}/payment-types/{requirement}/update', [ModalityPaymentTypeController::class, 'update']);
    Route::delete('/registers/modalities/{modality}/payment-types/{requirement}/delete', [ModalityPaymentTypeController::class, 'destroy']);
    Route::get('/registers/modalities/{modality}/payment-types/alldata', [ModalityPaymentTypeController::class, 'getAllData']);
    Route::get('/registers/modalities/{modality}/payment-types/alldataenabled', [ModalityPaymentTypeController::class, 'getAllDataEnabled']);
    Route::get('/registers/modalities/{modality}/payment-types/get-activated-payment-types', [ModalityPaymentTypeController::class, 'getActivedPaymentTypes']);
    Route::post('/registers/modalities/{modality}/payment-types/search', [ModalityPaymentTypeController::class, 'search']);

    Route::get('/registers/areas/alldata', [AreaController::class, 'getAllData']);
    Route::post('/registers/areas/search', [AreaController::class, 'search']);
    Route::resource('/registers/areas', AreaController::class);

    Route::get('/registers/areas/{area}/courses', [AreaCourseController::class, 'index'])->name('areas.courses.index');
    Route::post('/registers/areas/{area}/courses/store', [AreaCourseController::class, 'store']);
    Route::put('/registers/areas/{area}/courses/update', [AreaCourseController::class, 'update']);
    Route::delete('/registers/areas/{area}/courses/delete', [AreaCourseController::class, 'destroy']);
    Route::get('/registers/areas/{area}/courses/alldata', [AreaCourseController::class, 'getAllData']);
    Route::get('/registers/areas/{area}/courses/get-activated-courses', [AreaCourseController::class, 'getActivedCourses']);
    Route::post('/registers/areas/{area}/courses/search', [AreaCourseController::class, 'search']);

    Route::get('/registers/areas/{area}/careers', [CareerController::class, 'index'])->name('areas.careers.index');
    Route::post('/registers/areas/careers/store', [CareerController::class, 'store']);
    Route::put('/registers/areas/careers/{career}/update', [CareerController::class, 'update']);
    Route::delete('/registers/areas/careers/{career}/delete', [CareerController::class, 'destroy']);
    Route::get('/registers/areas/{area_id}/careers/alldata', [CareerController::class, 'getAllData']);
    Route::post('/registers/areas/careers/search', [CareerController::class, 'search']);

    Route::get('/registers/headquarters/alldata', [HeadquarterController::class, 'getAllData']);
    Route::post('/registers/headquarters/search', [HeadquarterController::class, 'search']);
    Route::get('/registers/headquarters', [HeadquarterController::class, 'index'])->name('headquarters.index');
    Route::post('/registers/headquarters', [HeadquarterController::class, 'store']);
    Route::get('/registers/headquarters/{headquarter}', [HeadquarterController::class, 'show']);
    Route::put('/registers/headquarters/{headquarter}', [HeadquarterController::class, 'update']);
    Route::delete('/registers/headquarters/{headquarter}', [HeadquarterController::class, 'destroy']);

    Route::get('/registers/headquarters/{headquarter}/careers', [CareerHeadquarterController::class, 'index'])->name('headquarters.careers.index');
    Route::post('/registers/headquarters/{headquarter}/careers/store', [CareerHeadquarterController::class, 'store']);
    Route::put('/registers/headquarters/{headquarter}/careers/update', [CareerHeadquarterController::class, 'update']);
    Route::delete('/registers/headquarters/{headquarter}/careers/delete', [CareerHeadquarterController::class, 'destroy']);
    Route::get('/registers/headquarters/{headquarter}/careers/alldata', [CareerHeadquarterController::class, 'getAllData']);
    Route::get('/registers/headquarters/{headquarter}/careers/get-activated-careers', [CareerHeadquarterController::class, 'getActivedCareers']);
    Route::post('/registers/headquarters/{headquarter}/careers/search', [CareerHeadquarterController::class, 'search']);

    Route::get('/registers/document-types/getDataEnable', [DocumentTypeController::class, 'getDataEnable']);
    Route::get('/registers/document-types/alldata', [DocumentTypeController::class, 'getAllData']);
    Route::post('/registers/document-types/search', [DocumentTypeController::class, 'search']);
    Route::resource('/registers/document-types', DocumentTypeController::class);

    Route::get('/registers/disabilities/get-data-enable', [DisabilityController::class, 'getDataEnable']);
    Route::get('/registers/disabilities/alldata', [DisabilityController::class, 'getAllData']);
    Route::get('/registers/disabilities/search', [DisabilityController::class, 'search']);
    Route::resource('/registers/disabilities', DisabilityController::class);

    Route::get('/registers/evaluation-formulas/alldata', [EvaluationFormulaController::class, 'getAllData']);
    Route::get('/registers/evaluation-formulas/get-data-enable', [EvaluationFormulaController::class, 'getDataEnable']);
    Route::post('/registers/evaluation-formulas/search', [EvaluationFormulaController::class, 'search']);
    Route::resource('/registers/evaluation-formulas', EvaluationFormulaController::class);

    Route::get('/registers/authorities/getDataEnable', [AuthorityController::class, 'getDataEnable']);
    Route::get('/registers/authorities/alldata', [AuthorityController::class, 'getAllData']);
    Route::post('/registers/authorities/search', [AuthorityController::class, 'search']);
    Route::get('/registers/authorities/{authority}/show-pdf', [AuthorityController::class, 'showPdf'])->name('authority.pdf');
    Route::resource('/registers/authorities', AuthorityController::class);

    Route::get('/registers/entrance-certificates/getDataEnable', [EntranceCertificateController::class, 'getDataEnable']);
    Route::get('/registers/entrance-certificates/alldata', [EntranceCertificateController::class, 'getAllData']);
    Route::post('/registers/entrance-certificates/search', [EntranceCertificateController::class, 'search']);
    Route::get('/registers/entrance-certificates/{authority}/show-pdf', [EntranceCertificateController::class, 'showPdf']);
    Route::get('/registers/entrance-certificates/{entrance_certificate}/{type}/show-image', [EntranceCertificateController::class, 'showImage'])->name('entrance_certificate.show-image');
    Route::resource('/registers/entrance-certificates', EntranceCertificateController::class);

    Route::get('/payments/payment-concepts/getDataEnable', [PaymentConceptController::class, 'getDataEnable']);
    Route::get('/payments/payment-concepts/alldata', [PaymentConceptController::class, 'getAllData']);
    Route::post('/payments/payment-concepts/search', [PaymentConceptController::class, 'search']);
    Route::resource('/payments/payment-concepts', PaymentConceptController::class);

    Route::get('/payments/payment-concepts/{payment_concept}/amounts', [AmountPaymentConceptController::class, 'index'])->name('payment-concepts.amounts.index');
    Route::post('/payments/payment-concepts/amounts/store', [AmountPaymentConceptController::class, 'store']);
    Route::put('/payments/payment-concepts/amounts/{amount_payment_concept}/update', [AmountPaymentConceptController::class, 'update']);
    Route::delete('/payments/payment-concepts/amounts/{amount_payment_concept}/delete', [AmountPaymentConceptController::class, 'destroy']);
    Route::get('/payments/payment-concepts/{payment_concept_id}/amounts/alldata', [AmountPaymentConceptController::class, 'getAllData']);

    Route::get('/payments/payment-entities/get-accounts-actived', [PaymentEntityController::class, 'getPaymentEntitiesWithAccounts']);
    Route::get('/payments/payment-entities/get-accounts-for-collections', [PaymentEntityController::class, 'getPaymentEntitiesForCollections']);
    Route::get('/payments/payment-entities/alldata', [PaymentEntityController::class, 'getAllData']);
    Route::post('/payments/payment-entities/search', [PaymentEntityController::class, 'search']);
    Route::resource('/payments/payment-entities', PaymentEntityController::class);

    Route::get('/payments/payment-entities/{payment_entity}/accounts', [AccountController::class, 'index'])->name('payment-entities.accounts.index');
    Route::post('/payments/payment-entities/accounts/store', [AccountController::class, 'store']);
    Route::put('/payments/payment-entities/accounts/{account}/update', [AccountController::class, 'update']);
    Route::delete('/payments/payment-entities/accounts/{account}/delete', [AccountController::class, 'destroy']);
    Route::get('/payments/payment-entities/{payment_entity_id}/accounts/alldata', [AccountController::class, 'getAllData']);
    Route::post('/payments/payment-entities/accounts/search', [AccountController::class, 'search']);

    Route::get('/payments/collections', [CollectionController::class, 'index'])->name('collections.index')->middleware('permission:view_collections');
    Route::post('/payments/collections/search', [CollectionController::class, 'search'])->middleware('permission:search_collections');
    Route::get('/payments/collections/alldata', [CollectionController::class, 'getAllData'])->middleware('permission:view_collections');
    Route::post('/payments/collections', [CollectionController::class, 'store'])->middleware('permission:create_collections');
    Route::get('/payments/collections/{collection}/getFile', [CollectionController::class, 'getFile'])->middleware('permission:download_file_collections'); //falta permiso
    Route::delete('/payments/collections/{collection}', [CollectionController::class, 'destroy'])->middleware('permission:delete_collections');

    Route::post('/payments/collections/collection-details/alldata', [CollectionDetailController::class, 'getAllData'])->middleware('permission:show_detail_collections');
    Route::post('/payments/collections/collection-details/{collection_detail}/disable', [CollectionDetailController::class, 'disable'])->middleware('permission:disable_detail_collections');

    Route::get('/payments/deposits/alldata', [DepositController::class, 'getAllData'])->middleware('permission:view_deposits');
    Route::post('/payments/deposits/search', [DepositController::class, 'search'])->middleware('permission:search_deposits');
    Route::post('/payments/deposits/validate', [DepositController::class, 'validateDeposits'])->middleware('permission:validate_deposits');
    Route::get('/payments/deposits/download/invalidate', [DepositController::class, 'downloadInvalidate'])->name('payments.deposits.download.invalidate')->middleware('permission:validate_deposits');
    Route::get('/payments/deposits', [DepositController::class, 'index'])->name('deposits.index')->middleware('permission:view_deposits');
    Route::post('/payments/deposits', [DepositController::class, 'store'])->middleware('permission:create_deposits');
    Route::put('/payments/deposits/{deposit}', [DepositController::class, 'update'])->middleware('permission:update_deposits');
    Route::delete('/payments/deposits/{deposit_id}', [DepositController::class, 'destroy'])->middleware('permission:delete_deposits');

    Route::get('/opening/processes/alldata', [ProcessController::class, 'getAllData']);
    Route::get('/opening/processes/getAllDataForSelect', [ProcessController::class, 'getAllDataForSelect']);
    Route::get('/opening/processes/getDataEnable', [ProcessController::class, 'getDataEnable']);
    Route::post('/opening/processes/search', [ProcessController::class, 'search']);
    Route::get('/opening/processes/vacants/{process}/pdf', [ProcessController::class, 'getVacantsPdf'])->name('process.pdf_vacants');
    Route::resource('/opening/processes', ProcessController::class);

    Route::get('/opening/processes/{process_id}/statistics-vacancies', [ProcessStatisticController::class, 'index'])->name('processes.statistics-vacancies.index');
    Route::get('/opening/processes/{process_id}/get-data-statistics-vacancies', [ProcessStatisticController::class, 'getVacanciesEnrollments']);


    Route::get('/opening/processes/{id}/modalities', [ProcessVacancyController::class, 'getModalities']);
    Route::get('/opening/processes/vacancies/export-format', [ProcessVacancyController::class, 'downloadExcel']);
    Route::get('/opening/processes/{process}/vacancies/{redistributed}', [ProcessVacancyController::class, 'index'])->name('processes.vacancies.index');
    Route::get('/opening/processes/{process}/vacancies/{redistributed}/alldata', [ProcessVacancyController::class, 'vacancies']);
    Route::post('/opening/processes/{process}/vacancies', [ProcessVacancyController::class, 'store']);
    Route::post('/opening/processes/{process}/vacancies/upload', [ProcessVacancyController::class, 'upload']);
    Route::delete('/opening/processes/{process}/vacancies', [ProcessVacancyController::class, 'destroy']);

    Route::get('/opening/convocatories/{convocatory_id}/statistics-vacancies', [ConvocatoryStatisticController::class, 'index'])->name('convocatories.statistics-vacancies.index');
    Route::get('/opening/convocatories/{convocatory_id}/get-data-statistics-vacancies', [ConvocatoryStatisticController::class, 'getVacanciesEnrollments']);
    Route::get('/opening/convocatories/{cm_id}/{cmv_id}/get-data-dropouts-quitters', [ConvocatoryStatisticController::class, 'getDropoutsQuitters']);
    
    Route::get('/opening/convocatories/getDataEnable', [ConvocatoryController::class, 'getDataEnable']);
    Route::get('/opening/convocatories/getDataWithProcess', [ConvocatoryController::class, 'getDataWithProcess']);
    Route::post('/opening/convocatories/getDataEnableForProcess', [ConvocatoryController::class, 'getDataEnableForProcess']);
    Route::get('/opening/convocatories/getDataExamPlaces', [ConvocatoryController::class, 'getDataExamPlaces']);
    Route::get('/opening/convocatories/{id}/settings', [ConvocatoryController::class, 'settings'])->name('convocatory.settings.index');
    Route::get('/opening/convocatories/{id}/simulacrums', [ConvocatoryController::class, 'simulacrums'])->name('convocatories.simulacrums.index');
    Route::get('/opening/convocatories/{convocatory}/pdf/{type}', [ConvocatoryController::class, 'getPdf'])->name('convocatory.pdf');
    Route::get('/opening/convocatories/alldata', [ConvocatoryController::class, 'getAllData']);
    Route::post('/opening/convocatories/search', [ConvocatoryController::class, 'search']);
    Route::resource('/opening/convocatories', ConvocatoryController::class);

    Route::post('/opening/convocatories/{id}/simulacrums/', [SimulacrumController::class, 'store']);
    Route::get('/opening/convocatories/{id}/getsimulacrums', [SimulacrumController::class, 'getSimulacrum']);
    Route::get('/opening/convocatories/simulacrums/{id}/getDataVariables', [SimulacrumController::class, 'getDataVariables']);
    Route::put('/opening/convocatories/simulacrums/{simulacrum}/', [SimulacrumController::class, 'update'])->name('simulacrum.update');
    Route::get('/opening/convocatories/{id}/simulacrums/alldata', [SimulacrumController::class, 'getAllData']);
    Route::get('/opening/convocatories/{id}/simulacrums/alldataenable', [SimulacrumController::class, 'getAllDataEnable']);
    Route::delete('/opening/convocatories/{simulacrum}/simulacrums/delete', [SimulacrumController::class, 'destroy']);

    Route::post('/opening/convocatories/{id}/modalities/', [ConvocatoryModalityController::class, 'store'])->name('convocatory_modalities.store');
    Route::get('/opening/convocatories/{id}/getmodalities', [ConvocatoryModalityController::class, 'getModality']);
    Route::get('/opening/convocatories/{id}/getmodalities-automatic-registration', [ConvocatoryModalityController::class, 'getModalityForAutomaticRegistration']);
    Route::get('/opening/convocatories/{id}/getmodalities-cepreunu', [ConvocatoryModalityController::class, 'getModalityCepreunu']);
    Route::get('/opening/convocatories/modalities/{id}/getDataVariables', [ConvocatoryModalityController::class, 'getDataVariables']);
    Route::put('/opening/convocatories/modalities/{convocatory_modality}/', [ConvocatoryModalityController::class, 'update'])->name('convocatory_modalities.update');
    Route::get('/opening/convocatories/{id}/modalities/alldata', [ConvocatoryModalityController::class, 'getAllData']);
    Route::get('/opening/convocatories/{id}/modalities/alldataenable', [ConvocatoryModalityController::class, 'getAllDataEnable']);
    Route::post('/opening/convocatories/modalities/alldataenableforconvocatory', [ConvocatoryModalityController::class, 'getAllDataEnableForConvocatory']);
    Route::delete('/opening/convocatories/{convocatory_modality}/modalities/delete', [ConvocatoryModalityController::class, 'destroy']);

    Route::get('/opening/convocatories/modalities/{id}/places/alldata', [ConvocatoryModalityPlaceController::class, 'getAllData']);
    Route::post('/opening/convocatories/modalities/places', [ConvocatoryModalityPlaceController::class, 'store']);
    Route::put('/opening/convocatories/modalities/{convocatory_modality_place}/places', [ConvocatoryModalityPlaceController::class, 'update']);
    Route::delete('/opening/convocatories/modalities/{convocatory_modality_place}/places', [ConvocatoryModalityPlaceController::class, 'destroy']);

    Route::get('/opening/convocatories/simulacrums/{id}/places/alldata', [ConvocatorySimulacrumPlaceController::class, 'getAllData']);
    Route::post('/opening/convocatories/simulacrums/places', [ConvocatorySimulacrumPlaceController::class, 'store']);
    Route::put('/opening/convocatories/simulacrums/{simulacrum_place}/places', [ConvocatorySimulacrumPlaceController::class, 'update']);
    Route::delete('/opening/convocatories/simulacrums/{simulacrum_place}/places', [ConvocatorySimulacrumPlaceController::class, 'destroy']);

    Route::get('/opening/convocatories/simulacrums/{simulacrum}/requirements/alldata', [ConvocatorySimulacrumRequirementController::class, 'getAllData']);
    Route::get('/opening/convocatories/simulacrums/{simulacrum}/requirements/get-activated-requirements', [ConvocatorySimulacrumRequirementController::class, 'getActivedRequirements']);
    Route::post('/opening/convocatories/simulacrums/{simulacrum}/requirements/store', [ConvocatorySimulacrumRequirementController::class, 'store']);
    Route::put('/opening/convocatories/simulacrums/{simulacrum}/requirements/{requirement}/update', [ConvocatorySimulacrumRequirementController::class, 'update']);
    Route::delete('/opening/convocatories/simulacrums/{simulacrum}/requirements/{requirement}/delete', [ConvocatorySimulacrumRequirementController::class, 'destroy']);
    
    Route::get('/opening/convocatories/simulacrums/{simulacrum_id}/evaluation_variables/alldata', [ConvocatorySimulacrumVariableController::class, 'getAllData']);
    Route::post('/opening/convocatories/simulacrums/{id}/evaluation_variables/search', [ConvocatorySimulacrumVariableController::class, 'search']);
    Route::post('/opening/convocatories/simulacrums/evaluation_variables/store', [ConvocatorySimulacrumVariableController::class, 'store']);
    Route::put('/opening/convocatories/simulacrums/evaluation_variables/{evaluation_variable}/update', [ConvocatorySimulacrumVariableController::class, 'update']);
    Route::delete('/opening/convocatories/simulacrums/evaluation_variables/{evaluation_variable}/destroy', [ConvocatorySimulacrumVariableController::class, 'destroy']);

    Route::post('/opening/processes/modality/vacancies/getalldata', [ConvocatoryModalityVacancyController::class, 'vacanciesByModality']);
    Route::post('/opening/convocatories/modalities/{convocatory_modality}/vacancies', [ConvocatoryModalityVacancyController::class, 'store']);

    Route::get('/opening/convocatories/modalities/{convocatory_modality}/petitioners/alldata', [ConvocatoryModalityPetitionerController::class, 'getAllData']);
    Route::post('/opening/convocatories/modalities/{id}/petitioners/search', [ConvocatoryModalityPetitionerController::class, 'search']);
    Route::post('/opening/convocatories/modalities/petitioners/store', [ConvocatoryModalityPetitionerController::class, 'store']);
    Route::put('/opening/convocatories/modalities/petitioners/{petitioner}/update', [ConvocatoryModalityPetitionerController::class, 'update']);
    Route::delete('/opening/convocatories/modalities/petitioners/{petitioner}/destroy', [ConvocatoryModalityPetitionerController::class, 'destroy']);

    Route::get('/opening/convocatories/modalities/{convocatory_modality}/evaluation_variables/alldata', [ConvocatoryModalityVariableController::class, 'getAllData']);
    Route::post('/opening/convocatories/modalities/{id}/evaluation_variables/search', [ConvocatoryModalityVariableController::class, 'search']);
    Route::post('/opening/convocatories/modalities/evaluation_variables/store', [ConvocatoryModalityVariableController::class, 'store']);
    Route::put('/opening/convocatories/modalities/evaluation_variables/{evaluation_variable}/update', [ConvocatoryModalityVariableController::class, 'update']);
    Route::delete('/opening/convocatories/modalities/evaluation_variables/{evaluation_variable}/destroy', [ConvocatoryModalityVariableController::class, 'destroy']);

    Route::get('/opening/photos/{person}/show', [PhotoController::class, 'show'])->name('photos.show');
    Route::get('/opening/photos/{name_img}/show-temporary', [PhotoController::class, 'showTemporary']);
    Route::delete('/opening/photos/{name_img}/remove-temporary', [PhotoController::class, 'removeTemporary']);
    Route::get('/opening/photos', [PhotoController::class, 'index'])->name('photos.index')->middleware('permission:upload_photos_temp');
    Route::get('/opening/photos/lists', [PhotoController::class, 'getPhotoList'])->name('photos.lists');
    Route::post('/opening/photos/upload', [PhotoController::class, 'upload'])->name('photos.upload')->middleware('permission:upload_photos_temp');
    
    Route::post('/opening/photos/{convocatory_id}/store', [PhotoController::class, 'store'])->name('photos.store');
    Route::get('/opening/photos/{convocatory_id}/{document_number}/show-cepreunu', [PhotoController::class, 'showPhotoCepreunu'])->name('photos.store_cepreunu'); //CEPREUNU

    Route::get('/cepreunu/bulk-uploads', [BulkUploadController::class, 'index'])->name('bulk-uploads.index');
    Route::get('/cepreunu/bulk-uploads/getAllData', [BulkUploadController::class, 'getAllData']);
    Route::post('/cepreunu/bulk-uploads/{convocatory_id}/store', [BulkUploadController::class, 'store']);
    Route::get('/cepreunu/bulk-uploads/{convocatory_id}/export-format', [BulkUploadController::class, 'downloadExcel']);
    Route::get('/cepreunu/bulk-uploads/{bulkUpload}/getFile', [BulkUploadController::class, 'getFile']);

    Route::get('/cepreunu/applicants', [CepreunuApplicantController::class, 'index'])->name('cepreunu.applicants.index');
    Route::get('/cepreunu/convocatories', [CepreunuApplicantController::class, 'getConvocatories']);
    Route::get('/cepreunu/applicants/{convocatory_id}/getAllData', [CepreunuApplicantController::class, 'getEnrollments']);
    Route::get('/cepreunu/applicants/{cepreunu_enrollment_id}/view', [CepreunuApplicantController::class, 'viewEnrollment'])->name('cepreunu.applicants.view');
    Route::get('/cepreunu/applicants/{cepreunu_enrollment_id}/show', [CepreunuApplicantController::class, 'show']);
    Route::get('/cepreunu/applicants/{cepreunu_enrollment_id}/edit', [CepreunuApplicantController::class, 'edit']);
    Route::get('/cepreunu/applicants/{cepreunu_enrollment_id}/show-person', [CepreunuApplicantController::class, 'getDataPerson']);
    Route::get('/cepreunu/applicants/{cepreunu_enrollment_id}/show-enrollment', [CepreunuApplicantController::class, 'getDataEnrollment']);
    Route::get('/cepreunu/applicants/{cepreunu_enrollment_id}/show-career', [CepreunuApplicantController::class, 'getDataCareer']);
    Route::post('/cepreunu/applicants/update-career', [CepreunuApplicantController::class, 'updateCareer']);
    Route::post('/cepreunu/applicants/update-person', [CepreunuApplicantController::class, 'updatePerson']);
    Route::post('/cepreunu/applicants/update-enrollment', [CepreunuApplicantController::class, 'updateEnrollment']);
    Route::post('/cepreunu/applicants/searchdata', [CepreunuApplicantController::class, 'search']);
    Route::post('/cepreunu/applicants/delete', [CepreunuApplicantController::class, 'destroy']);
    
    Route::get('/cepreunu/statistics', [CepreunuStatisticController::class, 'index'])->name('cepreunu.statistics.index');
    Route::get('/cepreunu/statistics/{convocatory_id}/getApplicants', [CepreunuStatisticController::class, 'getApplicants'])->name('cepreunu.statistics.applicants');

    Route::get('/preenrollments/postulants', [PostulantPreEnrollmentController::class, 'index'])->name('preenrollments_postulants.index')->middleware('permission:view_postulants');
    Route::get('/preenrollments/postulants/total-pre-enrollments', [PostulantPreEnrollmentController::class, 'totalPreEnrollment']);
    // Route::get('/preenrollments/postulants/{person_id}/{answer_type}/alternatives', [PostulantPreEnrollmentController::class, 'getPersonAnswers'])->middleware('permission:view_postulants');
    Route::get('/preenrollments/postulants/{enrollment_id}/attend', [PostulantPreEnrollmentController::class, 'attend']);
    Route::get('/preenrollments/postulants/{enrollment_id}/get-deposits', [PostulantPreEnrollmentController::class, 'getDataDeposits']);
    Route::post('/preenrollments/postulants/searchdata', [PostulantPreEnrollmentController::class, 'search']);
    Route::post('/preenrollments/postulants/update-person', [PostulantPreEnrollmentController::class, 'updatePerson']);
    Route::post('/preenrollments/postulants/update-career', [PostulantPreEnrollmentController::class, 'updateCareer']);
    Route::post('/preenrollments/postulants/delete', [PostulantPreEnrollmentController::class, 'destroy']);
    Route::post('/preenrollments/postulants/deposit/delete', [PostulantPreEnrollmentController::class, 'deleteDeposit']);
    Route::post('/preenrollments/postulants/update-enrollment', [PostulantPreEnrollmentController::class, 'updateEnrollment']);
    Route::post('/preenrollments/postulants/unlock-enrollment', [PostulantPreEnrollmentController::class, 'unlockEnrollment']);
    Route::post('/preenrollments/postulants/store-enrollment', [PostulantPreEnrollmentController::class, 'storeEnrollment']);
    Route::post('/preenrollments/postulants/{enrollment_id}/store-deposits', [PostulantPreEnrollmentController::class, 'storeDeposit']);

    Route::get('/preenrollments/postulants/{enrollment_id}/show-career', [PostulantPreEnrollmentController::class, 'getDataCareer']);
    Route::get('/preenrollments/postulants/{enrollment_id}/show-enrollment', [PostulantPreEnrollmentController::class, 'getDataEnrollment']);
    Route::get('/preenrollments/postulants/{enrollment_id}/show-person', [PostulantPreEnrollmentController::class, 'getDataPerson']);
    Route::get('/preenrollments/postulants/{convocatory_id}/getalldata', [PostulantPreEnrollmentController::class, 'getDataInscriptions']);

    Route::get('/enrollments/postulants', [PostulantEnrollmentController::class, 'index'])->name('enrollments_postulants.index')->middleware('permission:view_postulants');
    Route::get('/enrollments/postulants/{person_id}/{answer_type}/alternatives', [PostulantEnrollmentController::class, 'getPersonAnswers'])->middleware('permission:view_postulants');
    Route::get('/enrollments/postulants/{enrollment_id}/edit', [PostulantEnrollmentController::class, 'edit'])->name('enrollments_postulants.edit')->middleware('permission:update_postulants|view_deposits_postulants|update_careers_postulants|update_enrollments_postulants');
    Route::get('/enrollments/postulants/{enrollment_id}/get-deposits', [PostulantEnrollmentController::class, 'getDataDeposits'])->middleware('permission:view_deposits_postulants');
    Route::post('/enrollments/postulants/renounce', [PostulantEnrollmentController::class, 'renounce'])->middleware('permission:renounce_postulants');
    Route::post('/enrollments/postulants/searchdata', [PostulantEnrollmentController::class, 'search'])->middleware('permission:search_postulants');
    Route::post('/enrollments/postulants/confirm', [PostulantEnrollmentController::class, 'confirm']);
    Route::post('/enrollments/postulants/update-person', [PostulantEnrollmentController::class, 'updatePerson'])->middleware('permission:update_postulants');
    Route::post('/enrollments/postulants/update-career', [PostulantEnrollmentController::class, 'updateCareer'])->middleware('permission:update_careers_postulants');
    Route::post('/enrollments/postulants/delete', [PostulantEnrollmentController::class, 'destroy'])->middleware('permission:delete_enrollments_postulants');
    Route::post('/enrollments/postulants/deposit/delete', [PostulantEnrollmentController::class, 'deleteDeposit'])->middleware('permission:delete_deposits_postulants');
    Route::post('/enrollments/postulants/update-enrollment', [PostulantEnrollmentController::class, 'updateEnrollment'])->middleware('permission:update_enrollments_postulants');
    Route::post('/enrollments/postulants/{enrollment_id}/store-deposits', [PostulantEnrollmentController::class, 'storeDeposit'])->middleware('permission:add_deposits_postulants');

    Route::get('/enrollments/postulants/{enrollment_id}/view', [PostulantEnrollmentController::class, 'viewEnrollment'])->name('enrollments_postulants.show');
    Route::get('/enrollments/postulants/{enrollment_id}/show', [PostulantEnrollmentController::class, 'show']);
    Route::get('/enrollments/postulants/{enrollment_id}/show-career', [PostulantEnrollmentController::class, 'getDataCareer']);
    Route::get('/enrollments/postulants/{enrollment_id}/show-enrollment', [PostulantEnrollmentController::class, 'getDataEnrollment']);
    Route::get('/enrollments/postulants/{enrollment_id}/show-person', [PostulantEnrollmentController::class, 'getDataPerson']);
    Route::get('/enrollments/postulants/{process}/getalldata', [PostulantEnrollmentController::class, 'getDataInscriptions']);

    Route::get('/enrollments/postulants/{enrollment}/show-file-documents', [PostulantDocumentController::class, 'showFilePDF'])->name('enrollment.showFilePDF');
    Route::post('/enrollments/postulants/peview-merge-documents', [PostulantDocumentController::class, 'previewMergeDocuments']);
    Route::post('/enrollments/postulants/peview-remove-documents', [PostulantDocumentController::class, 'previewRemoveDocuments']);
    Route::post('/enrollments/postulants/store-merge-documents', [PostulantDocumentController::class, 'storeMergeDocuments']);
    Route::post('/enrollments/postulants/store-remove-documents', [PostulantDocumentController::class, 'storeRemoveDocuments']);
    
    Route::get('/enrollments/participants', [ParticipantEnrollmentController::class, 'index'])->name('enrollments_participants.index')->middleware('permission:view_participants');
    Route::get('/enrollments/participants/{enrollment_id}/edit', [ParticipantEnrollmentController::class, 'edit'])->name('enrollments_participants.edit')->middleware('permission:update_participants|view_deposits_participants|update_careers_participants|update_enrollments_participants');
    Route::get('/enrollments/participants/{enrollment_id}/get-deposits', [ParticipantEnrollmentController::class, 'getDataDeposits'])->middleware('permission:view_deposits_participants');
    Route::post('/enrollments/participants/renounce', [ParticipantEnrollmentController::class, 'renounce'])->middleware('permission:renounce_participants');
    Route::post('/enrollments/participants/searchdata', [ParticipantEnrollmentController::class, 'search'])->middleware('permission:search_participants');
    Route::post('/enrollments/participants/update-person', [ParticipantEnrollmentController::class, 'updatePerson'])->middleware('permission:update_participants');
    Route::post('/enrollments/participants/update-career', [ParticipantEnrollmentController::class, 'updateCareer'])->middleware('permission:update_careers_participants');
    Route::post('/enrollments/participants/delete', [ParticipantEnrollmentController::class, 'destroy'])->middleware('permission:delete_enrollments_participants');
    Route::post('/enrollments/participants/deposit/delete', [ParticipantEnrollmentController::class, 'deleteDeposit'])->middleware('permission:delete_deposits_participants');
    Route::post('/enrollments/participants/update-enrollment', [ParticipantEnrollmentController::class, 'updateEnrollment'])->middleware('permission:update_enrollments_participants');
    Route::post('/enrollments/participants/{enrollment_id}/store-deposits', [ParticipantEnrollmentController::class, 'storeDeposit'])->middleware('permission:add_deposits_participants');

    Route::get('/enrollments/participants/{enrollment_id}/view', [ParticipantEnrollmentController::class, 'viewEnrollment'])->name('enrollments_participants.show');
    Route::get('/enrollments/participants/{enrollment_id}/show', [ParticipantEnrollmentController::class, 'show']);
    Route::get('/enrollments/participants/{enrollment_id}/show-career', [ParticipantEnrollmentController::class, 'getDataCareer']);
    Route::get('/enrollments/participants/{enrollment_id}/show-enrollment', [ParticipantEnrollmentController::class, 'getDataEnrollment']);
    Route::get('/enrollments/participants/{simulacrum_enrollment_id}/show-person', [ParticipantEnrollmentController::class, 'getDataPerson']);
    Route::get('/enrollments/participants/{process}/getalldata', [ParticipantEnrollmentController::class, 'getDataInscriptions']);

    Route::get('/enrollments/forms/simulacrums', [SimulacrumEnrollmentFormController::class, 'index'])->name('simulacrum-form.index');
    Route::get('/enrollments/simulacrums/forms/get-missing-file', [SimulacrumEnrollmentFormController::class, 'getMissingFile'])->name('simulacrum-form.getmissing');
    Route::post('/enrollments/simulacrums/forms/upload', [SimulacrumEnrollmentFormController::class, 'upload'])->name('simulacrum-form.upload');
    Route::delete('/enrollments/simulacrums/forms/{enrollment}/delete', [SimulacrumEnrollmentFormController::class, 'destroy'])->name('simulacrum-form.delete');
    Route::get('/enrollments/simulacrums/forms/{code}', [SimulacrumEnrollmentFormController::class, 'enrollment'])->name('simulacrum.form');

    Route::get('/enrollments/forms/postulants', [EnrollmentFormController::class, 'index'])->name('enrollment-form.index');
    Route::get('/enrollments/forms/get-missing-file', [EnrollmentFormController::class, 'getMissingFile'])->name('enrollment-form.getmissing');
    Route::get('/enrollments/forms/total-missing-file', [EnrollmentFormController::class, 'getTotalMissingFile']);
    Route::get('/enrollments/forms/get-missing-file/{user_id}', [EnrollmentFormController::class, 'getMissingFileUser'])->name('enrollment-form.getmissingusers');
    Route::post('/enrollments/forms/upload', [EnrollmentFormController::class, 'upload'])->name('enrollment-form.upload');
    Route::delete('/enrollments/forms/{enrollment}/delete', [EnrollmentFormController::class, 'destroy'])->name('enrollment-form.delete');
    Route::get('/enrollments/forms/{code}', [EnrollmentFormController::class, 'enrollment'])->name('enrollment.form');
    Route::get('/enrollments/forms/generate/{code}', [EnrollmentFormController::class, 'getEnrollmentForm'])->name('enrollment.form.generate');
    Route::get('/enrollments/forms/scanning/{code}', [EnrollmentFormController::class, 'showFilePDF'])->name('enrollment.form.scanning');

    // SANCTIONED PEOPLE
    Route::get('/enrollments/sanctioned-people/alldata', [SanctionedPersonController::class, 'getAllData']);
    Route::get('/enrollments/sanctioned-people/{sanctioned_person}/show-document', [SanctionedPersonController::class, 'showDocumentPdf']);
    Route::post('/enrollments/sanctioned-people/search', [SanctionedPersonController::class, 'search']);
    Route::resource('/enrollments/sanctioned-people', SanctionedPersonController::class);

    // SETTINGS - USERS
    Route::get('/settings/users/alldata', [UserController::class, 'getAllData']);
    Route::post('/settings/users/search', [UserController::class, 'search']);
    Route::get('/settings/users/permissions', [UserController::class, 'getPermissions']);
    Route::get('/settings/users/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::put('/settings/users/profile/{user}/update', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::put('/settings/users/profile/{user}/update-password', [UserController::class, 'updatePassword']);
    Route::resource('/settings/users', UserController::class);

    // SETTINGS - STATISTICS FOR USERS
    Route::get('/settings/statistics/users/', [UserStatisticController::class, 'index'])->name('user.statistics');
    Route::get('/settings/statistics/users/records', [UserStatisticController::class, 'statisticsUsers'])->name('user.statistics.records');
    Route::get('/settings/statistics/users/records/{year}', [UserStatisticController::class, 'gerRecordsUsers']);
    Route::get('/settings/statistics/users/get-years', [UserStatisticController::class, 'getYearsEnrollments'])->name('user.years');
    Route::get('/settings/statistics/users/{year}', [UserStatisticController::class, 'getStatisticForYear']);


    Route::get('/settings/roles/alldata', [RoleController::class, 'getAllData']);
    Route::get('/settings/roles/allDataEnable', [RoleController::class, 'getDataEnable']);
    Route::post('/settings/roles/search', [RoleController::class, 'search']);
    Route::resource('/settings/roles', RoleController::class);

    Route::get('/settings/permissions/allDataEnable', [PermissionController::class, 'getDataEnable']);

    // SETTINGS - BACKUPS
    Route::get('/settings/backups', [BackupController::class, 'index'])->name('backups.index');
    Route::get('/settings/backups/getAllData', [BackupController::class, 'getAllData']);
    Route::get('/settings/backups/size', [BackupController::class, 'getBackupSize']);
    Route::get('/settings/backups/getDiskCapacity', [BackupController::class, 'getDiskCapacity']);
    Route::get('/settings/backups/download/{file_name}', [BackupController::class, 'download']);
    Route::post('/settings/backups/store', [BackupController::class, 'store']);
    Route::post('/settings/backups/delete', [BackupController::class, 'destroy']);

    /**
     * Tareas Jobs
     *   */

    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/getAllData', [JobController::class, 'getAllData']);
    // Route::post('/jobs/store', [JobController::class, 'store']);
    

    /**
     * Reporte de estadistica de postulantes
     *   */

    Route::get('/reports/statistics/{cm_id}/competences', [StatisticCompetenceController::class, 'reportForModality']);
    Route::get('/reports/statistics/{process_id}/competences/entering', [StatisticCompetenceController::class, 'enteringForProcess']);

    Route::get('/reports/statistics/{convocatory_id}/total-postulants-by-modalities', [StatisticsController::class, 'postulantsByModalities']);
    Route::get('/reports/statistics/{convocatory_id}/total-postulants-by-month', [StatisticsController::class, 'postulantsByMonth']);
    Route::get('/reports/statistics/{convocatory_id}/total-postulants-by-exam-places', [StatisticsController::class, 'postulantsByExamPlace']);
    Route::get('/reports/statistics/{convocatory_id}/{type}/total-postulants-by-payment-types', [StatisticsController::class, 'postulantsByPaymentTypes']);

    Route::get('/reports/statistics/{convocatory_id}/total-participants-by-exam-places', [StatisticsController::class, 'participantsByExamPlaces']);
    Route::get('/reports/statistics/{convocatory_id}/total-participants-by-month', [StatisticsController::class, 'participantsByMonth']);
    Route::get('/reports/statistics/{convocatory_id}/{type}/total-participants-deposits-by-exam-places', [StatisticsController::class, 'participantDepositsByExamPlaces']);

    Route::get('/reports/cepreunu/{convocatory_id}/eligible', [ReportCepreunuController::class, 'eligible']);
    
    Route::get('/opening/message/{modality_id}/modalities/{type}', [EnrollmentQueryController::class, 'getData']);
    Route::post('/opening/message/modalities/enrollments', [EnrollmentQueryController::class, 'store']);

    /* ================ EVALUACIÓN ================ */
    // =========== ADMISIÓN =========

    //--------- EXPEDIENTES -----------
    Route::get('/evaluations/files', [EvaluationFileController::class, 'index'])->name('evaluation.files.index');
    Route::get('/evaluations/files/getAllData', [EvaluationFileController::class, 'getAllData']);
    Route::get('/evaluations/files/getDataModalities', [EvaluationFileController::class, 'getDataModalities']);
    Route::post('/evaluations/files', [EvaluationFileController::class, 'store']);
    Route::put('/evaluations/files/{evaluation_file}', [EvaluationFileController::class, 'update']);
    Route::get('/evaluations/files/{evaluation_file_id}/manage', [EvaluationFileController::class, 'manage'])->name('evaluation.files.manage');
    Route::post('/evaluations/files/evaluation', [EvaluationFileController::class, 'evaluation']);
    Route::delete('/evaluations/files/{evaluation_file}', [EvaluationFileController::class, 'destroy']);
    
    Route::get('/evaluations/files/{convocatory_modality_id}/{evaluation_file_modality_id}/getEnrollments', [EvaluationFileController::class, 'getEnrollments']);
    
    // --------------- REPORTE DE EVALUACIÓN DE EXPEDIENTES ----------------
    Route::get('/reports/results/evaluations/files/{convocatory_modality_id}/{evaluation_file_id}/by-order-alphabetical', [ResultsEvaluationFileController::class, 'byOrderAlphabetical'])->name('reports.evaluation_file.by_order_alphabetical');

    //------- EXAMEN -------
    Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/getAllData', [ExamController::class, 'getAllData']);
    Route::get('/exams/{type}/get-places', [ExamController::class, 'getExamPlaces'])->where('type', '(admission|cepreunu|simulacrum)')->name('exams.places');
    Route::get('/exams/{exam_id}/getAreasEnabled', [ExamController::class, 'getAreasEnabled']);
    Route::get('/exams/{exam_id}/get-structure', [ExamController::class, 'getStructure']);
    Route::get('/exams/{exam_id}/getDataScoreExam', [ExamController::class, 'getDataScoreExam']);
    Route::post('/exams', [ExamController::class, 'store'])->name('exams.store');
    Route::put('/exams/{exam_id}', [ExamController::class, 'update'])->name('exams.update');
    Route::delete('/exams/{exam_id}', [ExamController::class, 'destroy'])->name('exams.destroy');
    Route::get('/exams/{exam_id}/manage', [ExamController::class, 'manage'])->name('exams.manage.index');
    Route::get('/exams/{exam_id}/evaluation', [ExamController::class, 'show'])->name('exams.show');
    Route::post('/exams/evaluation', [ExamController::class, 'evaluation'])->name('exams.evaluation');
    Route::post('/exams/structure/store', [ExamController::class, 'storeStructure'])->name('exams.structure');
    Route::post('/exams/{exam_id}/delete-structure', [ExamController::class, 'deleteStructure']);
    Route::delete('/exams/evaluation/{exam_id}/delete', [ExamController::class, 'destroyEvaluation'])->name('exams.destroyEvaluation');

    Route::get('/exams/{exam}/evaluation/enrollments', [EvaluationEnrollmentController::class, 'enrollments'])->name('exams.evaluation.enrollments');
    Route::post('/exams/{exam}/evaluation/enrollments/search', [EvaluationEnrollmentController::class, 'search'])->name('exams.evaluation.enrollments-search');

    //EVALUATION FINAL
    Route::get('/evaluations/modalities', [EvaluationModalityController::class, 'index'])->name('evaluation.modality.index');
    Route::post('/evaluations/modalities/getalldata', [EvaluationModalityController::class, 'getAllData']);
    Route::get('/evaluations/modalities/{cm_id}/getresults', [EvaluationModalityController::class, 'getResults']);
    Route::get('/evaluations/modalities/{cm_id}/manage', [EvaluationModalityController::class, 'manage'])->name('evaluation.modality.manage');
    Route::post('/evaluations/modalities', [EvaluationModalityController::class, 'store']);
    Route::post('/evaluations/modalities/withfactor', [EvaluationModalityController::class, 'storeEvaluationWithFactor']);
    Route::delete('/evaluations/modalities/{cm_id}/delete', [EvaluationModalityController::class, 'destroy']);

    //EVALUACIÓN POR COMPETENCIAS
    Route::get('/evaluations/modalities/{cm_id}/competences', [EvaluationCompetenceController::class, 'viewReport']);
    Route::post('/evaluations/modalities/competences', [EvaluationCompetenceController::class, 'store']);
    Route::delete('/evaluations/modalities/{cm_id}/competences', [EvaluationCompetenceController::class, 'destroy']);
    
    Route::get('/evaluations/modalities/{cm_id}/automatic-enrollment', [AutomaticEnrollmentController::class, 'index']);
    Route::post('/evaluations/modalities/automatic-enrollment', [AutomaticEnrollmentController::class, 'store']);
    // Route::post('/evaluations/modalities/get-data-for-enrollment', [AutomaticEnrollmentController::class, 'getDataModalities']);

    Route::get('/evaluations/simulacrums', [EvaluationSimulacrumController::class, 'index'])->name('evaluation.simulacrum.index');
    Route::get('/evaluations/simulacrums/getalldata', [EvaluationSimulacrumController::class, 'getAllData']);
    Route::get('/evaluations/simulacrums/{sId}/getresults', [EvaluationSimulacrumController::class, 'getResults']);
    Route::get('/evaluations/simulacrums/{sId}/manage', [EvaluationSimulacrumController::class, 'manage'])->name('evaluation.simulacrum.manage');
    Route::post('/evaluations/simulacrums', [EvaluationSimulacrumController::class, 'store'])->name('evaluation.simulacrum.store');
    Route::delete('/evaluations/simulacrums/{sId}/delete', [EvaluationSimulacrumController::class, 'destroy']);

    //EVALUATION FINAL - FACTOR
    Route::post('/evaluations/modalities/factor/getallfactor', [EvaluationModalityFactorController::class, 'getAllFactor']);
    Route::post('/evaluations/modalities/factor', [EvaluationModalityFactorController::class, 'store']);
    Route::delete('/evaluations/modalities/{cm_id}/factor', [EvaluationModalityFactorController::class, 'destroy']);

    //EVALUATION FINAL - VACANCIES
    Route::get('/evaluations/modalities/{cm_id}/getallvacancies', [EvaluationModalityVacancyController::class, 'getAllVacancies']);

    //CONSTANCIAS DE INGRESOS / RESERVAS
    // Route::get('/evaluations/constancies', [CertificateModalityController::class, 'index'])->name('evaluation.simulacrum.index');
    // Route::get('/evaluations/constancies/getalldata', [CertificateModalityController::class, 'getAllData']);
    // Route::get('/evaluations/constancies/{sId}/getresults', [CertificateModalityController::class, 'getResults']);
    // Route::get('/evaluations/constancies/{sId}/manage', [CertificateModalityController::class, 'manage']);
    Route::post('/evaluations/constancies', [CertificateModalityController::class, 'store']);
    Route::put('/evaluations/constancies/{certificate_modality}', [CertificateModalityController::class, 'update']);
    // Route::delete('/evaluations/constancies/{sId}/delete', [CertificateModalityController::class, 'destroy']);

    //----- UBICACIÓN DE AULA -------
    Route::get('/classroom_locations/{exam_id}', [ClassroomLocationController::class, 'getDataForReports'])->name('classroom_location.reports');
    Route::post('/classroom_locations', [ClassroomLocationController::class, 'store'])->name('classroom_location.store');
    Route::delete('/classroom_locations/{exam}', [ClassroomLocationController::class, 'destroy']);

    // REPORTS UBICACIÓN DE AULAS ADMISIÓN - CEPREUNU
    Route::get('/reports/classroom-locations/{exam_id}/general-registers', [ReportClassroomLocationController::class, 'generalRegisters'])->name('reports.general-registers');
    Route::get('/reports/classroom-locations/{exam_id}/assistance-calidad', [ReportClassroomLocationController::class, 'assistanceCalidadUNU'])->name('reports.assistance-calidad');
    Route::get('/reports/classroom-locations/{exam_id}/assistance', [ReportClassroomLocationController::class, 'assistance'])->name('reports.assistance');
    Route::get('/reports/classroom-locations/{exam_id}/classroom-registers', [ReportClassroomLocationController::class, 'classroomRegisters'])->name('reports.classroom-registers');
    Route::get('/reports/classroom-locations/{exam_id}/classroom-distribution', [ReportClassroomLocationController::class, 'classroomDistribution'])->name('reports.classroom-distribution');

    // HOJAS ÓPTICAS
    Route::post('/exams/optic-sheets/store', [OpticSheetController::class, 'store']);
    Route::get('/exams/{exam_id}/optic-sheets/get-all-data', [OpticSheetController::class, 'getAllData']);
    Route::delete('/exams/optic-sheets/{optic_sheet}/delete', [OpticSheetController::class, 'destroy']);
    Route::get('/exams/optic-sheets/{optic_sheet}/getFile', [OpticSheetController::class, 'getFile']);

    // Route::get('/evaluation/exams/settings', [ExamSettingsController::class, 'settings'])->name('exam.settings');
    Route::get('/exams/get-places/{convocatory_id}', [ConvocatoryModalityController::class, 'getPlacesForExams']);

    // POSTULANTES RETIRADOS
    Route::get('/exams/exclude-applicants/{exam_id}/alldata', [ExamExcludeApplicantController::class, 'getAllData']);
    Route::post('/exams/exclude-applicants/store', [ExamExcludeApplicantController::class, 'store']);
    Route::delete('/exams/exclude-applicants/{exam}/{enrollment_id}/destroy', [ExamExcludeApplicantController::class, 'destroy']);

    // PREGUNTAS INCORRECTAS
    Route::get('/exams/wrong-questions/{exam_id}/alldata', [ExamWrongQuestionController::class, 'getAllData']);
    Route::post('/exams/wrong-questions/store', [ExamWrongQuestionController::class, 'store']);
    Route::delete('/exams/wrong-questions/{wrong_question}/destroy', [ExamWrongQuestionController::class, 'destroy']);

    // REPORTS RESULTADOS DE ADMISIÓN CON UNA VARIABLE
    Route::get('/reports/results/{cm_id}/by-career', [ResultsController::class, 'byCareer'])->name('reports.results.career');
    Route::get('/reports/results/{cm_id}/by-order-merit', [ResultsController::class, 'byOrderMerito'])->name('reports.results.order-merit');
    Route::get('/reports/results/{cm_id}/by-order-alphabetical', [ResultsController::class, 'byOrderAlphabetical'])->name('reports.results.order-alphabetical');

    // REPORTS RESULTADOS DE ADMISIÓN CON MAS DE UNA VARIABLE
    Route::get('/reports/results/{cm_id}/more-variables-by-career', [ResultsMoreVariablesController::class, 'byCareer'])->name('reports.results.more-variables-career');
    Route::get('/reports/results/{cm_id}/more-variables-by-order-merit', [ResultsMoreVariablesController::class, 'byOrderMerito'])->name('reports.results.more-variables-order-merit');
    Route::get('/reports/results/{cm_id}/more-variables-by-order-alphabetical', [ResultsMoreVariablesController::class, 'byOrderAlphabetical'])->name('reports.results.more-variables-order-alphabetical');

    // REPORTS RESULTADOS DE SIMULACRO
    Route::get('/reports/simulacrums/results/{sId}/by-order-merit', [ReportSimulacrumResultsController::class, 'byOrderMerito'])->name('reports.simulacrum-results.career');

    // INCOMING STUDENTS
    Route::get('/incoming-students', [IncomingStudentController::class, 'index'])->name('incoming_students.index');
    Route::get('/incoming-students/{process_id}/getalldata', [IncomingStudentController::class, 'getAllData']);
    Route::post('/incoming-students/searchdata', [IncomingStudentController::class, 'search']);
    Route::post('/incoming-students/update', [IncomingStudentController::class, 'update']);
    Route::get('/incoming-students/{finalScore}/show-document', [IncomingStudentController::class, 'showPdf'])->name('incoming_students.showPdf');

    // INMEDIATELY BELLOW
    Route::get('/inmediately-bellow/{process}', [InmediatelyBellowController::class, 'index'])->name('processes.inmediately-bellow.index');
    Route::get('/inmediately-bellow/{process_id}/getalldata', [InmediatelyBellowController::class, 'getAllData']);
    Route::post('/inmediately-bellow/not-enrollments', [InmediatelyBellowController::class, 'getNotEnrollments']);
    Route::post('/inmediately-bellow/new-incoming-students', [InmediatelyBellowController::class, 'getNewIncomingStudent']);
    Route::post('/inmediately-bellow/store', [InmediatelyBellowController::class, 'store']);
    Route::post('/inmediately-bellow/destroy', [InmediatelyBellowController::class, 'destroy']);

    //
    Route::get('/person/{dni}/getdata', [PersonController::class, 'getPersonByDni']);
    Route::post('/person/getdatabydni', [PersonController::class, 'getDataPersonByDni']);

    // CONSTANCIAS DE INGRESO
    Route::get('/constancies/{entrance_certificate}/preview', [ReportEntranceCertificateController::class, 'preview'])->name('report.constancy.preview');
    Route::get('/constancies/{convocatory_modality}/{order_by}/entrance', [ReportEntranceCertificateController::class, 'generateEntranceCertificate']);
    Route::get('/constancies/{convocatory_modality}/{order_by}/reservation', [ReportEntranceCertificateController::class, 'generateReservationCertificate']);
    Route::get('/constancies/{convocatory_modality}/{order_by}/assistance-entrance', [ReportEntranceCertificateController::class, 'generateEntranceAssistance']);
    Route::get('/constancies/{convocatory_modality}/{order_by}/assistance-reservation', [ReportEntranceCertificateController::class, 'generateReservationAssistance']);

    Route::get('/constancies/{convocatory_modality}/{enrollment_id}/one-entrance', [ReportEntranceCertificateController::class, 'generateOneEntranceCertificate']);
    Route::get('/constancies/{convocatory_modality}/{enrollment_id}/one-reservation', [ReportEntranceCertificateController::class, 'generateOneReservationCertificate']);

    //STATISTICS
    Route::get('/statistics/applicants', [StatisticGeneralController::class, 'applicants'])->name('statistics.applicants.index');
    Route::get('/statistics/enterings', [StatisticGeneralController::class, 'enterings'])->name('statistics.enterings.index');

    //-for sex
    Route::get('/statistics/{type}/{p_id}/processes/for-sex', [StatisticGeneralController::class, 'statisticProcessForSex']);
    Route::get('/statistics/{type}/{p_id}/processes/for-sex/getdata', [StatisticProcessesForSexController::class, 'index']);
    Route::get('/statistics/{type}/{c_id}/convocatories/for-sex', [StatisticGeneralController::class, 'statisticConvocatoryForSex']);
    Route::get('/statistics/{type}/{c_id}/convocatories/for-sex/getdata', [StatisticConvocatoriesForSexController::class, 'index']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-sex', [StatisticGeneralController::class, 'statisticForSex']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-sex/getdata', [StatisticModalitiesForSexController::class, 'index']);

    //-for age
    Route::get('/statistics/{type}/{p_id}/processes/for-age', [StatisticGeneralController::class, 'statisticProcessForAge']);
    Route::get('/statistics/{type}/{p_id}/processes/for-age/getdata', [StatisticProcessesForAgeController::class, 'index']);
    Route::get('/statistics/{type}/{c_id}/convocatories/for-age', [StatisticGeneralController::class, 'statisticConvocatoryForAge']);
    Route::get('/statistics/{type}/{c_id}/convocatories/for-age/getdata', [StatisticConvocatoriesForAgeController::class, 'index']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-age', [StatisticGeneralController::class, 'statisticForAge']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-age/getdata', [StatisticModalitiesForAgeController::class, 'index']);

    //-for country
    Route::get('/statistics/{type}/{p_id}/processes/for-country', [StatisticGeneralController::class, 'statisticProcessForCountry']);
    Route::get('/statistics/{type}/{p_id}/processes/for-country/getdata', [StatisticProcessesForCountryController::class, 'index']);
    Route::get('/statistics/{type}/{c_id}/convocatories/for-country', [StatisticGeneralController::class, 'statisticConvocatoryForCountry']);
    Route::get('/statistics/{type}/{c_id}/convocatories/for-country/getdata', [StatisticConvocatoriesForCountryController::class, 'index']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-country', [StatisticGeneralController::class, 'statisticForCountry']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-country/getdata', [StatisticModalitiesForCountryController::class, 'index']);

    //-for school types
    Route::get('/statistics/{type}/{cm_id}/processes/for-school-types', [StatisticGeneralController::class, 'statisticProcessForSchoolType']);
    Route::get('/statistics/{type}/{cm_id}/processes/for-school-types/getdata', [StatisticProcessesForSTController::class, 'index']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/for-school-types', [StatisticGeneralController::class, 'statisticConvocatoryForSchoolType']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/for-school-types/getdata', [StatisticConvocatoriesForSTController::class, 'index']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-school-types', [StatisticGeneralController::class, 'statisticForSchoolType']);
    Route::get('/statistics/{type}/{cm_id}/convocatories/modalities/for-school-types/getdata', [StatisticModalitiesForSTController::class, 'index']);

    //HISTORICAL
    Route::get('/historical/applicants', [ApplicantController::class, 'index'])->name('historical.applicants.index');
    Route::get('/historical/applicants/download', [ApplicantController::class, 'downloadExcel'])->name('historical.applicants.download');
    Route::post('/historical/applicants/reports', [ApplicantController::class, 'exportExcel']);
    Route::post('/historical/applicants/search', [ApplicantController::class, 'search'])->name('historical.applicants.search');

    Route::get('/historical/incoming-students', [EnteringController::class, 'index'])->name('historical.incoming_students.index');
    Route::get('/historical/incoming-students/download', [EnteringController::class, 'downloadExcel'])->name('historical.incoming_students.download');
    Route::post('/historical/incoming-students/reports', [EnteringController::class, 'exportExcel']);
    Route::post('/historical/incoming-students/download-photos', [EnteringController::class, 'downloadPhotos']);
    Route::post('/historical/incoming-students/search', [EnteringController::class, 'search'])->name('historical.incoming_students.search');

    Route::get('/reports/difficulty_index/{exam_code}', [DifficultyIndexController::class, 'index']);
    Route::get('/reports/difficulty_index/{exam_code}/getData', [DifficultyIndexController::class, 'getData']);
});

Route::get('fotoadmision/{dni}', [PhotoController::class, 'showPhotoByDNI']);

/* ================ INSCRIPCIÓN =============== */
Route::view('/inscription/{any?}', 'inscriptions.index')->where('any', '.*');
/* ================= CONSULTAS ================ */
Route::view('/consulta/{any?}', 'queries.index')->where('any', '.*');
/* ================= ASISTENCIA ================ */
Route::view('/asistencia/{any?}', 'assists.index')->where('any', '.*');

/* ============== FICHA DE INSCRIPCIÓN DEL POSTULANTE POR CODIGO QR ============ */
Route::get('/report/enrollments/forms/{code}', [EnrollmentFormController::class, 'enrollment']);