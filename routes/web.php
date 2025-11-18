<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController as LoginController;
use App\Http\Controllers\GeneralController as GeneralController;
use App\Http\Controllers\MasterController as MasterController;
use App\Http\Controllers\Masters\CasePackageController as CasePackageController;
use App\Http\Controllers\HomeController as HomeController;
use App\Http\Controllers\Candidate\DashboardController as CandidateDashboardController;
use App\Http\Controllers\Candidate\FormController as CandidateFormController;
use App\Http\Controllers\Candidate\AadharPanController as AadharPanController;
use App\Http\Controllers\Candidate\PermanentAddressController as PermanentAddressController;
use App\Http\Controllers\Candidate\PresentAddressController as PresentAddressController;
use App\Http\Controllers\Candidate\EductionController as EductionController;
use App\Http\Controllers\Candidate\EmploymentController as EmploymentController;
use App\Http\Controllers\Candidate\RefernceVerificationController as RefernceVerificationController;
use App\Http\Controllers\DashboardController as DashboardController;
use App\Http\Controllers\UsersController as UsersController;
use App\Http\Controllers\VendorsController as VendorsController;
use App\Http\Controllers\ClientsController as ClientsController;
use App\Http\Controllers\Masters\ProductTypesController;
use App\Http\Controllers\Masters\CategoryController;
use App\Http\Controllers\Masters\ProductsController;
//-------------------Client-------------------------------
use App\Http\Controllers\Client\DashboardController as DashboardClientController;
use App\Http\Controllers\Client\InitiatedVerificationController as InitiatedVerificationController;
use App\Http\Controllers\Client\UsersController as UsersClientController;
use App\Http\Controllers\Client\RolesController as RolesClientController;
use App\Http\Controllers\Client\PermissionsController as PermissionsClientController;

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
/*
  Route::get('/', function () {
  return redirect('/login');
  //    return view('welcome');
  });
 */
Route::get('/', [LoginController::class, 'index'])->name('index');
Route::get('/login', [LoginController::class, 'index'])->name('index');
Route::get('/candidate/login', [LoginController::class, 'candidate_login'])->name('candidate_login');

Route::get('/account/verify/{id}', [GeneralController::class, 'account_verify'])->name('account_verify');

Route::post('/loginPost', [LoginController::class, 'loginPost'])->name('loginPost');
Route::post('/candidateLoginPost', [LoginController::class, 'candidateLoginPost'])->name('candidateLoginPost');

Auth::routes();

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('loadNewCases', [DashboardController::class, 'loadNewCases'])->name('dashboard.loadNewCases');
        Route::post('loadWIPCases', [DashboardController::class, 'loadWIPCases'])->name('dashboard.loadWIPCases');
        Route::post('loadInTatCases', [DashboardController::class, 'loadInTatCases'])->name('dashboard.loadInTatCases');
        Route::post('loadOutTatCases', [DashboardController::class, 'loadOutTatCases'])->name('dashboard.loadOutTatCases');
        Route::post('loadCompletedCases', [DashboardController::class, 'loadCompletedCases'])->name('dashboard.loadCompletedCases');
    });

    Route::group(['prefix' => 'users'], function () {
        Route::get('/', [UsersController::class, 'index'])->name('users.index');
        Route::post('list', [UsersController::class, 'list'])->name('users.list');
        Route::get('add', [UsersController::class, 'add'])->name('users.add');
        Route::get('edit', [UsersController::class, 'edit'])->name('users.edit');
        Route::post('save', [UsersController::class, 'save'])->name('users.save');
        Route::post('delete_record', [UsersController::class, 'delete_record'])->name('users.delete_record');
    });

    Route::group(['prefix' => 'clients'], function () {
        Route::get('/', [ClientsController::class, 'index'])->name('users.index');
        Route::post('list', [ClientsController::class, 'list'])->name('users.list');
        Route::get('add', [ClientsController::class, 'add'])->name('users.add');
        Route::get('edit', [ClientsController::class, 'edit'])->name('users.edit');
        Route::post('save', [ClientsController::class, 'save'])->name('users.save');
        Route::post('delete_record', [ClientsController::class, 'delete_record'])->name('users.delete_record');

        Route::post('load_locations', [ClientsController::class, 'load_locations'])->name('users.load_locations');
        Route::post('save_location', [ClientsController::class, 'save_location'])->name('users.save_location');
        Route::post('delete_location', [ClientsController::class, 'delete_location'])->name('users.delete_location');

        Route::post('load_locations_entry', [ClientsController::class, 'load_locations_entry'])->name('users.load_locations_entry');
        Route::post('save_location_entry', [ClientsController::class, 'save_location_entry'])->name('users.save_location_entry');
        Route::post('delete_location_entry', [ClientsController::class, 'delete_location_entry'])->name('users.delete_location_entry');

        Route::post('load_sub_client', [ClientsController::class, 'load_sub_client'])->name('users.load_sub_client');
        Route::post('save_sub_client', [ClientsController::class, 'save_sub_client'])->name('users.save_sub_client');
        Route::post('sub_client_details', [ClientsController::class, 'sub_client_details'])->name('users.sub_client_details');
        Route::post('delete_sub_client', [ClientsController::class, 'delete_sub_client'])->name('users.delete_sub_client');
    });

    Route::group(['prefix' => 'vendors'], function () {
        Route::get('/', [VendorsController::class, 'index'])->name('vendors.index');
        Route::post('list', [VendorsController::class, 'list'])->name('vendors.list');
        Route::get('add', [VendorsController::class, 'add'])->name('vendors.add');
        Route::get('edit', [VendorsController::class, 'edit'])->name('vendors.edit');
        Route::post('save', [VendorsController::class, 'save'])->name('vendors.save');
        Route::post('delete_record', [VendorsController::class, 'delete_record'])->name('vendors.delete_record');
    });

    Route::group(['prefix' => 'masters'], function () {

        Route::get('/case_package', [CasePackageController::class, 'index'])->name('master.case_package');
        Route::get('/case_package/list', [CasePackageController::class, 'list'])->name('master.case_package');
        Route::get('/case_package/add', [CasePackageController::class, 'add'])->name('master.case_package.add');
        Route::get('/case_package/edit/{id}', [CasePackageController::class, 'edit'])->name('master.case_package.edit');
        Route::post('/case_package/save', [CasePackageController::class, 'save'])->name('master.case_package.save');
        Route::post('/case_package/delete', [CasePackageController::class, 'delete'])->name('master.case_package.delete');
    });

    Route::get('product_type', [ProductTypesController::class, 'index'])->name('masters.product_type');
    Route::get('product_type/list', [ProductTypesController::class, 'list'])->name('masters.product_type.list');
    Route::post('product_type/save', [ProductTypesController::class, 'save'])->name('masters.product_type.save');
    Route::post('product_type/delete', [ProductTypesController::class, 'delete'])->name('masters.product_type.delete');
