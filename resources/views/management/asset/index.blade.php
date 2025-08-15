@extends('layouts.admin')
    @section('datatable-css')
        <!-- third party css -->
        <link href="{{asset('assets/adminAssets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- third party css end -->
        
        <!-- Plugins css -->
        
        <link href="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.css')}}" rel="stylesheet" type="text/css" />
    @endsection
   @section('content')
        <!-- Start Content-->
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Asset</a></li>
                                <li class="breadcrumb-item active">Registed Asset</li>
                            </ol>
                        </div>
                        <h4 class="page-title" style="color: #005cbf;">Registed Asset</h4>

                    </div>
                </div>
                @if(session()->has('error'))
                    <div class="col-12" >
                        <div class="alert alert-light alert-dismissible bg-light text-dark  fade show" role="alert" style=" border-left: 3px solid red;">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <strong style="color:red;">Error </strong> {{session()->get('error')}}
                        </div>
                    </div>
                @else
                    <div class="col-12" >
                        <div class="alert alert-light alert-dismissible bg-light text-dark  fade show" role="alert" style=" border-left: 3px solid green;">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <strong>Asset :</strong> Asset Management.
                        </div>
                        <form role="form" enctype="multipart/form-data" method="POST" action="{{route('showAsset')}}">
                            @csrf
                            @method('post')
                            <div class="card p-2"  style="">
                                <div class="row m-2">
                                    <div class="col-sm-5">
                                        <select  placeholder="Select Asset Type" name="asset_type_id" class="form-control select2" data-toggle="select2" data-width="100%" id="projTypeId">
                                            <option value="" selected disabled >Select Asset Type</option>
                                            @foreach($assetTypes as $assetType)
                                            <option value="{{$assetType->uuid}}">{{$assetType->type_name}}</option>
                                            @endforeach
                                        </select>
                                        <div class="error" id="projTypeIdErr" style="color:red;"></div>
                                    </div>
                                    <div class="col-sm-5">
                                        <select  placeholder="Select Department" name="admin_hierarchy_id" class="form-control select2" data-toggle="select2" data-width="100%" id="adminHierarchyId">
                                            <option value="" selected disabled >Select Department</option>
                                            @foreach($adminHierarchies as $adminHierarchy)
                                            <option value="{{$adminHierarchy->uuid}}">{{$adminHierarchy->admin_hierarchy_name}}</option>
                                            @endforeach
                                        </select>
                                        <div class="error" id="adminHierarchyIdErr" style="color:red;"></div>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="submit" class="btn btn-md btn-blue waves-effect waves-light float-end" id="searchValidateSubmite" >
                                            <i class="fa fa-search"></i> Search Asset
                                        </button>
                                    </div>
                                </div>    
                            </div>
                        </form>
                    </div>
                @endif
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-2">
                                    <h3 class="header-title mb-4">Manage Asset</h3>
                                </div>
                                @if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
                                    <div class="col-sm-10">
                                        <div class="text-sm-end mt-2 mt-sm-0">
                                            <!-- <a href="{{asset('uploads/template/asset_registration.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Registration Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-asset-modal">
                                                <i class='fa fa-upload'></i> Upload Registration Record
                                            </button>
                                            &nbsp;&nbsp; -->
                                            <button type="button" id="addAsset" class="btn btn-md btn-blue waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#asset-modal">
                                                <i class="mdi mdi-plus-circle"></i> Register Asset
                                            </button>
                                            &nbsp;&nbsp;
                                            <a href="{{asset('uploads/template/asset_transfer.xlsx')}}" class="text-muted fw-bold">
                                                <i class='fa fa-download'></i> Transfer Template
                                            </a>
                                            &nbsp;&nbsp;
                                            <button type="button" class="btn btn-md btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#upload-transfer-asset-modal">
                                                <i class='fa fa-upload'></i> Upload Transfer Record
                                            </button>
                                            &nbsp;&nbsp;
                                            <button type="button" id="addTransferAsset" class="btn btn-md btn-blue waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#asset-transfer-modal">
                                                <i class="mdi mdi-plus-circle"></i> Transfer Asset
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if($search == 0)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Asset Name</th>
                                            <th>Model No</th>
                                            <th>Asset Type</th>
                                            <th>Serial No</th>
                                            <th>Registration No</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($assets as $asset)
                                                @if($check == $asset->asset_registration_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$asset->asset_name}}</td>
                                                        <td>{{$asset->model_number}}</td>
                                                        <td>{{$asset->type_name}}</td>
                                                        <td>{{$asset->serial_number}}</td>
                                                        <td>{{$asset->registration_number}}</td>
                                                        <td>{{$asset->first_name}}&nbsp;&nbsp;{{$asset->last_name}}</td>
                                                        <td>
                                                            @if($asset->deleted_at == null)
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Active
                                                            @else
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Not Active
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Asset')
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewAssetDetailFunction('{{$asset->asset_registration_id}}')" data-bs-toggle="modal" data-bs-target="#view-asset-more-modal" title="View More">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @endif
                                                            @if($asset->deleted_at == null)
                                                                @can('Update Asset')
                                                                    <button type="button" class="btn btn-primary waves-effect waves-light" onclick="changeAssetConditionFunction('{{$asset->asset_registration_id}}')" data-bs-toggle="modal" data-bs-target="#edit-asset-modal" title="Change Asset Condition">
                                                                        <i class="mdi mdi-pencil"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#add-asset-file-modal" id="addAssetFile" title="Add Asset Document">
                                                                        <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp; 
                                                                @endcan
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetBlockFunction('{{$asset->asset_registration_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Asset"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                                @can('Assign Staff Asset')
                                                                    <button type="button" id="assignAssetToStaff" class="btn btn-md btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#assign-asset-staff-modal" value="{{$asset->asset_registration_id}}" title="Assign Staffr">
                                                                        <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                                @can('Update Asset')
                                                                    <button type="button" id="addMaintenanceAsset" class="btn btn-md btn-info waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#maintenance-asset-modal" value="{{$asset->asset_registration_id}}" title="Maintenance Asset">
                                                                        <i class="mdi mdi-tools"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetUnBlockFunction('{{$asset->asset_registration_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Asset"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                                @endcan
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $asset->asset_registration_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @elseif($search == 1)
                                <div class="table-responsive">
                                    <table class="table table-hover m-0 table-centered dt-responsive nowrap w-100" id="tickets-table">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Asset Name</th>
                                            <th>Model No</th>
                                            <th>Asset Type</th>
                                            <th>Serial No</th>
                                            <th>Registration No</th>
                                            <th>Created By</th>
                                            <th>Status</th>
                                            <th class="hidden-sm">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i =1; $check = null;?>
                                            @foreach($assets as $asset)
                                                @if($check == $asset->asset_registration_id)

                                                @else
                                                    <tr>
                                                        <td>{{$i}}</td>
                                                        <td>{{$asset->asset_name}}</td>
                                                        <td>{{$asset->model_number}}</td>
                                                        <td>{{$asset->type_name}}</td>
                                                        <td>{{$asset->serial_number}}</td>
                                                        <td>{{$asset->registration_number}}</td>
                                                        <td>{{$asset->first_name}}&nbsp;&nbsp;{{$asset->last_name}}</td>
                                                        <td>
                                                            @if($asset->deleted_at == null)
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Active
                                                            @else
                                                                <!-- <div class="progress mb-0">
                                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div> -->
                                                                Not Active
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!auth()->user()->hasRole('ROLE ADMIN'))
                                                                @can('View Asset')
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="viewAssetDetailFunction('{{$asset->asset_registration_id}}')" data-bs-toggle="modal" data-bs-target="#view-asset-more-modal" title="View More">
                                                                        <i class="mdi mdi-eye"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @endif
                                                            @if($asset->deleted_at == null)
                                                                @can('Update Asset')
                                                                    <button type="button" class="btn btn-primary waves-effect waves-light" onclick="changeAssetConditionFunction('{{$asset->asset_registration_id}}')" data-bs-toggle="modal" data-bs-target="#edit-asset-modal" title="Change Asset Condition">
                                                                        <i class="mdi mdi-pencil"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                
                                                                    <button type="button" class="btn btn-info waves-effect waves-light" data-bs-toggle="modal" value="{{$asset->asset_registration_id}}" data-bs-target="#add-asset-file-modal" id="addAssetFile" title="Add Asset Document">
                                                                        <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp; 
                                                            @endcan
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetBlockFunction('{{$asset->asset_registration_id}}')" id='maritalID' class="btn btn-danger waves-effect waves-light" title="Block Asset"><i class="fa fa-trash" aria-hidden="true"></i></button>&nbsp;&nbsp;
                                                                @endcan
                                                                @can('Assign Staff Asset')
                                                                    <button type="button" id="assignAssetToStaff" class="btn btn-md btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#assign-asset-staff-modal" value="{{$asset->asset_registration_id}}" title="Assign Staff">
                                                                        <i class="mdi mdi-plus-circle"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan

                                                                @can('Update Asset')
                                                                    <button type="button" id="addMaintenanceAsset" class="btn btn-md btn-info waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#maintenance-asset-modal" value="{{$asset->asset_registration_id}}" title="Maintenance Asset">
                                                                        <i class="mdi mdi-tools"></i>
                                                                    </button>&nbsp;&nbsp;
                                                                @endcan
                                                            @else
                                                                @can('Delete Asset')
                                                                    <button type="button" onclick="assetUnBlockFunction('{{$asset->asset_registration_id}}')" id='maritalID' class="btn btn-success waves-effect waves-light" title="UnBlock Asset"><i class="fa fa-toggle-on" aria-hidden="true"></i></button>
                                                                @endcan
                                                            @endif
                                                            
                                                        </td>
                                                    </tr>
                                                @endif
                                                
                                                <?php $i = $i+1; $check = $asset->asset_registration_id;?>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="upload-asset-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Asset</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="uploadAssetForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="upload_excel" class="form-label">Upload Asset<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_excel" class="form-control" id="uploadAsset" >
                                <div class="error" id="uploadAssetErr" style="color:red;"></div> 
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadAssetSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="upload-transfer-asset-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-13%;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Upload Transfer Asset</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="uploadTransferAssetForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class="mb-3">
                                <label for="upload_transfer_excel" class="form-label">Upload Transfer Asset<strong style="color:red;">*</strong></label>
                                <input type="file" name="upload_transfer_excel" class="form-control" id="uploadTransferAsset" >
                                <div class="error" id="uploadTransferAssetErr" style="color:red;"></div> 
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadTransferAssetSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

         <div class="modal fade" id="asset-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Register Asset</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <div class='row'>
                            <div class='col-12' style="color:#005cbf;font-size: 15px">
                                <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                <strong id="errorMsg"> <strong>
                            </div>
                        </div>
                        <hr>
                        <form role="form" id="assetForm" enctype="multipart/form-data" method="POST" id="myform" action="">
                            <div class='row'>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="selectAssetType" class="form-label">Select Asset Type <strong style="color:red;">*</strong></label>
                                        <select name="selectAssetType" id="selectAssetType" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectAssetTypeErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="selectAssetBrand" class="form-label">Select Asset Brand <strong style="color:red;">*</strong></label>
                                        <select name="selectAssetBrand" id="selectAssetBrand" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectAssetBrandErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="serialNumber" class="form-label">Serial Number / Activation Number <strong style="color:red;">*</strong></label>
                                        <input type="text" name="serialNumber" class="form-control" id="serialNumber"  placeholder="Enter Serial Number">
                                        <div class="error" id="serialNumberErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3' id="assetImageInput">
                                    <div class="mb-3">
                                        <label for="assetImage" class="form-label">Asset Image <strong style="color:red;">*</strong></label>
                                        <input type="file" name="assetImage" class="form-control" id="assetImage"  placeholder="Enter Asset Image">
                                        <div class="error" id="assetImageErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3' style="display:none;" id="assetFileInput">
                                    <div class="mb-3">
                                        <label for="assetFileDocument" class="form-label">Asset File <strong style="color:red;">*</strong></label>
                                        <input type="file" name="assetFileDocument" class="form-control" id="assetFileDocument"  placeholder="Enter Asset File">
                                        <div class="error" id="assetFileDocumentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="hiddenSoftwareAsset" style="display:none;">
                                <div class='row'>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="folderName" class="form-label">File / Folder Name <strong style="color:red;">*</strong></label>
                                                <input type="text" name="folderName" class="form-control" id="folderName"  placeholder="Enter File or Folder Name">
                                            <div class="error" id="folderNameErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="accessType" class="form-label">Select Access Type <strong style="color:red;">*</strong></label>
                                            <select name="accessType" id="accessType" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Access Type</option>
                                                 <option value="BASIC">Basic</option>
                                                <option value="CONFIDENTIAL">Confidential</option>
                                            </select>
                                            <div class="error" id="accessTypeErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="accessRoles" class="form-label">Select Access Roles <strong style="color:red;">*</strong></label>
                                            <select id="accessRoles" class="form-control select2 select2-multiple" data-toggle="select2" data-width="100%" multiple="multiple" data-placeholder="Choose ..." name="accessRole[]">
                                            
                                                <option value="VIEW_ROLE">View</option>
                                                <option value="DOWNLOAD_ROLE">Download</option>
                                                <option value="DELETE_ROLE">Delete</option>
                                            </select>
                                            <div class="error" id="accessRolesErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="ownershipType" class="form-label">Select Ownership Type <strong style="color:red;">*</strong></label>
                                            <select name="ownershipType" id="ownershipType" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Ownership Type</option>
                                                <option value="INDIVIDUAL">Individual</option>
                                                 <option value="PARTNERSHIP">Partnership</option>
                                                <option value="ORGANIZATION">Organization</option>
                                            </select>
                                            <div class="error" id="ownershipTypeErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="purchaseDate" class="form-label">Purchase / Renting Date <strong style="color:red;">*</strong></label>
                                            <input type="date" name="purchaseDate" class="form-control" id="purchaseDate"  placeholder="Select Purchase Date" max="<?php echo date('Y-m-d'); ?>">
                                        <div class="error" id="purchaseDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="purchaseCost" class="form-label">Purchase / Renting Cost <strong style="color:red;">*</strong></label>
                                        <input type="number" name="purchaseCost" step="any" class="form-control" id="purchaseCost"  placeholder="Enter Purchase / Renting Cost">
                                        <div class="error" id="purchaseCostErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="siUnit" class="form-label">Select SI-Unit <strong style="color:red;">*</strong></label>
                                        <select name="siUnit" id="siUnit" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <option value="" selected disabled >Select Unit</option>
                                            <option value="TZS">TZS</option>
                                            <option value="USD">USD</option>
                                        </select>
                                        <div class="error" id="siUnitErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="receivedDate" class="form-label">Received Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="receivedDate" class="form-control" id="receivedDate"  placeholder="Enter Receive Date"   min="<?php echo date('Y-m-d', strtotime('-5 days')); ?>"
                                        max="<?php echo date('Y-m-d'); ?>">
                                        <div class="error" id="receivedDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="warrantEndDate" class="form-label">Warrant / Renting End Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="warrantEndDate" class="form-control" id="warrantEndDate"  placeholder="Enter Warrant End Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="warrantEndDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="returnDate" class="form-label">Returned Date <strong style="color:red;"> </strong></label>
                                        <input type="date" name="returnDate" class="form-control" id="returnDate"  placeholder="Enter Receive Date"   min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="returnDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="warrantDocument" class="form-label">Warrant / Renting Document <strong style="color:red;">*</strong></label>
                                        <input type="file" name="warrantDocument" class="form-control" id="warrantDocument"  placeholder="Enter Warrant Document">
                                        <div class="error" id="warrantDocumentErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="carriedOverOffice" class="form-label">Office To Carried Over <strong style="color:red;"> </strong></label>
                                        <input type="text" name="carriedOverOffice" class="form-control" id="carriedOverOffice"  placeholder="Office To Carried Over ">
                                        <div class="error" id="carriedOverOfficeErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="hiddenCapacityForm" style="display:none;">
                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="ramCapacity" class="form-label">RAM Capacity <strong style="color:red;">*</strong></label>
                                                <input type="text" name="ramCapacity" class="form-control" id="ramCapacity"  placeholder="Enter RAM Capacity">
                                            <div class="error" id="ramCapacityErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="diskCapacity" class="form-label">Hard Disk Capacity <strong style="color:red;">*</strong></label>
                                            <input type="text" name="diskCapacity" step="any" class="form-control" id="diskCapacity"  placeholder="Enter Hard Disk Capacity">
                                            <div class="error" id="diskCapacityErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="cpuCapacity" class="form-label">Processor Capacity <strong style="color:red;">*</strong></label>
                                            <input type="text" name="cpuCapacity" step="any" class="form-control" id="cpuCapacity"  placeholder="Enter Processor Capacity">
                                            <div class="error" id="cpuCapacityErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="selectDepreciationTypeId" class="form-label">Select Depreciation Method <strong style="color:red;">*</strong></label>
                                        <select name="selectDepreciationTypeId" id="selectDepreciationTypeId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectDepreciationTypeIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="salvageValue" class="form-label">Salvage Value <strong style="color:red;"> </strong></label>
                                        <input type="number" step="any" name="salvageValue" class="form-control" id="salvageValue"  placeholder="Enter Salvage Value">
                                        <div class="error" id="salvageValueErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="usefulLife" class="form-label">Useful Life <strong style="color:red;">*</strong></label>
                                        <input type="number" name="usefulLife" class="form-control" id="usefulLife"  placeholder="Enter Useful Life">
                                        <div class="error" id="usefulLifeErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="selectFundSourceId" class="form-label">Select Fund Source <strong style="color:red;">*</strong></label>
                                        <select name="selectFundSourceId" id="selectFundSourceId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectFundSourceIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="selectProjectId" class="form-label">Select Project <strong style="color:red;">*</strong></label>
                                        <select name="selectProjectId" id="selectProjectId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectProjectIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="selectVendorId" class="form-label">Select Supplier <strong style="color:red;">*</strong></label>
                                        <select name="selectVendorId" id="selectVendorId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectVendorIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectConditionId" class="form-label">Select Condition <strong style="color:red;">*</strong></label>
                                        <select name="selectConditionId" id="selectConditionId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectConditionIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="selectAdminHierarchyId" class="form-label">Select Department <strong style="color:red;">*</strong></label>
                                        <select name="selectAdminHierarchyId" id="selectAdminHierarchyId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="selectAdminHierarchyIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="isExternalDevice">Is External Device Asset <strong style="color:red;">*</strong></label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="isExternalDevice" id="yesItIs" value="Yes" class="form-check-input">
                                            <label class="form-check-label" for="yesItIs">Yes, It is</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="isExternalDevice" id="noIsNot" value="No" class="form-check-input">
                                            <label class="form-check-label" for="noIsNot">No, Is Not</label>
                                           
                                        </div>
                                    </div>
                                    <div class="error" id="isExternalDeviceErr" style="color:red;"></div>
                                </div>
                            </div>

                            <div class="mb-3"  id="hiddenExternalDeviceRadio" style="display:none;">
                                <label class="form-label" for="externalDevice">Has External Device <strong style="color:red;">*</strong></label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="externalDevice" id="yesItHas" value="Yes" class="form-check-input">
                                            <label class="form-check-label" for="yesItHas">Yes, It Has</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="externalDevice" id="noHasNot" value="No" class="form-check-input">
                                            <label class="form-check-label" for="noHasNot">No, Has Not</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="error" id="externalDeviceErr" style="color:red;"></div>
                            </div>

                            <div id="bindExternalAssertDevice" style="display:none;">

                            </div> 

                            <div class="mb-3">
                                <label class="form-label" for="capitalDevice">Is Capital or non-capital Asset <strong style="color:red;">*</strong></label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="capitalDevice" id="yesCapital" value="Yes" class="form-check-input">
                                            <label class="form-check-label" for="yesCapital">Yes, It is</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="capitalDevice" id="noCapital" value="No" class="form-check-input">
                                            <label class="form-check-label" for="noCapital">No, Is Not</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="error" id="capitalDeviceErr" style="color:red;"></div>
                            </div>

                            <div class="mb-3" id="rentalDeviceRadio" style="display:none;">
                                <label class="form-label" for="rentalDeviceRadio">Is Rental or Office Use Asset <strong style="color:red;">*</strong></label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="rentalDeviceRadio" id="yesRental" value="Yes" class="form-check-input">
                                            <label class="form-check-label" for="yesRental">Yes, It is</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="radio" name="rentalDeviceRadio" id="noRental" value="No" class="form-check-input">
                                            <label class="form-check-label" for="noRental">No, Is Not</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="error" id="rentalDeviceRadioErr" style="color:red;"></div>
                            </div>

                            <div id="hiddenRentalForm" style="display:none;">

                                <div class='row'>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalFirstName" class="form-label">First Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="rentalFirstName" class="form-control" id="rentalFirstName"  placeholder="Enter First name">
                                            <div class="error" id="rentalFirstErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalMiddleName" class="form-label">Middle Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="rentalMiddleName" class="form-control" id="rentalMiddleName"  placeholder="Enter Middle name">
                                            <div class="error" id="rentalMiddleErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalLastName" class="form-label">Last Name <strong style="color:red;">*</strong></label>
                                            <input type="text" name="rentalLastName" class="form-control" id="rentalLastName"  placeholder="Enter Last name">
                                            <div class="error" id="rentalLastErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalGender" class="form-label">Gender <strong style="color:red;">*</strong></label>
                                            <select name="rentalGender" id="rentalGender" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                            <div class="error" id="rentalGenderErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class='row'>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalAddress" class="form-label">Address <strong style="color:red;">*</strong></label>
                                            <input type="text" name="rentalAddress" class="form-control" id="rentalAddress"  placeholder="Enter Address">
                                            <div class="error" id="rentalAddressErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalPhoneNo" class="form-label">Phone No <strong style="color:red;">*</strong></label>
                                            <input type="text" name="rentalPhoneNo" class="form-control" id="rentalPhoneNo"  placeholder="Enter Phone No">
                                            <div class="error" id="rentalPhoneNoErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalEmail" class="form-label">Email <strong style="color:red;">*</strong></label>
                                            <input type="text" name="rentalEmail" class="form-control" id="rentalEmail"  placeholder="Enter Address">
                                            <div class="error" id="rentalEmailErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-3'>
                                        <div class="mb-3">
                                            <label for="rentalIdentity" class="form-label">Identification ID <strong style="color:red;">*</strong></label>
                                            <input type="file" name="rentalIdentity" class="form-control" id="rentalIdentity"  placeholder="Enter Renter Identity">
                                            <div class="error" id="rentalIdentityErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="rentalPeriod" class="form-label">Select Rental Period <strong style="color:red;">*</strong></label>
                                            <select name="rentalPeriod" id="rentalPeriod" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Select Leasing Period </option>
                                                <option value="DY0001">Daily</option>
                                                <option value="WK0002">Weekly</option>
                                                <option value="MN0003">Monthly</option>
                                                <option value="YR0003">Yearly</option>
                                            </select>
                                            <div class="error" id="rentalPeriodErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="rentalAmount" class="form-label">Rental Amount <strong style="color:red;">*</strong></label>
                                            <input type="number" step="any" name="rentalAmount" step="any" class="form-control" id="rentalAmount"  placeholder="Enter Rental Amount">
                                            <div class="error" id="rentalAmountErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                       <div class="mb-3">
                                            <label for="rentalSiUnit" class="form-label">Select SI-Unit <strong style="color:red;">*</strong></label>
                                            <select name="rentalSiUnit" id="rentalSiUnit" class="form-control select2" data-toggle="select2" data-width="100%">
                                                <option value="" selected disabled >Select Unit</option>
                                                <option value="TZS">TZS</option>
                                                <option value="USD">USD</option>
                                            </select>
                                            <div class="error" id="rentalSiUnitErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class='row'>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="rentalStartDate" class="form-label">Rent Start Date <strong style="color:red;">*</strong></label>
                                            <input type="date" name="rentalStartDate" step="any" class="form-control" id="rentalStartDate"  placeholder="Enter Rent Start Date">
                                            <div class="error" id="rentalStartDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="rentalEndDate" class="form-label">Rent End Date <strong style="color:red;">*</strong></label>
                                            <input type="date" name="rentalEndDate" step="any" class="form-control" id="rentalEndDate"  placeholder="Enter Rent End Date">
                                            <div class="error" id="rentalEndDateErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                    <div class='col-4'>
                                        <div class="mb-3">
                                            <label for="rentalFile" class="form-label">Rent Document <strong style="color:red;">*</strong></label>
                                            <input type="file" name="rentalFile" class="form-control" id="rentalFile"  placeholder="Enter Rent Fle">
                                            <div class="error" id="rentalFileErr" style="color:red;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="assetDescription" class="form-label">Asset Description <strong style="color:red;">*</strong></label>
                                        <textarea name="assetDescription" id="assetDescription" class="form-control" rows="8"></textarea>                                              

                                        <div class="error" id="assetDescriptionErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="assetSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="asset-transfer-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:8%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Transfer Asset</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body">
                        <form role="form" id="transferAssetForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div>
                            <hr>
                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="transferAdminHierarchyId" class="form-label">Select Department <strong style="color:red;">*</strong></label>
                                        <select name="transferAdminHierarchyId" id="transferAdminHierarchyId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="transferAdminHierarchyIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="transferAssetType" class="form-label">Select Asset <strong style="color:red;">*</strong></label>
                                        <select name="transferAssetType" id="transferAssetType" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="transferAssetTypeErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="transferDate" class="form-label">Transfer Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="transferDate" class="form-control" id="transferDate"  placeholder="Enter Transfer Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="transferDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="requestComment" class="form-label">Transfer Reason <strong style="color:red;">*</strong></label>
                                        <textarea name="requestComment" id="requestComment" class="form-control" rows="6"></textarea>                                              

                                        <div class="error" id="requestCommentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="bindAssertForTransfer">

                            </div> 

                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="transferAssetSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div> 
                        </form>      
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="assign-asset-staff-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:8%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Assign Asset To Staff</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body">
                        <form role="form" id="assignStaffAssetForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div>
                            <hr>
                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <input type="hidden" name="assetRegistrationId" class="form-control" id="assetRegistrationId" readonly>
                                        <label for="assetName" class="form-label">Asset Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="assetName" class="form-control" id="assetName"  placeholder="Enter Asset Name" readonly>
                                        <div class="error" id="assetNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="modelNumber" class="form-label">Model Number <strong style="color:red;">*</strong></label>
                                        <input type="text" name="modelNumber" class="form-control" id="modelNumber"  placeholder="Enter Model Number" readonly>
                                        <div class="error" id="modelNumberErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="registrationNo" class="form-label">Asset Registration Number <strong style="color:red;">*</strong></label>
                                        <input type="text" name="registrationNo" class="form-control" id="registrationNo"  placeholder="Enter Asset Registration Number" readonly>
                                        <div class="error" id="registrationNoErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="bindAssignAssetToStaff">

                            </div> 
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="assignStaffAssetSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div> 
                        </form>      
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="edit-asset-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0%;">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Edit Registered Asset</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body" id="bindEditRegisteredAsset">

                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="maintenance-asset-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:8%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Asset Maintenance</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body">
                        <form role="form" id="assetMaintenanceForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-12' style="color:#005cbf;font-size: 15px">
                                    <strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>
                                    <strong id="errorMsg"> <strong>
                                </div>
                            </div>
                            <hr>
                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <input type="hidden" name="maintAssetRegistrationId" class="form-control" id="maintAssetRegistrationId" readonly>
                                        <input type="hidden" name="maintAssetTypeId" class="form-control" id="maintAssetTypeId" readonly>
                                        <label for="maintAssetName" class="form-label">Asset Name <strong style="color:red;">*</strong></label>
                                        <input type="text" name="maintAssetName" class="form-control" id="maintAssetName"  placeholder="Enter Asset Name" readonly>
                                        <div class="error" id="maintAssetNameErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <!-- <div class='col-3'>
                                    <div class="mb-3">
                                        <label for="maintModelNumber" class="form-label">Model Number <strong style="color:red;">*</strong></label>
                                        <input type="text" name="maintModelNumber" class="form-control" id="maintModelNumber"  placeholder="Enter Model Number" readonly>
                                        <div class="error" id="maintModelNumberErr" style="color:red;"></div>
                                    </div>
                                </div> -->
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="maintRegistrationNo" class="form-label">Asset Registration Number <strong style="color:red;">*</strong></label>
                                        <input type="text" name="maintRegistrationNo" class="form-control" id="maintRegistrationNo"  placeholder="Enter Asset Registration Number" readonly>
                                        <div class="error" id="maintRegistrationNoErr" style="color:red;"></div>
                                    </div>
                                </div>

                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="maintClass" class="form-label">Maintenance Classification <strong style="color:red;">*</strong></label>
                                        <select name="maintClass" id="maintClass" class="form-control select2" data-toggle="select2" data-width="100%">
                                            <option value="" selected disabled >Maintenance Classification</option>
                                            <option value="RM0001">Routine Maintenance</option>
                                            <option value="LC0001">Legal Compliance</option>
                                        </select>
                                        <div class="error" id="maintClassErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="maintenancesDate" class="form-label">Maintenance Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="maintenancesDate" class="form-control" id="maintenancesDate"  placeholder="Enter Maintenance Date" min="<?php echo date('Y-m-d', strtotime('-5 days')); ?>"
                                        max="<?php echo date('Y-m-d'); ?>">
                                        <div class="error" id="maintenancesDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="nextMaintDate" class="form-label">Next Maintenance Date <strong style="color:red;">*</strong></label>
                                        <input type="date" name="nextMaintDate" class="form-control" id="nextMaintDate"  placeholder="Enter Next Maintenance Date" min="<?php echo date('Y-m-d', strtotime('-1 days')); ?>">
                                        <div class="error" id="nextMaintDateErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="maintConditionId" class="form-label">Select Condition <strong style="color:red;">*</strong></label>
                                        <select name="maintConditionId" id="maintConditionId" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="maintConditionIdErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class='row'>
                               
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="replaceableDevice" class="form-label">Replaceable Device/Document <strong style="color:red;"></strong></label>
                                        <input type="text" name="replaceableDevice" class="form-control" id="replaceableDevice"  placeholder="Enter Replaceable Device">
                                        <div class="error" id="replaceableDeviceErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="maintenancesCost" class="form-label">Maintenance Cost <strong style="color:red;">*</strong></label>
                                        <input type="number" step="any" name="maintenancesCost" class="form-control" id="maintenancesCost"  placeholder="Enter Maintenance Cost">
                                        <div class="error" id="maintenancesCostErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-4'>
                                    <div class="mb-3">
                                        <label for="maintenanceFile" class="form-label">Maintenance Document<strong style="color:red;"> </strong></label>
                                            <input type="file" name="maintenanceFile" class="form-control" id="maintenanceFile"  placeholder="Upload Maintenance File ">
                                        <div class="error" id="maintenanceFileErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>

                            <div id="maintenanceCapacity" >
                               
                            </div>
                            <div class='row'>
                                <div class='col-12'>
                                    <div class="mb-3">
                                        <label for="maintComment" class="form-label">Maintenance Description <strong style="color:red;">*</strong></label>
                                        <textarea name="maintComment" id="maintComment" class="form-control" rows="4"></textarea>                                              

                                        <div class="error" id="maintCommentErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
 
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-secondary btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="assetMaintenanceSubmit" type="submit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div> 
                        </form>      
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="view-asset-more-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:0;">
            <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 78vw !important; width: 78vw !important; margin-right:5%;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">All Asset Details</h4>
                        <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> -->
                    </div>
                    <div class="modal-body" id="bindAssetMoreDetails">
                                 
                    </div>
                </div>
            </div>
        </div> 

        <div class="modal fade" id="add-asset-file-modal" tabindex="-1" role="dialog" aria-hidden="true" style="margin-top:-4%;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h4 class="modal-title" id="myCenterModalLabel">Asset Document</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                    </div>
                    <div class="modal-body">
                        <form role="form" id="addAssetFileForm"  enctype="multipart/form-data" method="POST" action="">
                            <div class='row'>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <input type="hidden" name="assetFileRegistrationId" class="form-control" id="assetFileRegistrationId" readonly>
                                        <label for="assetUploadType" class="form-label">Upload Type <strong style="color:red;">*</strong></label>
                                        <select name="assetUploadType" id="assetUploadType" class="form-control select2" data-toggle="select2" data-width="100%">

                                        </select>
                                        <div class="error" id="assetUploadTypeErr" style="color:red;"></div>
                                    </div>
                                </div>
                                <div class='col-6'>
                                    <div class="mb-3">
                                        <label for="assetFile" class="form-label">Organization Document<strong style="color:red;"> *</strong></label>
                                            <input type="file" name="assetFile" class="form-control" id="assetFile"  placeholder="Upload Asset File ">
                                        <div class="error" id="assetFileErr" style="color:red;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" id="closedModal" class="btn btn-danger btn-md" data-bs-dismiss="modal"><i class="fa fa-times-circle" aria-hidden="true"></i> Close</button> &nbsp; &nbsp;
                                <button class="ladda-button btn btn-success btn-md" id="uploadAssetFileSubmit" dir="ltr" data-style="expand-left" ><i class="fa fa-check-circle"></i> Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('datatable-js')
        <script src="{{asset('assets/adminAssets/libs/datatables.net/js/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/selectize/js/standalone/selectize.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/mohithg-switchery/switchery.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/form-advanced.init.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/tickets.js')}}"></script>
  
        <script type="text/javascript">
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                }
            })

            //close and refresh Activity 
            $(document).on('click', '#closedModal', function(e){
                location.reload();
            });

            //Upload asset validation
            $(document).on('click', '#uploadAssetSubmit', function(e){
                e.preventDefault();

                var assetBrand = document.getElementById("uploadAsset").value;
                var msg = null;
                flag = true;

                var regex = [".xlsx", ".xls"];
                assetBrandExcel = assetBrand.substring(assetBrand.lastIndexOf('.'));
                if(assetBrand == "")
                {
                    printError("assetBrandErr", "Please Upload Asset Brand File *");
                    flag = false;
                }
                else if(regex.indexOf(assetBrandExcel) < 0)
                {
                    printError("assetBrandErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#uploadAssetForm')[0]);
                    $.ajax({
                        url: "{{ route('storeAsset') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-asset-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Saved Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 407)
                            {
                                $('#upload-asset-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Some Asset Name Already Exist, Check Uploaded Excel File Data",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#upload-asset-modal').modal('hide');
                                if (
                                    response['error'] === 'Undefined array key "cpu_capacity"' ||
                                    response['error'] === 'Undefined array key "disk_capacity"' ||
                                    response['error'] === 'Undefined array key "ram_capacity"'
                                ) {
                                    msg = 'Please Enter Asset Specification Details';
                                } else {
                                    msg = 'Internal Server Error, Failed to register asset';
                                }

                                swal({
                                    title: "Error!",
                                    text: msg,
                                    type: "error"
                                }, function(isConfirm) {
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else
                            {
                                $('#upload-asset-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not Authorized",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }
            });

            // View all organization upload type and display in form
            $(document).on('click', '#addAssetFile', function () {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var addAssetFile =$(this).val();
                $.ajax({
                    url: "/getAssetUploadType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Upload Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['upload_type_id']+"\">"+ response[prop]['upload_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("#assetFileRegistrationId").val(addAssetFile); 
                        $("select#assetUploadType").html(temp);
                    },
                    error: function (response) {
                        // console.log("Error fetching Social Service Fund", response);
                    }
                });
            });

            $(document).on('change', '#assetUploadType', function(e){
                printError("assetUploadTypeErr", "");
            });
            $(document).on('change', '#assetFile', function(e){
                printError("assetFileErr", "");
            });

            //upload asset file validation
            $(document).on('click', '#uploadAssetFileSubmit', function(e){
                e.preventDefault();

                var assetFile = document.getElementById("assetFile").value;
                var assetUploadType = document.getElementById("assetUploadType").value;

                flag1 = true;
                flag2 = true;
                
                var regexPdf = [".pdf"];

                organizationLogoFilePdf = assetFile.substring(assetFile.lastIndexOf('.'));

                if(organizationLogoFilePdf == "")
                {
                    printError("organizationLogoErr", "Please Upload Asset Document file*");
                    flag2 = false;
                }
                else if(regexPdf.indexOf(organizationLogoFilePdf) < 0)
                {
                    printError("organizationLogoErr", "Upload file extension is Invalid, Pleease Upload pdf file*");
                    flag2 = false;
                }

                if(flag1 == true && flag2 == true) {
                    let  formData = new FormData($('#addAssetFileForm')[0]);

                    $.ajax({
                        url: "{{ route('uploadAssetFile') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            
                            if(response['statusCode'] === 201)
                            {
                                $('#add-asset-file-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Orrganization Document uploaded Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 407)
                            {
                                $('#add-asset-file-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to upload organization Document, Please upload the file ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#add-asset-file-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not authorized ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }

            });

             //Upload Transfer asset validation
             $(document).on('click', '#uploadTransferAssetSubmit', function(e){
                e.preventDefault();

                var assetTransferBrand = document.getElementById("uploadTransferAsset").value;
                var msg = null;
                flag = true;

                var regex = [".xlsx", ".xls"];
                assetBrandExcel = assetTransferBrand.substring(assetTransferBrand.lastIndexOf('.'));
                if(assetTransferBrand == "")
                {
                    printError("uploadTransferAssetErr", "Please Upload Transfer Asset Brand File *");
                    flag = false;
                }
                else if(regex.indexOf(assetBrandExcel) < 0)
                {
                    printError("uploadTransferAssetErr", "Upload file extension is Invalid, Pleease Upload Excel file*");
                    flag = false;
                }

                if(flag == true ) {
                    let  formData = new FormData($('#uploadTransferAssetForm')[0]);
                    $.ajax({
                        url: "{{ route('storeAsset') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#upload-transfer-asset-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Transfer Succefully !.",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 407)
                            {
                                $('#upload-transfer-asset-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Some Asset Name Already Exist, Check Uploaded Excel File Data",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] === 500)
                            {
                                $('#upload-transfer-asset-modal').modal('hide');
                                if (
                                    response['error'] === 'Undefined array key "cpu_capacity"' ||
                                    response['error'] === 'Undefined array key "disk_capacity"' ||
                                    response['error'] === 'Undefined array key "ram_capacity"'
                                ) {
                                    msg = 'Please Enter Asset Specification Details';
                                } else {
                                    msg = 'Internal Server Error, Failed to register asset';
                                }

                                swal({
                                    title: "Error!",
                                    text: msg,
                                    type: "error"
                                }, function(isConfirm) {
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else
                            {
                                $('#upload-transfer-asset-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not Authorized",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }
            });

            // View all department type and display in form
            $(document).on('click','#addAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getDepartment",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Department</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['admin_hierarchy_id']+"\">"+ response[prop]['admin_hierarchy_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectAdminHierarchyId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all depreciation type and display in form
            $(document).on('click','#addAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getDepreciationType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Depreciation Method</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['depreciation_type_id']+"\">"+ response[prop]['depreciation_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectDepreciationTypeId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Asset Brand and display in form
            $(document).on('change','#selectAssetType',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var assetTypeId =$(this).val();
                var hiddenCapacityForm = document.getElementById("hiddenCapacityForm");
                if(assetTypeId == 3){
                    hiddenCapacityForm.style.display="block";
                }
                else{
                    hiddenCapacityForm.style.display="none";
                }
                var url= "{{ route('getAsset',':id') }}";
                urls = url.replace(':id',assetTypeId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        // console.log(response[0]);
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Asset Brand</option>";
                                $.each(response[0], function(prop, value) {
                                    temp +="<option value=\" "+value.asset_id+"\">"+ value.asset_name + " - "+ value.model_number+"</option>";
                                });
                        temp +="</select>";
                        $("select#selectAssetBrand").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            document.querySelectorAll('input[name="isExternalDevice"]').forEach((elem) => {
                elem.addEventListener("change", function(event) {
                    const value = event.target.value;
                    var hiddenCapacityForm = document.getElementById("hiddenExternalDeviceRadio");

                    if (value === "No") {
                        hiddenCapacityForm.style.display = "block";
                        

                        
                    } else if (value === "Yes") {
                        hiddenCapacityForm.style.display = "none";
                    }
                });
            });

            document.querySelectorAll('input[name="externalDevice"]').forEach((elem) => {
                elem.addEventListener("change", function(event) {
                    let _token   = $('meta[name="csrf-token"]').attr('content'); 
                    var assetTypeId =$(this).val();
                    var hiddenCapacityForm = document.getElementById("bindExternalAssertDevice");
                    if(assetTypeId === 'No'){
                        hiddenCapacityForm.style.display = "none";
                    }
                    else
                    {   
                        hiddenCapacityForm.style.display = "block";
                        var url = "{{ route('getExternalAsset') }}";
                        $.ajax({
                            url: url,
                            type: "GET",
                            dataType: 'json',
                            success: function(response) {
                                let temp = '';

                                if (response['statusCode'] === 200) {
                                    let assetList = response[0];

                                    if (Array.isArray(assetList) && Array.isArray(assetList[0])) {
                                        assetList = assetList[0];
                                    }

                                    temp += "<div id=\"getAssetListData\">";
                                    if (Array.isArray(assetList)) {
                                        for (let i = 0; i < assetList.length; i++) {
                                            let value1 = assetList[i];
                                            let value2 = assetList[i + 1];

                                            temp += "<div class=\"row mb-3\">";

                                            if (value1) {
                                                temp += "<div class=\"col-md-6\">";
                                                temp += "<label style=\"cursor:pointer;\">";
                                                temp += "<input type=\"checkbox\" name=\"selected_external_asset_id[]\" value=\"" + value1['asset_registration_id'] + "\" class=\"selected_external_asset_id\" style=\"margin-right:5px;\">";
                                                temp += value1['asset_name'] + " - " + value1['registration_number'];
                                                temp += "</label>";
                                                temp += "</div>";
                                            }

                                            if (value2) {
                                                temp += "<div class=\"col-md-6\">";
                                                temp += "<label style=\"cursor:pointer;\">";
                                                temp += "<input type=\"checkbox\" name=\"selected_external_asset_id[]\" value=\"" + value2['asset_registration_id'] + "\" class=\"selected_external_asset_id\" style=\"margin-right:5px;\">";
                                                temp += value2['asset_name'] + " - " + value2['registration_number'];
                                                temp += "</label>";
                                                temp += "</div>";
                                                i++;
                                            } else {
                                                temp += "<div class=\"col-md-6\"></div>";
                                            }

                                            temp += "</div>"; // Close row
                                        }
                                    }
                                    temp += "</div>";
                                    temp += "<div class=\"error\" id=\"selectExternalAssetErr\" style=\"color:red;\"></div>";

                                    $("div#bindExternalAssertDevice").html(temp);

                                } else {
                                    temp += "<div class=\"modal-body\">";
                                    temp += "<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                    temp += "<div class=\"col-sm-12\">";
                                    temp += "<div class=\"text-center my-3 my-sm-0\">";
                                    temp += "<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Data Found</h3>";
                                    temp += "</div></div></div>";
                                    temp += "<div class=\"text-end\">";
                                    temp += "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md float-left\" data-bs-dismiss=\"modal\">";
                                    temp += "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                    temp += "</button></div></div>";

                                    $("div#bindExternalAssertDevice").html(temp);
                                }
                            },
                            error: function(response) {
                                // console.error("Error fetching assets", response);
                            }
                        });
                    }
                });
            });

            document.querySelectorAll('input[name="capitalDevice"]').forEach((elem) => {
                elem.addEventListener("change", function(event) {
                    const value = event.target.value;
                    var hiddenCapacityForm = document.getElementById("rentalDeviceRadio");

                    if (value === "Yes") {
                        hiddenCapacityForm.style.display = "block";
                        

                        
                    } else if (value === "No") {
                        hiddenCapacityForm.style.display = "none";
                    }
                });
            });

            document.querySelectorAll('input[name="rentalDeviceRadio"]').forEach((elem) => {
                elem.addEventListener("change", function(event) {
                    const value = event.target.value;
                    var hiddenCapacityForm = document.getElementById("hiddenRentalForm");

                    if (value === "Yes") {
                        hiddenCapacityForm.style.display = "block";
                        

                        
                    } else if (value === "No") {
                        hiddenCapacityForm.style.display = "none";
                    }
                });
            });
            
            // View all fund source and display in form
            $(document).on('click','#addAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getFundSource",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Fund Source</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['fund_source_id']+"\">"+ response[prop]['source_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectFundSourceId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all vendor and display in form
            $(document).on('click','#addAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getVendor",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Supplier</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['vendor_id']+"\">"+ response[prop]['vendor_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectVendorId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Asset type and display in form
            $(document).on('click','#addAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getAssetType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Asset Type</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['asset_type_id']+"\">"+ response[prop]['type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectAssetType").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all condition and display in form
            $(document).on('change','#selectAssetType',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var assetTypeId = $(this).val().trim();

                var hiddenSoftwareAsset = document.getElementById("hiddenSoftwareAsset");
                var assetFileInput = document.getElementById("assetFileInput");
                var assetImageInput = document.getElementById("assetImageInput");

                if (assetTypeId == '7') {
                    hiddenSoftwareAsset.style.display = "block";
                    assetFileInput.style.display = "block";
                    assetImageInput.style.display = "none";
                    
                }else{
                    hiddenSoftwareAsset.style.display = "none";
                    assetFileInput.style.display = "none";
                    assetImageInput.style.display = "block";
                }
              
                var url= "{{ route('getCondition',':id') }}";
                urls = url.replace(':id',assetTypeId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Condition</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['condition_id']+"\">"+ response[prop]['condition_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectConditionId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all fund source project and display in edit form
            $(document).on('change','#selectFundSourceId',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var fundSourceId =$(this).val();
              
                var url= "{{ route('getFundSourceProject',':id') }}";
                urls = url.replace(':id',fundSourceId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Project</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\""+response[prop]['project_id']+"\">"+ response[prop]['project_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#selectProjectId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('change', '#selectAssetType', function(e){
                printError("selectAssetTypeErr", "");
            });
            $(document).on('change', '#selectAssetBrand', function(e){
                printError("selectAssetBrandErr", "");
            });
            $(document).on('click', '#serialNumber', function(e){
                printError("serialNumberErr", "");
            });
            $(document).on('change', '#purchaseDate', function(e){
                printError("purchaseDateErr", "");
            });
            $(document).on('change', '#purchaseCost', function(e){
                printError("purchaseCostErr", "");
            });
            $(document).on('change', '#siUnit', function(e){
                printError("siUnitErr", "");
            });
            $(document).on('click', '#warrantEndDate', function(e){
                printError("warrantEndDateErr", "");
            });
            $(document).on('click', '#receivedDate', function(e){
                printError("receivedDateErr", "");
            });
            $(document).on('change', '#selectFundSourceId', function(e){
                printError("selectFundSourceIdErr", "");
            });
            $(document).on('change', '#selectVendorId', function(e){
                printError("selectVendorIdErr", "");
            });
            $(document).on('change', '#selectConditionId', function(e){
                printError("selectConditionIdErr", "");
            });
            $(document).on('change', '#selectAdminHierarchyId', function(e){
                printError("selectAdminHierarchyIdErr", "");
            });
            $(document).on('click', '#ramCapacity', function(e){
                printError("ramCapacityErr", "");
            });
            $(document).on('click', '#diskCapacity', function(e){
                printError("diskCapacityErr", "");
            });
            $(document).on('click', '#cpuCapacity', function(e){
                printError("cpuCapacityErr", "");
            });
            $(document).on('click', '#assetDescription', function(e){
                printError("assetDescriptionErr", "");
            });
            $(document).on('click', '#assetImage', function(e){
                printError("assetImageErr", "");
            });
            $(document).on('click', '#yesItIs', function(e){
                printError("isExternalDeviceErr", "");
            });
            $(document).on('click', '#noIsNot', function(e){
                printError("isExternalDeviceErr", "");
            });
            $(document).on('click', '#yesItHas', function(e){
                printError("externalDeviceErr", "");
            });
            $(document).on('click', '#noHasNot', function(e){
                printError("externalDeviceErr", "");
            });
            $(document).on('change', '#selectProjectId', function(e){
                printError("selectProjectIdErr", "");
            });
            $(document).on('click', '#returnDate', function(e){
                printError("returnDateErr", "");
            });
            $(document).on('click', '#warrantDocument', function(e){
                printError("warrantDocumentErr", "");
            });
            $(document).on('click', '#carriedOverOffice', function(e){
                printError("carriedOverOfficeErr", "");
            });
            $(document).on('click', '#noCapital', function(e){
                printError("capitalDeviceErr", "");
            });
            $(document).on('click', '#yesCapital', function(e){
                printError("capitalDeviceErr", "");
            });
            $(document).on('click', '#yesRental', function(e){
                printError("rentalDeviceRadioErr", "");
            });
            $(document).on('click', '#noRental', function(e){
                printError("rentalDeviceRadioErr", "");
            });
            $(document).on('click', '#rentalFirstName', function(e){
                printError("rentalFirstErr", "");
            });
            $(document).on('click', '#rentalMiddleName', function(e){
                printError("rentalMiddleErr", "");
            });
            $(document).on('click', '#rentalLastName', function(e){
                printError("rentalLastErr", "");
            });
            $(document).on('click', '#rentalGender', function(e){
                printError("rentalGenderErr", "");
            });
            $(document).on('click', '#rentalAddress', function(e){
                printError("rentalAddressErr", "");
            });
            $(document).on('click', '#rentalPhoneNo', function(e){
                printError("rentalPhoneNoErr", "");
            });
            $(document).on('click', '#rentalEmail', function(e){
                printError("rentalEmailErr", "");
            });
            $(document).on('click', '#rentalFile', function(e){
                printError("rentalFileErr", "");
            });
            $(document).on('click', '#rentalAmount', function(e){
                printError("rentalAmountErr", "");
            });
            $(document).on('click', '#rentalPeriod', function(e){
                printError("rentalPeriodErr", "");
            });
            $(document).on('click', '#rentalSiUnit', function(e){
                printError("rentalSiUnitErr", "");
            });
            $(document).on('click', '#rentalStartDate', function(e){
                printError("rentalStartDateErr", "");
            });
            $(document).on('click', '#rentalEndDate', function(e){
                printError("rentalEndDateErr", "");
            });
            $(document).on('click', '#rentalIdentity', function(e){
                printError("rentalIdentityErr", "");
            });
            $(document).on('change', '#selectDepreciationTypeId', function(e){
                printError("selectDepreciationTypeIdErr", "");
            });
            $(document).on('click', '#salvageValue', function(e){
                printError("salvageValueErr", "");
            });
            $(document).on('click', '#usefulLife', function(e){
                printError("usefulLifeErr", "");
            });


            $(document).on('click', '#assetFileDocument', function(e){
                printError("assetFileDocumentErr", "");
            });
            $(document).on('click', '#folderName', function(e){
                printError("folderNameErr", "");
            });
            $(document).on('change', '#accessType', function(e){
                printError("accessTypeErr", "");
            });
            $(document).on('change', '#accessRoles', function(e){
                printError("accessRolesErr", "");
            }); 
            $(document).on('change', '#ownershipType', function(e){
                printError("ownershipTypeErr", "");
            });
            
            // Asset details validation
            $(document).on('click', '#assetSubmit', function(e){
                e.preventDefault();
                var hiddenCapacityForm = document.getElementById("hiddenCapacityForm").value;
                var selectAssetType = document.getElementById("selectAssetType").value;
                var selectAssetBrand = document.getElementById("selectAssetBrand").value;
                var serialNumber = document.getElementById("serialNumber").value;
                var purchaseCost = document.getElementById("purchaseCost").value;
                var purchaseDate = document.getElementById("purchaseDate").value;
                var unit = document.getElementById("siUnit").value;
                var warrantEndDate = document.getElementById("warrantEndDate").value;
                var receivedDate = document.getElementById("receivedDate").value;
                var selectFundSourceId = document.getElementById("selectFundSourceId").value;
                var selectVendorId = document.getElementById("selectVendorId").value;
                var selectConditionId = document.getElementById("selectConditionId").value;
                var selectAdminHierarchyId = document.getElementById("selectAdminHierarchyId").value;
                var assetDescription = document.getElementById("assetDescription").value;
                var selectProjectId = document.getElementById("selectProjectId").value;
                const isExternalDevice = $('input[name="isExternalDevice"]:checked').val();
                const isCapitalDevice = $('input[name="capitalDevice"]:checked').val();
                var assetImageFileName = document.getElementById("assetImage").value;
                var warrantDocument = document.getElementById("warrantDocument").value;
                var noHasNot = document.getElementById("noHasNot").value;
                var ramCapacity = document.getElementById("ramCapacity").value;
                var diskCapacity = document.getElementById("diskCapacity").value;
                var cpuCapacity = document.getElementById("cpuCapacity").value;
                var returnDate = document.getElementById("returnDate").value;
                var carriedOverOffice = document.getElementById("carriedOverOffice").value;
                var depreciationType = document.getElementById("selectDepreciationTypeId").value;
                var salvageValue = document.getElementById("salvageValue").value;
                var usefulLife = document.getElementById("usefulLife").value;

                var assetFileDocument = document.getElementById("assetFileDocument").value;
                var folderName = document.getElementById("folderName").value;
                var accessType = document.getElementById("accessType").value;
                var accessRoles = document.getElementById("accessRoles").value;
                var ownershipType = document.getElementById("ownershipType").value;

                var regexPng = [".png", ".jpeg",".jpg"];
                var regexPdf = [".pdf"];
                var regexSoft = [".pdf",".zip",".mp4",".png", ".jpeg",".jpg",".xlsx", ".xls"];

                assetImageFileNamePng = assetImageFileName.substring(assetImageFileName.lastIndexOf('.'));
                warrantDocumentPdf = warrantDocument.substring(warrantDocument.lastIndexOf('.'));
                assetFileDocumentSoft = assetFileDocument.substring(assetFileDocument.lastIndexOf('.'));
                
                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = flag14 = flag15 = flag16 = flag17 = flag18 = flag19 = flag20 =
                    flag21 = flag22 = flag23 = flag24 = flag25 = flag26 = flag27 = flag28 = flag29 = flag30 =
                    flag31 = flag32 = flag33 = flag34 = flag35 = flag36 = flag37 = flag38 = flag39 = flag40 = flag41 = flag42 = flag43 = flag44 = flag45 = flag46 = flag47 = flag48 = flag49 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;
                var regexemail =  /^(\w+[\-\.])*\w+@(\w+\.)+[A-Za-z]+$/;

                if(selectAssetType == "")
                {
                    printError("selectAssetTypeErr", "Please Select Asset Type*");
                    flag12 = false;
                }
                else if(selectAssetBrand == "")
                {
                    printError("selectAssetBrandErr", "Please Select Asset *");
                    flag1 = false;
                }
                else if(serialNumber == "")
                {
                    printError("serialNumberErr", "Please Enter Serial Number *");
                    flag2 = false;
                }
                else if(purchaseDate == "")
                {
                    printError("purchaseDateErr", "Please Select Purchase Date *");
                    flag3 = false;
                }
                else if(purchaseCost == "")
                {
                    printError("purchaseCostErr", "Please Select Purchase Cost *");
                    flag11 = false;
                }
                else if(unit == "")
                {
                    printError("siUnitErr", "Please Select Unit *");
                    flag4 = false;
                }
                else if(receivedDate == "")
                {
                    printError("receivedDateErr", "Please Enter Received Date *");
                        flag6 = false;
                }
                else if(warrantEndDate == "")
                {
                    printError("warrantEndDateErr", "Please Enter Warrant End Date *");
                    flag5 = false;
                }
                else if(returnDate == "")
                {
                    printError("returnDateErr", "Please Enter Return Date *");
                        flag22 = false;
                }
                else if(warrantDocumentPdf == "")
                {
                    printError("warrantDocumentErr", "Please Upload Warrant File*");
                    flag23 = false;
                }
                else if(regexPdf.indexOf(warrantDocumentPdf) < 0)
                {
                    printError("warrantDocumentErr", "Upload File Extension is Invalid, Pleease Upload pdf File*");
                    flag23 = false;
                }
                else if(warrantDocumentPdf != ""){
                    let files=$('#warrantDocument')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("warrantDocumentErr", "Uploaded file exceed maximum size 1MB"); 
                            flag23 = false;
                        }
                    } 
                }

                if(carriedOverOffice == "")
                {
                    printError("carriedOverOfficeErr", "Please Enter Carried Over Office *");
                        flag24 = false;
                }
                else if(depreciationType == "")
                {
                    printError("selectDepreciationTypeIdErr", "Please Select Depreciation Method *");
                        flag42 = false;
                }
                else if(salvageValue == "")
                {
                    printError("salvageValueErr", "Please Enter Salvage Value *");
                        flag43 = false;
                }
                else if(usefulLife == "")
                {
                    printError("usefulLifeErr", "Please Enter Useful Life *");
                        flag44 = false;
                }
                else if(selectFundSourceId == "")
                {
                    printError("selectFundSourceIdErr", "Please Select Fund Source *");
                        flag7 = false;
                }
                else if(selectProjectId == "")
                {
                    printError("selectProjectIdErr", "Please Select Project *");
                        flag21 = false;
                }
                else if(selectVendorId == "")
                {
                    printError("selectVendorIdErr", "Please Select Supplier *");
                        flag8 = false;
                }
                else if(selectConditionId == "")
                {
                    printError("selectConditionIdErr", "Please Select ConditionId *");
                        flag9 = false;
                }
                else if(selectAdminHierarchyId == "")
                {
                    printError("selectAdminHierarchyIdErr", "Please Select Department *");
                        flag10 = false;
                }

                if(selectAssetType == 7)
                {
                    if(assetFileDocumentSoft == "")
                    {
                        printError("assetFileDocumentErr", "Please Upload asset file*");
                        flag45 = false;
                    }
                    else if(regexSoft.indexOf(assetFileDocumentSoft) < 0)
                    {
                        printError("assetFileDocumentErr", "File Extension is Invalid, Accepted Extension are pdf, zip, mp4, png, jpeg, jpg, xlsx or xls file *");
                        flag45 = false;
                    }
                    else if(assetFileDocumentSoft != ""){
                        let files=$('#assetFileDocument')[0].files;
                        if(files[0]?.size){
                            var file_size = files[0].size;
                            if (file_size > 1000000) {
                                printError("assetFileDocumentErr", "Uploaded file exceed maximum size 1MB"); 
                                flag45 = false;
                            }
                        } 
                    }

                    if(folderName == "")
                    {
                        printError("folderNameErr", "Please Enter Digital Asset Name *");
                            flag46 = false;
                    }
                    else if(accessType == "")
                    {
                        printError("accessTypeErr", "Please Select Access Type *");
                            flag47 = false;
                    }
                    else if(accessRoles == "")
                    {
                        printError("accessRolesErr", "Please Select Access Role *");
                            flag48 = false;
                    }
                    else if(ownershipType == "")
                    {
                        printError("ownershipTypeErr", "Please Select Ownership Type *");
                            flag49 = false;
                    }
                }
                else{

                    if(assetImageFileNamePng == "")
                    {
                        printError("assetImageErr", "Please Upload asset pictrue file*");
                        flag20 = false;
                    }
                    else if(regexPng.indexOf(assetImageFileNamePng) < 0)
                    {
                        printError("assetImageErr", "Upload file extension is Invalid, Pleease Upload png or jpeg file*");
                        flag20 = false;
                    }
                    else if(assetImageFileNamePng != ""){
                        let files=$('#assetImage')[0].files;
                        if(files[0]?.size){
                            var file_size = files[0].size;
                            if (file_size > 1000000) {
                                printError("assetImageErr", "Uploaded file exceed maximum size 1MB"); 
                                flag20 = false;
                            }
                        } 
                    }
                }

                if(selectAssetType == 1)
                {
                    if(ramCapacity == "")
                    {
                        printError("ramCapacityErr", "Please Enter RAM Capacity *");
                            flag13 = false;
                    }
                    else if(diskCapacity == "")
                    {
                        printError("diskCapacityErr", "Please Enter Hard Disk Capacity *");
                            flag14 = false;
                    }
                    else if(cpuCapacity == "")
                    {
                        printError("cpuCapacityErr", "Please Enter Processor Capacity *");
                            flag15 = false;
                    }
                }

                if (!isExternalDevice) {
                    printError("isExternalDeviceErr", "Please select if this is an external device *");
                    flag16 = false;
                }

                if (isExternalDevice === "No") {
                    const externalDevice = $('input[name="externalDevice"]:checked').val();
                    if (!externalDevice) {
                        printError("externalDeviceErr", "Please indicate if it has an external device *");
                        flag17 = false;
                    }

                    if(noHasNot ==="No"){
                        flag18 = true;
                    }
                    else{
                        const selectedAssets = $('input[name="selected_external_asset_id[]"]:checked');
                        if (selectedAssets.length === 0) {
                            $("#selectExternalAssetErr").text("Please select at least one asset.");
                            flag18 = false;
                        }
                        else{
                            printError("selectExternalAssetErr", ""); 
                        }
                    }
                    
                }

                if (!isCapitalDevice) {
                    printError("capitalDeviceErr", "Please select if this is an capital device  or not capital *");
                    flag25 = false;
                }

                if (isCapitalDevice === "Yes") {
                    const rentalDeviceRadio = $('input[name="rentalDeviceRadio"]:checked').val();
                    if (!rentalDeviceRadio) {
                        printError("rentalDeviceRadioErr", "Please indicate if it rental or office use device *");
                        flag26 = false;
                    }

                    var noRental = document.getElementById("noRental").value;

                    if(noRental === "No"){
                        flag27 = true;
                    }
                    else
                    {
                        var firstname = document.getElementById("rentalFirstName").value;
                        var middlename = document.getElementById("rentalMiddleName").value;
                        var lastname = document.getElementById("rentalLastName").value;
                        var selectGender = document.getElementById("rentalGender").value;
                        var adressname = document.getElementById("rentalAddress").value;
                        var phoneno = document.getElementById("rentalPhoneNo").value;
                        var email = document.getElementById("rentalEmail").value;
                        var rentalPeriod = document.getElementById("rentalPeriod").value;
                        var rentalAmount = document.getElementById("rentalAmount").value;
                        var rentalIdentity = document.getElementById("rentalIdentity").value;
                        var rentalFile = document.getElementById("rentalFile").value;
                        var rentalSiUnit = document.getElementById("rentalSiUnit").value;
                        var rentalStartDate = document.getElementById("rentalStartDate").value;
                        var rentalEndDate = document.getElementById("rentalEndDate").value;

                        rentalFilePdf = rentalFile.substring(rentalFile.lastIndexOf('.'));
                        rentalIdentityPdf = rentalIdentity.substring(rentalIdentity.lastIndexOf('.'));

                        if(firstname == "")
                        {
                            printError("rentalFirstErr", "Please Enter First Name *");
                            flag28 = false;
                        }
                        else if(regex.test(firstname) === false)
                        {
                            printError("rentalFirstErr", "First Name Does not Contain Number *");
                            flag28 = false;
                        }
                        else if(middlename == "")
                        {
                            printError("rentalMiddleErr", "Please Enter Middle Name *");
                            flag29 = false;
                        }
                        else if(regex.test(middlename) === false)
                        {
                            printError("rentalMiddleErr", "Middle Name Does not Contain Number *");
                            flag29 = false;
                        }
                        else if(lastname == "")
                        {
                            printError("rentalLastErr", "Please Enter Last Name *");
                            flag30 = false;
                        }
                        else if(regex.test(lastname) === false)
                        {
                            printError("rentalLastErr", "Last Name Does not Contain Number *");
                            flag30 = false;
                        }
                        else if(selectGender == "")
                        {
                            printError("rentalGenderErr", "Please Select Gender *");
                                flag31 = false;
                        }
                        else if(adressname == "")
                        {
                            printError("rentalAddressErr", "Please Enter Address Name *");
                            flag32 = false;
                        }
                        else if(regex.test(adressname) === false)
                        {
                            printError("rentalAddressErr", "Address Name Does not Contain Number *");
                            flag32 = false;
                        }
                        else if(phoneno == "")
                        {
                            printError("rentalPhoneNoErr", "Please Enter Phone No *");
                            flag33 = false;
                        }
                        else if(regexPhone.test(phoneno) === false && regexPhone1.test(phoneno) === false) {
                        
                            printError("rentalPhoneNoErr", "Invalid Phone No,Please Enter Correct Phone No*");
                            flag33 = false;
                        }
                        else if(email == "")
                        {
                            printError("rentalEmailErr", "Please Enter Email Address *");
                            flag34 = false;
                        }
                        else if(regexemail.test(email) === false)
                        {
                            printError("rentalEmailErr", "Invalid Email Address *");
                            flag34 = false;
                        }
                        else if(rentalIdentityPdf == "")
                        {
                            printError("rentalIdentityErr", "Please Upload Identification *");
                            flag41 = false;
                        }
                        else if(regexPdf.indexOf(rentalIdentityPdf) < 0)
                        {
                            printError("rentalIdentityErr", "Upload file extension is Invalid, Pleease Upload pdf or png file*");
                            flag41 = false;
                        }
                        else if(rentalIdentityPdf != ""){
                            let files=$('#rentalIdentity')[0].files;
                            if(files[0]?.size){
                                var file_size = files[0].size;
                                if (file_size > 1000000) {
                                    printError("rentalIdentityErr", "Uploaded file exceed maximum size 1MB"); 
                                    flag41 = false;
                                }
                            } 
                        }

                        if(rentalPeriod == "")
                        {
                            printError("rentalPeriodErr", "Please Select Rental Period *");
                                flag36 = false;
                        }
                        else if(rentalAmount == "")
                        {
                            printError("rentalAmountErr", "Please Enter Rent Amount *");
                                flag37 = false;
                        }
                        else if(rentalSiUnit == "")
                        {
                            printError("rentalSiUnitErr", "Please Select SI Unit *");
                                flag38 = false;
                        }   
                        else if(rentalStartDate == "")
                        {
                            printError("rentalStartDateErr", "Please Enter Rent Start Date *");
                                flag39 = false;
                        }  
                        else if(rentalEndDate == "")
                        {
                            printError("rentalEndDateErr", "Please Enter Rent ENd Date *");
                                flag40 = false;
                        }  
                        else if(rentalFilePdf == "")
                        {
                            printError("rentalFileErr", "Please Upload Rent Document *");
                            flag35 = false;
                        }
                        else if(regexPdf.indexOf(rentalFilePdf) < 0)
                        {
                            printError("rentalFileErr", "Upload file extension is Invalid, Pleease Upload pdf or png file*");
                            flag35 = false;
                        } 
                        else if(rentalFilePdf != ""){
                            let files=$('#rentalFile')[0].files;
                            if(files[0]?.size){
                                var file_size = files[0].size;
                                if (file_size > 1000000) {
                                    printError("rentalFileErr", "Uploaded file exceed maximum size 1MB"); 
                                    flag35 = false;
                                }
                            } 
                        }    
                    }
                    
                }

                if(assetDescription == "")
                {
                    printError("assetDescriptionErr", "Please Enter Asset Description *");
                        flag19 = false;
                }
                    
                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true && flag12 == true && flag13 == true && flag14 == true && flag15 == true && flag16 == true && flag17 == true && flag18 == true && flag19 == true && flag20 == true  && flag21 == true  && flag22 == true  && flag23 == true  && flag24 == true && flag25 == true && flag26 == true && flag27 == true && flag28 == true && flag29 == true && flag30 == true && flag31 == true && flag32== true && flag33 == true && flag34 == true && flag35 == true && flag36 == true && flag37 == true && flag38 == true && flag39 == true && flag40 == true && flag41 == true  && flag41 == true) {
                    // alert('pass validation');
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#assetForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/storeAsset",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#asset-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Saved Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#asset-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error,Some thing went wrong Please Check your data input " + response['message'],
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 408)
                            {
                                $('#asset-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Fail to register asset, Warrant document not found",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#asset-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }
            });

            // UnBlock asset or deleted
            function assetUnBlockFunction(AssetID) {
                let _token   = $('meta[name="csrf-token"]').attr('content');

                var url= "{{ route('unBlockAsset',':id') }}";
                url = url.replace(':id',AssetID);
                swal({
                    title: "Are you sure?",
                    text: "You will not be able to deleterecover this imaginary file!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#0275d8",
                    confirmButtonText: "Yes, Activate it !",
                    cancelButtonText: "No, cancel !",
                    closeOnConfirm: false,
                    showLoaderOnConfirm: true,
                    closeOnCancel: false
                    },
                    function(isConfirm){
                        if (isConfirm) {
                            $.ajax({
                                type:'DELETE',
                                url:url,
                                dataType: 'json',
                                data:{_token, AssetID:AssetID
                                },
                                success: function(response) {
                                    if(response['statusCode'] === 201)
                                    {
                                        swal({
                                        title: "Good job !",
                                        text: "Asset Activated Successfully !",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                    else{

                                        swal({
                                        title: "Error!",
                                        text: "Intertnal Server Error.",
                                        type: "success"
                                        },function(isConfirm){
                                            if (isConfirm) {
                                               location.reload();
                                            }
                                        });
                                    }
                                }
                            });

                        } else {
                            swal("Cancelled", "Your imaginary file is safe :)", "error");
                        }
                });
            }

            // View all Asset type and display in form
            $(document).on('click','#addTransferAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getAssetType",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Asset</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['asset_type_id']+"\">"+ response[prop]['type_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#transferAssetType").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all department type and display in form
            $(document).on('click','#addTransferAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getDepartment",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Department</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['admin_hierarchy_id']+"\">"+ response[prop]['admin_hierarchy_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#transferAdminHierarchyId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            // View all Asset and display in form
            $(document).on('change','#transferAssetType',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var assetTypeId =$(this).val();
                var hiddenCapacityForm = document.getElementById("hiddenCapacityForm");
                if(assetTypeId == 3){
                    hiddenCapacityForm.style.display="block";
                }
                else{
                    hiddenCapacityForm.style.display="none";
                }
                var url= "{{ route('getRegistedAsset',':id') }}";
                urls = url.replace(':id',assetTypeId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) 
                    {
                        // console.log(response);
                        var temp = '';
                        if (response['statusCode'] === 200) {
                            let assetList = response[0]; // Check if it's an array inside an array

                            if (Array.isArray(assetList) && Array.isArray(assetList[0])) {
                                assetList = assetList[0];
                            }
                            temp += "<div id=\"assetListData\">";
                                if (Array.isArray(assetList)) 
                                {
                                    for (let i = 0; i < assetList.length; i++) {
                                        let value1 = assetList[i]; // First item
                                        let value2 = assetList[i + 1]; // Next item

                                        temp += "<div class=\"row mb-3\">";

                                        // First Asset
                                        if (value1) {
                                            temp += "<div class=\"col-md-6\">";
                                            temp += "<label style=\"cursor:pointer;\">";
                                            temp += "<input type=\"checkbox\" name=\"selected_asset_id[]\" value=\"" + value1['registration_number'] + "\" class=\"selected_asset_id\" style=\"margin-right:5px;\">";
                                            temp += value1['asset_name'] + " - " + value1['registration_number'];
                                            temp += "</label>";
                                            temp += "</div>";
                                        }

                                        // Second Asset (if exists)
                                        if (value2) {
                                            temp += "<div class=\"col-md-6\">";
                                            temp += "<label style=\"cursor:pointer;\">";
                                            temp += "<input type=\"checkbox\" name=\"selected_asset_id[]\" value=\"" + value2['registration_number'] + "\" class=\"selected_asset_id\" style=\"margin-right:5px;\">";
                                            temp += value2['asset_name'] + " - " + value2['registration_number'];
                                            temp += "</label>";
                                            temp += "</div>";

                                            i++;
                                        } else {
                                            temp += "<div class=\"col-md-6\"></div>";
                                        }

                                        temp += "</div>"; // Close row
                                    }
                                }
                            temp += "</div>"; 
                            temp += "<div class=\"error\" id=\"selectAssetErr\" style=\"color:red;\"></div>";

                            $("div#bindAssertForTransfer").html(temp);
                        }
                        else if(response[0]['statusCode'] === 404){
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                    temp +="<div class=\"col-sm-12\">";
                                        temp +="<div class=\"text-center my-3 my-sm-0\">";
                                            temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Data Found </h3>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp+= "<div class=\"text-end\">";
                                    temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md float-left\" data-bs-dismiss=\"modal\">";
                                            temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                    temp+= "</button>";
                                temp+= "</div>";
                            temp +="</div>";
                            $("div#bindAssertForTransfer").html(temp);

                        } else {
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                    temp +="<div class=\"col-sm-12\">";
                                        temp +="<div class=\"text-center my-3 my-sm-0\">";
                                            temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Data Found </h3>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp+= "<div class=\"text-end\">";
                                    temp+= "<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md float-left\" data-bs-dismiss=\"modal\">";
                                            temp+= "<i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close";
                                    temp+= "</button>";
                                temp+= "</div>";
                            temp +="</div>";
                            $("div#bindAssertForTransfer").html(temp);
                        }
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#transferDate', function(e){
                printError("transferDateErr", "");
            });
            $(document).on('click', '#requestComment', function(e){
                printError("requestCommentErr", "");
            });
            $(document).on('change', '#transferAdminHierarchyId', function(e){
                printError("transferAdminHierarchyIdErr", "");
            });
            $(document).on('change', '#transferAssetType', function(e){
                printError("transferAssetTypeErr", "");
            });

            // transfer asset to the new department validation
            $(document).on('click', '#transferAssetSubmit', function(e){
                e.preventDefault();
                var transferDate = document.getElementById("transferDate").value;
                var requestComment = document.getElementById("requestComment").value;
                var transferAdminHierarchyId = document.getElementById("transferAdminHierarchyId").value;
                var transferAssetType = document.getElementById("transferAssetType").value;

                let flag1 = flag2 = flag3 = flag4 = flag5 = true;

                if(transferAdminHierarchyId == "")
                {
                    printError("transferAdminHierarchyIdErr", "Please Select Transfer Department *");
                        flag2 = false;
                }
                else if(transferAssetType == "")
                {
                    printError("transferAssetTypeErr", "Please Select Asset Type *");
                        flag3 = false;
                }
                else if(transferDate == "")
                {
                    printError("transferDateErr", "Please Select Transfer Date *");
                        flag4 = false;
                }
                else if(requestComment == "")
                {
                    printError("requestCommentErr", "Please Enter Transfer Comment *");
                        flag5 = false;
                }

                let errorMessage = "";
                if ($('input[name="selected_asset_id[]"]:checked').length === 0) {
                    flag1 = false;
                    errorMessage += "Please select at least one asset .\n";
                }

                if (!flag1) {
                    printError("selectAssetErr", errorMessage);
                }

                if(flag1 && flag2 && flag3 && flag4 && flag5) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#transferAssetForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/transferAsset",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#asset-transfer-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Asset Transfer to the department successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            
                            } 
                            else if(response['statusCode'] === 404) {
                                $('#asset-transfer-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Asset id not found , Failed to transfer asset to the department ",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#asset-transfer-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Internal Server Error, Failed to transfer asset to department "+ response['message'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#asset-transfer-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            // console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });

            // View all staff based on asset department and display in form
            $(document).on('click','#assignAssetToStaff',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var assetRegistrationId =$(this).val();
                var hiddenCapacityForm = document.getElementById("hiddenCapacityForm");
               
                var url= "{{ route('getStaffByAssetDepartment',':id') }}";
                urls = url.replace(':id',assetRegistrationId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) 
                    {
                        // console.log(response);
                        var temp = '';
                        if (response['statusCode'] === 200) {
                            let staffList = response['staff'];// Check if it's an array inside an array

                            if (Array.isArray(staffList) && Array.isArray(staffList[0])) {
                                staffList = staffList[0];
                            }
                            temp += "<div id=\"staffListData\">";
                                if (Array.isArray(staffList)) 
                                {
                                    for (let i = 0; i < staffList.length; i++) {
                                        let value1 = staffList[i]; // First item
                                        let value2 = staffList[i + 1]; // Next item
                                        temp += "<div class=\"row mb-3\">";
                                            // First Asset
                                            if (value1) {
                                                temp += "<div class=\"col-md-6\">";
                                                temp += "<label style=\"cursor:pointer;\">";
                                                temp += "<input type=\"radio\" name=\"selected_staff_id[]\" value=\"" + value1['user_id'] + "\" class=\"selected_staff_id\" style=\"margin-right:5px;\">";
                                                temp += " " + value1['first_name'] + " " + (value1['middle_name'] ? value1['middle_name'].charAt(0).toUpperCase() + "." : "") + " " + value1['last_name'];
                                                temp += "</label>";
                                                temp += "</div>";
                                            }

                                            // Second Asset (if exists)
                                            if (value2) {
                                                temp += "<div class=\"col-md-6\">";
                                                temp += "<label style=\"cursor:pointer;\">";
                                                temp += "<input type=\"radio\" name=\"selected_staff_id[]\" value=\"" + value2['user_id'] + "\" class=\"selected_staff_id\" style=\"margin-right:5px;\">";
                                                temp += " " + value2['first_name'] + " " + (value2['middle_name'] ? value2['middle_name'].charAt(0).toUpperCase() + "." : "") + " " + value2['last_name'];
                                                temp += "</label>";
                                                temp += "</div>";

                                                i++;
                                            } else {
                                                temp += "<div class=\"col-md-6\"></div>";
                                            }
                                        temp += "</div>"; // Close row
                                    }
                                }
                            temp += "</div>"; 
                            temp += "<div class=\"error\" id=\"selectStaffErr\" style=\"color:red;\"></div>";

                            $("#assetName").val(response['asset']['asset_name']); 
                            $("#modelNumber").val(response['asset']['model_number']); 
                            $("#registrationNo").val(response['asset']['registration_number']); 
                            $("#assetRegistrationId").val(response['asset']['asset_registration_id']);

                            $("div#bindAssignAssetToStaff").html(temp);
                        }
                        else if(response['statusCode'] === 404){

                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                    temp +="<div class=\"col-sm-12\">";
                                        temp +="<div class=\"text-center my-3 my-sm-0\">";
                                            temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Staff Data Found </h3>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                            temp +="</div>";

                            $("#assetName").val(response['asset']['asset_name']); 
                            $("#modelNumber").val(response['asset']['model_number']); 
                            $("#registrationNo").val(response['asset']['registration_number']);
                            $("#assetRegistrationId").val(response['asset']['asset_registration_id']);

                            $("div#bindAssignAssetToStaff").html(temp);

                        } else {
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row align-items-center\" style=\"margin-bottom: 20px\">";
                                    temp +="<div class=\"col-sm-12\">";
                                        temp +="<div class=\"text-center my-3 my-sm-0\">";
                                            temp +="<h3 class=\"page-title\" style=\"color:rgb(19, 19, 18);\">No Staff Data Found </h3>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";
                            temp +="</div>";

                            $("#assetName").val(response['asset']['asset_name']); 
                            $("#modelNumber").val(response['asset']['model_number']); 
                            $("#registrationNo").val(response['asset']['registration_number']);
                            $("#assetRegistrationId").val(response['asset']['asset_registration_id']);

                            $("div#bindAssignAssetToStaff").html(temp);
                        }
                    },
                    error: function (response){
                    }
                });
            });

            // assign staff asset validation
            $(document).on('click', '#assignStaffAssetSubmit', function(e){
                e.preventDefault();

                flag1 = true;

                let errorMessage = "";
                if ($('input[name="selected_staff_id[]"]:checked').length === 0) {
                    flag1 = false;
                    errorMessage += "Please select at least one staff .\n";
                }

                if (!flag1) {
                    printError("selectStaffErr", errorMessage);
                }

                if(flag1) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#assignStaffAssetForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/assignStaffAsset",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#assign-asset-staff-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Asset assigned to the staff successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            
                            } 
                            else if(response['statusCode'] === 404) {
                                $('#assign-asset-staff-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Asset id not found , Failed to assign staff to activity",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#assign-asset-staff-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Internal Server Error, Failed to assign staff to activity "+ response['message'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#asset-transfer-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            // console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });

            //asset registration edit form
            function changeAssetConditionFunction(projectId) {
                let _token   = $('meta[name="csrf-token"]').attr('content');
                var url= "{{ route('editRegisteredAsset',':id') }}";
                urls = url.replace(':id',projectId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        // console.log(response);
                        var temp = '';
                        if(response[7]['statusCode'] === 200){
                            // console.log(response[0]['type_name']);
                            temp +="<div class=\"modal-body\">";
                                temp +="<div class=\"row\">";
                                    temp +="<div class=\"col-12\" style=\"color:#005cbf;font-size: 15px\">";
                                        temp +="<strong>Make Sure All Information Are Correct Before To Submit The Form  <strong>";
                                        temp +="<strong id=\"errorMsg\"> <strong>";
                                    temp +="</div>";
                                temp +="</div>";
                                temp +="<hr>";
                                temp += "<form role=\"form\" id=\"editAssetForm\" enctype=\"multipart/form-data\" method=\"POST\" action=\"\">";
                                    
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<input type=\"hidden\" name=\"editAssetRegistrationId\" id=\"editAssetRegistrationId\" value=\""+response[0]['asset_registration_id']+"\">";

                                                temp +="<label for=\"editSelectAssetType\" class=\"form-label\">Select Asset Type <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"editSelectAssetType\" id=\"editSelectAssetType\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0]['asset_type_id']+"\">"+ response[0]['type_name'] +"</option>";
                                                    $.each(response[1], function(prop, value) {
                                                        if (value && response[0]['asset_type_id'] !== value['asset_type_id']) {
                                                            temp += "<option value=\""+value['asset_type_id']+"\">" + value['type_name'] + "</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editSelectAssetTypeErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editSelectAssetBrand\" class=\"form-label\">Select Asset <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"editSelectAssetBrand\" id=\"editSelectAssetBrand\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                temp +="<option value=\""+response[0]['asset_id']+"\">"+ response[0]['asset_name'] + " - "+ response[0]['model_number']+"</option>";
                                                    $.each(response[2], function(prop, value) {
                                                        if (value && response[0]['asset_id'] !== value['asset_id']) {
                                                            temp +="<option value=\" "+value['asset_id']+"\">"+ value['asset_name'] + " - "+ value['model_number']+"</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editSelectAssetBrandErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editSerialNumber\" class=\"form-label\">Serial Number <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"editSerialNumber\" class=\"form-control\" id=\"editSerialNumber\"  placeholder=\"Enter Serial Number\" value=\""+response[0]['serial_number']+"\">";
                                                temp +="<div class=\"error\" id=\"editSerialNumberErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";

                                    if(response[0]['asset_type_id'] === 1){
                                        temp +="<div id=\"editHiddenCapacityForm\">";
                                            temp +="<div class=\"row\">";
                                                temp +="<div class=\"col-4\">";
                                                    temp +="<div class=\"mb-3\">";
                                                        temp +="<label for=\"editRamCapacity\" class=\"form-label\">RAM Capacity <strong style=\"color:red;\">*</strong></label>";
                                                        temp +="<input type=\"text\" name=\"editRamCapacity\" class=\"form-control\" id=\"editRamCapacity\"  placeholder=\"Enter RAM Capacity\" value=\""+response[0]['ram_capacity']+"\">";
                                                        temp +="<div class=\"error\" id=\"editRamCapacityErr\" style=\"color:red;\"></div>";
                                                    temp +="</div>";
                                                temp +="</div>";
                                                temp +="<div class=\"col-4\">";
                                                    temp +="<div class=\"mb-3\">";
                                                        temp +="<label for=\"editDiskCapacity\" class=\"form-label\">Hard Disk Capacity <strong style=\"color:red;\">*</strong></label>";
                                                        temp +="<input type=\"text\" name=\"editDiskCapacity\" class=\"form-control\" id=\"editDiskCapacity\"  placeholder=\"Enter Hard Disk Capacity\" value=\""+response[0]['disk_capacity']+"\">";
                                                        temp +="<div class=\"error\" id=\"editDiskCapacityErr\" style=\"color:red;\"></div>";
                                                    temp +="</div>";
                                                temp +="</div>";
                                                temp +="<div class=\"col-4\">";
                                                    temp +="<div class=\"mb-3\">";
                                                        temp +="<label for=\"editCpuCapacity\" class=\"form-label\">Processor Capacity <strong style=\"color:red;\">*</strong></label>";
                                                        temp +="<input type=\"text\" name=\"editCpuCapacity\" class=\"form-control\" id=\"editCpuCapacity\"  placeholder=\"Enter Processor Capacity\" value=\""+response[0]['cpu_capacity']+"\">";
                                                        temp +="<div class=\"error\" id=\"editCpuCapacityErr\" style=\"color:red;\"></div>";
                                                    temp +="</div>";
                                                temp +="</div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    }

                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editPurchaseDate\" class=\"form-label\">Purchase Date <strong style=\"color:red;\">*</strong></label>";
                                                 temp +="<input type=\"date\" name=\"editPurchaseDate\" class=\"form-control\" id=\"editPurchaseDate\"  placeholder=\"Enter Purchase Date\" value=\""+response[0]['purchase_date']+"\" max=\"<?php echo date('Y-m-d'); ?>\">";
                                                temp +="<div class=\"error\" id=\"editPurchaseDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editPurchaseCost\" class=\"form-label\">Purchase Cost <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"editPurchaseCost\" class=\"form-control\" id=\"editPurchaseCost\"  placeholder=\"Enter Purchase Cost\" value=\""+response[0]['purchase_cost']+"\">";
                                                temp +="<div class=\"error\" id=\"editPurchaseCostErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"fund_end_date\" class=\"form-label\">Select SI-Unit <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select id=\"editSiUnit\" name=\"editSiUnit\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0]['unit']+"\">"+ response[0]['unit'] +"</option>";
                                                    if(response[0]['unit'] === 'TZS')
                                                    {
                                                        temp +="<option value=\"USD\">USD</option>";
                                                    }
                                                    else{
                                                        temp +="<option value=\"TZS\">TZS</option>";
                                                    }
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editSiUnitErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";

                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editWarrantEndDate\" class=\"form-label\">Warrant End Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"date\" name=\"editWarrantEndDate\" class=\"form-control\" id=\"editWarrantEndDate\"  placeholder=\"Enter Purchase Date\" value=\""+response[0]['warrant_end_date']+"\"  min=\"<?php echo date('Y-m-d', strtotime('-1 days')); ?>\">";
                                                temp +="<div class=\"error\" id=\"editWarrantEndDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editReceivedDate\" class=\"form-label\">Received Date <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"date\" name=\"editReceivedDate\" class=\"form-control\" id=\"editReceivedDate\"  placeholder=\"Enter Received Date\" value=\""+response[0]['start_date']+"\" >";
                                                temp +="<div class=\"error\" id=\"editReceivedDateErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";

                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editSelectFundSourceId\" class=\"form-label\">Select Fund Source <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"editSelectFundSourceId\" id=\"editSelectFundSourceId\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0]['fund_source_id']+"\">"+ response[0]['source_name'] +"</option>";
                                                    $.each(response[3], function(prop, value) {
                                                        if (value && response[0]['fund_source_id'] !== value['fund_source_id']) {
                                                            temp += "<option value=\""+value['fund_source_id']+"\">"+value['source_name']+"</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editSelectFundSourceIdErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editSelectVendorId\" class=\"form-label\">Select Supplier <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"editSelectVendorId\" id=\"editSelectVendorId\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0]['vendor_id']+"\">"+ response[0]['vendor_name'] +"</option>";
                                                    $.each(response[4], function(prop, value) {
                                                        if (value && response[0]['vendor_id'] !== value['vendor_id']) {
                                                            temp += "<option value=\""+value['vendor_id']+"\">"+value['vendor_name']+"</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editSelectVendorIdErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";

                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editSelectConditionId\" class=\"form-label\">Select Condition <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"editSelectConditionId\" id=\"editSelectConditionId\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0]['condition_id']+"\">"+ response[0]['condition_name'] +"</option>";
                                                    $.each(response[5], function(prop, value) {
                                                        if (value && response[0]['condition_id'] !== value['condition_id']) {
                                                            temp += "<option value=\""+value['condition_id']+"\">"+value['condition_name']+"</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editSelectConditionIdErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-6\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"editSelectAdminHierarchyId\" class=\"form-label\">Select Department <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<select name=\"editSelectAdminHierarchyId\" id=\"editSelectAdminHierarchyId\" class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                                                    temp +="<option value=\""+response[0]['admin_hierarchy_id']+"\">"+ response[0]['admin_hierarchy_name'] +"</option>";
                                                    $.each(response[6], function(prop, value) {
                                                        if (value && response[0]['admin_hierarchy_id'] !== value['admin_hierarchy_id']) {
                                                            temp += "<option value=\""+value['admin_hierarchy_id']+"\">"+value['admin_hierarchy_name']+"</option>";
                                                        }
                                                    });
                                                temp +="</select>";
                                                temp +="<div class=\"error\" id=\"editSelectAdminHierarchyIdErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";

                                    temp +="<div class=\"text-end\">";
                                        temp +="<button type=\"button\" id=\"closedModal\" class=\"btn btn-secondary btn-md\" data-bs-dismiss=\"modal\"><i class=\"fa fa-times-circle\" aria-hidden=\"true\"></i> Close</button> &nbsp;";
                                        temp +="<button class=\"ladda-button btn btn-success btn-md\" id=\"editAssetSubmit\" type=\"submit\" dir=\"ltr\" data-style=\"expand-left\" ><i class=\"fa fa-check-circle\"></i> Save Data</button>";
                                    temp +="</div>";
                                temp +="</form>";
                            temp +="</div>";
                        }
                        $("div#bindEditRegisteredAsset").html(temp);
                        $(".select2").select2({
                            minimumResultsForSearch: 0,
                            dropdownParent: $('#edit-asset-modal') // replace with your modal ID
                        });
                    },
                    error: function (response){
                    }
                });
            }

            // View all Asset and display in edit form
            $(document).on('change','#editSelectAssetType',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var assetTypeId =$(this).val();
                var hiddenCapacityForm = document.getElementById("editHiddenCapacityForm");
                if(assetTypeId == 3){
                    hiddenCapacityForm.style.display="block";
                }
                else{
                    hiddenCapacityForm.style.display="none";
                }
                var url= "{{ route('getAsset',':id') }}";
                urls = url.replace(':id',assetTypeId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Asset</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['asset_id']+"\">"+ response[prop]['asset_name'] + " - "+ response[prop]['model_number']+"</option>";
                                });
                        temp +="</select>";
                        $("select#editselectfundSource").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('change', '#editSelectAssetType', function(e){
                printError("editSelectAssetTypeErr", "");
            });
            $(document).on('change', '#editSelectAssetBrand', function(e){
                printError("editSelectAssetBrandErr", "");
            });
            $(document).on('click', '#editSerialNumber', function(e){
                printError("editSerialNumberErr", "");
            });
            $(document).on('change', '#editPurchaseDate', function(e){
                printError("editPurchaseDateErr", "");
            });
            $(document).on('change', '#editPurchaseCost', function(e){
                printError("editPurchaseCostErr", "");
            });
            $(document).on('change', '#editSiUnit', function(e){
                printError("editSiUnitErr", "");
            });
            $(document).on('click', '#editWarrantEndDate', function(e){
                printError("editWarrantEndDateErr", "");
            });
            $(document).on('click', '#editReceivedDate', function(e){
                printError("editReceivedDateErr", "");
            });
            $(document).on('change', '#editSelectFundSourceId', function(e){
                printError("editSelectFundSourceIdErr", "");
            });
            $(document).on('change', '#editSelectVendorId', function(e){
                printError("editSelectVendorIdErr", "");
            });
            $(document).on('change', '#editSelectConditionId', function(e){
                printError("editSelectConditionIdErr", "");
            });
            $(document).on('change', '#editSelectAdminHierarchyId', function(e){
                printError("editSelectAdminHierarchyIdErr", "");
            });
            $(document).on('click', '#editRamCapacity', function(e){
                printError("editRamCapacityErr", "");
            });
            $(document).on('click', '#editDiskCapacity', function(e){
                printError("editDiskCapacityErr", "");
            });
            $(document).on('click', '#editCpuCapacity', function(e){
                printError("editCpuCapacityErr", "");
            });
            
            // Asset details validation
            $(document).on('click', '#editAssetSubmit', function(e){
                e.preventDefault();

                var hiddenCapacityForm = document.getElementById("editHiddenCapacityForm").value;
                var selectAssetType = document.getElementById("editSelectAssetType").value;
                var selectAssetBrand = document.getElementById("editSelectAssetBrand").value;
                var serialNumber = document.getElementById("editSerialNumber").value;
                var purchaseCost = document.getElementById("editPurchaseCost").value;
                var purchaseDate = document.getElementById("editPurchaseDate").value;
                var unit = document.getElementById("editSiUnit").value;
                var warrantEndDate = document.getElementById("editWarrantEndDate").value;
                var receivedDate = document.getElementById("editReceivedDate").value;
                var selectFundSourceId = document.getElementById("editSelectFundSourceId").value;
                var selectVendorId = document.getElementById("editSelectVendorId").value;
                var selectConditionId = document.getElementById("editSelectConditionId").value;
                var selectAdminHierarchyId = document.getElementById("editSelectAdminHierarchyId").value;

                var ramCapacity = document.getElementById("editRamCapacity").value;
                var diskCapacity = document.getElementById("editDiskCapacity").value;
                var cpuCapacity = document.getElementById("editCpuCapacity").value;
                
                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 =
                    flag11 = flag12 = flag13 = flag14 = flag15 = true;

                var regexPhone = /^\+?([0-9]{3})\)?[- ]?([0-9]{3})[- ]?([0-9]{3})[- ]?([0-9]{3})$/
                var regexPhone1 =/^([0-9]{4})[- ]?([0-9]{3})[- ]?([0-9]{3})$/;
                var regex = /^[a-z A-Z']{5,555}$/;
                var regexCode = /^[a-zA-Z0-9'’-]+(?: [a-zA-Z0-9'’-]+)*$/;

                if(selectAssetType == "")
                {
                    printError("editSelectAssetTypeErr", "Please Select Asset Type*");
                    flag12 = false;
                }
                else if(selectAssetBrand == "")
                {
                    printError("editSelectAssetBrandErr", "Please Select Asset *");
                    flag1 = false;
                }
                else if(serialNumber == "")
                {
                    printError("editSerialNumberErr", "Please Enter Serial Number *");
                    flag2 = false;
                }
                else if(purchaseDate == "")
                {
                    printError("editPurchaseDateErr", "Please Select Purchase Date *");
                    flag3 = false;
                }
                else if(purchaseCost == "")
                {
                    printError("editPurchaseCostErr", "Please Select Purchase Cost *");
                    flag11 = false;
                }
                else if(unit == "")
                {
                    printError("editSiUnitErr", "Please Select Unit *");
                    flag4 = false;
                }
                else if(warrantEndDate == "")
                {
                    printError("editWarrantEndDateErr", "Please Enter Warrant End Date *");
                    flag5 = false;
                }
                else if(receivedDate == "")
                {
                    printError("editReceivedDateErr", "Please Enter Received Date *");
                        flag6 = false;
                }
                else if(selectFundSourceId == "")
                {
                    printError("editSelectFundSourceIdErr", "Please Select Fund Source *");
                        flag7 = false;
                }
                else if(selectVendorId == "")
                {
                    printError("editSelectVendorIdErr", "Please Select Supplier *");
                        flag8 = false;
                }
                else if(selectConditionId == "")
                {
                    printError("editSelectConditionIdErr", "Please Select ConditionId *");
                        flag9 = false;
                }
                else if(selectAdminHierarchyId == "")
                {
                    printError("editSelectAdminHierarchyIdErr", "Please Select Department *");
                        flag10 = false;
                }

                if(selectAssetType == 1)
                {
                    if(ramCapacity == "")
                    {
                        printError("editRamCapacityErr", "Please Enter RAM Capacity *");
                            flag13 = false;
                    }
                    else if(diskCapacity == "")
                    {
                        printError("editDiskCapacityErr", "Please Enter Hard Disk Capacity *");
                            flag14 = false;
                    }
                    else if(cpuCapacity == "")
                    {
                        printError("editCpuCapacityErr", "Please Enter Processor Capacity*");
                            flag15 = false;
                    }
                }

                if(flag1 == true && flag2 == true && flag3 == true && flag4 == true && flag5 == true && flag6 == true && flag7 == true && flag8 == true && flag9 == true && flag10 == true && flag11 == true && flag12 == true && flag13 == true && flag14 == true&& flag15 == true) {
                    let _token   = $('meta[name="csrf-token"]').attr('content');
                    let  formData = new FormData($('#editAssetForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/updateAsset",
                        type: "POST",
                        dataType: 'json',
                        data: formData ,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['statusCode'] === 201)
                            {
                                $('#edit-asset-modal').modal('hide');
                                swal({
                                        title: "Good job !",
                                        text: "Asset Update Successfully",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else if(response['statusCode'] == 500)
                            {
                                $('#edit-asset-modal').modal('hide');
                                swal({
                                        title: "Error !",
                                        text: "Internal server error,Some thing went wrong Please Check your data input " + response['message'],
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                            else
                            {
                                $('#edit-asset-modal').modal('hide');
                                swal({
                                        title: "Unauthorized !",
                                        text: "You are not Authorized ",
                                        type: "error"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                           location.reload();
                                        }
                                });
                            }
                        },
                        error: function(response) {
                        }
                    });
                    return true;
                } else {
                    return false;
                }
            });

            // View basic asset details by id and display in form
            $(document).on('click','#addMaintenanceAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content'); 
                var assetRegistrationId =$(this).val();
               
                var url= "{{ route('getAssetById',':id') }}";
                urls = url.replace(':id',assetRegistrationId);
                $.ajax({
                    url: urls,
                    type: "GET",
                    dataType: 'json',
                    success: function(response) 
                    {
                        
                        var temp = '';
                        if (response['statusCode'] === 200) 
                        {
                            var asset = response[0][0]; 
                            $("#maintAssetName").val(asset.asset_name + " - " + asset.model_number);
                            // $("#maintModelNumber").val(asset.model_number); 
                            $("#maintRegistrationNo").val(asset.registration_number); 
                            $("#maintAssetRegistrationId").val(asset.asset_registration_id);
                            $("#maintAssetTypeId").val(asset.asset_type_id);

                            if(asset.asset_type_id === 3)
                            {
                                temp +="<div id=\"maintenanceCapacity\">";
                                    temp +="<div class=\"row\">";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"maintRamCapacity\" class=\"form-label\">RAM Capacity <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"maintRamCapacity\" class=\"form-control\" id=\"maintRamCapacity\"  placeholder=\"Enter RAM Capacity\" value=\""+asset.ram_capacity+"\">";
                                                temp +="<div class=\"error\" id=\"maintRamCapacityErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"maintDiskCapacity\" class=\"form-label\">Hard Disk Capacity <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"maintDiskCapacity\" class=\"form-control\" id=\"maintDiskCapacity\"  placeholder=\"Enter Hard Disk Capacity\" value=\""+asset.disk_capacity+"\">";
                                                temp +="<div class=\"error\" id=\"maintDiskCapacityErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                        temp +="<div class=\"col-4\">";
                                            temp +="<div class=\"mb-3\">";
                                                temp +="<label for=\"maintCpuCapacity\" class=\"form-label\">Processor Capacity <strong style=\"color:red;\">*</strong></label>";
                                                temp +="<input type=\"text\" name=\"maintCpuCapacity\" class=\"form-control\" id=\"maintCpuCapacity\"  placeholder=\"Enter RAM Capacity\" value=\""+asset.cpu_capacity+"\">";
                                                temp +="<div class=\"error\" id=\"maintCpuCapacityErr\" style=\"color:red;\"></div>";
                                            temp +="</div>";
                                        temp +="</div>";
                                    temp +="</div>";
                                temp +="</div>";

                                $("div#maintenanceCapacity").html(temp);
                            }
                            
                        }
                        else{
                            var asset = response[0][0]; 
                            $("#maintAssetName").val(asset.asset_name); 
                            $("#maintModelNumber").val(asset.model_number); 
                            $("#maintRegistrationNo").val(asset.registration_number); 
                            $("#maintAssetRegistrationId").val(asset.asset_registration_id);
                            $("#maintAssetTypeId").val(asset.asset_type_id);
                        }
                    },
                    error: function (response){
                    }
                });
            });

            // View all condition and display in form
            $(document).on('click','#addMaintenanceAsset',function(){
                let _token   = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: "/getConditions",
                    type: "GET",
                    dataType: 'json',
                    success: function(response){
                        var temp = '';
                        temp +="<select class=\"form-control select2\" data-toggle=\"select2\" data-width=\"100%\">";
                        temp +="<option value=\"\" selected disabled >Select Condition</option>";
                                $.each(response, function(prop, value) {
                                    temp +="<option value=\" "+response[prop]['condition_id']+"\">"+ response[prop]['condition_name'] +"</option>";
                                });
                        temp +="</select>";
                        $("select#maintConditionId").html(temp);
                    },
                    error: function (response){
                    }
                });
            });

            $(document).on('click', '#maintenancesDate', function(e){
                printError("maintenancesDateErr", "");
            });
            $(document).on('change', '#maintConditionId', function(e){
                printError("maintConditionIdErr", "");
            });
            $(document).on('change', '#maintComment', function(e){
                printError("maintCommentErr", "");
            });
            $(document).on('click', '#maintRamCapacity', function(e){
                printError("maintRamCapacityErr", "");
            });
            $(document).on('click', '#maintDiskCapacity', function(e){
                printError("maintDiskCapacityErr", "");
            });
            $(document).on('click', '#maintCpuCapacity', function(e){
                printError("maintCpuCapacityErr", "");
            });
            $(document).on('click', '#nextMaintDate', function(e){
                printError("nextMaintDateErr", "");
            });
            $(document).on('click', '#maintenanceFile', function(e){
                printError("maintenanceFileErr", "");
            });
            $(document).on('click', '#maintenancesCost', function(e){
                printError("maintenancesCostErr", "");
            });
            $(document).on('change', '#maintClass', function(e){
                printError("maintClassErr", "");
            });
            
            // asset maintenance validation
            $(document).on('click', '#assetMaintenanceSubmit', function(e){
                e.preventDefault();
                var selectAssetType = document.getElementById("maintAssetTypeId").value;
                // var assetTypeEl = document.getElementById("maintAssetTypeId");
                // var selectAssetType = assetTypeEl ? assetTypeEl.value : '';
               
                var maintenancesDate = document.getElementById("maintenancesDate").value;
                var maintConditionId = document.getElementById("maintConditionId").value;
                var maintComment = document.getElementById("maintComment").value;
                var maintClass = document.getElementById("maintClass").value;
                var nextMaintDate = document.getElementById("nextMaintDate").value;
                var maintenanceFile = document.getElementById("maintenanceFile").value;
                var maintenancesCost = document.getElementById("maintenancesCost").value;

                var regexPdf = [".pdf"];
                var regexPng = [".jpeg",".jpg"];

                maintenanceFilePdf = maintenanceFile.substring(maintenanceFile.lastIndexOf('.'));

                let flag1 = flag2 = flag3 = flag4 = flag5 = flag6 = flag7 = flag8 = flag9 = flag10 = true;

                if(maintClass == "")
                {
                    printError("maintClassErr", "Please Select Maintenance Classification *");
                        flag10 = false;
                }
                else if(maintenancesDate == "")
                {
                    printError("maintenancesDateErr", "Please Select Maintenance Date *");
                        flag1 = false;
                }
                else if(nextMaintDate == "")
                {
                    printError("nextMaintDateErr", "Please Select Next Maintenance Date *");
                        flag7 = false;
                }
                else if(maintConditionId == "")
                {
                    printError("maintConditionIdErr", "Please Select Condition *");
                        flag2 = false;
                }
                else if(maintenancesCost == "")
                {
                    printError("maintenancesCostErr", "Please Select Maintenance Cost *");
                        flag8 = false;
                }
                if(maintenanceFilePdf != ""){
                    let files=$('#maintenanceFile')[0].files;
                    if(files[0]?.size){
                        var file_size = files[0].size;
                        if (file_size > 1000000) {
                            printError("maintenanceFileErr", "Uploaded file exceed maximum size 1MB"); 
                            flag9 = false;
                        }
                    }
                    else if(regexPdf.indexOf(maintenanceFilePdf) < 0)
                    {
                        printError("maintenanceFileErr", "Upload file extension is Invalid, Pleease Upload pdf or png file*");
                        flag9 = false;
                    }
                } 
                
                if(maintComment == "")
                {
                    printError("maintCommentErr", "Please Enter Maintenance Description *");
                        flag3 = false;
                }
               

                if(selectAssetType == 1)
                {
                    var ramCapacity = document.getElementById("maintRamCapacity").value;
                    var diskCapacity = document.getElementById("maintDiskCapacity").value;
                    var cpuCapacity = document.getElementById("maintCpuCapacity").value;

                    if(ramCapacity == "")
                    {
                        printError("maintRamCapacityErr", "Please Enter RAM Capacity *");
                            flag4 = false;
                    }
                    else if(diskCapacity == "")
                    {
                        printError("maintDiskCapacityErr", "Please Enter Hard Disk Capacity *");
                            flag5 = false;
                    }
                    else if(cpuCapacity == "")
                    {
                        printError("maintCpuCapacityErr", "Please Enter Processor Capacity*");
                            flag6 = false;
                    }
                }

                if(flag1 && flag2 && flag3 && flag4 && flag5 && flag6 && flag7 && flag8 && flag9 && flag10) {
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    let formData = new FormData($('#assetMaintenanceForm')[0]);
                    $("#overlay").fadeIn(300);
                    $.ajax({
                        url: "/assetMaintenance",
                        type: "POST",
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response){
                            if(response['statusCode'] === 201) {
                                $('#maintenance-asset-modal').modal('hide');
                                swal({
                                    title: "Good job!",
                                    text: "Asset maintenance record saved successfully",
                                    type: "success"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            
                            } 
                            else if(response['statusCode'] === 404) {
                                $('#maintenance-asset-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Asset id not found , Failed to save maintenance record",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else if(response['statusCode'] === 500) {
                                $('#maintenance-asset-modal').modal('hide');
                                swal({
                                    title: "Error !",
                                    text: "Internal Server Error, Failed to save maintenance record "+ response['message'],
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                            else {
                                $('#maintenance-asset-modal').modal('hide');
                                swal({
                                    title: "Unauthorized!",
                                    text: "You are not authorized",
                                    type: "error"
                                }, function(isConfirm){
                                    if (isConfirm) {
                                        location.reload();
                                    }
                                });
                            }
                        },
                        error: function(response) {
                            // console.error(response);
                        }
                    });
                } else {
                    return false;
                }
            });

        </script>
    @endsection
