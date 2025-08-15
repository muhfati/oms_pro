<?php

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
Route::group(['middleware' => ['prevent-back-history']], function() {

    Auth::routes();
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('/');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('wholeDashboard/{store_id}', [App\Http\Controllers\HomeController::class, 'whole_dashboard'])->name('wholeDashboard');
    Route::get('profile', [App\Http\Controllers\HomeController::class, 'profile'])->name('profile');
    Route::get('changeProfile', [App\Http\Controllers\HomeController::class, 'change_profile'])->name('changeProfile');
    Route::post('changePassword', [App\Http\Controllers\HomeController::class, 'change_password'])->name('changePassword');
    Route::post('resetPassword', [App\Http\Controllers\HomeController::class, 'reset_password'])->name('resetPassword');

    Route::post('consoleAccess', [App\Http\Controllers\HomeController::class, 'console_access'])->name('consoleAccess');
    
    Route::get('destroySection', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'destroy_section'])->name('destroySection');
    Route::get('audit', [App\Http\Controllers\HomeController::class, 'audit'])->name('audit');
    Route::post('showAudit', [App\Http\Controllers\HomeController::class, 'showAudit'])->name('showAudit');
    Route::get('viewFilterAudit/{proj_type_id}/{admin_hierarchy_id}', [App\Http\Controllers\HomeController::class, 'viewFilterAudit'])->name('viewFilterAudit');
    Route::get('dashboardChart', [App\Http\Controllers\HomeController::class, 'chart'])->name('dashboardChart');
    Route::get('exportUserDetails/{user_id}/{password}', [App\Http\Controllers\HomeController::class, 'exportUserDetails'])->name('exportUserDetails');

    Route::resource('permission', App\Http\Controllers\MVC\User\PermissionController::class,
        ['names' => [
            'index' => 'permission',
            'create' => 'create-permission',
            'store' => 'insert-permission',
            'edit' => 'edit-permission',
            'update' => 'update-permission',
            'destroy' => 'delete-permission'
        ]
    ]);

    Route::resource('roles', App\Http\Controllers\MVC\User\RoleController::class,
        ['names' => [
            'index' => 'roles',
            'create' => 'create-roles',
            'store' => 'insert-roles',
            'edit' => 'edit-roles',
            'update' => 'update-roles',
            'destroy' => 'delete-roles'
        ]
    ]);

    Route::resource('account', App\Http\Controllers\MVC\User\AccountController::class,
        ['names' => [
            'index' => 'account',
            'create' => 'create-account',
            'edit' => 'edit-account',
            'show' => 'activate-account',
            'store' => 'insert-account',
            'update' => 'update-account',
            'destroy' => 'delete-account'
        ]
    ]);

    Route::get('publish-account/{asset_type_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'publishAccount'])->name('publish-account');

    Route::resource('bank', App\Http\Controllers\MVC\Setup\BankController::class,
        ['names' => [
            'index' => 'bank',
            'create' => 'create-bank',
            'edit' => 'edit-bank',
            'show' => 'activate-bank',
            'store' => 'insert-bank',
            'update' => 'update-bank',
            'destroy' => 'delete-bank'
        ]
    ]);

    Route::resource('employmentType', App\Http\Controllers\MVC\Setup\EmploymentTypeController::class,
        ['names' => [
            'index' => 'employmentType',
            'create' => 'create-employmentType',
            'store' => 'insert-employmentType',
            'show' => 'activate-employmentType',
            'edit' => 'edit-employmentType',
            'update' => 'update-employmentType',
            'destroy' => 'delete-employmentType'
        ]
    ]);

    Route::resource('employmentType', App\Http\Controllers\MVC\Setup\LeaveTypeController::class,
        ['names' => [
            'index' => 'employmentType',
            'create' => 'create-employmentType',
            'store' => 'insert-employmentType',
            'show' => 'activate-employmentType',
            'edit' => 'edit-employmentType',
            'update' => 'update-employmentType',
            'destroy' => 'delete-employmentType'
        ]
    ]);

    Route::resource('location', App\Http\Controllers\MVC\Setup\GeographicalLocationController::class,
            ['names' => [
                'index' => 'location',
                'create' => 'create-location',
                'store' => 'insert-location',
                'show' => 'show-location',
                'edit' => 'edit-location',
                'update' => 'update-location',
                'destroy' => 'delete-location'
            ]
    ]);

    Route::resource('fundSourceType', App\Http\Controllers\MVC\Setup\FundSourceTypeController::class,
        ['names' => [
            'index' => 'fundSourceType',
            'create' => 'create-fundSourceType',
            'store' => 'insert-fundSourceType',
            'show' => 'activate-fundSourceType',
            'edit' => 'edit-fundSourceType',
            'update' => 'update-fundSourceType',
            'destroy' => 'delete-fundSourceType'
        ]
    ]);

    Route::resource('fundSource', App\Http\Controllers\MVC\Setup\FundSourceController::class,
        ['names' => [
            'index' => 'fundSource',
            'create' => 'create-fundSource',
            'store' => 'insert-fundSource',
            'show' => 'activate-fundSource',
            'edit' => 'edit-fundSource',
            'update' => 'update-fundSource',
            'destroy' => 'delete-fundSource'
        ]
    ]);

    Route::resource('uploadType', App\Http\Controllers\MVC\Setup\UploadTypeController::class,
        ['names' => [
            'index' => 'uploadType',
            'create' => 'create-uploadType',
            'store' => 'insert-uploadType',
            'show' => 'activate-uploadType',
            'edit' => 'edit-uploadType',
            'update' => 'update-uploadType',
            'destroy' => 'delete-uploadType'
        ]
    ]);

    Route::resource('organization',App\Http\Controllers\MVC\Setup\OrganizationController::class,
        ['names' => [
            'index' => 'organization',
            'create' => 'create-organization',
            'store' => 'insert-organization',
            'show' => 'activate-organization',
            'edit' => 'edit-organization',
            'update' => 'update-organization',
            'destroy' => 'delete-organization'
        ]
    ]);

    Route::resource('projectType',App\Http\Controllers\MVC\Setup\ProjectTypeController::class,
        ['names' => [
            'index' => 'projectType',
            'create' => 'create-projectType',
            'store' => 'insert-projectType',
            'show' => 'activate-projectType',
            'edit' => 'edit-projectType',
            'update' => 'update-projectType',
            'destroy' => 'delete-projectType'
        ]
    ]);

    Route::resource('adminHierarchy',App\Http\Controllers\MVC\Setup\AdminHierarchyController::class,
        ['names' => [
            'index' => 'adminHierarchy',
            'create' => 'create-adminHierarchy',
            'store' => 'insert-adminHierarchy',
            'show' => 'activate-adminHierarchy',
            'edit' => 'edit-adminHierarchy',
            'update' => 'update-adminHierarchy',
            'destroy' => 'delete-adminHierarchy'
        ]
    ]);

    Route::resource('overTimeCondition',App\Http\Controllers\MVC\Setup\OverTimeConditionController::class,
        ['names' => [
            'index' => 'overTimeCondition',
            'create' => 'create-overTimeCondition',
            'store' => 'insert-overTimeCondition',
            'show' => 'activate-overTimeCondition',
            'edit' => 'edit-overTimeCondition',
            'update' => 'update-overTimeCondition',
            'destroy' => 'delete-overTimeCondition'
        ]
    ]);

    Route::resource('vendor',App\Http\Controllers\MVC\Setup\VendorController::class,
        ['names' => [
            'index' => 'vendor',
            'create' => 'create-vendor',
            'store' => 'insert-vendor',
            'show' => 'activate-vendor',
            'edit' => 'edit-vendor',
            'update' => 'update-vendor',
            'destroy' => 'delete-vendor'
        ]
    ]);

    Route::resource('educationLevel',App\Http\Controllers\MVC\Setup\EducationLevelController::class,
        ['names' => [
            'index' => 'educationLevel',
            'create' => 'create-educationLevel',
            'store' => 'insert-educationLevel',
            'show' => 'activate-educationLevel',
            'edit' => 'edit-educationLevel',
            'update' => 'update-educationLevel',
            'destroy' => 'delete-educationLevel'
        ]
    ]);

    Route::resource('leaveType',App\Http\Controllers\MVC\Setup\LeaveTypeController::class,
        ['names' => [
            'index' => 'leaveType',
            'create' => 'create-leaveType',
            'store' => 'insert-leaveType',
            'show' => 'activate-leaveType',
            'edit' => 'edit-leaveType',
            'update' => 'update-leaveType',
            'destroy' => 'delete-leaveType'
        ]
    ]);

    Route::resource('stage',App\Http\Controllers\MVC\Setup\StageController::class,
        ['names' => [
            'index' => 'stage',
            'create' => 'create-stage',
            'store' => 'insert-stage',
            'show' => 'activate-stage',
            'edit' => 'edit-stage',
            'update' => 'update-stage',
            'destroy' => 'delete-stage'
        ]
    ]);

    Route::resource('activityItem',App\Http\Controllers\MVC\Setup\ActivityItemController::class,
        ['names' => [
            'index' => 'activityItem',
            'create' => 'create-activityItem',
            'store' => 'insert-activityItem',
            'show' => 'activate-activityItem',
            'edit' => 'edit-activityItem',
            'update' => 'update-activityItem',
            'destroy' => 'delete-activityItem'
        ]
    ]);

    Route::resource('paymentType',App\Http\Controllers\MVC\Setup\PaymentTypeController::class,
        ['names' => [
            'index' => 'paymentType',
            'create' => 'create-paymentType',
            'store' => 'insert-paymentType',
            'show' => 'activate-paymentType',
            'edit' => 'edit-paymentType',
            'update' => 'update-paymentType',
            'destroy' => 'delete-paymentType'
        ]
    ]);

    Route::resource('salaryScale',App\Http\Controllers\MVC\Setup\SalaryScaleController::class,
        ['names' => [
            'index' => 'salaryScale',
            'create' => 'create-salaryScale',
            'store' => 'insert-salaryScale',
            'show' => 'activate-salaryScale',
            'edit' => 'edit-salaryScale',
            'update' => 'update-salaryScale',
            'destroy' => 'delete-salaryScale'
        ]
    ]);

    Route::resource('socialServiceFund',App\Http\Controllers\MVC\Setup\SocialServiceFundController::class,
        ['names' => [
            'index' => 'socialServiceFund',
            'create' => 'create-socialServiceFund',
            'store' => 'insert-socialServiceFund',
            'show' => 'activate-socialServiceFund',
            'edit' => 'edit-socialServiceFund',
            'update' => 'update-socialServiceFund',
            'destroy' => 'delete-socialServiceFund'
        ]
    ]);

    Route::resource('healthServiceFund',App\Http\Controllers\MVC\Setup\HealthServiceFundController::class,
        ['names' => [
            'index' => 'healthServiceFund',
            'create' => 'create-healthServiceFund',
            'store' => 'insert-healthServiceFund',
            'show' => 'activate-healthServiceFund',
            'edit' => 'edit-healthServiceFund',
            'update' => 'update-healthServiceFund',
            'destroy' => 'delete-healthServiceFund'
        ]
    ]);

    Route::resource('taxDeduction',App\Http\Controllers\MVC\Setup\TaxDeductionController::class,
        ['names' => [
            'index' => 'taxDeduction',
            'create' => 'create-taxDeduction',
            'store' => 'insert-taxDeduction',
            'show' => 'activate-taxDeduction',
            'edit' => 'edit-taxDeduction',
            'update' => 'update-taxDeduction',
            'destroy' => 'delete-taxDeduction'
        ]
    ]);

    Route::resource('relation',App\Http\Controllers\MVC\Setup\RelationshipController::class,
        ['names' => [
            'index' => 'relation',
            'create' => 'create-relation',
            'store' => 'insert-relation',
            'show' => 'activate-relation',
            'edit' => 'edit-relation',
            'update' => 'update-relation',
            'destroy' => 'delete-relation'
        ]
    ]);

    Route::resource('confidential',App\Http\Controllers\MVC\Setup\ConfidentialDocumentController::class,
        ['names' => [
            'index' => 'confidential',
            'create' => 'create-confidential',
            'store' => 'insert-confidential',
            'show' => 'activate-confidential',
            'edit' => 'edit-confidential',
            'update' => 'update-confidential',
            'destroy' => 'delete-confidential'
        ]
    ]);

    Route::resource('secretariat',App\Http\Controllers\MVC\Setup\ConfidentialDocumentController::class,
        ['names' => [
            'index' => 'secretariat',
            'create' => 'create-secretariat',
            'store' => 'insert-secretariat',
            'show' => 'activate-secretariat',
            'edit' => 'edit-secretariat',
            'update' => 'update-secretariat',
            'destroy' => 'delete-secretariat'
        ]
    ]);

    Route::resource('assetType',App\Http\Controllers\MVC\Setup\AssetTypeController::class,
        ['names' => [
            'index' => 'assetType',
            'create' => 'create-assetType',
            'store' => 'insert-assetType',
            'show' => 'activate-assetType',
            'edit' => 'edit-assetType',
            'update' => 'update-assetType',
            'destroy' => 'delete-assetType'
        ]
    ]);

    Route::resource('transferType',App\Http\Controllers\MVC\Setup\TransferTypeController::class,
        ['names' => [
            'index' => 'transferType',
            'create' => 'create-transferType',
            'store' => 'insert-transferType',
            'show' => 'activate-transferType',
            'edit' => 'edit-transferType',
            'update' => 'update-transferType',
            'destroy' => 'delete-transferType'
        ]
    ]);

    Route::resource('condition',App\Http\Controllers\MVC\Setup\ConditionController::class,
        ['names' => [
            'index' => 'condition',
            'create' => 'create-condition',
            'store' => 'insert-condition',
            'show' => 'activate-condition',
            'edit' => 'edit-condition',
            'update' => 'update-condition',
            'destroy' => 'delete-condition'
        ]
    ]);

    Route::resource('depreciationType', App\Http\Controllers\MVC\Setup\DepreciationTypeController::class,
        ['names' => [
            'index' => 'depreciationType',
            'create' => 'create-depreciationType',
            'edit' => 'edit-depreciationType',
            'show' => 'activate-depreciationType',
            'store' => 'insert-depreciationType',
            'update' => 'update-depreciationType',
            'destroy' => 'delete-depreciationType'
        ]
    ]);


    Route::resource('program', App\Http\Controllers\MVC\Setup\ProgramController::class,
        ['names' => [
            'index' => 'program',
            'create' => 'create-program',
            'edit' => 'edit-program',
            'show' => 'activate-program',
            'store' => 'insert-program',
            'update' => 'update-program',
            'destroy' => 'delete-program'
        ]
    ]);

    Route::resource('advertisement', App\Http\Controllers\MVC\Setup\AdvertisementController::class,
        ['names' => [
            'index' => 'advertisement',
            'create' => 'create-advertisement',
            'edit' => 'edit-advertisement',
            'show' => 'activate-advertisement',
            'store' => 'insert-advertisement',
            'update' => 'update-advertisement',
            'destroy' => 'delete-advertisement'
        ]
    ]);

    Route::resource('training', App\Http\Controllers\MVC\Setup\TrainingController::class,
        ['names' => [
            'index' => 'training',
            'create' => 'create-training',
            'edit' => 'edit-training',
            'show' => 'activate-training',
            'store' => 'insert-training',
            'update' => 'update-training',
            'destroy' => 'delete-training'
        ]
    ]);

    Route::resource('advanceSalaryPath', App\Http\Controllers\MVC\Setup\AdvanceSalaryPathController::class,
        ['names' => [
            'index' => 'advanceSalaryPath',
            'create' => 'create-advanceSalaryPath',
            'edit' => 'edit-advanceSalaryPath',
            'show' => 'activate-advanceSalaryPath',
            'store' => 'insert-advanceSalaryPath',
            'update' => 'update-advanceSalaryPath',
            'destroy' => 'delete-advanceSalaryPath'
        ]
    ]);

    Route::resource('leavePath', App\Http\Controllers\MVC\Setup\LeavePathController::class,
        ['names' => [
            'index' => 'leavePath',
            'create' => 'create-leavePath',
            'edit' => 'edit-leavePath',
            'show' => 'activate-leavePath',
            'store' => 'insert-leavePath',
            'update' => 'update-leavePath',
            'destroy' => 'delete-leavePath'
        ]
    ]);

    //get data from ajax route
    Route::get('publishTraining/{training_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'publishTraining'])->name('publishTraining');
    Route::get('publishAdvertisement/{advertisement_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'publishAdvertisement'])->name('publishAdvertisement');
    Route::get('getProgramParent', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getProgramParent'])->name('getProgramParent');
    Route::get('getAllProgram', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getAllProgram'])->name('getAllProgram');
    Route::get('getConditions', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getConditions'])->name('getConditions');

    Route::get('getAssetTypeParent', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getAssetTypeParent'])->name('getAssetTypeParent');
    Route::get('getDepreciationType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getDepreciationType'])->name('getDepreciationType');
    Route::get('getAssetById/{asset_registration_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getAssetById'])->name('getAssetById');
    Route::get('getExternalAsset', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getExternalAsset'])->name('getExternalAsset');
    Route::get('getFundSourceProject/{fund_source_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getFundSourceProject'])->name('getFundSourceProject');
    Route::get('getAssetUploadType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getAssetUploadType'])->name('getAssetUploadType');
    Route::get('getStaffByAssetDepartment/{asset_registration_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getStaffByAssetDepartment'])->name('getStaffByAssetDepartment');
    Route::get('getRegistedAsset/{asset_type_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getRegistedAsset'])->name('getRegistedAsset');
    Route::get('getDistrict', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getDistrict'])->name('getDistrict');
    Route::get('getShehias/{location_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getShehias'])->name('getShehias');
    Route::get('getCondition/{asset_type_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getCondition'])->name('getCondition');
    Route::get('getAsset/{asset_type_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getAsset'])->name('getAsset');
    Route::get('getAssetType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getAssetType'])->name('getAssetType');
    Route::get('getOrganizationUploadType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getOrganizationUploadType'])->name('getOrganizationUploadType');
    Route::get('getRelationship', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getRelationship'])->name('getRelationship');
    Route::get('getTaxDeduction', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getTaxDeduction'])->name('getTaxDeduction');
    Route::get('getSsfData', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getSsfData'])->name('getSsfData');
    Route::get('getHsfData', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getHsfData'])->name('getHsfData');
    Route::get('getStaffDetails/{user_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getStaffDetails'])->name('getStaffDetails');
    Route::get('getBank', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getBank'])->name('getBank');
    Route::post('updateRoles', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'updateRoles'])->name('updateRoles');
    Route::get('getPermission', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'permission'])->name('getPermission');
    Route::get('getRequestPathPermission', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getRequestPathPermission'])->name('getRequestPathPermission');
    Route::get('getProjectStaff', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getProjectStaff'])->name('getProjectStaff');
    Route::get('getItems', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getItems'])->name('getItems');
    Route::post('uploadOrgLogo', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'uploadOrgLogo'])->name('uploadOrgLogo');
    Route::get('getEducationLevel', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getEducationLevel'])->name('getEducationLevel');
    Route::get('getRole', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'roles'])->name('getRole');
    Route::get('getOrganizationParent', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getOrganizationParent'])->name('getOrganizationParent');
    Route::get('getOrganization', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getOrganization'])->name('getOrganization');
    Route::get('getDepartmentFromOrganization/{organizationId}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getWorkingArea'])->name('getDepartmentFromOrganization');
    Route::get('getEmploymenttype', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getEmploymentType'])->name('getEmploymenttype');
    Route::get('getFundSourceType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getFundSourceType'])->name('getFundSourceType');
    Route::get('getrequestPathType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getrequestPaths'])->name('getrequestPathType');
    Route::get('getSalaryScale', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getSalaryScale'])->name('getSalaryScale');
    Route::get('getDepartment', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getDepartment'])->name('getDepartment');
    Route::get('getProjectType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getProjectType'])->name('getProjectType');
    Route::get('getFundSource', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getFundSource'])->name('getFundSource');
    Route::get('getVendor', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getVendor'])->name('getVendor');
    Route::get('getProjFundSource/{project_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getProjFundSource'])->name('getProjFundSource');
    Route::get('getStage', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getStage'])->name('getStage');
    Route::get('getStatusByStageId/{stage_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getStatusByStageId'])->name('getStatusByStageId');
    Route::get('ajaxRequestgetLocation', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getLocation'])->name('ajaxRequestgetLocation');
    Route::get('getLeaveType', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getLeaveType'])->name('getLeaveType');
    Route::get('getLeaveTypeCondition', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getLeaveTypeCondition'])->name('getLeaveTypeCondition');
    Route::get('getActivityItems/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getActivityItems'])->name('getActivityItems');
    Route::get('getEditActivityItems/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getEditActivityItems'])->name('getEditActivityItems');
    Route::get('getProjectMainActivity/{project_is}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getProjectMainActivity'])->name('getProjectMainActivity');
    Route::get('getOrganizationFundSource', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getOrganizationFundSource'])->name('getOrganizationFundSource');
    Route::post('assignUserFundSource', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'assignUserFundSource'])->name('assignUserFundSource');
    Route::get('getStaffPayrolls', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getStaffPayrolls'])->name('getStaffPayrolls');
    Route::get('getDepartmentStaff', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getDepartmentStaff'])->name('getDepartmentStaff');
    Route::get('getOrganizationDetails/{organization_id}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getOrganizationDetails'])->name('getOrganizationDetails');
    Route::get('getReceiverStaff', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getReceiverStaff'])->name('getReceiverStaff');

    //project route
    Route::get('projectReport', [App\Http\Controllers\MVC\Management\ProjectController::class, 'viewProjectReport'])->name('projectReport');
    Route::post('showProjectReport', [App\Http\Controllers\MVC\Management\ProjectController::class, 'showProjectReport'])->name('showProjectReport');
    Route::get('viewFilterProjectReport/{proj_type_id}/{admin_hierarchy_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'viewFilterProjectReport'])->name('viewFilterProjectReport');

    Route::get('projects', [App\Http\Controllers\MVC\Management\ProjectController::class, 'viewProjects'])->name('projects');
    Route::post('showProject', [App\Http\Controllers\MVC\Management\ProjectController::class, 'showProject'])->name('showProject');
    Route::get('viewFilterProject/{proj_type_id}/{admin_hierarchy_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'viewFilterProject'])->name('viewFilterProject');
    Route::post('assignVendorToProject', [App\Http\Controllers\MVC\Management\ProjectController::class, 'assignVendorToProject'])->name('assignVendorToProject');
    Route::post('getMainActivityReport', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getMainActivityReport'])->name('getMainActivityReport');
    Route::post('addProject', [App\Http\Controllers\MVC\Management\ProjectController::class, 'storeProject'])->name('addProject');
    Route::post('updateProject', [App\Http\Controllers\MVC\Management\ProjectController::class, 'updateProject'])->name('updateProject');
    Route::get('editProject/{project_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'editProject'])->name('editProject');
    Route::delete('deleteProject/{project_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'destroyProject'])->name('deleteProject');
    Route::get('unBlockProject/{project_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'unBlockProject'])->name('unBlockProject');
    Route::get('allProjectDetails/{project_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'allProjectDetails'])->name('allProjectDetails');
    Route::post('addFundProjectComment', [App\Http\Controllers\MVC\Management\ProjectController::class, 'addFundProjectComment'])->name('addFundProjectComment');
    Route::post('addFundProjectCommentFinal', [App\Http\Controllers\MVC\Management\ProjectController::class, 'addFundProjectCommentFinal'])->name('addFundProjectCommentFinal');

    //project activity route
    Route::post('addProjectActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'addProjectActivity'])->name('addProjectActivity');
    Route::post('addProjectSubActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'addProjectSubActivity'])->name('addProjectSubActivity');
    Route::get('getAllSubActivity/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getAllSubActivity'])->name('getAllSubActivity');
    Route::get('getApprovedSubActivity/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getApprovedSubActivity'])->name('getApprovedSubActivity');
    Route::get('getInProcessSubActivity/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getInProcessSubActivity'])->name('getInProcessSubActivity');
    Route::get('getDeniedSubActivity/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getDeniedSubActivity'])->name('getDeniedSubActivity');
    Route::get('getEditProjectSubActivity/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getEditProjectSubActivity'])->name('getEditProjectSubActivity');
    Route::post('updateProjectSubActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'updateProjectSubActivity'])->name('updateProjectSubActivity');
    Route::get('getPaymentMethod/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getPaymentMethod'])->name('getPaymentMethod');
    Route::post('storePaymentApproval', [App\Http\Controllers\MVC\Management\ProjectController::class, 'storePaymentApproval'])->name('storePaymentApproval');
    Route::get('subActivityRequestPdfView/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'subActivityRequestPdfView'])->name('subActivityRequestPdfView');
    Route::get('getStaffSubActivity/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getStaffSubActivity'])->name('getStaffSubActivity');
    Route::post('addStaffToActivitty', [App\Http\Controllers\MVC\Management\ProjectController::class, 'addStaffToActivitty'])->name('addStaffToActivitty');
    Route::post('removeStaffToActivitty', [App\Http\Controllers\MVC\Management\ProjectController::class, 'removeStaffToActivitty'])->name('removeStaffToActivitty');
    Route::get('getReallocationBudget/{proj_stage_activity_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'getReallocationBudget'])->name('getReallocationBudget');
    Route::post('reallocationBudget', [App\Http\Controllers\MVC\Management\ProjectController::class, 'reallocationBudget'])->name('reallocationBudget');
    Route::post('approvedProjectActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'approvedProjectActivity'])->name('approvedProjectActivity');
    Route::post('deniedProjectActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'deniedProjectActivity'])->name('deniedProjectActivity');
    Route::post('publishProjectSubActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'publishProjectSubActivity'])->name('publishProjectSubActivity');
    Route::post('completeProjectActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'completeProjectActivity'])->name('completeProjectActivity');
    Route::post('approvePaymentSubActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'approvePaymentSubActivity'])->name('approvePaymentSubActivity');
    Route::post('uploadQuarterProjectReport', [App\Http\Controllers\MVC\Management\ProjectController::class, 'uploadQuarterProjectReport'])->name('uploadQuarterProjectReport');
    Route::post('uploadAnnualProjectReport', [App\Http\Controllers\MVC\Management\ProjectController::class, 'uploadAnnualProjectReport'])->name('uploadAnnualProjectReport');
    Route::post('deniedMainProjectActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'deniedMainProjectActivity'])->name('deniedMainProjectActivity');
    Route::post('deleteProjectSubActivity', [App\Http\Controllers\MVC\Management\ProjectController::class, 'deleteProjectSubActivity'])->name('deleteProjectSubActivity');
    Route::get('projectFinalReportPdf/{project_id}', [App\Http\Controllers\MVC\Management\ProjectController::class, 'projectFinalReportPdf'])->name('projectFinalReportPdf');

    //Leave route
    Route::get('getLeaveTypeDetails/{leaveTypeID}', [App\Http\Controllers\MVC\Setup\AjaxController::class, 'getLeaveTypeDetails'])->name('getLeaveTypeDetails');
    Route::get('getLeaveRequest', [App\Http\Controllers\MVC\Management\LeaveController::class, 'getLeaveRequest'])->name('getLeaveRequest');
    Route::post('storeLeaveRequest', [App\Http\Controllers\MVC\Management\LeaveController::class, 'storeLeaveRequest'])->name('storeLeaveRequest');
    Route::delete('destroyLeaveRequests/{leave_request_id}', [App\Http\Controllers\MVC\Management\LeaveController::class, 'destroyLeaveRequests'])->name('destroyLeaveRequests');
    Route::post('approvedLeaveRequest', [App\Http\Controllers\MVC\Management\LeaveController::class, 'approvedLeaveRequest'])->name('approvedLeaveRequest');
    Route::post('denyLeaveRequest', [App\Http\Controllers\MVC\Management\LeaveController::class, 'denyLeaveRequest'])->name('denyLeaveRequest');

    //salary Slip route
    Route::get('payroll', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewStaffPayroll'])->name('payroll');
    Route::post('showPayroll', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'showStaffPayroll'])->name('showPayroll');
    Route::get('viewFilterPayroll/{month}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewFilterPayroll'])->name('viewFilterPayroll');
    Route::post('addPayroll', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'storeStaffPayroll'])->name('addPayroll');
    Route::delete('deleteSalarySlip/{salary_slip_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'destroySalarySlip'])->name('deleteSalarySlip');
    Route::get('salarySlipPdfView/{salary_slip_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'salarySlipPdfView'])->name('salarySlipPdfView');
    Route::get('salarySlipMore/{salary_slip_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'salarySlipMore'])->name('salarySlipMore');
    Route::get('getStaffProject/{user_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'getStaffProject'])->name('getStaffProject');
    Route::post('addNextOfKin', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'addNextOfKin'])->name('addNextOfKin');
    Route::get('getEditNextOfKin/{staff_next_of_kin_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class,'getEditNextOfKin'])->name('getEditNextOfKin');
    Route::patch('updateNextOfKin/{staff_next_of_kin_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'updateNextOfKin'])->name('updateNextOfKin');
    Route::delete('destroyNextOfKin/{staff_next_of_kin_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'destroyNextOfKin'])->name('destroyNextOfKin');
    Route::post('deleteStaffDeduction', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'deleteStaffDeduction'])->name('deleteStaffDeduction');
    Route::post('deleteStaffAllowance', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'deleteStaffAllowance'])->name('deleteStaffAllowance');
    Route::get('getEditStaffEmployment/{staff_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'getEditStaffEmployment'])->name('getEditStaffEmployment');
    Route::post('uploadSignature', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'uploadSignature'])->name('uploadSignature');
    Route::post('addStaffAllowance', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'addStaffAllowance'])->name('addStaffAllowance');
    Route::post('addStaffMoreDetail', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'addStaffMoreDetail'])->name('addStaffMoreDetail');

    Route::get('advanceSalaryRequest', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewAdvanceSalaryRequest'])->name('advanceSalaryRequest');
    Route::post('showAdvanceSalaryRequest', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'showAdvanceSalaryRequest'])->name('showAdvanceSalaryRequest');
    Route::get('getFilterAdvanceSalaryRequest/{month}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewFilterAdvanceSalaryRequest'])->name('getFilterAdvanceSalaryRequest');
    Route::post('getAdvanceSalaryPath', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'getAdvanceSalaryPath'])->name('getAdvanceSalaryPath');
    Route::post('deleteAdvanceSalaryRequest', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'deleteAdvanceSalaryRequest'])->name('deleteAdvanceSalaryRequest');
    Route::post('addAdvanceSalaryRequest', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'addAdvanceSalaryRequest'])->name('addAdvanceSalaryRequest');
    Route::post('approvedAdvanceSalaryRequest', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'approvedAdvanceSalaryRequest'])->name('approvedAdvanceSalaryRequest');
    Route::post('denyAdvanceSalaryRequest', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'denyAdvanceSalaryRequest'])->name('denyAdvanceSalaryRequest');
    Route::get('advanceSalaryRequestPdfView/{advance_salary_request_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'advanceSalaryRequestPdfView'])->name('advanceSalaryRequestPdfView');
    Route::post('downloadStaffDeductionPdf', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'downloadStaffDeductionPdf'])->name('downloadStaffDeductionPdf');

    //Asset route
    Route::get('assetBrand', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewAssetBrand'])->name('assetBrand');
    Route::post('showAssetBrand', [App\Http\Controllers\MVC\Management\AssetController::class, 'showAssetBrand'])->name('showAssetBrand');
    Route::get('viewFilterAssetBrand/{asset_type_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewFilterAssetBrand'])->name('viewFilterAssetBrand');
    Route::post('storeAssetBrand', [App\Http\Controllers\MVC\Management\AssetController::class, 'storeAssetBrand'])->name('storeAssetBrand');
    Route::delete('destroyAssetBrand/{asset_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'destroyAssetBrand'])->name('destroyAssetBrand');
    Route::delete('unBlockAssetBrand/{asset_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'unBlockAssetBrand'])->name('unBlockAssetBrand');
    Route::get('asset', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewAsset'])->name('asset');
    Route::post('showAsset', [App\Http\Controllers\MVC\Management\AssetController::class, 'showAsset'])->name('showAsset');
    Route::get('viewFilterAsset/{asset_type_id}/{admin_hierarchy_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewFilterAsset'])->name('viewFilterAsset');
    Route::get('viewAssetMore/{asset_registration_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewAssetMore'])->name('viewAssetMore');
    Route::post('storeAsset', [App\Http\Controllers\MVC\Management\AssetController::class, 'storeAsset'])->name('storeAsset');
    Route::post('updateAsset', [App\Http\Controllers\MVC\Management\AssetController::class, 'updateAsset'])->name('updateAsset');
    Route::delete('destroyAsset/{asset_registration_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'destroyAsset'])->name('destroyAsset');
    Route::delete('unBlockAsset/{asset_registration_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'unBlockAsset'])->name('unBlockAsset');
    Route::post('transferAsset', [App\Http\Controllers\MVC\Management\AssetController::class, 'transferAsset'])->name('transferAsset');
    Route::post('assignStaffAsset', [App\Http\Controllers\MVC\Management\AssetController::class, 'assignStaffAsset'])->name('assignStaffAsset');
    Route::get('editRegisteredAsset/{asset_registration_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'getRegisteredAsset'])->name('editRegisteredAsset');
    Route::post('assetMaintenance', [App\Http\Controllers\MVC\Management\AssetController::class, 'assetMaintenance'])->name('assetMaintenance');
    Route::post('uploadAssetFile', [App\Http\Controllers\MVC\Management\AssetController::class, 'uploadAssetFile'])->name('uploadAssetFile');
    Route::post('saleAsset', [App\Http\Controllers\MVC\Management\AssetController::class, 'saleAsset'])->name('saleAsset');

    //Advertisement Request Report
    Route::get('applicationRequest', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'getApplicationRequest'])->name('applicationRequest');
    Route::post('showApplicationRequest', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'showApplicationRequest'])->name('showApplicationRequest');
    Route::get('viewFilterApplicationRequest/{month}', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'viewFilterApplicationRequest'])->name('viewFilterApplicationRequest');

    Route::get('viewAdvertisementMore/{advertisement_id}', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'viewAdvertisementMore'])->name('viewAdvertisementMore');
    Route::get('allAdvertisementByUUid/{advertisement_id}', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'allAdvertisementByUUid'])->name('allAdvertisementByUUid');
    Route::get('getApplicanByAdvertisementId/{advertisement_id}', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'getApplicanByAdvertisementId'])->name('getApplicanByAdvertisementId');
    Route::post('storeExamSchedule', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'storeExamSchedule'])->name('storeExamSchedule');
    Route::get('getSelectedApplicant/{advertisement_id}', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'getSelectedApplicant'])->name('getSelectedApplicant');
    Route::post('getAppByIdAndAppAdvertId', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'getAppByIdAndAppAdvertId'])->name('getAppByIdAndAppAdvertId');
    Route::post('storeExamMark', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'storeExamMark'])->name('storeExamMark');
    Route::post('storeSelectedApplicantion', [App\Http\Controllers\MVC\Management\AdvertAppController::class, 'storeSelectedApplicantion'])->name('storeSelectedApplicantion');

    //Training Request Report
    Route::get('trainingRequest', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'getTrainingRequest'])->name('trainingRequest');
    Route::post('showTrainingRequest', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'showTrainingRequest'])->name('showTrainingRequest');
    Route::get('viewFilterTrainingRequest/{month}', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'viewFilterTrainingRequest'])->name('viewFilterTrainingRequest');
    Route::get('viewTrainingMore/{training_id}', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'viewTrainingMore'])->name('viewTrainingMore');
    Route::get('allTrainingByUUid/{training_id}', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'allTrainingByUUid'])->name('allTrainingByUUid');
    Route::get('getApplicanByTrainingId/{training_id}', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'getApplicanByTrainingId'])->name('getApplicanByTrainingId');
    Route::post('getAppByIdAndAppTrainingId', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'getAppByIdAndAppTrainingId'])->name('getAppByIdAndAppTrainingId');
    Route::post('storeSelectedTrainingApp', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'storeSelectedTrainingApp'])->name('storeSelectedTrainingApp');
    Route::get('getSelectedTrainingApplicant/{training_id}', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'getSelectedTrainingApplicant'])->name('getSelectedTrainingApplicant');
    Route::post('storeSelectTrainingApp', [App\Http\Controllers\MVC\Management\TrainingAppController::class, 'storeSelectTrainingApp'])->name('storeSelectTrainingApp');

    // Asset route
    Route::get('assetReport', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewAssetReport'])->name('assetReport');
    Route::post('showAssetReport', [App\Http\Controllers\MVC\Management\AssetController::class, 'showAssetReport'])->name('showAssetReport');
    Route::get('viewFilterAssetReport/{asset_type_id}/{report_type_id}/{startDate}/{endDate}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewFilterAssetReport'])->name('viewFilterAssetReport');
    Route::get('viewFilterAssetRentalReport/{asset_type_id}/{report_type_id}/{startDate}/{endDate}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewFilterAssetRentalReport'])->name('viewFilterAssetRentalReport');
    Route::get('viewFilterAssetTransferReport/{asset_type_id}/{report_type_id}/{startDate}/{endDate}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewFilterAssetTransferReport'])->name('viewFilterAssetTransferReport');
    Route::get('viewFilterAssetExpireReport/{asset_type_id}/{report_type_id}/{startDate}/{endDate}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewFilterAssetExpireReport'])->name('viewFilterAssetExpireReport');
    Route::get('viewFilterAssetMaintenanceReport/{asset_type_id}/{report_type_id}/{startDate}/{endDate}', [App\Http\Controllers\MVC\Management\AssetController::class, 'viewFilterAssetMaintenanceReport'])->name('viewFilterAssetMaintenanceReport');

    // Export excel Asset Report
    Route::get('rentedAssetExport/{asset_type_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'rentedAssetExport'])->name('rentedAssetExport');
    Route::get('maintenanceAssetExport/{asset_type_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'maintenanceAssetExport'])->name('maintenanceAssetExport');
    Route::get('registedAssetExport/{asset_type_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'registedAssetExport'])->name('registedAssetExport');
    Route::get('warantExpireAssetExport/{asset_type_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'warantExpireAssetExport'])->name('warantExpireAssetExport');
    Route::get('transferedAssetExport/{asset_type_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'transferedAssetExport'])->name('transferedAssetExport');
    Route::get('downloadAssertPdf/{asset_type_id}', [App\Http\Controllers\MVC\Management\AssetController::class, 'downloadAssertPdf'])->name('downloadAssertPdf');

    //HR Report Route
    Route::get('hrReport', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewHrReport'])->name('hrReport');
    Route::post('showHrReport', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'showHrReport'])->name('showHrReport');
    Route::get('viewFilterHrReport/{startDate}/{endDate}/{admin_hierarchy_id}/{reportType}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewFilterHrReport'])->name('viewFilterHrReport');
    Route::get('viewFilterAdvanceSalary/{startDate}/{endDate}/{admin_hierarchy_id}/{reportType}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewFilterAdvanceSalary'])->name('viewFilterAdvanceSalary');
    Route::get('viewFilterLeave/{startDate}/{endDate}/{admin_hierarchy_id}/{reportType}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewFilterLeave'])->name('viewFilterLeave');
    Route::get('viewFilterOverhead/{startDate}/{endDate}/{admin_hierarchy_id}/{reportType}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'viewFilterOverhead'])->name('viewFilterOverhead');

    Route::get('allPayrollReportPDF/{startDate}/{endDate}/{admin_hierarchy_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'allPayrollReportPDF'])->name('allPayrollReportPDF');
    Route::get('allAdvanceSalaryReportPDF/{startDate}/{endDate}/{admin_hierarchy_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'allAdvanceSalaryReportPDF'])->name('allAdvanceSalaryReportPDF');
    Route::get('allLeaveReportPDF/{startDate}/{endDate}/{admin_hierarchy_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'allLeaveReportPDF'])->name('allLeaveReportPDF');
    Route::get('allOverheadReportPDF/{startDate}/{endDate}/{admin_hierarchy_id}', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'allOverheadReportPDF'])->name('allOverheadReportPDF');

    Route::post('downloadIndividualReport', [App\Http\Controllers\MVC\Management\SalarySlipController::class, 'downloadIndividualReportPDF'])->name('downloadIndividualReport');


});