//});
//Route::group(['prefix' => 'master'], function () {
    Route::get('category', [CategoryController::class, 'index'])->name('masters.category');
    Route::get('category/list', [CategoryController::class, 'list'])->name('masters.category.list');
    Route::post('category/save', [CategoryController::class, 'save'])->name('masters.category.save');
    Route::post('category/delete', [CategoryController::class, 'delete'])->name('masters.category.delete');
//});
    Route::group(['prefix' => 'products'], function () {
        Route::get('/', [ProductsController::class, 'index'])->name('masters.products');
        Route::get('list', [ProductsController::class, 'list'])->name('masters.products.list');
        Route::get('edit/{id}', [ProductsController::class, 'edit'])->name('masters.products.edit');
        Route::get('add', [ProductsController::class, 'add'])->name('masters.products.add');
        Route::post('save', [ProductsController::class, 'save'])->name('masters.products.save');
        Route::post('delete', [ProductsController::class, 'delete'])->name('masters.products.delete');
    });
});

Route::group(['prefix' => 'masters'], function () {
    Route::post('/getState', [MasterController::class, 'getState'])->name('master.getState');
    Route::post('/getCity', [MasterController::class, 'getCity'])->name('master.getCity');
});

// Admin Routes
Route::middleware(['auth', 'client'])->prefix('client')->group(function () {
    Route::get('/', [DashboardClientController::class, 'index'])->name('dashboard');
    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/', [DashboardClientController::class, 'index'])->name('dashboard');
        Route::post('loadNewCases', [DashboardController::class, 'loadNewCases'])->name('dashboard.loadNewCases');
        Route::post('loadWIPCases', [DashboardController::class, 'loadWIPCases'])->name('dashboard.loadWIPCases');
        Route::post('loadInTatCases', [DashboardController::class, 'loadInTatCases'])->name('dashboard.loadInTatCases');
        Route::post('loadOutTatCases', [DashboardController::class, 'loadOutTatCases'])->name('dashboard.loadOutTatCases');
        Route::post('loadCompletedCases', [DashboardController::class, 'loadCompletedCases'])->name('dashboard.loadCompletedCases');
    });

    Route::get('/initiation_doc', [InitiatedVerificationController::class, 'initiation_doc'])->name('initiate_varification.initiation_doc');
    Route::post('/initiation_doc/candidate_form', [InitiatedVerificationController::class, 'candidate_form'])->name('initiate_varification.candidate_form');

    Route::group(['prefix' => 'initiate_verification'], function () {

        Route::get('/', [InitiatedVerificationController::class, 'index'])->name('initiate_varification.index');

        Route::post('/list', [InitiatedVerificationController::class, 'list'])->name('initiate_varification.list');
        Route::get('/single_case_collect_document', [InitiatedVerificationController::class, 'single_case_collect_document'])->name('initiate_varification.single_case_collect_document');
        Route::get('/single_case_collect_with_document_upload', [InitiatedVerificationController::class, 'single_case_collect_with_document_upload'])->name('initiate_varification.single_case_collect_with_document_upload');

        Route::post('single_case_collect_document/check', [InitiatedVerificationController::class, 'check_pricing_type'])->name('initiate_varification.save_single_case_collect_document.check');
        Route::post('save_single_case_collect_document', [InitiatedVerificationController::class, 'save_single_case_collect_document'])->name('initiate_varification.save_single_case_collect_document');

        Route::get('/multiple_case_collect_document', [InitiatedVerificationController::class, 'multiple_case_collect_document'])->name('initiate_varification.multiple_case_collect_document');
        Route::post('/multiple_case_collect_document/upload_candidate_csv', [InitiatedVerificationController::class, 'upload_candidate_csv'])->name('initiate_varification.upload_candidate_csv');
        Route::post('/multiple_case_collect_document/get_candidate_csv_record', [InitiatedVerificationController::class, 'get_candidate_csv_record'])->name('initiate_varification.get_candidate_csv_record');
        Route::post('/save_multiple_case_collect_document', [InitiatedVerificationController::class, 'save_multiple_case_collect_document'])->name('initiate_varification.save_multiple_case_collect_document');

        Route::post('/get_candidate_details', [InitiatedVerificationController::class, 'get_candidate_details'])->name('initiate_varification.get_candidate_details');
        Route::post('/save_candidate', [InitiatedVerificationController::class, 'save_candidate'])->name('initiate_varification.save_candidate');
        Route::post('/delete_temporary_candidate', [InitiatedVerificationController::class, 'delete_temporary_candidate'])->name('initiate_varification.delete_temporary_candidate');
    });

    Route::group(['prefix' => 'users'], function () {
        Route::get('/', [UsersClientController::class, 'index'])->name('users.index');
        Route::post('list', [UsersClientController::class, 'list'])->name('users.list');
        Route::get('add', [UsersClientController::class, 'add'])->name('users.add');
        Route::get('edit', [UsersClientController::class, 'edit'])->name('users.edit');
        Route::post('save', [UsersClientController::class, 'save'])->name('users.save');
        Route::post('delete_record', [UsersClientController::class, 'delete_record'])->name('users.delete_record');
    });

    Route::get('/roles', [RolesClientController::class, 'index'])->name('roles');
    Route::post('/roles/list', [RolesClientController::class, 'list'])->name('roles.list');
    Route::get('/roles/edit', [RolesClientController::class, 'edit'])->name('roles.edit');
    Route::post('/roles/get_permission', [RolesClientController::class, 'get_permission'])->name('roles.get_permission');

    Route::post('/roles/save_permission', [RolesClientController::class, 'save_permission'])->name('roles.save_permission');
    Route::post('/roles/save', [RolesClientController::class, 'save'])->name('roles.save');
    Route::post('/roles/delete_record', [RolesClientController::class, 'delete_record'])->name('roles.delete_record');

});

