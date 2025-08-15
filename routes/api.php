<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PhpAmqpLib\Connection\AMQPStreamConnection;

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

Route::post('storeApplicantInfo', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'store_applicant_info'])->name('storeApplicantInfo');
Route::post('storeApplicantAttachment', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'store_applicant_attachment'])->name('storeApplicantAttachment');
Route::post('storeApplicationRequest', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'store_application_request'])->name('storeApplicationRequest');
Route::post('getApplicantByRefernceNo', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_applicant_by_refernce_no'])->name('getApplicantByRefernceNo');

Route::post('storeTrainingRequest', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'store_training_request'])->name('storeTrainingRequest');
Route::get('getTraining', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_training'])->name('getTraining');


Route::get('getAdvertisement', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_advertisement'])->name('getAdvertisement');
Route::get('getProgramByAdvertisement/{advertisement_id}', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_program_by_advertisement'])->name('getProgramByAdvertisement');
Route::get('getUploadType', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_upload_type'])->name('getUploadType');

Route::get('getRoles', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_roles'])->name('getRoles');
Route::get('getSocialServiceFunds', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_ssf'])->name('getSocialServiceFunds');
Route::get('getHealthServiceFunds', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_hsf'])->name('getHealthServiceFunds');
Route::post('getAdminHierarchyByOrganizationUuid', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_admin_hierarchy_by_org_uuid'])->name('getAdminHierarchyByOrganizationUuid');


Route::post('storeOranizationInfo', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'store_oranization_info'])->name('storeOranizationInfo');
Route::post('storeOrganizationAdminHierarchy', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'store_organization_admin_hierarchy'])->name('storeOrganizationAdminHierarchy');
Route::post('storeOranizationContactPerson', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'store_oranization_admin'])->name('storeOranizationContactPerson');

Route::get('getDistricts', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_districts'])->name('getDistricts');
Route::get('getShehiasByDistrictUuid/{location_id}', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_shehia'])->name('getShehiasByDistrictUuid');
Route::get('getEmploymentTypes', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_employment_type'])->name('getEmploymentTypes');
Route::get('getAdminHierByOrgUuid/{organization_uuid}', [App\Http\Controllers\API\PublicResource\RegistrationController::class, 'get_admin_hierarchy_by_organization_uuid'])->name('getAdminHierByOrgUuid');


Route::middleware(['auth:sanctum'])->group(function () {
    
});