Route::middleware(['auth', 'candidate'])->prefix('candidate')->group(function () {
    Route::get('/', [CandidateDashboardController::class, 'index'])->name('candidate.dashboard');
    Route::post('/save_signature', [CandidateDashboardController::class, 'save_signature'])->name('save_signature');

    Route::get('/form/personal_info', [CandidateFormController::class, 'index'])->name('personal_info');
    Route::post('/personal_info_save', [CandidateFormController::class, 'personal_info_save'])->name('personal_info_save');

    Route::get('/form/national_id_verification', [AadharPanController::class, 'index'])->name('national_id_verification');
    Route::post('/national_ID_save', [AadharPanController::class, 'national_ID_save'])->name('national_ID_save');

    Route::get('/form/permanent_address', [PermanentAddressController::class, 'index'])->name('permanent_address');
    Route::post('/parmanent_address_save', [PermanentAddressController::class, 'parmanent_address_save'])->name('parmanent_address_save');

    Route::get('/form/present_address', [PresentAddressController::class, 'index'])->name('present_address');
    Route::post('/present_address_save', [PresentAddressController::class, 'present_address_save'])->name('present_address_save');

    Route::get('/form/education', [EductionController::class, 'index'])->name('education');
    Route::post('/education_save', [EductionController::class, 'education_save'])->name('education_save');

    Route::get('/form/employment', [EmploymentController::class, 'index'])->name('employment');
    Route::post('/employment_save', [EmploymentController::class, 'employment_save'])->name('employment_save');
    Route::post('/employment_fresher_save', [EmploymentController::class, 'employment_fresher_save'])->name('employment_fresher_save');

    Route::get('/form/refrence_verification', [RefernceVerificationController::class, 'index'])->name('refrence_verification');
    Route::post('/refrence_verification_save', [RefernceVerificationController::class, 'refrence_verification_save'])->name('refrence_verification_save');

    Route::get('/preview', [CandidateFormController::class, 'preview'])->name('preview');
});

